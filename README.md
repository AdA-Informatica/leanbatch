# LeanBatch

LeanBatch is een meal-prep applicatie die helpt bij het zoeken naar ingrediënten, het maken van recepten en het ontdekken van nieuwe maaltijden.

## Functionaliteiten

- **Ingrediënten zoeken:** zoek producten via Open Food Facts en bekijk hun voedingswaarden. Bij een product worden alternatieven met een gunstiger profiel getoond.
- **Barcode scannen:** scan een product met de camera en bekijk direct de gegevens.
- **Scangeschiedenis:** bekijk eerder gescande producten terug.
- **Recepten maken:** stel eigen recepten samen met ingrediënten, hoeveelheden, een dieettype en tags.
- **Voedingswaarden berekenen:** bekijk de totale calorieën, eiwitten, koolhydraten en vetten van een recept. Ontbrekende voedingswaarden worden voorspeld met een regression tree.
- **Receptaanbevelingen:** ontdek recepten die overeenkomen met de ingrediënten en tags van je eigen recepten. De aanbevelingen leren van welke recepten je bekijkt en negeert.
- **Prep score:** zoekresultaten krijgen een score op basis van je smaakprofiel en bewerkingsgraad, maar ook andere elementen.
- **Weekmenu:** plan je recepten in voor de hele week op je gekozen prepdag.
- **Smaakprofiel en profiel:** kies je dieet en voorkeuren bij het registreren. Later past dit zich aan op je recepten.
- **Tags:** beheer de tags die gebruikt worden bij recepten.
- **Installeerbaar:** LeanBatch is een PWA en kan op een telefoon als app worden geïnstalleerd.

## Technologie

- **Backend:** Laravel (PHP 8.5)
- **Frontend:** Blade, Livewire, JavaScript, Vite, Alpine.js
- **Database:** MongoDB
- **Machine learning:** Rubix ML (PHP) voor de aanbevelingen (KNN), de voorspelling van ontbrekende voedingswaarden (RegressionTree) en de prep score (RandomForest, Hit@3)
- **Productdata:** Open Food Facts API en een gefilterde export (`data/processed/ingredients.csv`), gemaakt met `python/extract_ingredients.py`
- Deze komt vanuit de data export CSV op de Open Food Facts website

## Documentatie

Meer uitleg per onderdeel staat in de map `docs/`:

- [Aanbevelingen](docs/Recommendation.md)
- [Open Food Facts](docs/OpenFoodFacts.md)
- [Zoekresultaten (API search)](docs/ApiSearchView.md)
- [Prepscore](docs/PrepScore.md)
- [Scanner](docs/Scanner.md)
- [Geschiedenis](docs/History.md)
- [Weekmenu](docs/Weekmenu.md)
- [Navbar](docs/Navbar.md)

## Installatie

Vereisten: PHP 8.5 met de `mongodb` extensie, Composer, Node.js en npm.

1. Clone het project en installeer de dependencies:

        git clone https://github.com/AdA-Informatica/leanbatch
        cd leanbatch
        composer install
        npm install

2. Kopieer `.env.example` naar `.env` en genereer de sleutel:

        cp .env.example .env
        php artisan key:generate

3. Vul de MongoDB-verbinding in `.env` in:

        DB_CONNECTION=mongodb
        DB_URI=mongodb://NAME:PASSWORD@mongo.adainformatica.nl:27017/leanbatch_bp5

   Vervang `NAME` en `PASSWORD` door je eigen gegevens.

4. Vul de database met de seeders:

        php artisan db:seed

5. Train de modellen:

        php artisan recommender:train
        php artisan recommender:train-tags

   `recommender:train` is voor de aanbevelingen en suggesties, `recommender:train-tags` voor de prep score. Met `--evaluate` toont `recommender:train-tags` ook meer details.

6. Start de servers in twee terminals:

        npm run dev
        php artisan serve

De applicatie draait nu op [http://localhost:8000](http://localhost:8000).

## Online zetten

1. Vraag de FTP-gegevens en de productie-databasegegevens aan de klant.
2. Maak een `.env` voor productie met `APP_ENV=production`, `APP_DEBUG=false` en de juiste `DB_URI`.
3. Installeer en bouw lokaal:

        composer install --no-dev --optimize-autoloader
        npm run build

4. Upload alles via FTP, behalve `node_modules/`, `.git/` en je lokale `.env`.

De server ondersteunt geen `artisan`. De modellen worden daarom automatisch getraind wanneer ze nodig zijn.
