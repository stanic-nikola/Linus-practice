# Übung 05: Prüfungsergebnisse und Grenzfälle

**Priorität:** Kern · **Dauer:** etwa 15 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Schreibe die Funktion `getGrade(int $points): string`, die einer Punktzahl eine Bewertung zuordnet:

| Punkte           | Bewertung             |
| ---------------- | --------------------- |
| 90–100           | `Sehr gut`            |
| 75–89            | `Gut`                 |
| 50–74            | `Bestanden`           |
| 0–49             | `Nicht bestanden`     |
| außerhalb 0–100  | `Ungültige Punktzahl` |

Teste die Funktion anschließend in [exercise.php](exercise.php) mit allen Grenzwerten.

## Lernziel

- `if`, `elseif` und `else` sicher einsetzen
- Bedingungen mit `&&` und `||` kombinieren
- verstehen, warum gerade die **Grenzwerte** (49/50, 74/75, …) getestet werden müssen
- die Reihenfolge von Bedingungen bewusst wählen

## Passende Lernbeispiele

- [07-conditions.php](../../examples/07-conditions.php)
- [04-operators-and-comparisons.php](../../examples/04-operators-and-comparisons.php)

## Beispieldaten (Testfälle)

`-1, 0, 49, 50, 74, 75, 89, 90, 100, 101`

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/05-exam-results/exercise.php
```

## Erwartete Ausgabe

```text
-1 Punkte: Ungültige Punktzahl
0 Punkte: Nicht bestanden
49 Punkte: Nicht bestanden
50 Punkte: Bestanden
74 Punkte: Bestanden
75 Punkte: Gut
89 Punkte: Gut
90 Punkte: Sehr gut
100 Punkte: Sehr gut
101 Punkte: Ungültige Punktzahl
Gültige Punktzahlen: 8 von 10
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 05
```

## Akzeptanzkriterien

- [ ] Die Vorhersagen stehen vor dem ersten Ausführen als Kommentare in `exercise.php`.
- [ ] Alle zehn Grenzfälle liefern die richtige Bewertung.
- [ ] Alle Tests der Gruppe `05` sind bestanden.
- [ ] Die Funktion gibt ihr Ergebnis mit `return` zurück und verwendet kein `echo`.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Ungültige Werte zuerst</summary>

```php
if ($points < 0 || $points > 100) {
    return 'Ungültige Punktzahl';
}
```

Danach weißt du sicher: `$points` liegt zwischen 0 und 100.
</details>

<details>
<summary>Tipp 2: Von oben nach unten</summary>

Wenn du mit `>= 90` beginnst, dann `>= 75`, dann `>= 50`, brauchst du keine Obergrenzen mehr. Warum?
</details>

## Bonus (optional)

1. Schreibe `isPassed(int $points): bool` und verwende sie in `getGrade()`.
2. Schreibe die Funktion ein zweites Mal mit `match (true) { ... }` (PHP 8) und vergleiche die Lesbarkeit.
3. Was passiert bei `getGrade("75")` und bei `getGrade("75 Punkte")`? Erkläre den Unterschied.
