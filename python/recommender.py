import numpy as np
from sklearn.feature_extraction import DictVectorizer
from sklearn.neighbors import NearestNeighbors

TYPE_RECOMMENDATION = "aanbeveling"
TYPE_SUGGESTION = "suggestie"

MIN_SUGGESTION_SCORE = 20

# Van streng naar minder streng.
DIETS = ["vegan", "vegetarisch", "vis", "vlees"]


def recipe_features(recipe):
    # Zet ingrediënten en tags om naar kenmerken.
    # Een waarde van 1 betekent dat het kenmerk aanwezig is.
    features = {}

    for ingredient in recipe.get("ingredients", []):
        code = ingredient.get("code")

        if code:
            features[f"ingredient:{code}"] = 1

    for tag in recipe.get("tags", []):
        tag = str(tag).strip().lower()

        if tag:
            features[f"tag:{tag}"] = 1

    return features


def get_taste_profile(taste_profile):
    # Haal het dieet en de voorkeuren van de gebruiker op.
    if not isinstance(taste_profile, dict):
        return None, {}

    diet = taste_profile.get("diet")
    preferences = taste_profile.get("preferences", [])

    # Accepteer alleen bekende dieetwaarden.
    if diet not in DIETS:
        diet = None

    # Verwijder ongeldige en dubbele voorkeuren.
    if not isinstance(preferences, list):
        preferences = []

    preferences = {
        str(preference).strip().lower()
        for preference in preferences
        if str(preference).strip()
    }

    # Zet voorkeuren om naar dezelfde kenmerken als recepttags.
    features = {
        f"tag:{preference}": 1
        for preference in preferences
    }

    if diet:
        features[f"tag:{diet}"] = 1

    return diet, features


def matches_diet(recipe, diet):
    # Zonder dieetvoorkeur gelden er geen beperkingen.
    if not diet:
        return True

    # Verzamel de dieetlabels van het recept.
    recipe_tags = {
        str(tag).strip().lower()
        for tag in recipe.get("tags", [])
    }

    recipe_diets = recipe_tags.intersection(DIETS)

    # Recepten zonder dieetlabel worden niet getoond
    # wanneer de gebruiker een dieet heeft gekozen.
    if not recipe_diets:
        return False

    # Een strenger dieet past ook bij een minder streng dieet.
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
    # Stop als er geen recepten beschikbaar zijn.
    if not recipes:
        return []

    # Zoek de recepten die bij de gebruiker horen.
    own = [
        i
        for i, recipe in enumerate(recipes)
        if str(recipe.get("account_id")) == str(account_id)
    ]

    # Haal het dieet en de smaakvoorkeuren op.
    diet, profile_features = get_taste_profile(taste_profile)

    # Zet alle recepten om naar kenmerken.
    recipe_documents = [
        recipe_features(recipe)
        for recipe in recipes
    ]

    # Zonder eigen recepten of voorkeuren is er geen profiel.
    if not own and not profile_features:
        return []

    # Stop als er helemaal geen kenmerken zijn om te vergelijken.
    if not any(recipe_documents) and not profile_features:
        return []

    # Zet ingrediënten en tags om naar binaire vectors.
    # Iedere kolom stelt één ingrediënt of tag voor.
    # sparse=False zorgt dat we een gewone NumPy-array krijgen.
    vectorizer = DictVectorizer(sparse=False)

    matrix = vectorizer.fit_transform(
        recipe_documents + [profile_features]
    ).astype(bool)

    # De laatste rij bevat de voorkeuren van de gebruiker.
    recipe_matrix = matrix[:-1]

    # Gebruik eigen recepten als gebruikersprofiel.
    # Een kenmerk moet in minstens de helft van de eigen
    # recepten voorkomen om in het profiel te worden opgenomen.
    if own and any(recipe_documents[i] for i in own):
        profile_vector = (
            recipe_matrix[own].mean(axis=0) >= 0.5
        ).astype(bool).reshape(1, -1)

    # Gebruik anders de opgegeven smaakvoorkeuren.
    elif profile_features:
        profile_vector = matrix[-1:].astype(bool)

    # Zonder kenmerken kan geen overeenkomst worden berekend.
    else:
        return []

    # KNN zoekt recepten die het meest op het profiel lijken.
    # Jaccard vergelijkt gedeelde kenmerken met alle unieke kenmerken.
    model = NearestNeighbors(
        n_neighbors=len(recipes),
        metric="jaccard",
        algorithm="brute",
    )

    model.fit(recipe_matrix)

    # Zoek de recepten met de kleinste Jaccard-afstand.
    distances, indexes = model.kneighbors(profile_vector)

    # Zet de afstand om naar een matchscore van 0 tot 100.
    # Een afstand van 0 betekent dezelfde kenmerken.
    # Een afstand van 1 betekent geen gedeelde kenmerken.
    scores = np.zeros(len(recipes))

    for distance, index in zip(distances[0], indexes[0]):
        scores[index] = np.clip(1 - distance, 0, 1) * 100

    # Verwijder eigen recepten en controleer het dieet.
    own_set = set(own)

    candidates = [
        i
        for i in range(len(recipes))
        if i not in own_set
        and matches_diet(recipes[i], diet)
    ]

    # Zet recepten met de hoogste score bovenaan.
    candidates.sort(
        key=lambda i: scores[i],
        reverse=True,
    )

    # De beste matches worden aanbevelingen.
    top = candidates[:top_n]

    # Zoek aanvullende matches met minstens 20% overeenkomst.
    remaining = [
        i
        for i in candidates[top_n:]
        if scores[i] >= MIN_SUGGESTION_SCORE
    ]

    # Kies iets verderop uit de lijst voor meer variatie.
    start = len(remaining) // 3
    suggestions = remaining[start:start + suggestions_n]

    # Geef de resultaten terug aan de Flask-API.
    results = []

    for result_type, selected_indexes in (
        (TYPE_RECOMMENDATION, top),
        (TYPE_SUGGESTION, suggestions),
    ):
        for i in selected_indexes:
            results.append({
                "recipe_id": recipes[i]["id"],
                "score": round(float(scores[i]), 2),
                "type": result_type,
            })

    return results
