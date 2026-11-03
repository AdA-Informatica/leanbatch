# Weekmenu & Boodschappenlijst

Documentatie van het weekmenu, prepdag, maaltijdplanning en boodschappenlijst in LeanBatch.

---

## Doel

De gebruiker plant maaltijden (recepten) per weekdag, stelt **porties** in en ziet zijn **prepdag**. Uit alle geplande maaltijden wordt een **samengevoegde boodschappenlijst** gemaakt (ingrediënten × porties). Verwijderde recepten verdwijnen uit het weekmenu.

Dit dekt de casus-eis: weekmenu en prep-dag plannen, porties, en één gecombineerde boodschappenlijst.

---

## Gebruikersflow

```
[/weekly-menu]
   │
   ├─ Dagen vanaf vandaag (7 kaarten)
   ├─ Prepdag gemarkeerd (groen)
   ├─ Vandaag gemarkeerd (sky/blauw)
   │
   ├─ + Maaltijd → modal → recept kiezen → POST add
   ├─ Porties − / + → POST portions
   ├─ ✕ maaltijd → POST remove
   ├─ Week wissen → POST clear
   │
   └─ Boodschappenlijst (uitklapbaar op dezelfde pagina)
         ingrediënten uit recepten × porties, samengevoegd
```

---

## Routes

| Methode | Pad | Naam | Beschrijving |
|---------|-----|------|--------------|
| GET | `/weekly-menu` | `weekly-menu` | Weekmenu + shopping list |
| POST | `/weekly-menu/meals` | `weekly-menu.meals.add` | Maaltijd toevoegen |
| POST | `/weekly-menu/meals/portions` | `weekly-menu.meals.portions` | Porties ±1 |
| POST | `/weekly-menu/meals/remove` | `weekly-menu.meals.remove` | Maaltijd verwijderen |
| POST | `/weekly-menu/clear` | `weekly-menu.clear` | Hele week legen |

Alles onder `auth`.

---

## Model: WeekMenu

Pad: `../app/Models/WeekMenu.php`

- **Connection:** `mongodb`
- **Collection:** `week_menus`

### Fillable

- `account_id`
- `days` (array)

### Structuur `days`

```text
[
  {
    "key": 0,              // 0 = zondag … 6 = zaterdag (Carbon dayOfWeek)
    "meals": [
      {
        "recipe_id": "...",
        "title": "Tosti",
        "portions": 2
      }
    ]
  },
  ...
]
```

Eén document per account (`firstOrCreate` op `account_id`). Geen automatische wipe bij een nieuwe kalenderweek; wel knop **Week wissen**.

---

## Controller

Pad: `../app/Http/Controllers/WeekMenuController.php`

### Weergave (`index`)

- Prepdag uit `auth()->user()->getPrepDayInt()` (zie Account / `prep_day`).
- **Volgorde dagen:** vanaf **vandaag** (`dayOfWeek`), daarna de volgende 6 dagen.
- Labels: Maandag … Zondag.
- Flags: `is_today`, `is_prep`.
- Recepten voor de modal: eigen recepten via `RecipeMapper`.
- `shoppingList` via `buildShoppingList`.

### Limieten

- Max **15 porties per dag**
- Max **105 porties per week**

### Boodschappenlijst (`buildShoppingList`)

1. Alle meals uit alle dagen verzamelen.
2. Bijbehorende `Recipe`-modellen laden (eigen account).
3. Per ingrediënt: `quantity × portions`.
4. Samenvoegen op product `code`, anders op genormaliseerde naam + unit.
5. Sorteren op naam.
6. Tonen: **naam**, optioneel **merk**, **totaal + unit**.

Hoeveelheden komen uit wat in het **recept** is ingevuld; de lijst rekent alleen bij.

---

## UI

Pad: `../resources/views/weekly_menu.blade.php`

- Header met prepdag-info en **Week wissen**.
- Grid met 7 dagkaarten:
  - vandaag: sky/blauwe rand + badge
  - prepdag: groene rand + badge (tenzij vandaag)
- Per maaltijd: titel, porties ±, verwijderen.
- **Boodschappenlijst:** `<details>` op dezelfde pagina (geen extra route).
- Modal: recept kiezen voor een dag.
- JS: `../resources/js/week-menu.js` (modal open/close + `day_key` op forms).

---

## Recept verwijderen → weekmenu opschonen

In `../app/Http/Controllers/RecipeController.php` (`destroy`):

Na autorisatie, vóór of na delete van het recept: alle meals met die `recipe_id` uit het `WeekMenu` van die `account_id` halen (zelfde patroon als het opschonen van recommendations).

---

## Account / prepdag

Pad: `../app/Models/Account.php`

- Veld `prep_day` (o.a. `monday` … `sunday`).
- `getPrepDayInt()` mapt naar Carbon `dayOfWeek` (zondag = 0, …, zaterdag = 6).

---

## Architectuurkeuzes

| Keuze | Reden |
|-------|--------|
| Zelfde pagina voor boodschappenlijst | Minder navigatie; past bij teamvoorkeur |
| Dagen vanaf vandaag | Actuele context eerst; prepdag blijft visueel gemarkeerd |
| Vandaag blauw i.p.v. rood | Rood leek op “verwijderen” |
| Geen auto-reset per week | Simpel; user wist handmatig |
| Groeperen op code / naam+unit | Eén regel per product in de winkel |

---

## Testen

1. Maaltijd toevoegen op een dag → blijft na refresh.
2. Porties verhogen/verlagen → limieten 15/dag en 105/week.
3. Boodschappenlijst openen → totalen = recept × porties; dubbele producten samengevoegd.
4. Recept verwijderen → verdwijnt uit weekmenu.
5. Week wissen → alle dagen leeg, lijst leeg.
6. Vandaag staat vooraan (blauw); prepdag groen gemarkeerd.

---

## Gerelateerde bestanden

```
../app/Models/WeekMenu.php
../app/Http/Controllers/WeekMenuController.php
../app/Http/Controllers/RecipeController.php
../app/Models/Recipe.php
../app/Models/Account.php
../app/Mapper/RecipeMapper.php
../resources/views/weekly_menu.blade.php
../resources/js/week-menu.js
../routes/web.php
```
```