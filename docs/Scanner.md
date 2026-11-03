# Barcode Scanner

Documentatie van de barcode-scanner in LeanBatch.

---

## Doel

De gebruiker scant met de camera een productbarcode. Na herkenning gaat de app naar de productdetails, waar eiwit, calorieën en een eventueel lichter alternatief zichtbaar zijn. De scan zelf praat niet rechtstreeks met Open Food Facts; dat gebeurt via de Laravel-backend.

---

## Gebruikersflow

```
[/scan]
   │  Start scannen → Html5Qrcode (achtercamera)
   │  Barcode herkend
   ▼
[/ingredients/details/{barcode}?scan=1]
   │  Product + voeding + alternatief via services
   │  Optioneel: opslaan in scangeschiedenis
   ▼
Productdetails (ingredients.show)
```

---

## Routes

| Methode | Pad                         | Naam                  | Beschrijving                           |
| ------- | --------------------------- | --------------------- | -------------------------------------- |
| GET     | `/scan`                     | `scan`                | Scannerpagina (`Route::view`)          |
| GET     | `/ingredients/details/{id}` | `ingredients.details` | Productdetails; barcode `8–14` cijfers |

Beide onder `auth`.

---

## Frontend

### Bestanden

| Bestand                             | Rol                            |
| ----------------------------------- | ------------------------------ |
| `../resources/views/scan.blade.php` | UI: camera, start/stop, status |
| `../resources/js/scanner.js`        | Detectie + redirect            |
| `../resources/js/app.js`            | Import van `scanner.js`        |

### Bibliotheek

- **html5-qrcode** (npm): `import { Html5Qrcode } from 'html5-qrcode';`

### Gedrag

1. Gebruiker start de scanner.
2. Camera op `#reader` met `facingMode: 'environment'`.
3. Instellingen o.a. `fps: 10`, vaste `qrbox`.
4. Eerste geldige barcode → camera stoppen → redirect naar  
   `/ingredients/details/{barcode}?scan=1`.
5. Stop-knop beëindigt de sessie handmatig.

### Belangrijke DOM-ids

- `#reader`
- `#startBtn` / `#stopBtn`
- optioneel: `#status`, `#substatus`, `#productMessage`

---

## Backend na de scan

`../app/Http/Controllers/Ingredient/IngredientDetailsController.php`

1. Product ophalen: `OpenFoodFactsProductService::findByProductCode`
2. Voeding aanvullen: `NutritionPredictionService::complete`
3. Alternatief: `OpenFoodFactsService::findLowerCalorieAlternative`
4. Bij `?scan=1`: history opslaan (zie [History.md](History.md))

---

## Services

| Service                       | Pad                                               | Rol                                  |
| ----------------------------- | ------------------------------------------------- | ------------------------------------ |
| `OpenFoodFactsProductService` | `../app/Services/OpenFoodFactsProductService.php` | Product op barcode (API v3)          |
| `OpenFoodFactsService`        | `../app/Services/OpenFoodFactsService.php`        | Zoeken + lager-calorie-alternatief   |
| `NutritionPredictionService`  | `../app/Services/NutritionPredictionService.php`  | Ontbrekende voedingswaarden schatten |

Barcode-validatie: `^\d{8,14}$`.

---

## Architectuurkeuzes

| Keuze                    | Reden                                         |
| ------------------------ | --------------------------------------------- |
| Geen OFF in `scanner.js` | Eigen backend als enige toegang (casus)       |
| Redirect + `?scan=1`     | Eén plek voor details, alternatief en history |
| npm i.p.v. CDN           | Betrouwbaarder in productie / Vite-build      |

---

## Beperkingen

- Camera: bij voorkeur **localhost** of **HTTPS**.
- Barcode stil en dichtbij houden.
- OFF-data kan onvolledig zijn.

---

## Testen

1. Inloggen → `/scan`.
2. Start → camera-toestemming.
3. Scan → land op details met `?scan=1`.
4. Controleer eiwit, kcal en eventueel alternatief.

---

## Gerelateerde bestanden

```
../resources/views/scan.blade.php
../resources/js/scanner.js
../resources/js/app.js
../routes/web.php
../app/Http/Controllers/Ingredient/IngredientDetailsController.php
../app/Services/OpenFoodFactsProductService.php
../app/Services/OpenFoodFactsService.php
../app/Services/NutritionPredictionService.php
```

Zie ook: [History.md](History.md) voor opslaan en terugkijken van scans.

```

```
