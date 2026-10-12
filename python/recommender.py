import numpy as np
from sklearn.feature_extraction import DictVectorizer
from sklearn.neighbors import NearestNeighbors

TYPE_RECOMMENDATION = "aanbeveling"
TYPE_SUGGESTION = "suggestie"

MIN_SUGGESTION_SCORE = 20

# Ingrediënten wegen zwaarder dan tags.
INGREDIENT_WEIGHT = 0.8
TAG_WEIGHT = 0.2

# Van streng naar minder streng.
DIETS = ["vegan", "vegetarisch", "vis", "vlees"]


def recipe_features(recipe):
    # Zet ingrediënten en tags om naar kenmerken.
    # Een kenmerk krijgt de waarde 1 als het aanwezig is.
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

    # Recepten zonder dieetlabel worden niet getoond.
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

    # Stop als er geen kenmerken zijn om te vergelijken.
    if not any(recipe_documents) and not profile_features:
        return []

    # Zet ingrediënten en tags om naar binaire vectors.
    vectorizer = DictVectorizer(sparse=False)

    matrix = vectorizer.fit_transform(
        recipe_documents + [profile_features]
    ).astype(bool)

    # De laatste rij bevat de opgegeven voorkeuren.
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

    # Bepaal welke kolommen ingrediënten en welke tags voorstellen.
    feature_names = vectorizer.get_feature_names_out()

    ingredient_columns = np.array([
        name.startswith("ingredient:")
        for name in feature_names
    ])

    tag_columns = np.array([
        name.startswith("tag:")
        for name in feature_names
    ])

    # Gebruik alleen kenmerksoorten die in het gebruikersprofiel staan.
    use_ingredients = (
        np.any(ingredient_columns)
        and np.any(profile_vector[0, ingredient_columns])
    )

    use_tags = (
        np.any(tag_columns)
        and np.any(profile_vector[0, tag_columns])
    )

    def jaccard_similarity(left, right, columns):
        # Vergelijk gedeelde kenmerken met alle unieke kenmerken.
        left_features = left[columns]
        right_features = right[columns]

        shared = np.logical_and(
            left_features,
            right_features,
        ).sum()

        combined = np.logical_or(
            left_features,
            right_features,
        ).sum()

        # Zonder kenmerken is er geen overeenkomst.
        if combined == 0:
            return 0.0

        return shared / combined

    def weighted_jaccard_distance(left, right):
        # Bereken de overeenkomst van ingrediënten en tags apart.
        weighted_similarity = 0.0
        total_weight = 0.0

        if use_ingredients:
            ingredient_similarity = jaccard_similarity(
                left,
                right,
                ingredient_columns,
            )

            weighted_similarity += (
                ingredient_similarity * INGREDIENT_WEIGHT
            )
            total_weight += INGREDIENT_WEIGHT

        if use_tags:
            tag_similarity = jaccard_similarity(
                left,
                right,
                tag_columns,
            )

            weighted_similarity += tag_similarity * TAG_WEIGHT
            total_weight += TAG_WEIGHT

        # Zonder vergelijkbare kenmerken is er geen match.
        if total_weight == 0:
            return 1.0

        # Combineer de scores en zet overeenkomst om naar afstand.
        similarity = weighted_similarity / total_weight

        return 1.0 - similarity

    # KNN zoekt recepten met de kleinste gewogen Jaccard-afstand.
    model = NearestNeighbors(
        n_neighbors=len(recipes),
        metric=weighted_jaccard_distance,
        algorithm="brute",
    )

    model.fit(recipe_matrix)

    # Zoek alle recepten en hun afstand tot het gebruikersprofiel.
    distances, indexes = model.kneighbors(profile_vector)

    # Zet de afstand om naar een matchscore van 0 tot 100.
    scores = np.zeros(len(recipes))

    for distance, index in zip(distances[0], indexes[0]):
        scores[index] = np.clip(1.0 - distance, 0.0, 1.0) * 100

    # Verwijder eigen recepten en pas de dieetfilter toe.
    own_set = set(own)

    candidates = [
        i
        for i in range(len(recipes))
        if i not in own_set
        and matches_diet(recipes[i], diet)
    ]

    # Zet recepten met de hoogste matchscore bovenaan.
    candidates.sort(
        key=lambda i: scores[i],
        reverse=True,
    )

    # De beste matches worden aanbevelingen.
    top = candidates[:top_n]

    # Zoek aanvullende matches die minstens 20% scoren.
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
