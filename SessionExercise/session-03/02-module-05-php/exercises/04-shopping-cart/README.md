# Übung 04: Warenkorb

**Priorität:** Kern · **Dauer:** etwa 15–20 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Ein Warenkorb enthält mehrere Preise in einem indizierten Array. Füge einen Preis hinzu, gib alle Preise aus und berechne Anzahl, Summe, Durchschnitt und den höchsten Preis. Die Berechnungen schreibst du **mit Schleifen**, nicht mit `array_sum()` oder `max()`.

## Lernziel

- indizierte Arrays anlegen und mit `[]` erweitern
- mit `for` und `foreach` über ein Array laufen
- Summen und Maximalwerte mit einer Hilfsvariablen berechnen
- leere Arrays sicher behandeln (keine Division durch 0)

## Passende Lernbeispiele

- [06-arrays.php](../../examples/06-arrays.php)
- [08-loops.php](../../examples/08-loops.php)
- [09-functions.php](../../examples/09-functions.php)

## Startcode

- [functions.php](functions.php): vier Funktionen mit `TODO` (`countProducts`, `calculateTotal`, `calculateAverage`, `findMostExpensive`) und die fertige Hilfsfunktion `formatPrice`.
- [exercise.php](exercise.php): vier `TODO`s für die Ausgabe.

## Beispieldaten

```php
$prices = [12.99, 4.50, 24.00];
// + 8.51 (TODO 1)
```

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/04-shopping-cart/exercise.php
```

## Erwartete Ausgabe

```text
Produkt 1: 12,99 €
Produkt 2: 4,50 €
Produkt 3: 24,00 €
Produkt 4: 8,51 €
Anzahl Produkte: 4
Gesamtsumme: 50,00 €
Durchschnitt: 12,50 €
Teuerstes Produkt: 24,00 €
Versand: kostenlos
```

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 04
```

## Akzeptanzkriterien

- [ ] Die Ausgabe stimmt mit der erwarteten Ausgabe überein.
- [ ] Alle Tests der Gruppe `04` sind bestanden.
- [ ] `calculateTotal()` und `findMostExpensive()` verwenden eine Schleife, kein `array_sum()` und kein `max()`.
- [ ] `calculateAverage([])` liefert `0.0` ohne Fehler.
- [ ] Wenn du einen fünften Preis hinzufügst, passen sich alle Werte ohne weitere Änderung an.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Summe mit Schleife</summary>

```php
$total = 0.0;
foreach ($prices as $price) {
    // hier jeden Preis zur Summe addieren
}
```
</details>

<details>
<summary>Tipp 2: Höchster Preis</summary>

Starte mit `null` als „bisher höchster Preis“. In der Schleife: Wenn noch kein Wert gemerkt ist **oder** der aktuelle Preis größer ist, merke dir den aktuellen Preis.
</details>

<details>
<summary>Tipp 3: Warum ist die Summe nicht genau 50?</summary>

Gleitkommazahlen sind intern nicht immer exakt (z. B. `49.99999999`). Für die Ausgabe rundet `formatPrice()` auf zwei Stellen. Bei Geldbeträgen rechnet man in echten Anwendungen deshalb oft in Cent (als `int`).
</details>

## Bonus (optional)

1. Vergleiche deine Ergebnisse mit `array_sum($prices)` und `max($prices)`.
2. Ergänze `findCheapest(array $prices): ?float`.
3. Entferne mit `unset($prices[1])` das zweite Produkt und gib das Array mit `print_r()` aus. Warum fehlt jetzt der Index 1, und warum funktioniert deine `for`-Schleife aus TODO 2 dann nicht mehr richtig? Welche Schleife ist hier robuster?
