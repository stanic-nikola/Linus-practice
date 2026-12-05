# Übung 06: Studierendenstatistik

**Priorität:** Kern · **Dauer:** etwa 20 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Fünf Studierende stehen mit Name und Punktzahl in einem mehrdimensionalen Array. Gib alle aus und berechne eine kleine Statistik: Anzahl, Anzahl bestanden, höchste Punktzahl und Durchschnitt. Die Logik steht in Funktionen in [functions.php](functions.php).

## Lernziel

- assoziative und mehrdimensionale Arrays lesen (`$students[3]['points']`)
- mit `foreach` über Datensätze laufen
- Zähler, Summen und Maximalwerte in Schleifen berechnen
- Logik in Funktionen mit Parametern und Rückgabewerten auslagern
- leere Arrays sicher behandeln

## Passende Lernbeispiele

- [06-arrays.php](../../examples/06-arrays.php)
- [08-loops.php](../../examples/08-loops.php)
- [09-functions.php](../../examples/09-functions.php)
- [11-variable-checks-and-constants.php](../../examples/11-variable-checks-and-constants.php) (Konstanten)

## Beispieldaten

```php
$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
    ['name' => 'Tom', 'points' => 50],
];
```

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/06-student-statistics/exercise.php
```

## Erwartete Ausgabe

```text
Linus: 85 Punkte (bestanden)
Anna: 92 Punkte (bestanden)
Max: 40 Punkte (nicht bestanden)
Sarah: 65 Punkte (bestanden)
Tom: 50 Punkte (bestanden)
Anzahl Studierende: 5
Bestanden: 4
Höchste Punktzahl: 92
Durchschnitt: 66.4
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 06
```

## Akzeptanzkriterien

- [ ] Die Ausgabe stimmt mit der erwarteten Ausgabe überein.
- [ ] Alle Tests der Gruppe `06` sind bestanden.
- [ ] Kein Name und keine Punktzahl steht fest im Ausgabe-Code, alles kommt aus `$students`.
- [ ] Statt der Zahl `50` wird die Konstante `PASSING_THRESHOLD` verwendet.
- [ ] Bei einem leeren Array liefern die Funktionen `0`, `null` bzw. `0.0`, ohne Fehler.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Zugriff in der Schleife</summary>

```php
foreach ($students as $student) {
    // $student ist z. B. ['name' => 'Linus', 'points' => 85]
    // $student['points'] ist dann 85
}
```
</details>

<details>
<summary>Tipp 2: Wiederverwendung</summary>

`formatStudentLine()` muss wissen, ob jemand bestanden hat. Du kannst dafür eine kleine Hilfsfunktion `hasPassed(int $points): bool` schreiben und sie auch in `countPassed()` verwenden.
</details>

## Bonus (optional)

1. Ergänze `findBestStudent(array $students): ?array`, die den ganzen Datensatz der besten Person zurückgibt (nicht nur die Punkte).
2. Ergänze `calculatePassRate(array $students): float` (Bestehensquote in Prozent, leeres Array → `0.0`).
3. Füge testweise eine sechste Person hinzu. Passt sich alles automatisch an?
