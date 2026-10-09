import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

TYPE_RECOMMENDATION = "aanbeveling"
TYPE_SUGGESTION = "suggestie"

# Suggesties moeten wel enige overlap hebben met het profiel.
MIN_SUGGESTION_SCORE = 0.2


def ingredient_codes(recipe):
    # Gebruik de barcodes van de ingredienten als "woorden" voor TF-IDF.
    return [i["code"] for i in recipe.get("ingredients", []) if i.get("code")]


def recommend(account_id, recipes, top_n=5, suggestions_n=5):
    # recipes: lijst met dicts met "id", "account_id" en "ingredients".
    own = [i for i, r in enumerate(recipes) if r["account_id"] == account_id]

    # Zonder eigen recepten is er geen profiel (cold start volgt in stap 3).
    if not own:
        return []

    vectorizer = TfidfVectorizer(analyzer=lambda codes: codes)
    matrix = vectorizer.fit_transform([ingredient_codes(r) for r in recipes])

    # Gebruikersprofiel = gemiddelde van de eigen receptvectoren.
    profile = np.asarray(matrix[own].mean(axis=0))
    scores = cosine_similarity(profile, matrix).ravel()

    # Kandidaten: recepten van anderen met een score boven 0, hoogste eerst.
    own_set = set(own)
    candidates = sorted(
        (i for i in range(len(recipes)) if i not in own_set and scores[i] > 0),
        key=lambda i: scores[i],
        reverse=True,
    )

    # Aanbevelingen = top-N.
    top = candidates[:top_n]

    # Suggesties = middelhoge similarity uit de rest, met een ondergrens.
    rest = [i for i in candidates[top_n:] if scores[i] >= MIN_SUGGESTION_SCORE]
    start = len(rest) // 3
    suggestions = rest[start:start + suggestions_n]

    results = []
    for type_, indexes in (
        (TYPE_RECOMMENDATION, top),
        (TYPE_SUGGESTION, suggestions),
    ):
        for i in indexes:
            results.append({
                "recipe_id": recipes[i]["id"],
                "score": round(float(scores[i]), 4),
                "type": type_,
            })

    return results
