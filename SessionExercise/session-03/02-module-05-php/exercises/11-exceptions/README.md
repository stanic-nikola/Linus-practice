# Übung 11: Ungültige Punktzahlen mit Exceptions ablehnen

**Priorität:** Fortgeschritten · **Dauer:** etwa 15–20 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Schreibe die Funktion `validateExamPoints(int $points): int`. Sie gibt gültige Punktzahlen (0 bis 100) unverändert zurück und wirft bei allen anderen Werten eine `InvalidArgumentException` mit einer verständlichen Fehlermeldung. Schreibe danach `describeExamPoints(int $points): string`, die den Fehler mit `try`/`catch` abfängt und immer einen lesbaren Text liefert.

## Lernziel

- mit `throw` eine Exception auslösen
- mit `try` und `catch` eine Exception abfangen und `getMessage()` verwenden
- verstehen, was ohne `catch` passiert (das Skript bricht ab)
- erklären, warum 0 eine gültige Punktzahl ist und nicht mit „fehlt“ verwechselt werden darf
- optional: eine eigene Exception-Klasse von `InvalidArgumentException` ableiten

## Passende Lernbeispiele

- [17-errors-and-exceptions/01-exceptions.php](../../examples/17-errors-and-exceptions/01-exceptions.php)
- [13-oop/02-static-and-inheritance.php](../../examples/13-oop/02-static-and-inheritance.php) (Vererbung mit `extends`)

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/11-exceptions/exercise.php
```

## Erwartete Ausgabe

```text
Gültige Punktzahl: 85
Gültige Punktzahl: 0
Gültige Punktzahl: 100
Fehler: Ungültige Punktzahl: -5. Erlaubt sind 0 bis 100.
Fehler: Ungültige Punktzahl: 120. Erlaubt sind 0 bis 100.
Abgefangen: Ungültige Punktzahl: 150. Erlaubt sind 0 bis 100.
Das Skript läuft weiter.
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 11
```

## Akzeptanzkriterien

- [ ] `validateExamPoints()` wirft bei `-1` und `101` eine Exception, bei `0` und `100` nicht.
- [ ] Die Fehlermeldung enthält die ungültige Zahl und den erlaubten Bereich.
- [ ] `describeExamPoints()` verwendet `try`/`catch` und wirft selbst nie eine Exception.
- [ ] Die Ausgabe stimmt, und alle Tests der Gruppe `11` sind bestanden.
- [ ] TODO 1 ist beantwortet: Du kannst erklären, was eine „Uncaught Exception“ ist.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Gerüst</summary>

```php
try {
    // Code, der eine Exception werfen könnte
} catch (InvalidArgumentException $exception) {
    // Hier landet PHP nur, wenn im try-Block eine Exception geworfen wurde
}
```
</details>

<details>
<summary>Tipp 2: Variablen im Fehlertext</summary>

In doppelten Anführungszeichen kannst du `$points` direkt einsetzen: `"Ungültige Punktzahl: $points. Erlaubt sind 0 bis 100."`
</details>

## Bonus (optional)

1. Lege die Klasse `InvalidPointsException extends InvalidArgumentException` in `functions.php` an und wirf sie in `validateExamPoints()`. Funktioniert `describeExamPoints()` danach unverändert? Warum?
2. Ergänze `parseExamPoints(string $input): int`, die einen String aus einem Formular prüft: Nur ganze Zahlen (z. B. `"85"`) sind erlaubt, sonst wirft sie eine `InvalidArgumentException` mit der Nachricht `Keine ganze Zahl: …`. Danach ruft sie `validateExamPoints()` auf. Tipp: `filter_var($input, FILTER_VALIDATE_INT)` liefert `false` bei ungültigen Werten. Achte auf den strikten Vergleich, denn `"0"` ergibt `0`!
3. Ergänze im `try`/`catch` aus TODO 2 einen `finally`-Block. Wann wird er ausgeführt?
