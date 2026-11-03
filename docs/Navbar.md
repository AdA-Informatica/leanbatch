# Navbar

## Doel

De navbar is een herbruikbare Blade-component die de belangrijkste pagina's van LeanBatch bereikbaar maakt. De navigatie past zich aan de schermgrootte aan en kan op grotere schermen worden in- en uitgeklapt.

## Hoe werkt het?

De navbar bestaat uit drie onderdelen:

1. `../app/View/Components/Navbar.php` stelt de navigatie-items samen.
2. `components/navbar.blade.php` toont de links en bijbehorende iconen.
3. `layouts/app.blade.php` bevat de algemene pagina-indeling en beheert de toestand van de navbar.

## Belangrijkste onderdelen

### `../app/View/Components/Navbar.php`

De constructor maakt een array met de route, het label, het SVG-icoon en aanvullende instellingen van ieder navigatie-item.

- `Route::has()` controleert of de opgegeven route bestaat. Zo niet, dan wordt `#` als terugvaladres gebruikt.
- `route()` genereert de URL van een bestaande route.
- `request()->routeIs()` bepaalt of een navigatie-item bij de huidige route hoort en dus actief moet worden weergegeven.
- `end` bepaalt of een item onderaan de navigatie wordt geplaatst.

`render()` koppelt de component aan de bijbehorende Blade-view.

### `components/navbar.blade.php`

De view loopt met `@foreach` door de navigatie-items en maakt voor elk item een link met een SVG-icoon en een label.

De weergave past zich aan de schermgrootte aan: op kleine schermen staat de navigatie onderaan, op middelgrote schermen verticaal en compact en op grote schermen kan deze breder worden uitgeklapt.

De knop onderaan wisselt tussen de ingeklapte en uitgeklapte toestand. De labels worden zichtbaar wanneer de navbar is uitgeklapt.

### `layouts/app.blade.php`

De layout bevat de navbar, de hoofdcontent en de footer.

Alpine.js gebruikt `$persist()` om de ingeklapte toestand op te slaan in `localStorage`. Hierdoor blijft de gekozen toestand bewaard bij het navigeren en opnieuw openen van de pagina.

Bij het laden leest een inline script de opgeslagen toestand uit `localStorage` en stelt het `data-nav`-attribuut van het HTML-element in. Via `x-effect` wordt dit attribuut bijgewerkt wanneer de toestand verandert.

Tailwind CSS gebruikt het attribuut om de breedte van de navbar en de ruimte voor de hoofdcontent aan te passen. Een overgang zorgt ervoor dat het uit- en inklappen vloeiend verloopt.

## Mondelinge samenvatting

De PHP-component bepaalt welke navigatie-items er zijn en welke link actief is. De Blade-view toont de links responsive met iconen en labels. Alpine.js beheert de toestand en bewaart de keuze in `localStorage`, terwijl Tailwind CSS de vormgeving en ruimte voor de hoofdcontent aanpast.
