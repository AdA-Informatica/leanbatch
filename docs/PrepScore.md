## Tag-model voor de prep-score

### 1. Hoe werkt het?

De prep-score geeft elk OFF-ingrediënt een score van 0 tot 100, opgebouwd uit vijf componenten: Relevantie (30), Smaakprofiel (25), Jouw recepten (20), Productkwaliteit (15) en Volledigheid (10). Alleen het smaakprofiel gebruikt machine learning. De rest is gewone, controleerbare logica. Elke component geeft ook een leesbare reden mee voor de UI.

Dit tag-model staat los van `RecipeModelService`. Dat model vergelijkt hele recepten met Jaccard-afstand. Het tag-model voorspelt per product bij welke recepttags het past.

**Model trainen** elke ingrediëntzoekopdracht traint het model opnieuw. Dat kost een paar seconden per zoekopdracht. Ontbreekt het model of mislukt het laden, dan valt de score terug op keywords.

1. `IngredientTagModelService::recipes()` haalt de recepten van alle accounts op en schoont tags en ingrediënten op. Dieettags vallen af, en recepten zonder tags of ingrediënten ook.
2. `fit()` telt per tag hoeveel trainingsrijen hij heeft en houdt alleen tags met minstens 5 rijen. Er moeten minstens 2 tags en 20 rijen overblijven.
3. `IngredientTagFeatures` maakt van elk ingrediënt een rij getallen. Een ingrediënt met 3 recepttags geeft 3 rijen: dezelfde kenmerken, elk met een ander label.
4. Een `RandomForest` (100 bomen, maximaal 8 niveaus diep) leert welke kenmerken bij welke tag horen.
5. `train()` slaat het model op in `storage/app/models/ingredient-tags.model` en de woordenlijst en tags in `ingredient-tags.json`.

**Score berekenen**

1. `PrepScoreService::rank()` bepaalt de smaaktags van de gebruiker: het aandeel eigen recepten met die tag (via `OwnRecipeStats`), aangevuld met tags uit het profiel.
2. `affinities()` laadt het model, voorspelt alle producten in één keer en geeft per product de best passende tag met een score.
3. `taste()` verwerkt die score als kleine bonus en voegt soms een uitleg toe.
4. Is er geen model, of kent het model geen enkele tag van de gebruiker, dan valt `taste()` terug op een keywordmatch.

### 2. Belangrijke begrippen

- **Feature-rij:** vier voedingswaarden (kcal, eiwit, koolhydraten, vet), gevolgd door een 0/1-kolom per woord uit de woordenlijst.
- **Woordenlijst:** de maximaal 150 meest voorkomende woorden (minstens 2 keer, minstens 3 letters) uit de ingrediëntnamen van de trainingsrecepten. De volgorde ligt vast in het JSON-bestand, zodat de kolommen bij het voorspellen kloppen.
- **RandomForest:** veel beslisbomen die elk een deel van de data zien en samen een kans per tag geven. Elke boom ziet 30% van de data, en de laatste parameter (`true`) zorgt dat zeldzame tags niet wegvallen.
- **Tagaandeel:** het deel van de eigen recepten (0 tot 1) waarin een tag voorkomt.
- **Affinity:** tagaandeel × kans van het model. Hoger betekent dat het product beter past bij een tag die de gebruiker vaak gebruikt.
- **Hit@3:** zit minstens één echte tag van het recept in de 3 tags met de hoogste voorspelde kans?
- **Baseline:** voorspel voor elk ingrediënt steeds de 3 meest voorkomende tags uit de trainingsset.

### 3. Backend per bestand

| Bestand                     | Verantwoordelijkheid                                                                           |
| --------------------------- | ---------------------------------------------------------------------------------------------- |
| `IngredientTagFeatures`     | Splitst namen in woorden, bouwt de woordenlijst en zet een ingrediënt om naar een feature-rij. |
| `IngredientTagModelService` | Traint, bewaart en laadt het model, evalueert het en berekent de affinities.                   |
| `TrainIngredientTagModel`   | Artisan-command om te trainen of te evalueren (`--evaluate`).                                  |
| `OwnRecipeStats`            | Telt per account hoe vaak ingrediënten en tags in eigen recepten voorkomen.                    |
| `PrepScoreService`          | Combineert de vijf componenten en gebruikt de affinities in de smaakscore.                     |

### 4. De bonus in de score

De smaakscore begint op 0,5 (neutraal) of 0,85 (past bij het dieet). Een dieetconflict geeft altijd 0 punten.

De affinity telt mee als bonus: `score = min(1, basis + 0,15 × affinity)`, en de punten zijn `25 × score`. De uitleg ("lijkt op ingrediënten uit recepten met tag …") verschijnt alleen bij een affinity van minstens 0,3. Daaronder telt de bonus wel mee, maar is hij te zwak om aan de gebruiker uit te leggen.

In de praktijk liggen de affinities tussen 0,01 en 0,09, omdat het tagaandeel en de modelkans allebei kleiner dan 1 zijn. De bonus is dan ruwweg 0,05 tot 0,35 punt van de 100. De uitlegtekst verschijnt daardoor vrijwel nooit. Dit is bewust zo gelaten, zodat een zwak model de ranking niet kan verstoren.

### 5. Evaluatie

`php artisan recommender:train-tags --evaluate` splitst de recepten per recept (80% train, 20% test), zodat hetzelfde recept nooit in beide sets zit. De seed maakt de split herhaalbaar. De uitkomst is hit@3 van het model naast hit@3 van de baseline.

| Test                                    | Model | Baseline | Verschil          |
| --------------------------------------- | ----- | -------- | ----------------- |
| Synthetische data (pijplijncontrole)    | 1,000 | 0,333    | +0,667            |
| Echte data, seed 42                     | 0,720 | 0,643    | +0,077            |
| Echte data, 10 seeds (gemiddelde)       |       |          | +0,176 ± 0,078    |

De synthetische test bewijst dat de pijplijn werkt. Op echte data verslaat het model de baseline bij alle 10 seeds. Het signaal is dus zwak maar echt. Seed 42 ligt onder het gemiddelde van de 10 seeds, maar nog binnen de spreiding.

### 6. Belangrijke aandachtspunten

- **Zwak effect op de ranking:** zie hoofdstuk 4. Het model verbetert de voorspelling, maar verandert de volgorde van zoekresultaten nauwelijks.
- **Kleine steekproef:** hit@3 telt per ingrediëntrij (168 rijen uit 41 testrecepten). Recepten met veel ingrediënten wegen dus zwaarder, en de echte steekproef is kleiner dan 168.
- **Seeds zijn niet onafhankelijk:** ze hergebruiken dezelfde recepten, dus de ± 0,078 is een indicatie en geen strikte betrouwbaarheidsmarge.
- **Gedeeld model:** recepten van alle accounts zitten door elkaar. Het model leert dus algemene patronen. De personalisatie komt uit het tagaandeel per account.
- **Tags "1", "5" en "6":** dit zijn echte tags met slechte namen (door de klant aangepast). Ze domineren de baseline en moeten later worden opgeschoond.
- **Keywordfallback:** korte of numerieke tags geven valse matches (`str_contains($haystack, '1')`). Deze moeten uitgesloten worden.
- **Deprecated-meldingen:** `setAccessible()`-meldingen komen uit `rubix/ml` onder PHP 8.5 en zijn onschuldig.
- **Hertrainen:** het model wordt wekelijks getraind en moet ook na een deploy en na `composer update` opnieuw worden getraind. Ontbreekt het model of mislukt het laden, dan valt de score terug op keywords.

### 7. Vervolg

- Tags opschonen en `DIETS` naar één plek verplaatsen (bijvoorbeeld `App\Support\Diets`).
- `MIN_TAG_ROWS` laten tellen in recepten in plaats van rijen, en de drempel 0,3 schalen op het gokniveau.
- Het RandomForest vergelijken met een eenvoudig lift-model (`IngredientTagLiftService`).
- Productcategorie en NOVA toevoegen via de CSV-koppeling.
- Gewichten leren uit gedrag in plaats van vaste waarden.

## Mondelinge samenvatting

Elk ingrediënt wordt omgezet naar een rij getallen: voedingswaarden en woorden uit de naam. Een RandomForest leert uit alle recepten welke producten bij welke recepttags horen. Bij het zoeken vermenigvuldigen we die kans met het aandeel eigen recepten van de gebruiker met die tag. Dat geeft een kleine bonus op de smaakscore. Het model verslaat een simpele baseline met gemiddeld +0,18 hit@3, maar het effect op de ranking is klein en dat is bewust zo gelaten. Zonder model valt de score terug op keywords.
