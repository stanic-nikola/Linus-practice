# Block 6.3: GET-Formulare verarbeiten

**Folien:** 10–11 · **Dauer:** 25–30 Minuten (Beispiele 12, Übung 15) · **Priorität:** Kern

## Lernziele

Nach diesem Block kannst du …

- den Weg eines Formularwertes erklären: `name`-Attribut → URL mit Query-String → HTTP-Request → `$_GET`.
- die Rolle von `action` und `method="get"` im Formular beschreiben.
- Parameter aus `$_GET` lesen, ohne bei fehlenden Werten Warnungen zu erzeugen.
- Standardwerte setzen und unerwartete Eingaben (leer, Array, unbekannter Wert) abfangen.
- Ausgaben mit `htmlspecialchars()` schützen.

## Voraussetzungen

- Arrays, `??`, `is_string()`, `array_key_exists()`, Funktionen (Modul 5)
- **Kurz wiederholt aus Modul 4:** Bei GET hängt der Browser die Formulardaten als Query-String an die URL (`?name=Linus&level=beginner`). Der Request hat keinen Body. Sonderzeichen werden %-kodiert (Leerzeichen als `+` oder `%20`).

## Dateien

| Datei | Thema | Ausführen |
| ----- | ----- | --------- |
| [helpers.php](helpers.php) | `readQueryString()`: Parameter sicher lesen (fehlt, leer, Array) | wird eingebunden |
| [01-greeting.php](01-greeting.php) | Begrüßung: `$_GET`, Standardwert, Escaping, Anzeige des Query-Strings | Browser |
| [02-course-search.php](02-course-search.php) | Suche mit zwei Parametern, Whitelist, `stripos() !== false` | Browser |
| [exercise/](exercise/) | Übung: Produktfilter per GET | Browser |

## Ausführen

```bash
cd sessionExercise/session-03
php -S localhost:8000 router.php
```

- <http://localhost:8000/03-module-06-php/03-get-forms/01-greeting.php>
- <http://localhost:8000/03-module-06-php/03-get-forms/02-course-search.php>

Beide Seiten enthalten Links mit Test-URLs. Öffne dabei den **Network-Tab** der Developer Tools und vergleiche die Request-Line mit der Adresszeile.

## Erwartete Ergebnisse

| Aufruf | Ergebnis |
| ------ | -------- |
| `01-greeting.php` | `Hallo, Gast!` |
| `01-greeting.php?name=Linus` | `Hallo, Linus!` |
| `01-greeting.php?name[]=Linus` | `Hallo, Gast!` – ohne Warnung |
| `01-greeting.php?name=%3Cb%3ELinus%3C%2Fb%3E` | `<b>Linus</b>` erscheint als Text |
| `02-course-search.php?q=php` | 2 Treffer |
| `02-course-search.php?q=html` | 1 Treffer (Fundstelle an Position 0!) |
| `02-course-search.php?level=admin` | 5 Treffer, „Alle Niveaus“ |

## Häufige Fehler

- `name`-Attribut vergessen → das Feld wird nicht gesendet.
- `$_GET['name']` direkt lesen → `Warning: Undefined array key "name"`, wenn der Parameter fehlt.
- `trim($_GET['name'])` bei `?name[]=x` → `TypeError`, weil ein Array ankommt.
- `strpos(...) == false` oder `if (!strpos(...))` → ein Treffer an Position 0 gilt fälschlich als „nicht gefunden“.
- `$_GET['id'] === 5` → immer `false`, denn der Wert ist der String `"5"`.
- Sensible Daten per GET senden → sie stehen in der URL, im Verlauf und in Server-Logs.

## Übung: Produktfilter per GET

**Dateien:** [exercise/functions.php](exercise/functions.php), [exercise/index.php](exercise/index.php)
**Im Browser:** <http://localhost:8000/03-module-06-php/03-get-forms/exercise/>

Ein Auswahlfeld filtert eine Liste fiktiver Produkte nach Kategorie. Die Ergebnis-URL (z. B. `?category=audio`) lässt sich als Lesezeichen speichern.

1. Setze `readCategory()` und `filterProductsByCategory()` um und führe die Tests aus.
2. Ergänze in `index.php` TODO 1–4 (Parameter lesen, filtern, Formular, Liste).

**Akzeptanzkriterien**

- [ ] Das Formular verwendet `method="get"` und `name="category"`.
- [ ] `?category=audio` zeigt nur die zwei Audio-Produkte; die gewählte Option ist vorausgewählt.
- [ ] Fehlender, leerer, unbekannter oder als Array gesendeter Parameter zeigt alle Produkte – ohne Warnung.
- [ ] Produktnamen werden mit `htmlspecialchars()` ausgegeben.
- [ ] Alle Tests sind bestanden.

**Hinweise (nur bei Bedarf)**

1. `readCategory()`: Wert mit `?? null` holen, dann `is_string()` und `in_array(..., true)` prüfen.
2. `filterProductsByCategory()`: Leeres Ergebnis-Array anlegen, in `foreach` passende Produkte mit `$result[] = ...` anhängen. Dadurch ist es automatisch neu durchnummeriert.
3. Für `selected`: `<?= $value === $category ? 'selected' : '' ?>` wie in `02-course-search.php`.

**Bonus:** Höchstpreis-Filter `?maxPrice=50` (Funktionen in `functions.php` beschrieben, werden automatisch getestet).

## Tests

```bash
php 03-module-06-php/03-get-forms/tests/run-tests.php
```
