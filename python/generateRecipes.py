import csv
import json
import random
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
CSV_PATH = ROOT / "data/processed/ingredients.csv"
ROLES_PATH = ROOT / "database/seeders/generated/ingredient_roles.json"
OUTPUT_PATH = ROOT / "database/seeders/generated/recipes.json"

ACCOUNTS = 15
RECIPES_PER_ACCOUNT = 14
MIN_DIFFERENT = 2  # minstens zoveel ingredienten verschillen van elk ander recept

# Van streng naar los; een smaak staat de eerste N toe.
DIETS = ["vegan", "vegetarisch", "vis", "vlees"]
ROLE_ORDER = ["eiwit", "zuivel", "basis", "groente", "saus", "extra"]
GRAMS = {"basis": (60, 200), "groente": (60, 150), "eiwit": (80, 150),
         "zuivel": (30, 150), "saus": (30, 100), "extra": (20, 80)}

# (naam, aantal toegestane diëten, templates met "rol" of "rol:tag")
ARCHETYPES = [
    ("vegan", 1, ["basis groente eiwit saus", "basis groente groente eiwit", "basis eiwit saus"]),
    ("vegetarisch", 2, ["basis groente eiwit zuivel", "basis groente eiwit saus", "basis eiwit zuivel saus"]),
    ("vis", 3, ["basis groente eiwit:vis saus", "basis groente eiwit:vis zuivel", "basis eiwit:vis saus"]),
    ("alleseter", 4, ["basis groente eiwit:vlees saus", "basis groente eiwit:vlees zuivel", "basis groente eiwit zuivel"]),
    ("ontbijt", 2, ["zuivel:ontbijt extra saus:ontbijt", "zuivel:ontbijt extra extra"]),
]


def load_pool():
    with open(CSV_PATH, newline="", encoding="utf-8") as f:
        rows = {r["barcode"]: r for r in csv.DictReader(f)}
    roles = json.loads(ROLES_PATH.read_text(encoding="utf-8"))

    pool = []
    for code, info in roles.items():
        tags = set(info["tags"])
        pool.append({**rows[code], "short": info["name"], "role": info["role"],
                     "tags": tags, "diet": next(t for t in DIETS if t in tags)})
    return pool


def pick(rng, pool, diets, template):
    chosen = []
    for slot in template.split():
        role, _, tag = slot.partition(":")
        options = [p for p in pool if p["role"] == role and p["diet"] in diets
                   and (not tag or tag in p["tags"]) and p not in chosen]
        if not options:
            return None
        chosen.append(rng.choice(options))
    return chosen


def recipe_tags(chosen):
    # Dieet = het minst strenge dieet van de ingredienten; smaaktags worden samengevoegd.
    tags = set().union(*(p["tags"] for p in chosen)) - set(DIETS)
    tags.add(max((p["diet"] for p in chosen), key=DIETS.index))
    return sorted(tags)


def ingredient(rng, p):
    kcal = float(p["energy_kcal_100g"] or 0)
    low, high = (5, 20) if kcal > 500 else GRAMS[p["role"]]  # olie, notenpasta
    return {
        "code": p["barcode"], "name": p["name"], "brand": p["brand"],
        "image": p["image_front_small_url"] or None,
        "kcal": kcal,
        "protein": float(p["proteins_100g"] or 0),
        "carbs": float(p["carbohydrates_100g"] or 0),
        "fat": float(p["fat_100g"] or 0),
        "nova_group": int(float(p["nova_group"])) if p["nova_group"] else None,
        "quantity": rng.randrange(low, high + 1, 5),
        "unit": "g",
    }


def main():
    rng = random.Random(42)
    pool = load_pool()
    recipes, seen = [], []

    for n in range(1, ACCOUNTS + 1):
        name, diet_count, templates = ARCHETYPES[(n - 1) % len(ARCHETYPES)]
        email = f"account{n}.test@example.com"
        titles = set()

        for _ in range(RECIPES_PER_ACCOUNT):
            for _ in range(300):
                chosen = pick(rng, pool, DIETS[:diet_count], rng.choice(templates))
                if not chosen:
                    continue

                codes = {p["barcode"] for p in chosen}
                main_items = sorted(chosen, key=lambda p: ROLE_ORDER.index(p["role"]))[:3]
                title = (f"{main_items[0]['short']} met {main_items[1]['short'].lower()} "
                         f"en {main_items[2]['short'].lower()}")

                if title in titles or any(
                    len(codes & o) > min(len(codes), len(o)) - MIN_DIFFERENT for o in seen
                ):
                    continue

                titles.add(title)
                seen.append(codes)
                recipes.append({"account_email": email, "title": title,
                                "tags": recipe_tags(chosen),
                                "ingredients": [ingredient(rng, p) for p in chosen]})
                break

        print(f"{email} ({name}): {len(titles)}/{RECIPES_PER_ACCOUNT}")

    OUTPUT_PATH.write_text(json.dumps(recipes, indent=2, ensure_ascii=False), encoding="utf-8")
    print(f"Totaal: {len(recipes)} recepten")


if __name__ == "__main__":
    main()
