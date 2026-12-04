# Sitzung 3: HTTP-Wiederholung und PHP

**Dauer:** 90–120 Minuten · **Module:** 4 (Wiederholung), **5 (PHP-Einführung, Schwerpunkt)**, 6 (PHP: Dateizugriff und dynamische Webseiten, sofern Zeit bleibt)

In Sitzung 2 hast du gesehen, wie Browser und Server über HTTP miteinander sprechen. Heute wechseln wir auf die Seite des Servers: Wie verarbeitet er eine Anfrage, und wie erzeugt er mit PHP die Antwort?

## Lernziele

Nach dieser Sitzung kannst du …

- den vollständigen Ablauf einer HTTP-Kommunikation an einem Beispiel erklären, vom Absenden eines Formulars bis zur Darstellung der Antwort.
- PHP-Dateien im Terminal und über den PHP-Entwicklungsserver ausführen und erklären, warum der Browser keinen PHP-Code sieht.
- mit Variablen, Datentypen, Typumwandlung, Operatoren, Strings, Arrays, Bedingungen und Schleifen in PHP arbeiten.
- den Unterschied zwischen `==` und `===` erklären und bewusst einsetzen.
- Funktionen mit Typdeklarationen schreiben und den Gültigkeitsbereich von Variablen erklären.
- Code mit `require_once` auf mehrere Dateien verteilen.
- einfache Klassen schreiben sowie anonyme Funktionen, Callbacks und Closures einsetzen.
- Fehler mit Exceptions behandeln.
- HTML mit PHP dynamisch erzeugen und Ausgaben mit `htmlspecialchars()` schützen.

Modul 6 ist vollständig vorbereitet. Was heute nicht mehr passt, machen wir in Sitzung 4 weiter.

## Voraussetzungen

- Sitzung 1 und 2 (HTML, CSS, HTTP) sind besprochen.
- **PHP 8.0 oder neuer** ist installiert. Anleitung: [README von Sitzung 2](../session-02/README.md#php-installieren). Ohne lokale Installation geht auch Docker, siehe [unten](#alternative-docker).
- VS Code (empfohlen: Erweiterung **PHP Intelephense**), ein Terminal und ein Browser mit Developer Tools.
- Grundkenntnisse in Java helfen: Viele Konzepte (Bedingungen, Schleifen, Klassen, Exceptions) funktionieren ähnlich.

## Aufbau dieses Ordners

```text
session-03/
├── README.md                ← diese Datei
├── CURRICULUM.md            ← Themenübersicht und Lernfortschritt
├── index.php                ← Übersichtsseite mit allen Browser-Beispielen
├── router.php               ← Router für den PHP-Server (sperrt data/ und tests/)
├── tests/                   ← gemeinsame Test-Hilfen, Prüfskript für alle Beispiele
├── 01-http-recap/           ← HTTP-Wiederholung am Beispiel-Shop
├── 02-module-05-php/
│   ├── examples/            ← fertige, kommentierte Lernbeispiele
│   ├── exercises/           ← Übungen mit TODOs und Tests
│   └── practical-project/   ← Praxisprojekt Studierendenverwaltung
└── 03-module-06-php/        ← sechs unabhängige Lernblöcke
```

Es gibt drei Arten von Material, die du unterschiedlich verwendest:

| Art | Wo | Zustand | Was du tust |
| --- | --- | --- | --- |
| **Lernbeispiele** | `examples/`, nummerierte Dateien in den Modul-6-Blöcken | vollständig und lauffähig | lesen, vorhersagen, ausführen, verändern |
| **Übungen** | `exercises/`, `exercise/` in den Modul-6-Blöcken | Startcode mit `TODO`s | selbstständig lösen, mit Tests prüfen |
| **Praxisprojekt** | `practical-project/` | Gerüst mit `TODO`s | Schritt für Schritt eine kleine Anwendung bauen |

## Empfohlene Reihenfolge

| Nr. | Thema | Lernbeispiel | Übung | Priorität |
| --- | --- | --- | --- | --- |
| 1 | HTTP-Wiederholung | [01-http-recap](01-http-recap/README.md) | Erklärung des Beispiel-Shops | Kern |
| 2 | PHP-Einführung und Ausführung | [01-introduction/](02-module-05-php/examples/01-introduction/) | – | Kern |
| 3 | Variablen und Datentypen | [02](02-module-05-php/examples/02-variables-and-types.php) | [01 Profil](02-module-05-php/exercises/01-student-profile/README.md) | Kern |
| 4 | Typumwandlung, Operatoren, Vergleiche | [03](02-module-05-php/examples/03-type-casting.php), [04](02-module-05-php/examples/04-operators-and-comparisons.php) | [02 Vorhersage](02-module-05-php/exercises/02-predict-the-output/README.md) | Kern |
| 5 | Strings | [05](02-module-05-php/examples/05-strings.php) | [03 Strings](02-module-05-php/exercises/03-string-processing/README.md) | Kern |
| 6 | Arrays | [06](02-module-05-php/examples/06-arrays.php) | [04 Warenkorb](02-module-05-php/exercises/04-shopping-cart/README.md) | Kern |
| 7 | Bedingungen und Schleifen | [07](02-module-05-php/examples/07-conditions.php), [08](02-module-05-php/examples/08-loops.php) | [05 Prüfung](02-module-05-php/exercises/05-exam-results/README.md) | Kern |
| 8 | Funktionen und Scope | [09](02-module-05-php/examples/09-functions.php), [10](02-module-05-php/examples/10-variable-scope.php) | [06 Statistik](02-module-05-php/exercises/06-student-statistics/README.md) | Kern |
| 9 | Variablen prüfen, Konstanten | [11](02-module-05-php/examples/11-variable-checks-and-constants.php) | – | Kern |
| 10 | Dateien einbinden | [12](02-module-05-php/examples/12-file-inclusion/main.php) | [07 Refactoring](02-module-05-php/exercises/07-refactoring/README.md) | Zusatz |
| 11 | Objektorientierung | [13](02-module-05-php/examples/13-oop/01-classes-and-objects.php) | [08 Klasse](02-module-05-php/exercises/08-student-class/README.md) | Zusatz |
| 12 | Lambdas und Callbacks | [14](02-module-05-php/examples/14-anonymous-functions-and-callbacks.php) | [09 Sortieren](02-module-05-php/exercises/09-sorting-and-filtering/README.md) | Zusatz |
| 13 | Closures und `static` | [15](02-module-05-php/examples/15-closures.php), [16](02-module-05-php/examples/16-static-closures-and-dependency-injection.php) | [10 Zähler](02-module-05-php/exercises/10-independent-counters/README.md) | Fortgeschritten |
| 14 | Fehler und Exceptions | [17](02-module-05-php/examples/17-errors-and-exceptions/01-exceptions.php) | [11 Exceptions](02-module-05-php/exercises/11-exceptions/README.md) | Fortgeschritten |
| 15 | Dynamisches HTML | [18](02-module-05-php/examples/18-dynamic-html/index.php) | [Praxisprojekt](02-module-05-php/practical-project/README.md) | Kern |
| 16 | Modul 6, wenn Zeit bleibt | [03-module-06-php](03-module-06-php/README.md) | je Block eine Übung | Zusatz |

- **Kern** brauchst du für alles Weitere. Diese Themen haben in Sitzung 3 Vorrang.
- **Zusatz** vertieft die Grundlagen und wird bei Bedarf in Sitzung 4 fortgesetzt.
- **Fortgeschritten** ist für schnelle Fortschritte oder zur Wiederholung gedacht.

Eine Übersicht aller Themen mit Folienangaben und Lernfortschritt steht in [CURRICULUM.md](CURRICULUM.md).

## Ablauf der Sitzung

Niemand erwartet, dass alle Beispiele und Übungen in einer Sitzung fertig werden. Pro Thema gilt:

1. Konzept am kommentierten Beispiel verstehen.
2. Ergebnis **vorhersagen**.
3. Ausführen und vergleichen.
4. Beispiel verändern.
5. Passende Übung selbstständig lösen.

### Agenda für 90 Minuten

| Zeit | Block |
| --- | --- |
| 5 Min. | Setup prüfen: `php -v`, Server starten |
| 12 Min. | HTTP-Wiederholung |
| 8 Min. | PHP-Einführung (Beispiele 01) |
| 15 Min. | Variablen, Typumwandlung, Vergleiche (02–04), Übung 02 in Auszügen |
| 10 Min. | Strings und Arrays (05–06), Übung 01 |
| 10 Min. | Bedingungen und Schleifen (07–08), Übung 05 |
| 15 Min. | Funktionen, Scope, `isset`/`??`, Konstanten (09–11), Übung 06 beginnen |
| 10 Min. | Dynamisches HTML (18), Praxisprojekt Schritt 1–3 |
| 5 Min. | Abschluss und Lernfortschritt in CURRICULUM.md |

Themen 10–14 und Modul 6 folgen dann in Sitzung 4.

### Agenda für 120 Minuten

| Zeit | Block |
| --- | --- |
| 5 Min. | Setup prüfen |
| 12 Min. | HTTP-Wiederholung |
| 8 Min. | PHP-Einführung (Beispiele 01) |
| 15 Min. | Variablen, Typumwandlung, Vergleiche (02–04), Übung 02 |
| 10 Min. | Strings und Arrays (05–06), Übung 01 |
| 12 Min. | Bedingungen und Schleifen (07–08), Übung 05 |
| 15 Min. | Funktionen, Scope, Prüfungen, Konstanten (09–11), Übung 06 |
| 3 Min. | Pause |
| 5 Min. | Dateien einbinden (12) |
| 10 Min. | Objektorientierung (13) |
| 10 Min. | Lambdas, Callbacks, Closures im Überblick (14–16) |
| 5 Min. | Exceptions im Überblick (17) |
| 7 Min. | Dynamisches HTML (18) |
| 3 Min. | Abschluss und Lernfortschritt |

Übungen, die in der Sitzung nicht fertig werden, setzen wir in Sitzung 4 fort.

## Beispiele ausführen

Alle Befehle werden im Ordner **`sessionExercise/session-03`** ausgeführt:

```bash
cd sessionExercise/session-03
```

### PHP prüfen

```bash
php -v
```

Es muss `PHP 8.x` erscheinen.

### Im Terminal (CLI)

Die meisten Lernbeispiele und alle Modul-5-Übungen laufen im Terminal:

```bash
php 02-module-05-php/examples/02-variables-and-types.php
```

Eine Datei nur auf Syntaxfehler prüfen, ohne sie auszuführen:

```bash
php -l 02-module-05-php/examples/02-variables-and-types.php
```

### Im Browser (PHP-Entwicklungsserver)

Beispiele, die HTML erzeugen oder Formulare verarbeiten, brauchen eine echte HTTP-Anfrage. Starte dafür den eingebauten Server von PHP:

```bash
php -S localhost:8000 router.php
```

- Der Ordner, in dem du den Befehl ausführst, ist das **Wurzelverzeichnis** (Document Root). Deshalb unbedingt in `sessionExercise/session-03` starten.
- `router.php` sorgt dafür, dass Übungsdaten (`data/`), Tests (`tests/`) und versteckte Dateien **nicht** ausgeliefert werden (Antwort `403 Forbidden`). Starte den Server deshalb immer mit `router.php`.
- Das Terminal bleibt geöffnet und zeigt jede Anfrage als Log-Zeile.
- **Beenden:** `Strg` + `C` im Terminal.
- Der eingebaute Server ist nur für die **lokale Entwicklung** gedacht, nicht für den Betrieb im Internet.

Danach im Browser öffnen: <http://localhost:8000/>. Die Übersichtsseite verlinkt alle Browser-Beispiele.

| Bereich | Adresse |
| --- | --- |
| Übersicht | <http://localhost:8000/> |
| HTTP-Wiederholung | <http://localhost:8000/01-http-recap/combined-example.html> |
| Hello World | <http://localhost:8000/02-module-05-php/examples/01-introduction/01-hello-world.php> |
| PHP in HTML | <http://localhost:8000/02-module-05-php/examples/01-introduction/03-php-in-html.php> |
| Dateien einbinden | <http://localhost:8000/02-module-05-php/examples/12-file-inclusion/main.php> |
| Dynamisches HTML | <http://localhost:8000/02-module-05-php/examples/18-dynamic-html/> |
| Praxisprojekt | <http://localhost:8000/02-module-05-php/practical-project/> |
| Modul 6 | Adressen je Block in [03-module-06-php/README.md](03-module-06-php/README.md) |

> **Warum nicht Live Server?** Die VS-Code-Erweiterung Live Server liefert Dateien nur unverändert aus. Eine `.php`-Datei würde nie ausgeführt. PHP-Code muss **auf dem Server** laufen, bevor die Antwort an den Browser geht. Das erledigt `php -S` (oder später Apache bzw. nginx).

### Alternative: Docker

Ohne lokale PHP-Installation, aber mit laufendem Docker (siehe [Sitzung 2](../session-02/README.md#alternative-php-über-docker-ohne-lokale-installation)):

```bash
cd sessionExercise/session-03
docker run --rm -it -p 8000:8000 -v "$PWD":/app -w /app php:8.3-cli php -S 0.0.0.0:8000 router.php
docker run --rm -v "$PWD":/app -w /app php:8.3-cli php 02-module-05-php/examples/02-variables-and-types.php
```

## Tests ausführen

Die Tests brauchen keine zusätzlichen Programme. Sie zeigen pro Prüfung `[OK]` oder `[FEHLER]` mit erwartetem und erhaltenem Wert. Solange die `TODO`s offen sind, schlagen die Tests der Übungen **absichtlich** fehl. Ein `Parse error` oder `Fatal error` bedeutet dagegen einen Syntaxfehler im Code.

```bash
cd sessionExercise/session-03

# Alle Lernbeispiele prüfen (Syntax aller Dateien, Ausführung ohne Warnungen)
php tests/check-examples.php

# Übungen zu Modul 5 (alle oder eine bestimmte, z. B. 05)
php 02-module-05-php/exercises/tests/run-tests.php
php 02-module-05-php/exercises/tests/run-tests.php 05

# Praxisprojekt
php 02-module-05-php/practical-project/tests/run-tests.php

# Modul 6: Tests je Lernblock, z. B. Block 6.5
php 03-module-06-php/05-validation/tests/run-tests.php
```

Ändere die Testdateien nicht. Wenn ein Test fehlschlägt, liegt der Fehler im Code der Übung.

## Nicht Teil dieser Sitzung

Datenbanken, Sessions und Cookies, Authentifizierung, Composer und PHP-Frameworks kommen in späteren Sitzungen. Die Hausaufgabe zu dieser Sitzung wird erst **nach** der Sitzung festgelegt, passend zu dem, was wir geschafft haben.
