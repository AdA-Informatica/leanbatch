import csv
import json
import random
from collections import Counter
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
CSV_PATH = ROOT / "data/processed/ingredients.csv"
COMPONENTS_PATH = ROOT / "database/seeders/generated/ingredient_components.json"
OUTPUT_PATH = ROOT / "database/seeders/generated/recipes.json"

SEED = 42
ACCOUNTS = 15
RECIPES_PER_ACCOUNT = 14
MAX_PER_ANCHOR = 4    # maximum aantal recepten per ankerproduct
MIN_DIFFERENT = 2     # recepten met 3+ producten verschillen minstens zoveel van elk ander recept

# Van streng naar los.
DIETS = ["vegan", "vegetarisch", "vis", "vlees"]
UNIVERSE = {"indiaas", "mediterraan", "aziatisch", "hollands", "ontbijt"}
BREAD = "basis=breads,white-breads"
TITLE_ORDER = ["anker", "eiwit", "zuivel", "basis", "beleg", "topping", "groente", "saus", "smeersel", "ontbijtextra"]
KCAL_RANGE = {"ontbijt": (150, 700), "lunch": (150, 800), "anker": (250, 1000), "component": (250, 1000)}

# (smaak, aantal toegestane diëten, soorten maaltijden, (verplicht dieet, kans))
SAVORY = {"anker", "component", "lunch"}
ARCHETYPES = [
    ("vegan", 1, SAVORY, None),
    ("vegetarisch", 2, SAVORY, None),
    ("vis", 3, SAVORY, ("vis", 0.7)),
    ("alleseter", 4, SAVORY, ("vlees", 0.7)),
    ("ontbijt", 2, {"ontbijt"}, None),
]

# (sjabloon, soort, compleet anker?). Een slot is "type" of "type=concept1,concept2".
MEALS = [
    ("anker basis", "anker", False), ("anker basis topping", "anker", False),
    ("anker basis zuivel", "anker", False), ("anker basis groente", "anker", False),
    ("anker groente", "anker", True), ("anker topping", "anker", True), ("anker zuivel", "anker", True),
    ("eiwit basis groente", "component", None), ("eiwit basis saus", "component", None),
    ("eiwit basis groente saus", "component", None),
    (f"{BREAD} beleg", "lunch", None), (f"{BREAD} topping", "lunch", None), (f"{BREAD} beleg topping", "lunch", None),
    ("zuivel ontbijtextra", "ontbijt", None), ("zuivel ontbijtextra smeersel", "ontbijt", None),
    (f"{BREAD} smeersel", "ontbijt", None),
]


def load_pool():
    with open(CSV_PATH, newline="", encoding="utf-8") as f:
        rows = {r["barcode"]: r for r in csv.DictReader(f)}
    components = json.loads(COMPONENTS_PATH.read_text(encoding="utf-8"))
    return [{**info, "code": code, "row": rows[code]} for code, info in components.items()]


def narrow(families, item):
    # Een product beperkt de smaakfamilies van het gerecht; "alles" beperkt niets.
    own = set(item["families"])
    return families if not own or "alles" in own else families & own


def pick(rng, pool, diets, template, complete, required):
    chosen, families = [], set(UNIVERSE)
    for slot in template.split():
        type_, _, concepts = slot.partition("=")
        options = [
            p for p in pool
            if p["type"] == type_ and p["diet"] in diets and p not in chosen
            and (not concepts or p["concept"] in concepts.split(","))
            and (type_ != "anker" or p.get("complete", False) == complete)
            and narrow(families, p)
        ]
        if not options:
            return None, None
        item = rng.choice(options)
        chosen.append(item)
        families = narrow(families, item)

    if required and not any(p["diet"] == required for p in chosen):
        return None, None
    return chosen, families


def lower_first(text):
    return text if text[:2].isupper() else text[0].lower() + text[1:]


def make_title(chosen):
    names = [p["name"] for p in sorted(chosen, key=lambda p: TITLE_ORDER.index(p["type"]))][:3]
    return f"{names[0]} met " + " en ".join(lower_first(n) for n in names[1:])


def make_tags(chosen, families, kind):
    tags = {max((p["diet"] for p in chosen), key=DIETS.index)}
    for p in chosen:
        tags |= set(p["tags"]) - set(DIETS)   # zoet, pittig
    if kind == "ontbijt":
        tags.add("ontbijt")
    elif len(families - {"ontbijt"}) <= 2:
        tags |= families - {"ontbijt"}        # alleen als het gerecht echt een smaak heeft
    return sorted(tags)


def make_ingredient(rng, p):
    row, (low, high) = p["row"], p["portion"]
    nova = row["nova_group"]
    return {
        "code": p["code"], "name": row["name"], "brand": row["brand"],
        "image": row["image_front_small_url"] or None,
        "kcal": float(row["energy_kcal_100g"]), "protein": float(row["proteins_100g"]),
        "carbs": float(row["carbohydrates_100g"]), "fat": float(row["fat_100g"]),
        "nova_group": int(float(nova)) if nova else None,
        "quantity": rng.randrange(low, high + 1, 5), "unit": "g",
    }


def too_similar(codes, seen):
    for other in seen:
        smallest = min(len(codes), len(other))
        if len(codes & other) > smallest - (MIN_DIFFERENT if smallest >= 3 else 1):
            return True
    return False


def main():
    rng = random.Random(SEED)
    pool = load_pool()
    recipes, seen, anchor_uses, kinds = [], [], Counter(), Counter()

    for n in range(1, ACCOUNTS + 1):
        name, diet_count, allowed, need = ARCHETYPES[(n - 1) % len(ARCHETYPES)]
        meals = [m for m in MEALS if m[1] in allowed]
        made = 0

        for _ in range(RECIPES_PER_ACCOUNT):
            for _ in range(400):
                template, kind, complete = rng.choice(meals)
                required = need[0] if need and rng.random() < need[1] else None
                chosen, families = pick(rng, pool, DIETS[:diet_count], template, complete, required)
                if not chosen:
                    continue

                codes = {p["code"] for p in chosen}
                anchor = next((p["code"] for p in chosen if p["type"] == "anker"), None)
                ingredients = [make_ingredient(rng, p) for p in chosen]
                kcal = sum(i["kcal"] * i["quantity"] / 100 for i in ingredients)
                low, high = KCAL_RANGE[kind]

                if (too_similar(codes, seen) or not low <= kcal <= high
                        or (anchor and anchor_uses[anchor] >= MAX_PER_ANCHOR)):
                    continue

                seen.append(codes)
                if anchor:
                    anchor_uses[anchor] += 1
                kinds[kind] += 1
                made += 1
                recipes.append({
                    "account_email": f"account{n}.test@example.com",
                    "title": make_title(chosen),
                    "tags": make_tags(chosen, families, kind),
                    "ingredients": ingredients,
                })
                break

        print(f"account{n}.test@example.com ({name}): {made}/{RECIPES_PER_ACCOUNT}")

    OUTPUT_PATH.write_text(json.dumps(recipes, indent=2, ensure_ascii=False), encoding="utf-8")

    # Controle: precies een dieettag en geen dubbele producten per recept.
    problems = [r["title"] for r in recipes
                if sum(t in DIETS for t in r["tags"]) != 1
                or len({i["code"] for i in r["ingredients"]}) != len(r["ingredients"])]
    used = {i["code"] for r in recipes for i in r["ingredients"]}
    print(f"\nTotaal: {len(recipes)} recepten | per soort: {dict(kinds)}")
    print(f"Unieke producten gebruikt: {len(used)} van {len(pool)} | ankergebruik: {dict(anchor_uses)}")
    print(f"Controle: {len(problems)} recepten met problemen {problems[:5]}")

    print("\nVoorbeelden:")
    for r in random.Random(1).sample(recipes, min(15, len(recipes))):
        print(f"  {r['title']} | {','.join(r['tags'])}")


if __name__ == "__main__":
    main()
