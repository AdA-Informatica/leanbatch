# Scangeschiedenis

Documentatie van het opslaan en tonen van gescande producten in LeanBatch.

---

## Doel

Elke geslaagde scan (via de scanner met `?scan=1`) kan worden bewaard per account. De gebruiker kan later de lijst en details terugzien, inclusief opgeslagen voedingswaarden en een eventueel lichter alternatief.

---

## Gebruikersflow

```
Scanner of handmatige details-URL met ?scan=1
   │
   ▼
IngredientDetailsController::storeScan()
   │  Dedupe (zelfde barcode binnen X minuten)
   │  IngredientMapper::mapForHistory + mapAlternative
   │
   ▼
MongoDB collectie scan_histories
   │
   ├─ GET /scan/history          → lijst
   └─ GET /scan/history/{id}     → detail
```

---

## Routes

| Methode | Pad                  | Naam                | Beschrijving    |
| ------- | -------------------- | ------------------- | --------------- |
| GET     | `/scan/history`      | `scan.history`      | Overzicht scans |
| GET     | `/scan/history/{id}` | `scan.history.show` | Detail één scan |

Onder `auth`. Opslaan gebeurt niet via een aparte POST, maar als bijwerking van:

`GET /ingredients/details/{barcode}?scan=1`

---

## Model: ScanHistory

Pad: `../app/Models/ScanHistory.php`

- **Connection:** `mongodb`
- **Collection:** `scan_histories`

### Fillable (kern)

- `account_id`, `barcode`
- `name`, `brand`, `image`
- `protein_per_100g`, `protein_per_serving`, `calories_per_100g`
- `serving_size`
- `alternative` (array)

### Casts

- floats voor voedingswaarden
- `alternative` → array

---

## Opslaan (`storeScan`)

Locatie: `../app/Http/Controllers/Ingredient/IngredientDetailsController.php`

1. `account_id` = ingelogde gebruiker.
2. **Dedupe:** bestaat er al een scan met dezelfde `barcode` voor dit account binnen `DUPLICATE_SCAN_MINUTES`? Dan stoppen.
3. Product mappen met `IngredientMapper::mapForHistory`.
4. Alternatief zoeken; zo ja, `mapAlternative`.
5. `ScanHistory::create([...])`.

---

## Mapper

Pad: `../app/Mapper/IngredientMapper.php`

| Methode          | Doel                                                                             |
| ---------------- | -------------------------------------------------------------------------------- |
| `mapForHistory`  | Naam, merk, image, eiwit, kcal, portie                                           |
| `mapAlternative` | Naam, merk, barcode, image, kcal, calories_saved                                 |
| `brand()`        | Altijd string (`Arr::wrap` + `implode`) – voorkomt Blade-fouten bij array-merken |

History gebruikt **raw Open Food Facts-waarden**, niet per se de predicted nutrition van de details-pagina.

---

## UI

### Lijst

- View o.a. history-lijst (pad afhankelijk van projectstructuur).
- Per regel: afbeelding (of placeholder), naam, merk, tijdstip (`Europe/Amsterdam`).
- Link naar detail.
- Lege staat: nog niets gescand.

### Detail

- Barcode, eiwit per 100 g / per portie, kcal per 100 g/ml.
- Alternatiefblok indien opgeslagen.
- Merk veilig weergeven als die historisch als array is opgeslagen.

Controller: `../app/Http/Controllers/ScanHistoryController.php`

---

## Architectuurkeuzes

| Keuze                        | Reden                                                    |
| ---------------------------- | -------------------------------------------------------- |
| Mongo per account            | Past bij recipes, accounts, weekmenu                     |
| Opslaan alleen bij `?scan=1` | Gewone productdetails bezoeken vult history niet         |
| Dedupe-window                | Voorkomt dubbele rijen bij per ongeluk twee keer scannen |
| Brand als string             | Stabiele Blade-output                                    |

---

## Testen

1. Scan een product via `/scan` → details met `?scan=1`.
2. Open `/scan/history` → nieuwe regel.
3. Open detail → kerngegevens + eventueel alternatief.
4. Zelfde barcode binnen dedupe-window opnieuw → geen extra regel.
5. Na dedupe-window opnieuw scannen → wel nieuwe regel (of gedrag zoals geconfigureerd).

---

## Gerelateerde bestanden

```
../app/Models/ScanHistory.php
../app/Http/Controllers/ScanHistoryController.php
../app/Http/Controllers/Ingredient/IngredientDetailsController.php
../app/Mapper/IngredientMapper.php
../routes/web.php
```

Zie ook: [Scanner.md](Scanner.md) voor de camerakant.

```

```
