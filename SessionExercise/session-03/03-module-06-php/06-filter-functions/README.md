# Block 6.6: PHP-Filter-Funktionen

**Folien:** 14–16 · **Dauer:** 25–30 Minuten (Beispiele 15, Übung 15) · **Priorität:** Kern (Übungs-Bonus: Zusatz)

## Lernziele

Nach diesem Block kannst du …

- `filter_var()` und `filter_input()` einsetzen und ihren Unterschied erklären.
- `FILTER_VALIDATE_INT` (mit `min_range`/`max_range`), `FILTER_VALIDATE_FLOAT` und `FILTER_VALIDATE_EMAIL` verwenden.
- die drei möglichen Ergebnisse `null` (fehlt), `false` (ungültig) und gültiger Wert strikt unterscheiden – inklusive 0 als gültiger Zahl.
- `FILTER_VALIDATE_*` und `FILTER_SANITIZE_*` unterscheiden und `FILTER_UNSAFE_RAW` einordnen.
- erklären, warum E-Mail-Validierung nur die Schreibweise prüft und Bereinigung einen Wert nicht „überall sicher“ macht.

## Voraussetzungen

- Block 6.5 (Validierung von Hand) – dort siehst du, was die Filter für dich erledigen
- **Kurz wiederholt:** `0`, `''`, `null` und `false` sind „falsy“. `if (!$wert)` unterscheidet sie nicht. `=== null` und `=== false` schon.

## Dateien

| Datei | Thema | Ausführen |
| ----- | ----- | --------- |
| [helpers.php](helpers.php) | `describeFilterResult()`: null / false / Wert in Worten | wird eingebunden |
| [01-filter-var-basics.php](01-filter-var-basics.php) | `filter_var()` mit INT, Bereich, FLOAT, EMAIL; die 0-Falle | CLI |
| [02-filter-input-form.php](02-filter-input-form.php) | `filter_input()` mit POST und GET (Beispiele der Folien 15–16) | Browser |
| [03-validate-vs-sanitize.php](03-validate-vs-sanitize.php) | VALIDATE vs. SANITIZE, `FILTER_UNSAFE_RAW`, veraltete Filter | CLI |
| [exercise/](exercise/) | Übung: Feedback-Formular | Browser |

## Ausführen

```bash
cd sessionExercise/session-03
php 03-module-06-php/06-filter-functions/01-filter-var-basics.php
php 03-module-06-php/06-filter-functions/03-validate-vs-sanitize.php
php -S localhost:8000 router.php
```

Im Browser: <http://localhost:8000/03-module-06-php/06-filter-functions/02-filter-input-form.php>

> `filter_input()` liest direkt aus dem HTTP-Request. Im Terminal gibt es keinen Request – dort liefert es immer `null`. Beispiel 02 und der POST-Teil der Übung lassen sich deshalb nur im Browser oder mit curl testen.

## Erwartete Ergebnisse (Auszug)

| Eingabe | `FILTER_VALIDATE_INT` | Bemerkung |
| ------- | --------------------- | --------- |
| `'0'` (Bereich 0–100) | `int(0)` | gültig! |
| `' 42 '` | `int(42)` | Leerzeichen am Rand werden ignoriert |
| `'+7'` | `int(7)` | |
| `'007'` | `false` | führende Nullen nicht erlaubt |
| `'4.0'`, `'12abc'`, `''` | `false` | |
| `['5']` (Array) | `false` | ohne Warnung |
| Parameter fehlt (`filter_input`) | `null` | |

| Formular (Beispiel 02) | Ergebnis |
| ---------------------- | -------- |
| `points=0` | „Gültige Punktzahl: 0“ |
| `points=101` | „Ungültige Punktzahl.“ |
| leeres Feld | „Ungültige Punktzahl.“ (Feld ist da → `false`, nicht `null`) |
| Feld fehlt (curl) | „Parameter fehlt.“ |

## Häufige Fehler

- `if (!$points)` statt `if ($points === false)` → 0 gilt als ungültig.
- `== false` statt `=== false` → auch `null` (Parameter fehlt) und `0` landen im Zweig „ungültig“.
- Annehmen, `FILTER_VALIDATE_EMAIL` prüfe, ob es das Postfach gibt.
- `FILTER_SANITIZE_*` statt `FILTER_VALIDATE_*` verwenden und kaputte Eingaben stillschweigend „reparieren“ (`'4.9'` → `'49'`).
- `FILTER_SANITIZE_STRING` aus alten Tutorials verwenden → seit PHP 8.1 veraltet.
- `filter_input()` im Terminal testen und sich über `null` wundern.

## Übung: Feedback-Formular

**Dateien:** [exercise/functions.php](exercise/functions.php), [exercise/index.php](exercise/index.php)
**Im Browser:** <http://localhost:8000/03-module-06-php/06-filter-functions/exercise/>

1. Setze in `functions.php` `readIntInRange()`, `readEmail()` (beide mit `filter_var()`) und `createRatingMessage()` um.
2. Ergänze in `index.php` TODO 1–4: E-Mail mit `filter_input()` lesen, Bewertung mit `readIntInRange($_POST, 'rating', 1, 5)`, Meldungen ausgeben.

**Akzeptanzkriterien**

- [ ] Die Funktionen liefern wie `filter_input()` `null`, `false` oder den gültigen Wert.
- [ ] 0 ist bei `readIntInRange(..., 0, 5)` gültig; alle Prüfungen sind strikt (`===`).
- [ ] `linus@example.org` + Bewertung `5` → beide Meldungen positiv; `linus.example.org` + `0` → beide Fehlermeldungen.
- [ ] Die E-Mail wird mit `htmlspecialchars()` ausgegeben.
- [ ] Alle Tests sind bestanden. Den POST-Teil prüfst du im Browser bzw. mit curl:

  ```bash
  curl -d "email=linus@example.org&rating=5" http://localhost:8000/03-module-06-php/06-filter-functions/exercise/
  curl -d "rating=4" http://localhost:8000/03-module-06-php/06-filter-functions/exercise/
  ```

**Hinweise (nur bei Bedarf)**

1. „Fehlt“ erkennst du mit `array_key_exists($key, $input)` → dann `return null;`.
2. Sonst einfach `return filter_var($input[$key], ...);` – der Filter liefert selbst `false` oder den Wert.
3. Die Optionen: `['options' => ['min_range' => $min, 'max_range' => $max]]`.

**Bonus:** Optionales Kommentarfeld mit `FILTER_UNSAFE_RAW` lesen und geschützt ausgeben.

## Tests

```bash
php 03-module-06-php/06-filter-functions/tests/run-tests.php
```
