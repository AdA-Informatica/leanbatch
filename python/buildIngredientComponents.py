import argparse
import csv
import json
import random
import re
from collections import Counter, defaultdict
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
CSV_PATH = ROOT / "data/processed/ingredients.csv"
OUTPUT_PATH = ROOT / "database/seeders/generated/ingredient_components.json"

MAX_PER_TYPE = 40      # maximum aantal producten per type
MAX_PER_CONCEPT = 10   # maximum per Open Food Facts-categorie binnen een type


def rx(pattern):
    return re.compile(pattern, re.I)


SWEET = rx(r"aardbei|vanille|bosvrucht|bosbes|mango|perzik|framboos|honing|chocola|caramel|jam\b|confituur|stroop|zoet")
SPICY = rx(r"pittig|spicy|\bhot\b|sambal|chili|jalape")
BABY = r"petit pot|baby|bébé|hipp|olvarit|nutrilon"
# Gerechten die al zetmeel bevatten, krijgen geen extra basis.
COMPLETE = rx(r"lasagn|hutspot|stamppot|medaglioni|ravioli|tortellini|nasi|bami|macaroni|spaghetti|penne|pasta|gnocchi|risotto|couscous")
FISH_TAGS = {"fishes", "fishes-and-their-products", "seafood", "canned-fishes", "fatty-fishes"}
NOT_MEAL = {
    "sauces", "condiments", "spreads", "soups", "snacks", "desserts", "pizzas", "beverages",
    "sandwiches", "spices", "seasonings", "aromatic-plants", "mixed-herbs",
}

# Smaakfamilies worden afgeleid uit de productnaam en de categorietags.
FAMILY_WORDS = [(family, rx(pattern)) for family, pattern in [
    ("indiaas", r"curry|dahl|\bdal\b|tikka|masala|korma|naan|basmati|kikkererwt|garbanzo|chickpea"),
    ("mediterraan", r"ratatouille|tomat|pasta|penne|spaghetti|macaroni|couscous|pita|hummus|houmous|olijf|pesto|proven[cç]ale|mozzarella|parmigiano|feta|parmezaan|mozzarella|burrata|pecorino|halloumi|bolognese|lasagn"),
    ("aziatisch", r"sushi|ramen|noodle|\bmie\b|bami|nasi|sesam|soja|ketjap|teriyaki|wok"),
    ("hollands", r"stamppot|boerenkool|hutspot|zuurkool|rookworst|braadworst|aardappel|goud|erwtensoep|snert|spruit|andijvie"),
]]
# Alleen deze types krijgen families uit de naam; de rest krijgt ze van de regel.
WORD_TYPES = {"anker", "saus", "groente", "eiwit", "topping"}


def rule(type_, tags, families, kcal, portion, **extra):
    return {"type": type_, "tags": set(tags), "families": set(families),
            "kcal": kcal, "portion": portion, **extra}


# De eerste regel die past bepaalt het type. "alles" = past bij elke familie.
RULES = [
    rule("anker", {"meals"}, set(), (30, 260), (200, 350), need_family=True,
         words=rx(r"curry|chili|ratatouille|stamppot|hutspot|zuurkool|stoof|tomaten ?saus|goulash|dahl|tajine"),
         not_tags=NOT_MEAL, not_words=rx(r"pizza|noodle|ramen|burger|sandwich|wrap|nugget|soep|soup|" + BABY)),
    rule("ontbijtextra", {"breakfast-cereals", "mueslis", "rolled-flakes", "rolled-oats", "cereal-flakes"},
         {"ontbijt"}, (300, 520), (20, 80), not_tags={"cereal-bars", "snacks"}),
    rule("smeersel", {"jams", "peanut-butters", "nut-butters", "sweet-spreads", "fruit-and-vegetable-preserves"},
         {"ontbijt"}, (150, 700), (10, 30), not_tags={"chocolate-spreads"}),
    rule("zuivel", {"yogurts", "quarks"}, {"ontbijt"}, (20, 200), (30, 150), protein_min=3,
         plain={"indiaas"}, not_tags={"drinkable-yogurts", "fermented-milk-drinks"}),
    rule("topping", {"cheeses"}, {"hollands", "mediterraan"}, (60, 500), (15, 40), protein_min=5),
    rule("beleg", {"cured-sausages", "dry-sausages", "salami", "pork-pates", "meat-spreads", "hams",
                   "smoked-cured-hams", "cooked-chicken-breast-slices", "turkey-fillets", "sliced-bacon"},
         {"hollands", "mediterraan"}, (50, 550), (20, 60), protein_min=5),
    rule("eiwit", {"sausages", "smoked-sausages"}, {"hollands"}, (100, 350), (80, 150), protein_min=8),
    rule("eiwit", {"meats", "poultries", "meats-and-their-products", "meat-preparations"},
         {"alles"}, (80, 350), (80, 150), protein_min=10, categories={"meat"}),
    rule("eiwit", FISH_TAGS, {"alles"}, (80, 350), (80, 150), protein_min=8, categories={"seafood"}),
    rule("eiwit", {"legumes-and-their-products", "legumes", "canned-legumes", "pulses", "legume-seeds"},
         {"indiaas", "mediterraan", "hollands"}, (60, 200), (80, 150), protein_min=4,
         not_tags={"legume-butters", "peanut-butters"}),
    rule("basis", {"pastas", "cereal-pastas"}, {"mediterraan"}, (60, 420), (60, 200),
         not_words=rx(r"noodle|ramen|instant|soep|soup")),
    rule("basis", {"noodles"}, {"aziatisch"}, (60, 420), (60, 200),
         not_words=rx(r"instant|flavour|smaak|soep|soup|cup|pot")),
    rule("basis", {"rices"}, {"aziatisch", "indiaas", "mediterraan"}, (60, 420), (60, 200),
         not_tags={"rice-cakes", "puffed-cereal-cakes", "snacks"}),
    rule("basis", {"potatoes", "fresh-potatoes", "baked-potatoes"}, {"hollands", "mediterraan"}, (30, 200), (100, 250),
         words=rx(r"aardappel|potato"), not_tags={"chips-and-fries", "crisps", "potato-crisps", "snacks"}),
    rule("basis", {"flatbreads"}, {"mediterraan", "indiaas"}, (150, 400), (40, 100)),
    rule("basis", {"breads", "white-breads"}, {"hollands", "mediterraan", "ontbijt"}, (150, 400), (40, 120),
         not_tags={"pastries", "crackers", "rusks", "sweet-breads", "puffed-cereal-cakes", "snacks"}),
    rule("groente", {"vegetables", "canned-vegetables", "vegetables-based-foods"}, {"alles"}, (5, 90), (60, 150),
         protein_max=6, not_tags={"soups", "sauces", "pickles", "beverages", "salads", "tomatoes-and-their-products"}),
    rule("saus", {"sauces", "tomatoes-and-their-products"}, set(), (10, 250), (30, 100), need_family=True,
         words=rx(r"hummus|pesto"), not_words=rx(r"cherry|dattel|tomaatjes|trostomaat|cocktail")),
]


def matches(r, row, tags, name):
    hit = (bool(r["tags"] & tags) or row["category"] in r.get("categories", ())
           or bool(r.get("words") and r["words"].search(name)))
    blocked = (bool(r.get("not_tags", set()) & tags)
               or bool(r.get("not_words") and r["not_words"].search(name)))
    return hit and not blocked


def diet_of(row, tags):
    # Open Food Facts berekent vegan/vegetarisch zelf; vlees en vis komen uit de categorie.
    analysis = set(row["ingredients_analysis_tags"].split(","))
    if "en:vegan" in analysis:
        return "vegan"
    if "en:vegetarian" in analysis:
        return "vegetarisch"
    if row["category"] == "meat":
        return "vlees"
    if row["category"] == "seafood" or tags & FISH_TAGS:
        return "vis"
    if "en:non-vegetarian" in analysis:
        return "vlees"
    return None


def short_name(name):
    return name.split(" / ")[0].split(" | ")[0].strip()[:40].rstrip()


def classify(row):
    tag_list = [t.strip().removeprefix("en:") for t in row["categories_tags"].split(",") if t.strip()]
    tags, name = set(tag_list), row["name"].strip()
    kcal, protein, carbs, fat = (float(row[k]) for k in (
        "energy_kcal_100g", "proteins_100g", "carbohydrates_100g", "fat_100g"))

    r = next((r for r in RULES if matches(r, row, tags, name)), None)
    if r is None:
        return None, "geen regel past"
    if abs(kcal - (4 * (protein + carbs) + 9 * fat)) > max(40, 0.25 * kcal):
        return None, "kcal klopt niet met eiwit, koolhydraten en vet"
    if not r["kcal"][0] <= kcal <= r["kcal"][1] or not r.get("protein_min", 0) <= protein <= r.get("protein_max", 100):
        return None, f"{r['type']}: voedingswaarden buiten bereik"
    diet = diet_of(row, tags)
    if diet is None:
        return None, "dieet onbekend"

    text = f"{name} {' '.join(tag_list)}"
    families = set(r["families"])
    word_families = {f for f, pattern in FAMILY_WORDS if pattern.search(text)} if r["type"] in WORD_TYPES else set()
    if word_families:
        # Kaas met een duidelijke herkomst (feta, Goudse) krijgt alleen die familie.
        families = word_families if r["type"] == "topping" else (families - {"alles"}) | word_families
    sweet = bool(SWEET.search(name)) or bool(tags & {"fruit-yogurts", "jams", "sweet-spreads"})
    if not sweet:
        families |= r.get("plain", set())
    if r.get("need_family") and not families:
        return None, f"{r['type']}: geen smaakfamilie"

    concept = next((t for t in reversed(tag_list) if t in r["tags"]), "naam")
    flavor = [tag for tag, on in (("zoet", sweet), ("pittig", bool(SPICY.search(name)))) if on]
    item = {
        "code": row["barcode"], "name": short_name(name), "type": r["type"], "diet": diet,
        "families": sorted(families), "tags": [diet, *flavor], "portion": list(r["portion"]),
        "concept": concept, "why": f"{r['type']}:{concept}",
    }
    if r["type"] == "anker":
        item["complete"] = bool(COMPLETE.search(name))
    return item, None


def main():
    parser = argparse.ArgumentParser(description="Leid ingredient_components.json af uit ingredients.csv")
    parser.add_argument("--samples", type=int, default=6, help="voorbeelden per type in het overzicht")
    args = parser.parse_args()

    with CSV_PATH.open(encoding="utf-8", newline="") as file:
        rows = list(csv.DictReader(file))

    # Vaste volgorde: eerst schudden met vaste seed, dan op NOVA sorteren (laagste eerst).
    random.Random(42).shuffle(rows)
    rows.sort(key=lambda row: row["nova_group"])

    candidates, rejected, rejected_meals = defaultdict(list), Counter(), []
    for row in rows:
        item, reason = classify(row)
        if item:
            candidates[item["type"]].append(item)
        else:
            rejected[reason] += 1
            if "en:meals" in row["categories_tags"].split(","):
                rejected_meals.append(f"{row['barcode']} | {row['name'][:45]} | {reason}")

    chosen, seen = {}, set()
    for type_, items in candidates.items():
        per_concept, count = Counter(), 0
        for item in items:
            key = (type_, re.sub(r"[^a-z ]", "", item["name"].lower()).strip())
            if key in seen or per_concept[item["concept"]] >= MAX_PER_CONCEPT or count >= MAX_PER_TYPE:
                continue
            seen.add(key)
            per_concept[item["concept"]] += 1
            count += 1
            chosen[item["code"]] = {k: v for k, v in item.items() if k != "code"}

    chosen = dict(sorted(chosen.items(), key=lambda kv: (kv[1]["type"], kv[1]["name"].lower())))
    OUTPUT_PATH.write_text(json.dumps(chosen, indent=2, ensure_ascii=False), encoding="utf-8")

    print(f"{len(chosen)} producten gekozen uit {sum(map(len, candidates.values()))} kandidaten\n")
    for type_ in sorted(candidates):
        picked = [(code, item) for code, item in chosen.items() if item["type"] == type_]
        print(f"== {type_}: {len(picked)} gekozen / {len(candidates[type_])} kandidaten")
        for code, item in picked[:args.samples]:
            extra = " | compleet" if item.get("complete") else ""
            print(f"  {code} | {item['name']} | {item['diet']} | {','.join(item['families'])} | {item['why']}{extra}")

    print("\nAfgewezen:")
    for reason, count in rejected.most_common():
        print(f"  {count} {reason}")

    print("\nAfgewezen producten met tag 'meals' (kandidaat-ankers):")
    for line in rejected_meals[:30]:
        print(f"  {line}")


if __name__ == "__main__":
    main()
