# Praxisprojekt: Studierendenverwaltung

**Dauer:** etwa 30–45 Minuten (Schritte 1–7) · **Optional:** Schritt 8

Eine kleine PHP-Seite, die die Grundlagen aus Modul 5 verbindet: Arrays, Schleifen, Bedingungen, Funktionen, Konstanten und dynamisches HTML. Du baust sie Schritt für Schritt auf. Nach jedem Schritt lädst du die Seite neu und siehst das Ergebnis.

| Datei                              | Inhalt                                                         |
| ---------------------------------- | -------------------------------------------------------------- |
| [index.php](index.php)             | vorgegebene Daten, HTML-Gerüst, `TODO`s für Schritt 1–7        |
| [functions.php](functions.php)     | Funktionsgerüste mit Typdeklarationen und `TODO`s (Schritt 4–5) |
| [styles.css](styles.css)           | Grundlayout, `TODO`s für Schritt 7                             |
| [tests/run-tests.php](tests/run-tests.php) | automatische Tests                                     |

Die Anwendung braucht **keine** Formulare, Sessions, Dateien oder Datenbanken. Das kommt in Modul 6 und später.

## Anwendung starten

```bash
cd sessionExercise/session-03
php -S localhost:8000 router.php
```

Öffne <http://localhost:8000/02-module-05-php/practical-project/>. Beenden mit `Strg` + `C`.

> Live Server reicht hier nicht aus: Er liefert die `.php`-Datei nur unverändert aus, führt den PHP-Code aber nicht aus.

## Vorgegebene Daten

```php
$students = [
    ["name" => "Linus", "points" => 85],
    ["name" => "Anna", "points" => 92],
    ["name" => "Max", "points" => 40],
    ["name" => "Sarah", "points" => 65]
];
```

## Schritte

### Schritt 1 – Datenmodell

Verstehe den Aufbau des mehrdimensionalen assoziativen Arrays. Beantworte die Fragen im `TODO` in `index.php` und füge **testweise** eine fünfte Person hinzu. Entferne sie wieder, bevor du die Tests ausführst.

### Schritt 2 – Ausgabe

Gib in der Tabelle für jede Person Name und Punkte aus. Verwende eine `foreach`-Schleife und `htmlspecialchars()` für den Namen.

### Schritt 3 – Prüfungsstatus

Ergänze die Spalte „Status“. Bestanden hat, wer **mindestens 50 Punkte** hat. Schreibe die Bedingung zunächst direkt mit `if`/`else` in die Schleife.

### Schritt 4 – Funktionen

Setze `hasPassed()` und `getStatusLabel()` in `functions.php` um und ersetze die Logik aus Schritt 3 durch einen Aufruf von `getStatusLabel()`. Verwende die Konstante `PASSING_THRESHOLD` statt der Zahl 50.

### Schritt 5 – Statistik

Setze `countPassed()`, `countFailed()`, `calculateAverage()` und `calculatePassRate()` um. Berechne damit oben in `index.php`:

- Anzahl Studierende
- Anzahl bestanden
- Anzahl nicht bestanden
- Durchschnittspunkte
- Bestehensquote

### Schritt 6 – Dynamisches HTML

Zeige die Statistik **über** der Tabelle an (Bereich `<section class="statistics">`). Die Tabelle zeigt alle Studierenden.

### Schritt 7 – CSS

Gib jeder Tabellenzeile die Klasse `passed` oder `failed` und gestalte beide Klassen in `styles.css` unterschiedlich.

### Schritt 8 – Optionales Refactoring

Nur wenn Schritt 1–7 fertig sind:

- Verschiebe die Daten in eine Datei `data.php`, die das Array mit `return [...];` zurückgibt, und lade sie mit `$students = require __DIR__ . '/data.php';`.
- Führe eine Klasse `Student` ein (siehe [Übung 08](../exercises/08-student-class/README.md)).
- Schreibe `sortStudentsByPoints(array $students): array`, die mit `usort()` und einem Callback absteigend nach Punkten sortiert, und zeige die Tabelle sortiert an.
- Überprüfe deinen Code: Gibt es doppelte Logik, die du zusammenfassen kannst?

## Erwartete Ergebnisse

| Wert                | Erwartet |
| ------------------- | -------- |
| Anzahl Studierende  | 4        |
| Bestanden           | 3        |
| Nicht bestanden     | 1        |
| Durchschnittspunkte | 70.5     |
| Bestehensquote      | 75 %     |

Max (40 Punkte) hat als Einziger nicht bestanden.

## Tests ausführen

Öffne ein **zweites** Terminal (der Server darf weiterlaufen):

```bash
cd sessionExercise/session-03
php 02-module-05-php/practical-project/tests/run-tests.php
```

Jeder Test zeigt `[OK]` oder `[FEHLER]` mit dem erwarteten und dem erhaltenen Wert. Am Anfang schlagen die meisten Tests fehl, das ist normal. Ein `Parse error` oder `Fatal error` bedeutet dagegen, dass dein Code einen Syntaxfehler enthält.

## Akzeptanzkriterien

- [ ] Kein Name und keine Punktzahl steht fest im HTML, alles kommt aus `$students`.
- [ ] Die Logik steht in Funktionen in `functions.php`, nicht im HTML.
- [ ] Funktionen geben Werte mit `return` zurück und verwenden Typdeklarationen.
- [ ] Die Zahl 50 steht nur in der Konstante `PASSING_THRESHOLD`.
- [ ] Ein leeres Array führt nicht zu einem Fehler (keine Division durch 0).
- [ ] Namen werden mit `htmlspecialchars()` ausgegeben.
- [ ] Die Statistik steht über der Tabelle und zeigt die erwarteten Werte.
- [ ] Bestandene und nicht bestandene Zeilen sind farblich unterscheidbar.
- [ ] Die Seite zeigt keine Warnungen oder Fehler.
- [ ] Alle Tests (außer den optionalen aus Schritt 8) sind bestanden.
- [ ] Wenn du testweise eine fünfte Person hinzufügst, passen sich Tabelle und Statistik automatisch an.

## Passende Lernbeispiele

- [06-arrays.php](../examples/06-arrays.php), [08-loops.php](../examples/08-loops.php), [09-functions.php](../examples/09-functions.php)
- [11-variable-checks-and-constants.php](../examples/11-variable-checks-and-constants.php) (Konstanten)
- [18-dynamic-html/index.php](../examples/18-dynamic-html/index.php) (PHP in HTML, `htmlspecialchars()`, CSS-Klassen)
- [14-anonymous-functions-and-callbacks.php](../examples/14-anonymous-functions-and-callbacks.php) (für Schritt 8)
