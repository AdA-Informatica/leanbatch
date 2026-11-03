# Receptenaanbevelingssysteem

## Achtergrond: receptdata voorbereiden

De receptdata is met behulp van een LLM samengesteld op basis van echte product- en ingrediëntgegevens uit Open Food Facts.

Het enige resterende Python-script (python/extract_ingredients.py) verwerkt de gedownloade, gecomprimeerde Open Food Facts-data-export. Het filtert onder andere op Nederlandse producten, toegestane categorieën, unieke barcodes, geldige voedingswaarden en NOVA-groepen 1 tot en met 4. Het resultaat is `../data/extracted/ingredients.csv`, een kleinere dataset die als gegevensbron wordt gebruikt.

Dit script is bedoeld voor gegevensvoorbereiding en draait niet tijdens het gebruik van het aanbevelingssysteem.

## 1. Hoe werkt het?

**Model trainen**

1. `RecommendationService` haalt alle recepten uit MongoDB.
2. `RecipeModelService::fit()` bouwt features en vectoren en maakt een `BallTree` met Jaccard-afstand.
3. `RecipeModelStoreService` slaat het model en de vocabulary op.

**Aanbevelingen genereren**

1. Het opgeslagen model wordt geladen.
2. `RecipeTasteProfileService` bepaalt het profiel uit eigen recepten en verwerkt interacties.
3. `RecipeModelService::recommend()` berekent scores, filtert recepten en selecteert aanbevelingen en suggesties.
4. `RecommendationService` slaat de resultaten op.

## 2. Belangrijke begrippen

- **Feature:** een kenmerk, zoals `ingredient:kip` of `tag:vegan`.
- **Vocabulary:** alle unieke features met hun vaste posities.
- **Vector:** een lijst getallen die de features van een recept of profiel voorstelt.
- **Jaccard-afstand:** meet het verschil tussen vectoren. De score is `1 - afstand`.
- **BallTree:** zoekstructuur om vergelijkbare recepten te vinden.

Ingrediënten wegen `1.0` en tags `0.5`. Een hogere score betekent meer overeenkomst, geen garantie dat iemand het recept lekker vindt.

## 3. Backend per bestand

| Bestand                       | Verantwoordelijkheid                                                            |
| ----------------------------- | ------------------------------------------------------------------------------- |
| `RecipeFeatureService`        | Bouwt features en vectoren en telt overeenkomsten.                              |
| `RecipeModelService`          | Traind het model, berekent scores en selecteert recepten.                       |
| `RecipeTasteProfileService`   | Bouwt het profiel uit eigen recepten, verwerkt events en controleert het dieet. |
| `TasteProfileProvider`        | Definieert het contract voor het opvragen van een smaakprofiel.                 |
| `RecipeModelStoreService`     | Slaat het model en de vocabulary op en laadt ze terug.                          |
| `RecommendationService`       | Coördineert training en opslag van aanbevelingen.                               |
| `TrainRecipeRecommender`      | Artisan-command om het model handmatig te trainen.                              |
| `TrainRecommender`            | Job die het model traint en aanbevelingen vernieuwt.                            |
| `Recommendation`              | Model voor opgeslagen aanbevelingen en hun scores.                              |
| `RecommenderController`       | Toont aanbevelingen en verwerkt vernieuwen en resetten.                         |
| `RecommendedRecipeController` | Registreert bekeken of genegeerde recepten en levert de receptdetails.          |

## 4. Het smaakprofiel en de selectie

Het profiel wordt in de huidige toepassing afgeleid uit eigen recepten. Een feature krijgt basisgewicht `1.0` als die in minstens de helft van de eigen recepten voorkomt.

De laatste interactie per recept past de gewichten aan:

- `looked_at`: +0,25
- `ignored`: −0,50

Gewichten blijven tussen `0` en `1`. Genegeerde recepten worden uitgesloten. Het dieet werkt als filter.

De recommender rangschikt toegestane recepten op score. De vijf hoogste kandidaten worden aanbevelingen. Uit de overige kandidaten worden suggesties geselecteerd als hun score minstens `0.04` is.

De zichtbare aantallen overeenkomsten gebruiken de profielfeatures van vóór de eventaanpassingen. De rangschikking gebruikt wel de aangepaste profielgewichten.

## 5. Controllers en views

De controllers verbinden de backend met de interface. `RecommenderController` toont aanbevelingen en verwerkt vernieuwen of resetten. `RecommendedRecipeController` registreert bekeken en genegeerde recepten.

De Blade-views tonen de resultaten: `recipes.recommendations` is het overzicht, `x-recommendation-card` toont één receptkaart en `recipes.recommendation-details` toont de receptdetails.

## 6. Belangrijke aandachtspunten

- **Een ingrediënt haalt de helft-regel niet:** recepten met dat ingrediënt kunnen nog steeds worden aanbevolen op basis van andere overeenkomsten.
- **Een leeg profiel:** als geen enkele feature de helft-drempel haalt en events het profiel niet aanvullen, geeft de recommender geen resultaten terug.
- **Interacties resetten:** verwijdert de opgeslagen events, maar berekent aanbevelingen niet automatisch opnieuw.
- **Afzonderlijke smaakvoorkeuren:** de huidige toepassing biedt hiervoor nog geen invoermogelijkheid.
- **Barcodes:** productmatching moet plaatsvinden op het exacte product, niet alleen op een soort ingrediënt.

## Mondelinge samenvatting

Het systeem zet ingrediënten en tags om naar vectoren en vergelijkt recepten met Jaccard-afstand. Het smaakprofiel wordt afgeleid uit eigen recepten. Bekijk- en negeeracties passen de gewichten aan. De recommender rangschikt geschikte recepten en slaat aanbevelingen en suggesties op. De controllers verwerken gebruikersacties en de views tonen de resultaten.
