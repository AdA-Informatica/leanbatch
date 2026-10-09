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


@app.get("/test")
def test():
    return jsonify({"message": "Hello from Python!"})


@app.get("/recommend/<account_id>")
def recommend_for_account(account_id):
    top_n = request.args.get("top", default=5, type=int)
    suggestions_n = request.args.get("suggestions", default=5, type=int)

    # Haal alle recepten op, alleen de velden die nodig zijn.
    recipes = [
        {
            "id": str(doc["_id"]),
            "account_id": str(doc["account_id"]),
            "ingredients": doc.get("ingredients", []),
        }
        for doc in db.recipes.find({}, {"account_id": 1, "ingredients.code": 1})
    ]

    results = recommend(account_id, recipes, top_n, suggestions_n)

    return jsonify({
        "account_id": account_id,
        "recommendations": results,
    })


if __name__ == "__main__":
    app.run(port=5000)
