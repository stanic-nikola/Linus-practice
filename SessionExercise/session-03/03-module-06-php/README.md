# Modul 6: PHP – Dateizugriff und dynamische Webseiten

**Vorlesung:** `06-PHP-File-und-DynHTML.pdf` (16 Folien) · **Gesamtdauer:** etwa 2,5–3 Stunden, verteilt auf mehrere Sitzungen

Modul 6 ist in **sechs unabhängige Lernblöcke** aufgeteilt. Jeder Block hat eine eigene README, fertige Lernbeispiele, eine kleine Übung und eigene Tests. Du kannst nach jedem Block aufhören und in der nächsten Sitzung beim nächsten Block weitermachen.

| Block | Ordner | Thema | Folien | Dauer | Priorität |
| ----- | ------ | ----- | ------ | ----- | --------- |
| 6.1 | [01-file-access/](01-file-access/README.md) | Dateien lesen, schreiben, anhängen | 1–5 | 25–30 Min. | Kern |
| 6.2 | [02-dynamic-html/](02-dynamic-html/README.md) | Statische vs. dynamische Seiten, HTML aus Daten | 6–9 | 20–25 Min. | Kern |
| 6.3 | [03-get-forms/](03-get-forms/README.md) | GET-Formulare und `$_GET` | 10–11 | 25–30 Min. | Kern |
| 6.4 | [04-post-forms/](04-post-forms/README.md) | POST-Formulare und `$_POST` | 10–12 | 25–30 Min. | Kern |
| 6.5 | [05-validation/](05-validation/README.md) | Serverseitige Validierung | 13 | 30 Min. | Kern |
| 6.6 | [06-filter-functions/](06-filter-functions/README.md) | `filter_input()` und `filter_var()` | 14–16 | 25–30 Min. | Kern (Übungs-Bonus: Zusatz) |

Die Dauer umfasst Lernbeispiele **und** Übung. Ohne Übung reicht jeweils etwa die Hälfte.

## Empfohlene Reihenfolge und Haltepunkte

1. **6.2 → 6.3 → 6.4** bauen direkt aufeinander auf und schließen an das HTTP-Wissen aus Modul 4 an.
2. **6.5 → 6.6** gehören inhaltlich zusammen (erst von Hand prüfen, dann mit Filtern).
3. **6.1** (Dateien) ist unabhängig und kann jederzeit eingeschoben werden. Die Reihenfolge der Vorlesung (6.1 zuerst) funktioniert ebenso.

Gute Haltepunkte sind **nach jedem Block**. Wenn die Zeit knapp ist: Lernbeispiele gemeinsam besprechen und die Übung des Blocks in der nächsten Sitzung lösen.

## Voraussetzungen

- Modul 5 (PHP-Grundlagen), vor allem: Arrays, `foreach`, Funktionen, `isset()`/`??`, `htmlspecialchars()` (siehe [../02-module-05-php/](../02-module-05-php/))
- Modul 4 (HTTP): Request-Line, Header, Body, GET vs. POST (siehe [../01-http-recap/](../01-http-recap/))
- PHP 8.0 oder neuer (`php -v`)

## Server starten

Alle Browser-Beispiele laufen über den PHP-Entwicklungsserver. Starte ihn im Ordner **`sessionExercise/session-03`** (nicht in diesem Unterordner!):

```bash
cd sessionExercise/session-03
php -S localhost:8000 router.php
```

- `router.php` sperrt die Ordner `data/` und `tests/` sowie versteckte Dateien (`403 Forbidden`). Ohne Router wären z. B. die Übungsdaten aus Block 6.1 direkt im Browser abrufbar.
- Beenden mit `Strg` + `C`.
- Der eingebaute Server ist **nur für die lokale Entwicklung** gedacht, nicht für den Betrieb im Internet.

Adressen: `http://localhost:8000/03-module-06-php/<block>/<datei>`, zum Beispiel <http://localhost:8000/03-module-06-php/03-get-forms/01-greeting.php>. Die genauen Adressen stehen in den READMEs der Blöcke.

CLI-Beispiele (reine Textausgabe) startest du ebenfalls aus `sessionExercise/session-03`:

```bash
php 03-module-06-php/06-filter-functions/01-filter-var-basics.php
```

## Tests ausführen

Jeder Block hat eigene Tests (im Ordner `sessionExercise/session-03`):

```bash
php 03-module-06-php/01-file-access/tests/run-tests.php
php 03-module-06-php/02-dynamic-html/tests/run-tests.php
php 03-module-06-php/03-get-forms/tests/run-tests.php
php 03-module-06-php/04-post-forms/tests/run-tests.php
php 03-module-06-php/05-validation/tests/run-tests.php
php 03-module-06-php/06-filter-functions/tests/run-tests.php
```

- **Teil A** prüft die fertigen Lernbeispiele und ist sofort grün.
- **Teil B** prüft die Übung. Solange die `TODO`s offen sind, schlägt Teil B fehl. Das ist gewollt und **kein** Fehler in deiner Installation.
- Ein echter Fehler wäre z. B. `Parse error` oder `Failed opening required` – dann stimmt etwas mit einer Datei oder einem Pfad nicht.

Ohne lokale PHP-Installation geht es auch mit Docker (siehe [README von Sitzung 2](../../session-02/README.md#alternative-php-über-docker-ohne-lokale-installation)):

```bash
docker run --rm -v "$PWD":/app -w /app php:8.3-cli php 03-module-06-php/03-get-forms/tests/run-tests.php
```

## Modernes PHP vs. Folien

Einige Folien zeigen ältere Schreibweisen. Die Lernbeispiele verwenden das Verhalten von PHP 8:

| Folie | Aussage auf der Folie | In PHP 8 |
| ----- | --------------------- | -------- |
| 2 | `fopen()` liefert eine `resource` | Stimmt weiterhin für Dateien. Bei fehlender Datei gibt es **zusätzlich** eine Warnung → vorher `file_exists()` prüfen. |
| 3 | `fread($handle, $length)` | `$length` muss größer als 0 sein, sonst `ValueError` (Stolperfalle bei leeren Dateien). |
| 11 | `$_GET['id'] // 5` | Der Wert ist der **String** `"5"`, kein int. Mit `?id[]=5` wird es sogar ein Array. |
| 15 | `if (! filter_input(..., FILTER_VALIDATE_EMAIL))` | Funktioniert für E-Mails, ist bei Zahlen aber gefährlich (`0` ist „falsy“). Besser immer `=== null` / `=== false`. |
| 16 | `FILTER_UNSAFE_RAW` | Unverändert gültig. **`FILTER_SANITIZE_STRING`** (in älteren Tutorials verbreitet) ist seit PHP 8.1 veraltet → `htmlspecialchars()` bei der Ausgabe verwenden. |
| 9 | Daten aus der Datenbank | Datenbanken folgen in einer späteren Sitzung. Hier kommen die Daten aus Arrays bzw. Dateien. |

## Zusatz (über die Vorlesung hinaus)

- JSON-Dateien als einfacher Speicher: [01-file-access/04-json-storage.php](01-file-access/04-json-storage.php)
- Alternative Syntax für Vorlagen (`foreach (...):` … `endforeach;`): [02-dynamic-html/03-course-catalog.php](02-dynamic-html/03-course-catalog.php)
- Zustandslosigkeit und versteckte Felder: [04-post-forms/04-stateless-requests.php](04-post-forms/04-stateless-requests.php)
