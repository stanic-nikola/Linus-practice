# Übung 08: Die Klasse Student

**Priorität:** Zusatz · **Dauer:** etwa 20 Minuten · **Dateien:** [Student.php](Student.php), [exercise.php](exercise.php)

## Aufgabe

Bisher war eine Person ein assoziatives Array (`['name' => 'Linus', 'points' => 85]`). Jetzt baust du dafür eine Klasse `Student`, die Daten **und** Verhalten zusammenfasst:

- private Eigenschaften `$name` (string) und `$points` (int)
- ein Konstruktor `__construct(string $name, int $points)`
- die Getter `getName()` und `getPoints()`
- `hasPassed(): bool` (bestanden ab 50 Punkten)
- `getDescription(): string`, z. B. `Linus: 85 Punkte (bestanden)`

Anschließend verwendest du die Klasse in [exercise.php](exercise.php).

## Lernziel

- Klassen, Objekte und `new` verstehen
- Eigenschaften mit Typ und Sichtbarkeit (`private`, `public`) deklarieren
- `$this` und den Pfeil-Operator `->` richtig einsetzen
- erklären, warum Eigenschaften `private` sind und Getter den Zugriff regeln
- Methoden innerhalb der Klasse wiederverwenden

## Passende Lernbeispiele

- [13-oop/01-classes-and-objects.php](../../examples/13-oop/01-classes-and-objects.php)
- [13-oop/02-static-and-inheritance.php](../../examples/13-oop/02-static-and-inheritance.php) (Konstanten, `self::`)

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/08-student-class/exercise.php
```

## Erwartete Ausgabe

```text
Linus: 85 Punkte (bestanden)
Max: 40 Punkte (nicht bestanden)
Linus: 85 Punkte (bestanden)
Anna: 92 Punkte (bestanden)
Max: 40 Punkte (nicht bestanden)
Sarah: 65 Punkte (bestanden)
Bestanden: 3 von 4
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 08
```

## Akzeptanzkriterien

- [ ] Beide Eigenschaften sind `private` und haben einen Typ.
- [ ] Der Konstruktor speichert die Werte mit `$this->...`.
- [ ] `getDescription()` verwendet `hasPassed()` und enthält keine eigene `>= 50`-Prüfung.
- [ ] Die Zahl 50 steht nur an einer Stelle (Konstante).
- [ ] Die Ausgabe stimmt, und alle Tests der Gruppe `08` sind bestanden.
- [ ] TODO 4 ist beantwortet: Du kannst erklären, warum `$linus->points` von außen nicht erlaubt ist.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: $this</summary>

Innerhalb einer Methode bezeichnet `$this` das Objekt, auf dem die Methode gerade aufgerufen wird. Bei `$linus->getName()` ist `$this` also `$linus`. Achtung: Es heißt `$this->name`, **nicht** `$this->$name`.
</details>

<details>
<summary>Tipp 2: Vergleich mit Java</summary>

In Java schreibst du `this.name` und `student.getName()`. In PHP schreibst du `$this->name` und `$student->getName()`.
</details>

## Bonus (optional)

1. Ungültige Punktzahlen (unter 0 oder über 100) sollen im Konstruktor abgelehnt werden: `throw new InvalidArgumentException(...)`. Vorbereitung für [Übung 11](../11-exceptions/README.md).
2. Ergänze eine **statische** Eigenschaft `private static int $count = 0;`, die im Konstruktor hochgezählt wird, und eine statische Methode `getCount(): int`. Aufruf: `Student::getCount()`.
3. Füge eine Methode `addBonusPoints(int $bonus): void` hinzu. Die Punktzahl darf dabei nicht über 100 steigen.
