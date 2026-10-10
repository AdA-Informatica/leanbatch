import argparse
import csv
import re
from pathlib import Path

CSV_PATH = Path(__file__).resolve().parent.parent / "data/processed/ingredients.csv"

# Vervangers en smaakmakers zijn geen echte ingredienten.
SKIP_TAG_HINTS = ("alternative", "analogue", "vegetarian", "vegan", "meatless", "substitute")
SKIP_NAME_HINTS = ("vega", "vegan", "flavour", "smaak", "noodle", "soup", "soep", "bouillon", "meat free")


def split_tags(row):
    return [tag.removeprefix("en:") for tag in row.get("categories_tags", "").split(",") if tag]


def is_real_ingredient(row):
    name = row["name"].lower()
    tags = " ".join(split_tags(row))
    return not any(h in name for h in SKIP_NAME_HINTS) and not any(h in tags for h in SKIP_TAG_HINTS)


def main():
    parser = argparse.ArgumentParser(description="Zoek ingredienten in ingredients.csv")
    parser.add_argument("terms", nargs="*", help="zoektermen, op woordbegin")
    parser.add_argument("--tag", help="alleen producten met deze categorietag, bijvoorbeeld meats")
    parser.add_argument("--limit", type=int, default=25, help="maximaal aantal per zoekterm")
    parser.add_argument("--all", action="store_true", help="vervangers en smaakmakers ook tonen")
    args = parser.parse_args()

    with CSV_PATH.open(encoding="utf-8", newline="") as file:
        rows = list(csv.DictReader(file))

    if args.tag:
        rows = [r for r in rows if args.tag in split_tags(r)]

    for term in args.terms or [""]:
        pattern = re.compile(r"\b" + re.escape(term), re.IGNORECASE)
        found = sorted(
            (r for r in rows if pattern.search(r["name"]) and (args.all or is_real_ingredient(r))),
            key=lambda r: r["name"].lower(),
        )

        print(f"\n== {term or args.tag}: {len(found)} gevonden ==")
        for r in found[:args.limit]:
            tags = ", ".join(split_tags(r)[-2:])
            print(
                f"{r['barcode']} | {r['name'][:40]} | {r['brand'][:15]} | "
                f"{float(r['energy_kcal_100g']):.0f} kcal | P {float(r['proteins_100g']):.0f} | "
                f"NOVA {r['nova_group']} | {tags}"
            )


if __name__ == "__main__":
    main()
