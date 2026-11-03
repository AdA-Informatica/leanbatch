# Ingrediënten zoeken: view en loading state

## Doel

De ingrediënten-pagina toont zoekresultaten uit Open Food Facts. De Blade-view verwerkt de zoekresultaten die de controller aanlevert en gebruikt een skeleton om aan te geven dat een nieuwe zoekopdracht wordt geladen.

## Hoe werkt het?

1. De gebruiker vult een zoekterm in en verstuurt het GET-formulier.
2. De controller verwerkt de zoekopdracht en haalt resultaten uit de cache of via de Open Food Facts-service.
3. Als het laden langer dan 300 milliseconden duurt, verbergt JavaScript de huidige resultaten en toont het de skeleton.
4. Na het laden van de nieuwe pagina worden de resultaten getoond en wordt de laadstatus gereset.

Het formulier gebruikt een normale paginanavigatie; de resultaten worden niet via AJAX ingeladen.

## Belangrijkste onderdelen

### `../resources/views/ingredients.blade.php`

De view bevat het zoekformulier, de laadindicator, eventuele foutmeldingen en het resultatenoverzicht. Met Blade-voorwaarden wordt bepaald wat zichtbaar is bij een lege zoekterm, te veel zoekaanvragen of geen resultaten.

### `x-ingredient-card-skeleton`

Dit is een herbruikbare placeholder die de vorm van een ingrediënt-kaart nabootst. Grijze vlakken stellen de afbeelding, titel, tags, voedingswaarden en knop voor. `animate-pulse` geeft de vlakken een bewegend effect terwijl de echte gegevens worden geladen.

De skeleton heeft `aria-hidden="true"`, omdat deze alleen visuele feedback biedt en geen inhoud bevat die schermlezers moeten voorlezen.

### JavaScript: zoekstatus

- `BUSY_DELAY_MS` voorkomt dat de skeleton kort zichtbaar wordt bij snelle zoekopdrachten.
- `setBusy()` schakelt de zoekknop uit, toont de spinner, verbergt de oude resultaten en toont de skeleton.
- `aria-busy` geeft aan hulptechnologieën door of de resultaten worden bijgewerkt.
- `search-status` geeft schermlezers een melding dat het zoeken bezig is.
- De `pageshow`-eventlistener reset de laadstatus wanneer de pagina opnieuw wordt getoond, bijvoorbeeld via de browsergeschiedenis.

### JavaScript: afbeeldingen laden

Het script bewaakt ook het laden van productafbeeldingen. Bij succes wordt de afbeelding zichtbaar en verdwijnt de laadanimatie. Bij een fout of een time-out wordt de afbeelding vervangen door een fallback.

Met `IntersectionObserver` start de time-out pas wanneer de kaart zichtbaar wordt. Zo worden afbeeldingen die nog buiten beeld staan niet onnodig als mislukt beschouwd.

## Mondelinge samenvatting

De Blade-view toont de zoekresultaten en de bijbehorende feedback. JavaScript toont na een korte vertraging een skeleton als een nieuwe zoekopdracht nog bezig is. Zodra de nieuwe pagina wordt getoond, wordt de laadstatus teruggezet. Een apart deel van het script zorgt ervoor dat afbeeldingen netjes verschijnen of een fallback tonen als ze niet laden.
