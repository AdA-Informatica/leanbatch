import csv
import gzip
import os
import sys
from collections import Counter

# Stel de bestandspaden in.
SOURCE_FILE = "data/raw/en.openfoodfacts.org.products.csv.gz"
OUTPUT_FILE = "data/processed/ingredients.csv"

# Verhoog de maximale veldlengte voor grote CSV-velden.
csv.field_size_limit(sys.maxsize)

# Houd alleen relevante productcategorieën over.
ALLOWED_CATEGORIES = {
    "plant-based-foods",
    "seafood",
    "dairy",
    "eggs",
    "cereals-and-potatoes",
    "legumes",
    "fruits",
    "vegetables",
    "nuts",
    "seeds",
    "oils-and-fats",
    "fish",
    "beverages",
    "prepared-meals",
    "plant-based-foods-and-beverages",
    "animal-based-foods",
    "fermented-foods",
}

# Echte vleestags in Open Food Facts, en hints voor vervangers die niet meetellen.
MEAT_TAGS = {"meats", "poultries", "meats-and-their-products"}
NOT_MEAT_HINTS = (
    "alternative", "analogue", "vegetarian", "vegan",
    "meatless", "meat-free", "substitute",
)

# Koppel de bronvelden aan de kolommen van het uitvoerbestand.
OUTPUT_FIELDS = [
    "barcode",
    "name",
    "brand",
    "category",
    "energy_kcal_100g",
    "proteins_100g",
    "fat_100g",
    "carbohydrates_100g",
    "nova_group",
    "image_front_small_url",
    "categories_tags",
    "ingredients_analysis_tags",
]


def parse_number(value):
    # Zet een voedingswaarde om naar een getal of None.
    try:
        number = float(value)
        if number < 0:
            return None
        return number
    except (TypeError, ValueError):
        return None


def get_category(categories_tags):
    tags = [tag.strip().removeprefix("en:") for tag in categories_tags.split(",")]

    # Vlees: alleen echte vleesproducten, geen vegetarische vervangers.
    is_meat = bool(MEAT_TAGS & set(tags))
    is_substitute = any(hint in tag for tag in tags for hint in NOT_MEAT_HINTS)
    if is_meat and not is_substitute:
        return "meat"

    # Kies de eerste toegestane categorie uit de producttags.
    for tag in tags:
        if tag in ALLOWED_CATEGORIES:
            return tag

    return None


def convert_data():
    # Maak de uitvoermap aan als die nog niet bestaat.
    os.makedirs(os.path.dirname(OUTPUT_FILE), exist_ok=True)

    processed_products = 0
    dutch_products = 0
    saved_products = 0
    seen_barcodes = set()
    category_counts = Counter()

    # Lees het gecomprimeerde bronbestand rechtstreeks als tekst.
    with gzip.open(
        SOURCE_FILE,
        mode="rt",
        encoding="utf-8",
        newline="",
    ) as source:
        reader = csv.DictReader(source, delimiter="\t")

        with open(
            OUTPUT_FILE,
            mode="w",
            encoding="utf-8",
            newline="",
        ) as output:
            writer = csv.DictWriter(
                output,
                fieldnames=OUTPUT_FIELDS,
            )
            writer.writeheader()

            for product in reader:
                processed_products += 1

                # Selecteer producten die in Nederland verkocht worden.
                countries = product.get("countries_tags", "").split(",")
                if "en:netherlands" not in countries:
                    continue

                dutch_products += 1

                # Sla producten zonder barcode of naam over.
                barcode = product.get("code", "").strip()
                name = (
                    product.get("product_name", "").strip()
                    or product.get("product_name_nl", "").strip()
                )

                if not barcode or not name:
                    continue

                # Voorkom dubbele producten met dezelfde barcode.
                if barcode in seen_barcodes:
                    continue

                # Selecteer een geschikte productcategorie.
                categories_tags = product.get("categories_tags", "")
                category = get_category(categories_tags)
                if category is None:
                    continue

                # Lees de voedingswaarden uit de bron.
                energy = parse_number(
                    product.get("energy-kcal_100g", "")
                )
                protein = parse_number(
                    product.get("proteins_100g", "")
                )
                fat = parse_number(
                    product.get("fat_100g", "")
                )
                carbohydrates = parse_number(
                    product.get("carbohydrates_100g", "")
                )

                # Sla producten met ontbrekende of onrealistische waarden over.
                if any(
                    value is None
                    for value in [
                        energy,
                        protein,
                        fat,
                        carbohydrates,
                    ]
                ):
                    continue

                if (
                    energy > 900
                    or protein > 100
                    or fat > 100
                    or carbohydrates > 100
                ):
                    continue

                # Houd alleen producten met een geldige NOVA-groep over.
                nova_group = product.get("nova_group", "").strip()
                if nova_group not in {"1", "2", "3", "4"}:
                    continue

                # Bewaar het merk en de afbeelding als ze beschikbaar zijn.
                brand = product.get("brands", "").strip()
                image = product.get("image_front_small_url", "").strip()

                writer.writerow({
                    "barcode": barcode,
                    "name": name,
                    "brand": brand,
                    "category": category,
                    "energy_kcal_100g": energy,
                    "proteins_100g": protein,
                    "fat_100g": fat,
                    "carbohydrates_100g": carbohydrates,
                    "nova_group": nova_group,
                    "image_front_small_url": image,
                    "categories_tags": categories_tags,
                    "ingredients_analysis_tags": product.get("ingredients_analysis_tags", ""),
                })

                seen_barcodes.add(barcode)
                saved_products += 1
                category_counts[category] += 1

                # Toon tussentijds de voortgang.
                if processed_products % 100_000 == 0:
                    print(
                        f"Verwerkt: {processed_products:,} | "
                        f"Nederland: {dutch_products:,} | "
                        f"Opgeslagen: {saved_products:,}"
                    )

    # Toon de eindresultaten.
    print("\nConversie voltooid.")
    print(f"Verwerkte bronproducten: {processed_products:,}")
    print(f"Producten verkocht in Nederland: {dutch_products:,}")
    print(f"Opgeslagen producten: {saved_products:,}")
    for category, count in category_counts.most_common():
        print(f"  {category}: {count:,}")
    print(f"CSV aangemaakt: {OUTPUT_FILE}")


if __name__ == "__main__":
    convert_data()
