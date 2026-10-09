import csv
import json
from pathlib import Path

# Zoektermen voor veelgebruikte ingrediënten.
terms = [
    "kip", "chicken", "beef", "gehakt", "salmon", "zalm",
    "egg", "ei", "rice", "rijst", "pasta", "oats", "havermout",
    "tomato", "tomaat", "onion", "ui", "broccoli", "spinach",
    "yoghurt", "kwark", "beans", "bonen", "lentils", "linzen",
    "potato", "aardappel", "bread", "brood", "milk", "melk",
    "cheese", "kaas", "pepper", "paprika", "carrot", "wortel"
]

# Lees de verwerkte Open Food Facts-dataset.
path = Path("data/processed/ingredients.csv")

with path.open(encoding="utf-8-sig", newline="") as file:
    rows = list(csv.DictReader(file))

# Selecteer producten waarvan de naam een zoekterm bevat.
matches = [
    {
        "barcode": row["barcode"],
        "name": row["name"],
        "brand": row["brand"],
        "category": row["category"],
        "kcal": row["energy_kcal_100g"],
        "protein": row["proteins_100g"],
        "fat": row["fat_100g"],
        "carbs": row["carbohydrates_100g"]
    }
    for row in rows
    if any(term in row["name"].lower() for term in terms)
]

# Toon maximaal 100 resultaten als JSON.
print(json.dumps(matches[:100], ensure_ascii=False, indent=2))
