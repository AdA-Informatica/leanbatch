import os

from dotenv import load_dotenv
from flask import Flask, jsonify, request
from pymongo import MongoClient

from recommender import recommend

# Lees DB_URI en DB_DATABASE uit het .env-bestand.
load_dotenv()

app = Flask(__name__)

client = MongoClient(os.environ.get("DB_URI", "mongodb://localhost:27017"))
db = client[os.environ.get("DB_DATABASE", "leanbatch_bp5")]

@app.route("/recommend/<account_id>", methods=["GET", "POST"])
def recommend_for_account(account_id):
    # Lees instellingen uit de queryparameters of JSON-body.
    payload = request.get_json(silent=True) or {}

    top_n = request.args.get(
        "top", default=payload.get("top", 5), type=int
    )
    suggestions_n = request.args.get(
        "suggestions", default=payload.get("suggestions", 5), type=int
    )

    # Beperk aantallen zodat onbedoeld grote aanvragen worden voorkomen.
    top_n = max(0, min(top_n, 20))
    suggestions_n = max(0, min(suggestions_n, 20))

    # Haal ook de recepttags op voor aanbevelingen op basis van voorkeuren.
    recipes = [
        {
            "id": str(doc["_id"]),
            "account_id": str(doc.get("account_id", "")),
            "ingredients": doc.get("ingredients", []),
            "tags": doc.get("tags", []),
        }
        for doc in db.recipes.find(
            {},
            {
                "account_id": 1,
                "ingredients.code": 1,
                "tags": 1,
            },
        )
    ]

    # Gebruik het smaakprofiel als er nog geen eigen recepten zijn.
    results = recommend(
        account_id,
        recipes,
        top_n,
        suggestions_n,
        payload.get("taste_profile"),
    )

    return jsonify({
        "account_id": account_id,
        "recommendations": results,
    })

if __name__ == "__main__":
    app.run(port=5000)
