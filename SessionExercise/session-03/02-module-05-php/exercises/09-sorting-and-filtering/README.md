# Übung 09: Sortieren und Filtern mit Callbacks

**Priorität:** Zusatz · **Dauer:** etwa 20 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Sortiere eine Liste von Studierenden nach Punkten und nach Namen und filtere sie nach frei wählbaren Bedingungen. Die Bedingung übergibst du jeweils als **Callback**, also als Funktion in einer Variable oder als anonyme Funktion direkt beim Aufruf.

| Funktion                                            | Aufgabe                                   |
| --------------------------------------------------- | ----------------------------------------- |
| `sortByPointsDescending(array $students): array`    | beste Person zuerst (`usort()`)           |
| `sortByName(array $students): array`                | alphabetisch (`usort()`)                  |
| `filterStudents(array $students, callable $condition): array` | nur Datensätze, für die `$condition` `true` liefert |
| `getNames(array $students): array`                  | nur die Namen                             |

## Lernziel

- anonyme Funktionen schreiben und in Variablen speichern
- Funktionen als Argumente übergeben (Typ `callable`)
- `usort()` mit einem Vergleichs-Callback und dem Operator `<=>` verwenden
- eine eigene Funktion schreiben, die einen Callback aufruft
- erklären, warum Callbacks Verhalten austauschbar machen

## Passende Lernbeispiele

- [14-anonymous-functions-and-callbacks.php](../../examples/14-anonymous-functions-and-callbacks.php)
- [09-functions.php](../../examples/09-functions.php) (Call-by-Value)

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
php 02-module-05-php/exercises/09-sorting-and-filtering/exercise.php
```

## Erwartete Ausgabe

```text
Original:          Linus, Anna, Max, Sarah, Tom
Nach Punkten:      Anna, Linus, Sarah, Tom, Max
Nach Namen:        Anna, Linus, Max, Sarah, Tom
Bestanden:         Linus, Anna, Sarah, Tom
Mindestens 80:     Linus, Anna
Bestanden, sortiert: Anna, Linus, Sarah, Tom
Original danach:   Linus, Anna, Max, Sarah, Tom
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 09
```

## Akzeptanzkriterien

- [ ] Die Ausgabe stimmt mit der erwarteten Ausgabe überein.
- [ ] Alle Tests der Gruppe `09` sind bestanden.
- [ ] `filterStudents()` enthält **keine** feste Bedingung. Die Bedingung kommt immer von außen.
- [ ] `filterStudents()` liefert neu durchnummerierte Schlüssel (`0, 1, 2, …`).
- [ ] Das ursprüngliche Array `$students` ist nach allen Aufrufen unverändert.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Absteigend sortieren</summary>

`$a['points'] <=> $b['points']` sortiert aufsteigend. Vertausche `$a` und `$b`, um absteigend zu sortieren.
</details>

<details>
<summary>Tipp 2: Einen Callback aufrufen</summary>

Ein Callback in einer Variable wird wie eine Funktion aufgerufen: `$condition($student)`.
</details>

## Bonus (optional)

1. Schreibe die Bedingungen aus TODO 1 und TODO 3 zusätzlich als Arrow Function: `fn(array $s): bool => $s['points'] >= 50`.
2. Schreibe `makeMinimumPointsFilter(int $minimum): callable`, die einen Filter-Callback **erzeugt**. Aufruf: `filterStudents($students, makeMinimumPointsFilter(80))`. Welches Konzept steckt dahinter? (Vorschau auf Closures)
3. Vergleiche deine `filterStudents()` mit `array_filter()`. Warum braucht man danach `array_values()`?
