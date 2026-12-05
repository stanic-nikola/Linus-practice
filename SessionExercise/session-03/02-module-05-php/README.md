# Modul 5: PHP-Einführung

**Vorlesung:** `05-PHP-Einführung.pdf` (43 Folien) · **Dauer in der Sitzung:** etwa 60–80 Minuten

In der HTTP-Wiederholung hast du gesehen, was der Browser an den Server schickt. In diesem Modul geht es um die andere Seite: Was macht der Server mit der Anfrage, und wie erzeugt er mit PHP eine Antwort?

Dieser Ordner enthält drei Arten von Material:

| Ordner | Was ist das? | Wie arbeitest du damit? |
| ------ | ------------ | ----------------------- |
| [examples/](examples/) | **Fertige Lernbeispiele.** Vollständig, lauffähig und ausführlich kommentiert. | Lesen, Ergebnis vorhersagen, ausführen, verändern. |
| [exercises/](exercises/README.md) | **Übungen** mit Startcode und `TODO`s. | Selbstständig lösen, mit Tests prüfen. |
| [practical-project/](practical-project/README.md) | **Praxisprojekt Studierendenverwaltung.** Verbindet alle Grundlagen. | Schritt für Schritt umsetzen. |

## So arbeitest du mit einem Lernbeispiel

1. Lies die Kommentare und den Code eines Abschnitts.
2. **Sage voraus**, was ausgegeben wird. Schreib deine Vermutung kurz auf.
3. Führe die Datei aus und vergleiche mit der Vorhersage und den Kommentaren „Erwartete Ausgabe“.
4. Beantworte die **Frage** am Ende der Datei.
5. Bearbeite **Probiere aus**: Verändere den Code und beobachte, was passiert.
6. Löse danach die passende Übung selbstständig.

Die Beispiele kannst du jederzeit verändern. Wenn etwas kaputtgeht, stellst du den Originalzustand mit Git wieder her:

```bash
git restore sessionExercise/session-03/02-module-05-php/examples/<datei>.php
```

## Ausführen

Alle Befehle werden im Ordner `sessionExercise/session-03` ausgeführt.

**Terminal (CLI):**

```bash
php 02-module-05-php/examples/02-variables-and-types.php
```

**Browser:** Server starten und die URL aus der Tabelle öffnen. Beenden mit `Strg` + `C`.

```bash
php -S localhost:8000 router.php
```

Die meisten Beispiele sind für das Terminal gedacht. Im Browser zeigen sie ihre Ausgabe als reinen Text an. Die Beispiele 01, 03, 12 und 18 erzeugen HTML und sind für den Browser gedacht.

## Lernbeispiele

Die Reihenfolge folgt der empfohlenen Lernreihenfolge. Sie weicht an einer Stelle von der Vorlesung ab: **Funktionen (09–11) kommen vor Klassen (13)**, weil Methoden nichts anderes sind als Funktionen in einer Klasse.

| Nr. | Datei | Thema | Folien | Ausführen | Übung |
| --- | ----- | ----- | ------ | --------- | ----- |
| 01 | [01-introduction/01-hello-world.php](examples/01-introduction/01-hello-world.php) | Geschichte, Ablauf einer Anfrage, Hello World | 2–5, 8 | Browser¹ | – |
| 01 | [01-introduction/02-syntax-echo-print.php](examples/01-introduction/02-syntax-echo-print.php) | Tags, Semikolon, Kommentare, `echo`, `print`, CLI | 6, 9 | CLI | – |
| 01 | [01-introduction/03-php-in-html.php](examples/01-introduction/03-php-in-html.php) | PHP in HTML, statisch vs. dynamisch, LAMP, Live Server | 4, 7–8 | Browser¹ | – |
| 02 | [02-variables-and-types.php](examples/02-variables-and-types.php) | Variablen, alle Datentypen, `var_dump()`, `gettype()` | 10–11 | CLI | 01 |
| 03 | [03-type-casting.php](examples/03-type-casting.php) | implizite und explizite Typumwandlung, numerische Strings | 12–13 | CLI | 02 |
| 04 | [04-operators-and-comparisons.php](examples/04-operators-and-comparisons.php) | Operatoren, `==`/`===`, `!=`/`!==`, Logik, PHP 8 | 14–16 | CLI | 02 |
| 05 | [05-strings.php](examples/05-strings.php) | Anführungszeichen, Interpolation, `.`, `.=`, String-Funktionen | 17–20 | CLI | 01, 03 |
| 06 | [06-arrays.php](examples/06-arrays.php) | indizierte, assoziative, mehrdimensionale Arrays | 21–22 | CLI | 04 |
| 07 | [07-conditions.php](examples/07-conditions.php) | `if`, `elseif`, `else`, Logik, Ternär-Operator | 23 | CLI | 05 |
| 08 | [08-loops.php](examples/08-loops.php) | `for`, `while`, `do-while`, `foreach`, `break`, `continue` | 23–24 | CLI | 04, 06 |
| 09 | [09-functions.php](examples/09-functions.php) | Funktionen, Typen, Referenzen, variable Argumente | 31–32 | CLI | 06, 07 |
| 10 | [10-variable-scope.php](examples/10-variable-scope.php) | Scope, `global`, `static` | 33 | CLI | 07 |
| 11 | [11-variable-checks-and-constants.php](examples/11-variable-checks-and-constants.php) | `isset()`, `empty()`, `??`, `const`, `define()` | 27–28 | CLI | 02 |
| 12 | [12-file-inclusion/main.php](examples/12-file-inclusion/main.php) | `include`, `require`, `*_once`, `__DIR__` | 25–26 | Browser¹ | 07 |
| 12 | [12-file-inclusion/missing-file-demo.php](examples/12-file-inclusion/missing-file-demo.php) | fehlende Dateien (**Fehler absichtlich**) | 25 | CLI | – |
| 13 | [13-oop/01-classes-and-objects.php](examples/13-oop/01-classes-and-objects.php) | Klassen, Objekte, Konstruktor, Destruktor, `$this`, `->` | 29–30 | CLI | 08 |
| 13 | [13-oop/02-static-and-inheritance.php](examples/13-oop/02-static-and-inheritance.php) | `static`, `::`, `self::`, `parent::`, Vererbung, `protected` | 29–30 | CLI | 08 |
| 14 | [14-anonymous-functions-and-callbacks.php](examples/14-anonymous-functions-and-callbacks.php) | Lambdas, `callable`, Callbacks, `usort()`, Arrow Functions | 34–37 | CLI | 09 |
| 15 | [15-closures.php](examples/15-closures.php) | Closures, `use`, by value / by reference | 38–39 | CLI | 10 |
| 16 | [16-static-closures-and-dependency-injection.php](examples/16-static-closures-and-dependency-injection.php) | `static` vs. Closure, Closure-Fabrik, Dependency Injection | 40–41 | CLI | 10 |
| 17 | [17-errors-and-exceptions/01-exceptions.php](examples/17-errors-and-exceptions/01-exceptions.php) | Warnung, Error, Exception, `try`/`catch`/`throw`, eigene Klassen | 42 | CLI | 11 |
| 17 | [17-errors-and-exceptions/02-error-handlers.php](examples/17-errors-and-exceptions/02-error-handlers.php) | `set_error_handler()`, `ErrorException`, `register_shutdown_function()` | 43 | CLI | 11 |
| 17 | [17-errors-and-exceptions/03-fatal-error-demo.php](examples/17-errors-and-exceptions/03-fatal-error-demo.php) | nicht gefangener Fehler (**Fehler absichtlich**) | 43 | CLI | – |
| 18 | [18-dynamic-html/index.php](examples/18-dynamic-html/index.php) | dynamisches HTML, `<?= ?>`, Listen, Tabellen, CSS-Klassen, `htmlspecialchars()` | 7–8, 18 | Browser¹ | Projekt |

¹ Browser-URL: `http://localhost:8000/02-module-05-php/examples/` + Pfad aus der Tabelle, z. B. <http://localhost:8000/02-module-05-php/examples/18-dynamic-html/>. Im Terminal laufen diese Dateien auch, dann siehst du das erzeugte HTML als Text.

Die Übungsnummern beziehen sich auf [exercises/](exercises/README.md).

## Modernes PHP und die Folien

Einige Folien zeigen Verhalten älterer PHP-Versionen. Die Lernbeispiele laufen mit **PHP 8** (geprüft mit 8.3 und 8.5) und weisen an der jeweiligen Stelle auf Unterschiede hin:

| Folie | Aussage auf der Folie | PHP 8 | Beispiel |
| ----- | --------------------- | ----- | -------- |
| 3 | „PHP: Hypertext Processor“ | offiziell „Hypertext **Pre**processor“ | 01 |
| 10 | `$foo += 5;` ohne Startwert ergibt 5 | ergibt 5, aber mit `Warning: Undefined variable` | 02 |
| 11 | `resource` am Beispiel `mysql_connect()` | `mysql_*` gibt es seit PHP 7 nicht mehr, wir zeigen `fopen()` | 02 |
| 12 | `'10 Mann' + $foo` ergibt 18 | ergibt 18, aber mit `Warning: A non-numeric value`; `'Mann' + 1` wirft `TypeError` | 03 |
| 12 | `$foo += array()` ist ein FATAL ERROR | `TypeError`, kann mit `try`/`catch` gefangen werden | 03 |
| 13 | `(double)`, `(boolean)` | veraltet seit PHP 8.5, besser `(float)`, `(bool)` | 03 |
| 13 | `(string) array()` ist ein ERROR | ergibt `"Array"` mit Warnung | 03 |
| 14–15 | `'php' == 0` und `'' == 0` sind `true` | seit PHP 8 `false` | 04 |
| 21 | fehlende Array-Indizes geben keine Warnung | `Warning: Undefined array key` | 06 |
| 27 | `empty('0.0')` ist `true` | `false`, nur `'0'` gilt als leer | 11 |
| 29 | Eigenschaften ohne Typ | typisierte Eigenschaften seit PHP 7.4 | 13 |
| 30 | `self::name`, `parent::name` | statische Eigenschaften mit `$`: `self::$name` | 13 |
| 31 | Funktionen sind nicht typsicher | Typdeklarationen für Parameter und Rückgabe; ohne `strict_types` wandelt PHP passende Werte um | 09 |
| 32 | `func_get_args()` | funktioniert weiter; modern: variadische Parameter `...$values` | 09 |
| 43 | Fatal Errors mit `register_shutdown_function()` abfangen | viele Fehler sind seit PHP 7 `Error`-Objekte (fangbar); echte Fatal Errors bleiben unfangbar | 17 |

**Zusätzlich zur Vorlesung** (modernes PHP, als solches gekennzeichnet): Arrow Functions `fn`, `str_contains()`, Constructor Property Promotion, `declare(strict_types=1)`, `Throwable`-Hierarchie.

## Alle Beispiele prüfen

Prüft die Syntax aller PHP-Dateien der Sitzung und führt jedes Lernbeispiel aus. Keine Warnungen außer bei den beiden absichtlichen Fehlerbeispielen:

```bash
php tests/check-examples.php
```
