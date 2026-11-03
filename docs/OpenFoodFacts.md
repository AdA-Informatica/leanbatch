# Open Food Facts

## Doel

LeanBatch gebruikt de Open Food Facts API om producten en hun voedingswaarden te zoeken. De `OpenFoodFactsService` voert de API-aanvraag uit; `IngredientController` regelt de zoekopdracht, caching, rate limiting en de weergave.

## Hoe werkt het?

1. De gebruiker vult een zoekterm in.
2. `IngredientController` controleert de zoekterm en kijkt of de resultaten al in de cache staan.
3. Bij een cachemiss controleert de controller de rate limit en roept `OpenFoodFactsService::search()` aan.
4. De service vraagt producten op via de Open Food Facts Search API en beperkt de resultaten tot producten die in Nederland worden verkocht.
5. De controller laat `IngredientMapper` de resultaten omzetten naar het formaat dat de view verwacht en toont deze.

## Belangrijkste onderdelen

### `OpenFoodFactsService::search()`

Deze methode verstuurt een GET-request naar de `/search`-endpoint. De aanvraag bevat de zoekterm, de landfilter, de voorkeurstalen, het maximale aantal resultaten en de velden die nodig zijn.

- `withUserAgent()` identificeert LeanBatch bij de API.
- `sleep()` wacht drie seconden voordat de aanvraag wordt verstuurd.
- `retry()` probeert een mislukte aanvraag maximaal twee keer opnieuw met een tussenpauze van 500 milliseconden.
- `throw()` behandelt HTTP-fouten als exceptions.
- Bij verbindings- of requestfouten wordt de fout gelogd en retourneert de methode een lege array.

### `IngredientController`

- **`index()`** verwerkt de zoekopdracht en toont de resultaten.
- **`cacheKey()`** maakt een cache-identificatie op basis van de zoekterm in kleine letters.
- **`isThrottled()`** beperkt het aantal niet-gecachete zoekpogingen tot tien per minuut.
- **`fetchProducts()`** haalt producten op via de service en bewaart niet-lege resultaten twaalf uur in de cache.
- **`render()`** geeft de ingrediënten, zoekterm, titel en eventuele statuscode door aan de view.

Door caching hoeft dezelfde zoekopdracht niet steeds opnieuw naar de externe API. Rate limiting helpt bovendien overmatig gebruik te beperken.

## Mondelinge samenvatting

De controller verwerkt de zoekterm, controleert de cache en bewaakt hoeveel zoekaanvragen worden gedaan. Als er nog geen resultaten in de cache staan, haalt `OpenFoodFactsService` producten op bij Open Food Facts. De resultaten worden via `IngredientMapper` geschikt gemaakt voor de interface en tijdelijk opgeslagen, zodat herhaalde zoekopdrachten sneller verlopen.
