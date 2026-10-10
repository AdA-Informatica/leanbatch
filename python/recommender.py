import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

TYPE_RECOMMENDATION = "aanbeveling"
TYPE_SUGGESTION = "suggestie"

MIN_SUGGESTION_SCORE = 0.2

# Van streng naar minder streng.
DIETS = ["vegan", "vegetarisch", "vis", "vlees"]


def recipe_features(recipe):
    # Combineer ingredientbarcodes en recepttags tot kenmerken.
    features = [
        f"ingredient:{ingredient['code']}"
        for ingredient in recipe.get("ingredients", [])
        if ingredient.get("code")
    ]

    # Gebruik tags om recepten ook op smaakvoorkeuren te vergelijken.
    tags = recipe.get("tags", [])

    for tag in tags:
        tag = str(tag).strip().lower()

        if tag:
            features.append(f"tag:{tag}")

    return features


def get_taste_profile(taste_profile):
    # Lees het dieet en de voorkeuren uit het smaakprofiel.
    if not isinstance(taste_profile, dict):
        return None, []

    diet = taste_profile.get("diet")
    preferences = taste_profile.get("preferences", [])

    # Accepteer alleen bekende dieetwaarden.
    if diet not in DIETS:
        diet = None

    # Verwijder ongeldige of dubbele voorkeuren.
    if not isinstance(preferences, list):
        preferences = []

    preferences = sorted({
        str(preference).strip().lower()
        for preference in preferences
        if str(preference).strip()
    })

    tags = set(preferences)

    if diet:
        tags.add(diet)

    return diet, [f"tag:{tag}" for tag in sorted(tags)]


def matches_diet(recipe, diet):
    # Zonder dieetvoorkeur gelden er geen dieetbeperkingen.
    if not diet:
        return True

    # Zoek het dieetlabel van het recept.
    recipe_tags = {
        str(tag).strip().lower()
        for tag in recipe.get("tags", [])
    }

    recipe_diets = recipe_tags.intersection(DIETS)

    # Laat recepten zonder dieetlabel niet door de dieetfilter.
    if not recipe_diets:
        return False

    # Een strenger dieet mag ook recepten van strengere diëten tonen.
    return any(
        DIETS.index(recipe_diet) <= DIETS.index(diet)
        for recipe_diet in recipe_diets
    )


def recommend(
    account_id,
    recipes,
    top_n=5,
    suggestions_n=5,
    taste_profile=None,
):
    # Stop als er geen recepten zijn om mee te vergelijken.
    if not recipes:
        return []

    # Zoek de eigen recepten van dit account.
    own = [
        i
        for i, recipe in enumerate(recipes)
        if str(recipe.get("account_id")) == str(account_id)
    ]

    # Haal de voorkeuren op voor het geval er nog geen eigen
    # recepten zijn om een gebruikersprofiel van te maken.
    diet, profile_features = get_taste_profile(taste_profile)

    # Maak kenmerken van alle recepten.
    recipe_documents = [
        recipe_features(recipe)
        for recipe in recipes
    ]

    # Zonder eigen recepten is een smaakprofiel noodzakelijk.
    if not own and not profile_features:
        return []

    # TF-IDF leert welke kenmerken onderscheidend zijn.
    # Het laatste document bevat de voorkeuren van de gebruiker.
    vectorizer = TfidfVectorizer(
        analyzer=lambda features: features,
        lowercase=False,
    )

    matrix = vectorizer.fit_transform(
        recipe_documents + [profile_features]
    )

    # Gebruik eigen recepten als profiel wanneer die bestaan.
    # Anders gebruiken we het opgegeven smaakprofiel.
    if own:
        profile_vector = np.asarray(
            matrix[own].mean(axis=0)
        )
    else:
        profile_vector = matrix[-1]

    # Vergelijk het gebruikersprofiel met alle recepten.
    recipe_matrix = matrix[:-1]
    scores = cosine_similarity(
        profile_vector,
        recipe_matrix,
    ).ravel()

    # Selecteer recepten van andere accounts die bij het dieet
    # passen en een positieve overeenkomst hebben.
    own_set = set(own)

    candidates = sorted(
        (
            i
            for i, recipe in enumerate(recipes)
            if i not in own_set
            and scores[i] > 0
            and matches_diet(recipe, diet)
        ),
        key=lambda i: scores[i],
        reverse=True,
    )

    # De beste overeenkomsten worden aanbevelingen.
    top = candidates[:top_n]

    # Minder sterke, maar nog relevante overeenkomsten worden suggesties.
    remaining = [
        i
        for i in candidates[top_n:]
        if scores[i] >= MIN_SUGGESTION_SCORE
    ]

    start = len(remaining) // 3
    suggestions = remaining[start:start + suggestions_n]

    # Geef de resultaten terug aan de Flask-API.
    results = []

    for result_type, indexes in (
        (TYPE_RECOMMENDATION, top),
        (TYPE_SUGGESTION, suggestions),
    ):
        for i in indexes:
            results.append({
                "recipe_id": recipes[i]["id"],
                "score": round(float(scores[i]), 4),
                "type": result_type,
            })

    return results
