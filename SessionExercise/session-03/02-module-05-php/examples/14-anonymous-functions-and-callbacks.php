<?php

// =====================================================
// Thema: Anonyme Funktionen (Lambdas) und Callbacks
// Folien: Modul 5, Folien 34–37
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/14-anonymous-functions-and-callbacks.php
//
// Idee (Folie 34): Eine Funktion ist auch ein WERT. Man kann sie in einer
// Variable speichern und an andere Funktionen übergeben. So lässt sich
// VERHALTEN als Parameter weitergeben, nicht nur Daten.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Anonyme Funktion in einer Variable (Folie 35)
// =====================================================

echo "--- 1. Anonyme Funktion ---\n";

// Eine Funktion ohne Namen. Achtung: Nach der schließenden Klammer folgt
// ein Semikolon, weil es eine Zuweisung ist ($sayHello = ...;).
$sayHello = function () {
    echo "Ich bin eine anonyme Funktion!\n";
};

// Aufruf: Variable + runde Klammern.
$sayHello();

// =====================================================
// 2. Mit Parametern und Rückgabewert
// =====================================================

echo "\n--- 2. Parameter ---\n";

$double = function (int $number): int {
    return $number * 2;
};

echo $double(21) . "\n"; // 42

// Der Typ einer anonymen Funktion ist ein Objekt der Klasse Closure.
echo get_class($double) . "\n"; // Closure

// =====================================================
// 3. Funktionen als Argument übergeben – callable (Folie 37)
// =====================================================

echo "\n--- 3. callable ---\n";

// Der Typ callable bedeutet: "etwas, das man aufrufen kann".
function echoText(callable $callback): void
{
    echo $callback() . "\n";
}

// "Wegwerffunktion": direkt beim Aufruf definiert, nur hier gebraucht.
echoText(function () {
    return 'Ich bin cool';
});

$coolest = function () {
    return 'Ich bin der Coolste!';
};
echoText($coolest);

// Auch der NAME einer normalen Funktion als String ist ein callable:
function shout(): string
{
    return 'HALLO!';
}
echoText('shout');

// Erwartete Ausgabe:
// Ich bin cool
// Ich bin der Coolste!
// HALLO!

// =====================================================
// 4. Callbacks: Verhalten übergeben
// =====================================================

echo "\n--- 4. Eigene Funktion mit Callback ---\n";

// Diese Funktion weiß nicht, WIE geprüft wird. Das entscheidet der
// Aufrufer, indem er eine Prüffunktion mitgibt. Eine Funktion, viele
// Einsatzmöglichkeiten.
function countMatching(array $values, callable $isMatch): int
{
    $count = 0;
    foreach ($values as $value) {
        if ($isMatch($value)) {
            $count++;
        }
    }
    return $count;
}

$points = [85, 92, 40, 65, 50];

echo 'Bestanden: ' . countMatching($points, function (int $p): bool {
    return $p >= 50;
}) . "\n"; // 4

echo 'Über 80: ' . countMatching($points, function (int $p): bool {
    return $p > 80;
}) . "\n"; // 2

// =====================================================
// 5. Eingebaute Funktionen mit Callbacks
// =====================================================

echo "\n--- 5. array_filter, array_map ---\n";

// array_filter: behält nur Elemente, für die der Callback true liefert.
// Die Schlüssel bleiben erhalten! array_values() nummeriert neu.
$passed = array_values(array_filter($points, function (int $p): bool {
    return $p >= 50;
}));
print_r($passed); // 85, 92, 65, 50

// array_map: wendet den Callback auf jedes Element an und sammelt die
// Ergebnisse in einem neuen Array.
$withBonus = array_map(function (int $p): int {
    return min(100, $p + 5);
}, $points);
print_r($withBonus); // 90, 97, 45, 70, 55

// Achtung, Reihenfolge der Argumente:
//   array_filter($array, $callback)
//   array_map($callback, $array)

// =====================================================
// 6. Sortieren mit usort() (Folie 36)
// =====================================================

echo "\n--- 6. usort ---\n";

// usort sortiert ein Array mit einer eigenen Vergleichsfunktion.
// Die Funktion bekommt zwei Elemente $a und $b und liefert:
//   eine negative Zahl → $a kommt vor $b
//   0                  → gleich
//   eine positive Zahl → $a kommt nach $b
//
// Folie 36: return $b - $a; sortiert Zahlen absteigend.
$numbers = range(1, 10);       // [1, 2, ..., 10]
$mySort = function ($a, $b) {
    return $b - $a;
};
usort($numbers, $mySort);      // sortiert $numbers direkt (by reference)
echo implode(', ', $numbers) . "\n"; // 10, 9, 8, ..., 1

// Besser lesbar und auch für Strings geeignet: der Spaceship-Operator <=>.
$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Ben', 'points' => 70],
];

usort($students, function (array $a, array $b): int {
    return $b['points'] <=> $a['points']; // absteigend nach Punkten
});
echo 'Nach Punkten: ' . implode(', ', array_column($students, 'name')) . "\n";

usort($students, function (array $a, array $b): int {
    return $a['name'] <=> $b['name'];     // aufsteigend nach Name
});
echo 'Nach Name:    ' . implode(', ', array_column($students, 'name')) . "\n";

// Erwartete Ausgabe:
// Nach Punkten: Anna, Linus, Ben, Max
// Nach Name:    Anna, Ben, Linus, Max

// Häufiger Fehler: $sorted = usort($students, ...);
// usort verändert das Array selbst und liefert nur true zurück.

// =====================================================
// 7. Arrow Functions (Kurzform, seit PHP 7.4)
// =====================================================

echo "\n--- 7. Arrow Functions ---\n";

// fn (Parameter) => Ausdruck
// - genau EIN Ausdruck, dessen Wert automatisch zurückgegeben wird
// - kein return, keine geschweiften Klammern
// Ideal für kurze Callbacks. Unterschied bei äußeren Variablen: 15-closures.php
$triple = fn(int $n): int => $n * 3;
echo $triple(5) . "\n"; // 15

$names = array_map(fn(array $s): string => strtoupper($s['name']), $students);
echo implode(', ', $names) . "\n"; // ANNA, BEN, LINUS, MAX

// Frage:
// Warum gibt es überhaupt Callbacks? Was müsstest du ohne sie tun, um
// einmal "bestanden" und einmal "über 80" zu zählen?

// Probiere aus:
// 1. Sortiere $students absteigend nach Name.
// 2. Zähle mit countMatching() alle geraden Punktzahlen (Tipp: % 2).
