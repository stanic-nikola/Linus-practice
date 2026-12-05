# Curriculum und Lernfortschritt: Sitzung 3

Ordnet jedes Thema der Vorlesungen den Lernmaterialien zu und hält den tatsächlichen Lernfortschritt fest. Die Beobachtungen am Ende sind die Grundlage für die Hausaufgabe.

**Quellen (direkt geprüft):** `05-PHP-Einführung.pdf` (43 Folien), `06-PHP-File-und-DynHTML.pdf` (16 Folien). Folienangaben = Seitenzahl im PDF.

**Ausfüllen:** Nur ankreuzen, was in der Sitzung tatsächlich passiert ist. „Material bereit“ heißt nur, dass die Dateien existieren, nicht, dass das Thema behandelt wurde.

Legende der Fortschrittsspalten:

| Spalte | Bedeutung |
| --- | --- |
| **M** | Lernmaterial vorbereitet |
| **E** | im Mentoring erklärt |
| **V** | selbstständig verstanden (kann es ohne Hilfe erklären) |
| **Ü** | Übung selbstständig gelöst |
| **H** | Übung mit Hilfe gelöst |
| **W** | Wiederholung nötig |

Kästchen ankreuzen, indem `☐` durch `☒` ersetzt wird.

Abkürzungen: B = Lernbeispiel in `02-module-05-php/examples/`, Ü = Übung in `02-module-05-php/exercises/`.

---

## HTTP-Wiederholung (Modul 4)

| Thema | Material | Priorität | Dauer | M | E | V | W |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Gesamtablauf GET/POST, Request/Response, Header, Body, 303, Zustandslosigkeit, HTTPS | [01-http-recap](01-http-recap/README.md) | Kern | 10–15 Min. | ☒ | ☐ | ☐ | ☐ |

Begriffe, die der Student **nicht** selbstständig erklärt hat:

-

---

## Modul 5: PHP-Einführung

| Folien | Thema | Lernbeispiel | Übung | Priorität | Dauer | M | E | V | Ü | H | W |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1–5 | Einführung, Geschichte, Interpreter, Ablauf einer Anfrage, LAMP/WAMP | B 01/01, B 01/03 | – | Kern | 5 Min. | ☒ | ☐ | ☐ | – | – | ☐ |
| 6–9 | Syntax: Tags, Semikolon, Kommentare, `echo`/`print`, PHP in HTML, CLI vs. Server | B 01/02, B 01/03 | – | Kern | 5 Min. | ☒ | ☐ | ☐ | – | – | ☐ |
| 10–11 | Variablen, Datentypen, `var_dump()`, `gettype()`, dynamische Typisierung | B 02 | Ü 01 | Kern | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 12–13 | Implizite und explizite Typumwandlung, numerische Strings | B 03 | Ü 02 | Kern | 8 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 14–16 | Operatoren, `==`/`===`, `!=`/`!==`, Vergleichstabellen, PHP 8 | B 04 | Ü 02 | Kern | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 17–20 | Strings: Anführungszeichen, Interpolation, `.`/`.=`, String-Funktionen | B 05 | Ü 01, Ü 03 | Kern | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 21–22 | Arrays: indiziert, assoziativ, mehrdimensional, `unset()`, fehlende Schlüssel | B 06 | Ü 04 | Kern | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 23 | Bedingungen: `if`/`elseif`/`else`, Logik, Ternär | B 07 | Ü 05 | Kern | 8 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 23–24 | Schleifen: `for`, `while`, `do-while`, `foreach`, `break`, `continue` | B 08 | Ü 04, Ü 06 | Kern | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 31–32 | Funktionen: Parameter, Standardwerte, Typen, Referenzen, variable Argumente | B 09 | Ü 06 | Kern | 12 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 33 | Gültigkeitsbereich, `global`, `static` | B 10 | Ü 07 | Kern | 5 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 27–28 | `isset()`, `empty()`, `??`, `array_key_exists()`, `const`, `define()` | B 11 | Projekt | Kern | 8 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 25–26 | `include`, `require`, `*_once`, `__DIR__`, `include_path` | B 12 | Ü 07 | Zusatz | 8 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 29–30 | Klassen, Objekte, Konstruktor, Destruktor, Sichtbarkeit, `static`, `::`, `self`, `parent`, Vererbung | B 13/01, B 13/02 | Ü 08 | Zusatz | 15 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 34–37 | Lambdas, `callable`, Callbacks, `usort()`, Arrow Functions | B 14 | Ü 09 | Zusatz | 12 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 38–39 | Closures, `use` by value / by reference | B 15 | Ü 10 | Fortgeschritten | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 40–41 | `static` vs. Closure, Closure-Fabrik, Dependency Injection | B 16 | Ü 10 | Fortgeschritten | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 42–43 | Warnungen, Errors, Exceptions, eigene Klassen, `set_error_handler()`, `register_shutdown_function()` | B 17/01–03 | Ü 11 | Fortgeschritten | 12 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 7–8, 18 | Dynamisches HTML, `<?= ?>`, Listen, Tabellen, CSS-Klassen, `htmlspecialchars()` | B 18 | Praxisprojekt | Kern | 10 Min. | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |

Folie 2 (Themenübersicht) nennt auch Namespaces, Datenbanken, Passwort-API, Cookies und Sessions, Composer und Frameworks. Dazu enthält dieses PDF keine Folien. Diese Themen folgen mit späteren Vorlesungen.

### Übungen Modul 5

| Übung | Priorität | Dauer | Selbstständig | Mit Hilfe | Nicht bearbeitet |
| --- | --- | --- | --- | --- | --- |
| [01 Studierendenprofil](02-module-05-php/exercises/01-student-profile/README.md) | Kern | 10 Min. | ☐ | ☐ | ☐ |
| [02 Vorhersage](02-module-05-php/exercises/02-predict-the-output/README.md) | Kern | 15 Min. | ☐ | ☐ | ☐ |
| [03 Strings verarbeiten](02-module-05-php/exercises/03-string-processing/README.md) | Kern | 15 Min. | ☐ | ☐ | ☐ |
| [04 Warenkorb](02-module-05-php/exercises/04-shopping-cart/README.md) | Kern | 15–20 Min. | ☐ | ☐ | ☐ |
| [05 Prüfungsergebnisse](02-module-05-php/exercises/05-exam-results/README.md) | Kern | 15 Min. | ☐ | ☐ | ☐ |
| [06 Studierendenstatistik](02-module-05-php/exercises/06-student-statistics/README.md) | Kern | 20 Min. | ☐ | ☐ | ☐ |
| [07 Refactoring](02-module-05-php/exercises/07-refactoring/README.md) | Zusatz | 20 Min. | ☐ | ☐ | ☐ |
| [08 Klasse Student](02-module-05-php/exercises/08-student-class/README.md) | Zusatz | 20 Min. | ☐ | ☐ | ☐ |
| [09 Sortieren und Filtern](02-module-05-php/exercises/09-sorting-and-filtering/README.md) | Zusatz | 20 Min. | ☐ | ☐ | ☐ |
| [10 Unabhängige Zähler](02-module-05-php/exercises/10-independent-counters/README.md) | Fortgeschritten | 15–20 Min. | ☐ | ☐ | ☐ |
| [11 Exceptions](02-module-05-php/exercises/11-exceptions/README.md) | Fortgeschritten | 15–20 Min. | ☐ | ☐ | ☐ |

### Praxisprojekt Studierendenverwaltung

| Schritt | Inhalt | Selbstständig | Mit Hilfe | Offen |
| --- | --- | --- | --- | --- |
| 1 | Datenmodell | ☐ | ☐ | ☐ |
| 2 | Ausgabe mit Schleife | ☐ | ☐ | ☐ |
| 3 | Bestanden-Status | ☐ | ☐ | ☐ |
| 4 | Funktionen | ☐ | ☐ | ☐ |
| 5 | Statistik | ☐ | ☐ | ☐ |
| 6 | Dynamisches HTML | ☐ | ☐ | ☐ |
| 7 | CSS-Klassen | ☐ | ☐ | ☐ |
| 8 | Refactoring (optional) | ☐ | ☐ | ☐ |

---

## Modul 6: PHP-Dateizugriff und dynamische Webseiten

Jeder Block ist eigenständig. Status je Block: **offen**, **begonnen** oder **abgeschlossen**.

| Block | Folien | Thema | Material | Priorität | Dauer | Status | M | E | V | Ü | H | W |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 6.1 | 1–5 | Dateizugriff: `fopen`, `fread`, `fwrite`, `fclose`, Modi `r`/`w`/`a`, `file_get_contents`, `file_put_contents`, `htmlspecialchars` (Zusatz: JSON) | [01-file-access](03-module-06-php/01-file-access/README.md) | Kern | 25–30 Min. | offen | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6.2 | 6–9 | Statische vs. dynamische Seiten, HTML erzeugen, bedingte Ausgabe, Listen, Tabellen | [02-dynamic-html](03-module-06-php/02-dynamic-html/README.md) | Kern | 20–25 Min. | offen | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6.3 | 10–11 | GET-Formulare, `$_GET`, fehlende und unerwartete Parameter | [03-get-forms](03-module-06-php/03-get-forms/README.md) | Kern | 25–30 Min. | offen | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6.4 | 10–12 | POST-Formulare, `$_POST`, `REQUEST_METHOD`, Kodierungen, Query + Body | [04-post-forms](03-module-06-php/04-post-forms/README.md) | Kern | 25–30 Min. | offen | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6.5 | 13 | Serverseitige Validierung, Validierung vs. Casting vs. Escaping | [05-validation](03-module-06-php/05-validation/README.md) | Kern | 30 Min. | offen | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6.6 | 14–16 | `filter_input()`, `filter_var()`, `VALIDATE_*` vs. `SANITIZE_*`, `null`/`false`/Wert | [06-filter-functions](03-module-06-php/06-filter-functions/README.md) | Kern | 25–30 Min. | offen | ☒ | ☐ | ☐ | ☐ | ☐ | ☐ |

---

## Beobachtungen des Mentors

*Wird während oder direkt nach der Sitzung ausgefüllt.*

**Datum der Sitzung:**

**Tatsächliche Dauer:**

### Gut verstanden

-

### Brauchte Unterstützung

-

### Häufige Fehler

-

### Verbleibende Wissenslücken

-

### Bearbeitete Übungen

-

### Nicht behandelte Themen

-

### Empfohlener Einstieg für Sitzung 4

-
