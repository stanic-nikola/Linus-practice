# Übung 10: Unabhängige Zähler

**Priorität:** Fortgeschritten · **Dauer:** etwa 15–20 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Baue einen Zähler auf zwei Arten:

1. `countWithStatic(): int` mit einer **statischen Variable** in einer normalen Funktion.
2. `makeCounter(int $start = 0): Closure` als **Closure-Fabrik**: Jeder Aufruf liefert einen neuen, unabhängigen Zähler.

Zeige in [exercise.php](exercise.php), dass zwei Closure-Zähler ihre Werte getrennt behalten. Mit der statischen Variante geht das nicht.

## Lernziel

- statische lokale Variablen (`static`) verstehen
- Closures mit `use` schreiben und den Unterschied zwischen `use ($x)` (Kopie) und `use (&$x)` (Referenz) erklären
- eine Funktion schreiben, die eine Funktion zurückgibt (Closure-Fabrik)
- erklären, warum mehrere Closure-Instanzen unabhängig sind, eine statische Variable aber nur einmal existiert
- wissen, dass beides nur **innerhalb einer Skriptausführung** gilt und nicht über mehrere HTTP-Requests hinweg

## Passende Lernbeispiele

- [10-variable-scope.php](../../examples/10-variable-scope.php) (`static`)
- [15-closures.php](../../examples/15-closures.php)
- [16-static-closures-and-dependency-injection.php](../../examples/16-static-closures-and-dependency-injection.php)

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/10-independent-counters/exercise.php
```

## Erwartete Ausgabe

```text
--- static ---
1
2
3
--- Closures ---
Besucher: 1
Besucher: 2
Downloads: 101
Besucher: 3
Downloads: 102
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 10
```

## Akzeptanzkriterien

- [ ] `countWithStatic()` verwendet `static` und keine globale Variable.
- [ ] `makeCounter()` gibt eine anonyme Funktion zurück, die `use (&$count)` verwendet.
- [ ] Die Ausgabe stimmt, und alle Tests der Gruppe `10` sind bestanden.
- [ ] Die drei Fragen in `exercise.php` sind beantwortet.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Gerüst der Closure-Fabrik</summary>

```php
$count = $start;
return function () use (&$count): int {
    // erhöhen und zurückgeben
};
```
</details>

<details>
<summary>Tipp 2: Warum das &?</summary>

Ohne `&` bekommt die Closure eine **Kopie** von `$count` zum Zeitpunkt ihrer Erzeugung. Jede Erhöhung würde dann nur die Kopie ändern, und beim nächsten Aufruf beginnt sie wieder beim alten Wert.
</details>

## Bonus (optional)

1. Ergänze `makeStepCounter(int $step): Closure`, die bei jedem Aufruf um `$step` erhöht (`makeStepCounter(5)` → 5, 10, 15).
2. Schreibe eine Klasse `Counter` mit einer privaten Eigenschaft und einer Methode `increment(): int`. Übergib ein `Counter`-Objekt an eine Funktion `makeCounterFrom(Counter $counter): Closure`. Das ist das Prinzip **Dependency Injection** aus der Vorlesung (Folie 41).
3. Schreibe den Zähler als Arrow Function (`fn`). Warum funktioniert das nicht? (Tipp: Arrow Functions fangen Variablen immer als Kopie ein.)
