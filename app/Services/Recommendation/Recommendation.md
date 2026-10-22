# Receptenaanbevelingssysteem

## 1. Hoe werkt het systeem?

**Model trainen**
1. `RecommendationService` haalt alle recepten uit MongoDB.
2. `RecipeModelService::fit()` bouwt features en vectoren en maakt een `BallTree` met Jaccard-afstand.
3. `RecipeModelStoreService` slaat het model en de vocabulary op.

**Aanbevelingen genereren**
1. Het opgeslagen model wordt geladen.
2. `RecipeTasteProfileService` bepaalt het profiel uit eigen recepten en verwerkt interacties.
3. `RecipeModelService::recommend()` vergelijkt recepten, berekent scores en filtert ongeschikte kandidaten.
4. De beste kandidaten worden verdeeld in aanbevelingen en suggesties.
5. `RecommendationService` slaat de resultaten op in MongoDB.

## 2. Belangrijke begrippen

- **Feature:** een kenmerk, zoals `ingredient:kip` of `tag:vegan`.
- **Vocabulary:** alle unieke features met hun vaste posities.
- **Vector:** een lijst getallen die de features van een recept of profiel voorstelt.
- **Jaccard-afstand:** meet het verschil tussen vectoren. De score is `1 - afstand`; een hogere score betekent meer overeenkomst.
- **BallTree:** de zoekstructuur waarmee vergelijkbare recepten worden gevonden.

Ingrediënten wegen `1.0` en tags `0.5`. Een score geeft overeenkomst aan, geen garantie dat iemand het recept lekker vindt.

## 3. Backend: verantwoordelijkheden per bestand

| Bestand | Verantwoordelijkheid |
|---|---|
| `RecipeFeatureService` | Bouwt features en vectoren en telt overeenkomsten. |
| `RecipeModelService` | Trainde het model, berekent scores en selecteert recepten. |
| `RecipeTasteProfileService` | Bouwt het profiel uit eigen recepten, verwerkt events en controleert het dieet. |
| `TasteProfileProvider` | Definieert het contract voor het opvragen van een smaakprofiel. |
| `RecipeModelStoreService` | Slaat het model en de vocabulary op en laadt ze terug. |
| `RecommendationService` | Coördineert training en opslag van aanbevelingen. |
| `TrainRecipeRecommender` | Artisan-command om het model handmatig te trainen. |
| `TrainRecommender` | Job die het model traint en aanbevelingen vernieuwt. |
| `Recommendation` | Model voor opgeslagen aanbevelingen en hun scores. |
| `RecommenderController` | Toont aanbevelingen en verwerkt vernieuwen en resetten. |
| `RecommendedRecipeController` | Registreert bekeken of genegeerde recepten en levert de receptdetails. |

## 4. Het smaakprofiel en de selectie

Het profiel wordt in de huidige toepassing afgeleid uit de eigen recepten. Een feature krijgt basisgewicht `1.0` als die in minstens de helft van de eigen recepten voorkomt. Dit geldt voor ingrediënten én tags.

De laatste interactie per recept past de gewichten aan:

- `looked_at`: +0,25
- `ignored`: −0,50

Gewichten blijven tussen `0` en `1`. Genegeerde recepten worden apart bijgehouden en uitgesloten. Het dieet werkt ook als filter: bij een ingesteld dieet moet een recept een passende dieettag hebben.

`RecipeModelService` rangschikt de toegestane recepten op score. De vijf hoogst scorende kandidaten worden aanbevelingen. Uit de resterende kandidaten worden suggesties geselecteerd als hun score minstens `0.04` is.

De zichtbare aantallen overeenkomsten worden berekend op basis van de profielfeatures **vóór** de eventaanpassingen. De rangschikking gebruikt wel de aangepaste profielgewichten.

## 5. Controllers en views

De controllers verbinden de backend met de interface. `RecommenderController` toont opgeslagen aanbevelingen en verwerkt het vernieuwen of resetten van interacties. `RecommendedRecipeController` registreert wanneer een recept wordt bekeken of genegeerd.

De Blade-views tonen de resultaten: `recipes.recommendations` is het overzicht, `x-recommendation-card` toont één receptkaart en `recipes.recommendation-details` toont de receptdetails.

## 6. Belangrijke aandachtspunten

- **Een ingrediënt haalt de helft-regel niet:** dat ingrediënt komt niet in het basisprofiel, maar recepten met dat ingrediënt kunnen nog steeds worden aanbevolen op basis van andere overeenkomsten.
- **Een leeg profiel:** als geen enkele feature de helft-drempel haalt, kan het basisprofiel leeg zijn. Bekijk-events kunnen alsnog positieve featuregewichten toevoegen. Blijft het profiel leeg, dan retourneert de recommender geen resultaten.
- **Interacties resetten:** verwijdert de opgeslagen events, maar berekent aanbevelingen niet automatisch opnieuw.
- **Afzonderlijke smaakvoorkeuren:** er is momenteel geen gebruikersfunctionaliteit om voorkeuren apart in te vullen.
- **Barcodes:** productmatching hoort bij het productgedeelte en moet matchen op het exacte product, niet alleen op een soort ingrediënt.

## Mondelinge samenvatting

Het systeem zet ingrediënten en tags om naar vectoren en vergelijkt recepten met Jaccard-afstand. Het smaakprofiel wordt afgeleid uit eigen recepten: kenmerken die in minstens de helft voorkomen, krijgen basisgewicht. Bekijk- en negeeracties passen de gewichten aan. De recommender rangschikt geschikte recepten en slaat aanbevelingen en suggesties op. De controllers verwerken gebruikersacties en de views tonen de resultaten.
