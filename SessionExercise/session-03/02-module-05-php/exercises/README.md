# Modul 5: Übungen

Diese Übungen bearbeitest du **in der Sitzung**, gemeinsam oder selbstständig, jeweils direkt nach dem passenden Lernbeispiel. Sie sind keine Hausaufgabe. Niemand erwartet, dass alle elf Übungen in einer Sitzung fertig werden.

Jede Übung hat einen eigenen Ordner mit einer `README.md` (Aufgabe, erwartete Ausgabe, Akzeptanzkriterien, Tipps, Bonus) und Startdateien mit `TODO`-Kommentaren.

## Priorität

- **Kern:** Grundlagen, die du für alles Weitere brauchst. Zuerst bearbeiten.
- **Zusatz:** vertieft die Grundlagen (Funktionen auslagern, Klassen, Callbacks).
- **Fortgeschritten:** Closures und Exceptions. Gut für schnelle Fortschritte oder zur Wiederholung.

## Übersicht

| Nr. | Übung | Themen | Priorität | Dauer | Lernbeispiel | Tests |
| --- | ----- | ------ | --------- | ----- | ------------ | ----- |
| 01 | [Studierendenprofil](01-student-profile/README.md) | Variablen, Datentypen, Verkettung, Interpolation | Kern | 10 Min. | [02](../examples/02-variables-and-types.php), [05](../examples/05-strings.php) | – |
| 02 | [Vorhersage](02-predict-the-output/README.md) | Casting, Operatoren, `==`/`===`, Logik | Kern | 15 Min. | [03](../examples/03-type-casting.php), [04](../examples/04-operators-and-comparisons.php) | – |
| 03 | [Strings verarbeiten](03-string-processing/README.md) | `trim`, `strtolower`, `str_replace`, `strpos`, `strlen` | Kern | 15 Min. | [05](../examples/05-strings.php) | `03` |
| 04 | [Warenkorb](04-shopping-cart/README.md) | indizierte Arrays, Schleifen, Arithmetik | Kern | 15–20 Min. | [06](../examples/06-arrays.php), [08](../examples/08-loops.php) | `04` |
| 05 | [Prüfungsergebnisse](05-exam-results/README.md) | `if`/`elseif`/`else`, Grenzfälle | Kern | 15 Min. | [07](../examples/07-conditions.php) | `05` |
| 06 | [Studierendenstatistik](06-student-statistics/README.md) | mehrdimensionale Arrays, Schleifen, Funktionen | Kern | 20 Min. | [06](../examples/06-arrays.php), [08](../examples/08-loops.php), [09](../examples/09-functions.php) | `06` |
| 07 | [Refactoring](07-refactoring/README.md) | Funktionen auslagern, `require_once`, leere Arrays | Zusatz | 20 Min. | [09](../examples/09-functions.php), [12](../examples/12-file-inclusion/) | `07` |
| 08 | [Klasse Student](08-student-class/README.md) | Klassen, `private`, Konstruktor, Getter | Zusatz | 20 Min. | [13](../examples/13-oop/01-classes-and-objects.php) | `08` |
| 09 | [Sortieren und Filtern](09-sorting-and-filtering/README.md) | anonyme Funktionen, Callbacks, `usort` | Zusatz | 20 Min. | [14](../examples/14-anonymous-functions-and-callbacks.php) | `09` |
| 10 | [Unabhängige Zähler](10-independent-counters/README.md) | `static`, Closures, `use (&$x)`, Closure-Fabrik | Fortgeschritten | 15–20 Min. | [15](../examples/15-closures.php), [16](../examples/16-static-closures-and-dependency-injection.php) | `10` |
| 11 | [Exceptions](11-exceptions/README.md) | `throw`, `try`/`catch`, Validierung | Fortgeschritten | 15–20 Min. | [17](../examples/17-errors-and-exceptions/01-exceptions.php) | `11` |

Im Anschluss an die Kernübungen verbindet das [Praxisprojekt Studierendenverwaltung](../practical-project/README.md) alles in einer kleinen Webseite.

## Ausführen

Alle Übungen laufen im Terminal. Führe die Befehle im Ordner `sessionExercise/session-03` aus:

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/05-exam-results/exercise.php
```

Syntax prüfen, ohne das Skript auszuführen:

```bash
php -l 02-module-05-php/exercises/05-exam-results/functions.php
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php        # alle Übungen
php 02-module-05-php/exercises/tests/run-tests.php 05     # nur Übung 05
```

- `[OK]` bedeutet: Der Test ist bestanden.
- `[FEHLER]` zeigt den erwarteten und den erhaltenen Wert. Solange die `TODO`s offen sind, ist das **normal**.
- `[--] übersprungen` betrifft optionale Bonusaufgaben, die du noch nicht angelegt hast.
- `Parse error` oder `Fatal error` bedeutet dagegen: Im Code steckt ein Syntaxfehler. Prüfe die Datei mit `php -l`.

Ändere die Testdatei nicht. Wenn ein Test fehlschlägt, liegt der Fehler in deinem Code.

## Arbeitsweise

1. Lies die README der Übung.
2. Schreibe Vorhersagen als Kommentar, **bevor** du ausführst.
3. Bearbeite die `TODO`s der Reihe nach und führe die Datei nach jedem Schritt aus.
4. Vergleiche mit der erwarteten Ausgabe und lass die Tests laufen.
5. Lies die Tipps erst, wenn du wirklich nicht weiterkommst.
