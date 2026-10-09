## Testdata seeden

De testaccounts en recepten staan niet in de repository (`/data` en `/database/seeders/generated` staan in `.gitignore`). Maak ze zo opnieuw aan.

### 1. Open Food Facts-data downloaden

Download de CSV-export van Open Food Facts en zet hem in `data/raw/`:

```
mkdir -p data/raw
curl -L -o data/raw/en.openfoodfacts.org.products.csv.gz \
  https://static.openfoodfacts.org/data/en.openfoodfacts.org.products.csv.gz
```

### 2. Dataset filteren

`ConvertOFFData.py` filtert Nederlandse producten met bruikbare voedingswaarden en schrijft `data/processed/ingredients.csv`:

```
python ConvertOFFData.py
```

### 3. Ingrediënten opzoeken

`FindOFFIngredients.py` zoekt producten op naam in `ingredients.csv` en toont ze als JSON, met barcode, merk, categorie en voedingswaarden per 100 g:

```
python FindOFFIngredients.py
```

### 4. Seed-bestanden maken

Maak in `database/seeders/generated/` twee bestanden.

**`users.json`**: de testaccounts

```json
[
  {
    "first_name": "Emma",
    "insertion": null,
    "last_name": "Bakker",
    "date_of_birth": "2002-04-12",
    "prep_day": "sunday",
    "username": "emma.bakker.test",
    "email": "emma.bakker.test@example.com",
    "password": "Test12345!"
  }
]
```

**`recipes.json`**: recepten, gekoppeld aan een account via `account_email`

```json
[
  {
    "account_email": "emma.bakker.test@example.com",
    "title": "Linzen met worteltjes en yoghurt",
    "ingredients": [
      {
        "code": "3083680600965",
        "name": "Linzen Lentilles",
        "brand": "Bonduelle",
        "image": null,
        "kcal": 116.0,
        "protein": 8.7,
        "carbs": 16.0,
        "fat": 0.4,
        "quantity": 150,
        "unit": "g"
      }
    ]
  }
]
```

Gebruik voor elk ingrediënt de gegevens uit `ingredients.csv` (waarden per 100 g). `quantity` is de hoeveelheid in `unit` (`g` of `ml`). Elk `account_email` moet in `users.json` staan, en een titel mag per account maar één keer voorkomen.

### 5. Database seeden

```
php artisan db:seed
```

De seeders maken alleen accounts en recepten aan die nog niet bestaan. Ze zijn dus veilig opnieuw te draaien.

## Recommender starten (Flask)

```
cd python
python -m venv .venv
source .venv/bin/activate        # fish: source .venv/bin/activate.fish
pip install flask pymongo scikit-learn numpy python-dotenv
python app.py
```

Maak naast `app.py` een `.env` met `DB_URI` en `DB_DATABASE` (dezelfde waarden als in de Laravel `.env`). Test de API met:

```
curl localhost:5000/recommend/<account_id>
```
