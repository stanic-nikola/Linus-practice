# Übung 07: Wiederverwendbare Funktionen (Refactoring)

**Priorität:** Zusatz · **Dauer:** etwa 20 Minuten · **Datei:** [exercise.php](exercise.php), neu anzulegen: `grade-functions.php`

## Aufgabe

[exercise.php](exercise.php) berechnet für drei Kurse die Anzahl der Teilnehmenden, den Durchschnitt und die Anzahl bestandener Prüfungen. Das Skript funktioniert, aber dieselbe Logik steht dreimal kopiert darin. Räume den Code auf:

1. **Doppelten Code finden:** Markiere in `exercise.php` mit Kommentaren, welche Zeilen sich wiederholen.
2. **Neue Datei anlegen:** Erstelle in diesem Ordner die Datei `grade-functions.php`.
3. **Funktionen schreiben** (in `grade-functions.php`, mit Typdeklarationen):

   | Funktion | Ergebnis |
   | -------- | -------- |
   | `calculateAverage(array $points): float` | Durchschnitt, bei leerem Array `0.0` |
   | `countPassed(array $points): int` | Anzahl der Werte ab 50 Punkten |
   | `formatCourseSummary(string $courseName, array $points): string` | die komplette Ausgabezeile **ohne** Zeilenumbruch, z. B. `Datenbanken: 3 Teilnehmende, Durchschnitt 60.0 Punkte, 2 bestanden` |

4. **Datei einbinden:** Lade `grade-functions.php` in `exercise.php` mit `require_once __DIR__ . '/grade-functions.php';`.
5. **Ersetzen:** Jeder der drei Blöcke schrumpft auf eine einzige `echo`-Zeile.

## Lernziel

- doppelten Code erkennen und in Funktionen auslagern
- Parameter und Rückgabewerte sinnvoll einsetzen
- Funktionen in einer eigenen Datei ablegen und mit `require_once` und `__DIR__` laden
- leere Arrays an **einer** Stelle korrekt behandeln

## Passende Lernbeispiele

- [09-functions.php](../../examples/09-functions.php)
- [12-file-inclusion/](../../examples/12-file-inclusion/)

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/07-refactoring/exercise.php
```

## Erwartete Ausgabe (vorher und nachher identisch)

```text
Web Engineering: 4 Teilnehmende, Durchschnitt 70.5 Punkte, 3 bestanden
Datenbanken: 3 Teilnehmende, Durchschnitt 60.0 Punkte, 2 bestanden
Mathematik: 0 Teilnehmende, Durchschnitt 0.0 Punkte, 0 bestanden
```

## Tests

Die Tests werden übersprungen, solange `grade-functions.php` noch nicht existiert.

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 07
```

## Akzeptanzkriterien

- [ ] Die Ausgabe ist nach dem Refactoring exakt dieselbe wie vorher.
- [ ] `exercise.php` enthält keine Schleifen mehr, nur noch Daten, `require_once` und drei `echo`-Zeilen.
- [ ] Die Prüfung auf ein leeres Array steht genau **einmal** im Code.
- [ ] `formatCourseSummary()` verwendet `calculateAverage()` und `countPassed()` wieder.
- [ ] Alle Tests der Gruppe `07` sind bestanden.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Was unterscheidet die drei Blöcke?</summary>

Nur zwei Dinge: der Kursname und das Array mit den Punkten. Genau das werden die Parameter deiner Funktion.
</details>

<details>
<summary>Tipp 2: Warum __DIR__?</summary>

Ein relativer Pfad wie `'grade-functions.php'` wird vom **aktuellen Arbeitsverzeichnis** des Terminals aus gesucht, nicht vom Ordner der Datei. Da du das Skript aus `sessionExercise/session-03` startest, würde PHP die Datei dort nicht finden. `__DIR__` ist immer der Ordner der aktuellen Datei.
</details>

## Bonus (optional)

1. Lege die Bestehensgrenze `50` als Konstante `PASSING_THRESHOLD` in `grade-functions.php` an.
2. Lege alle Kurse in einem assoziativen Array ab (`'Web Engineering' => [85, 92, 40, 65], ...`) und erzeuge die Ausgabe mit **einer** `foreach`-Schleife.
3. Was passiert, wenn du `grade-functions.php` zweimal mit `require` statt `require_once` lädst? Probiere es aus.
