<?php

// =====================================================
// Thema: Closures – äußere Variablen mit use einfangen
// Folien: Modul 5, Folien 38–39
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/15-closures.php
//
// Folie 39: "Ein Lambda wird zum Closure, wenn es Zugang zu Variablen
// bekommt, die normalerweise nicht zur Verfügung stehen würden."
// In PHP passiert das nicht automatisch: Man muss die Variablen mit use
// ausdrücklich "einfangen" (capture).

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Ohne use: Die anonyme Funktion sieht nichts von außen
// =====================================================

echo "--- 1. Scope ---\n";

$threshold = 50;

$withoutUse = function (int $points): string {
    // $threshold ist hier unbekannt (wie in jeder Funktion, siehe
    // 10-variable-scope.php). isset() prüft das ohne Warnung.
    return isset($threshold) ? 'kennt $threshold' : 'kennt $threshold nicht';
};
echo $withoutUse(60) . "\n"; // kennt $threshold nicht

// =====================================================
// 2. Mit use: Wert einfangen (by value)
// =====================================================

echo "\n--- 2. use (by value) ---\n";

$hasPassed = function (int $points) use ($threshold): bool {
    return $points >= $threshold;
};
var_dump($hasPassed(60)); // true
var_dump($hasPassed(40)); // false

// use kopiert den WERT zum Zeitpunkt der DEFINITION.
// Spätere Änderungen draußen haben keine Wirkung.
$bonus = 5;
$addBonus = function (int $points) use ($bonus): int {
    return $points + $bonus;
};
$bonus = 100;                 // ändert die Kopie in der Closure NICHT
echo $addBonus(40) . "\n";    // 45, nicht 140

// =====================================================
// 3. use mit & (by reference)
// =====================================================

echo "\n--- 3. use (by reference) ---\n";

// Mit & teilt sich die Closure die Variable mit dem äußeren Scope.
// Änderungen wirken in beide Richtungen.
$total = 0;
$addToTotal = function (int $points) use (&$total): void {
    $total += $points;
};
$addToTotal(85);
$addToTotal(92);
echo "Summe: $total\n"; // Summe: 177

$bonus = 5;
$addLiveBonus = function (int $points) use (&$bonus): int {
    return $points + $bonus;
};
$bonus = 10;
echo $addLiveBonus(40) . "\n"; // 50: der aktuelle Wert von $bonus zählt

// =====================================================
// 4. Eine Funktion gibt eine Funktion zurück (Folie 38)
// =====================================================

echo "\n--- 4. Closures als Rückgabewert ---\n";

// Beispiel von Folie 38 (mit [] statt array()):
$dayPrepare = function () {
    $dayNames = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];

    // Die innere Funktion fängt $dayNames mit use ein.
    return function (int $day) use ($dayNames): string {
        return $dayNames[$day];
    };
};

$dayNameGetter = $dayPrepare();
// $dayPrepare ist jetzt fertig. Seine lokale Variable $dayNames gäbe es
// normalerweise nicht mehr – die Closure hat aber eine eigene Kopie.
echo $dayNameGetter(1) . "\n"; // Di

// Eine "Fabrik" für Begrüßungen: Jeder Aufruf erzeugt eine neue Closure
// mit einem anderen eingefangenen Wert.
function makeGreeter(string $greeting): Closure
{
    return function (string $name) use ($greeting): string {
        return "$greeting, $name!";
    };
}

$hello = makeGreeter('Hallo');
$morning = makeGreeter('Guten Morgen');
echo $hello('Linus') . "\n";    // Hallo, Linus!
echo $morning('Anna') . "\n";   // Guten Morgen, Anna!

// Dasselbe für Zahlen: ein Multiplikator.
function makeMultiplier(int $factor): Closure
{
    return function (int $number) use ($factor): int {
        return $number * $factor;
    };
}
$double = makeMultiplier(2);
$triple = makeMultiplier(3);
echo $double(7) . ' ' . $triple(7) . "\n"; // 14 21

// =====================================================
// 5. Folie 39: Variable existiert nach dem Funktionsende
// =====================================================

echo "\n--- 5. Folie 39 ---\n";

function func(): Closure
{
    $i = 1;
    return function () use ($i): void {
        echo $i . "\n";
    };
}

$x = func();
$x();                  // 1
var_dump(isset($i));   // false: $i existiert außerhalb von func() nicht

// =====================================================
// 6. Arrow Functions fangen automatisch ein
// =====================================================

echo "\n--- 6. fn vs. function ---\n";

// Arrow Functions (fn) brauchen kein use: Sie sehen äußere Variablen
// automatisch – aber immer als KOPIE (by value), nie by reference.
$threshold = 50;
$isPassed = fn(int $points): bool => $points >= $threshold;
var_dump($isPassed(55)); // true

// Ändern kann eine Arrow Function äußere Variablen nicht:
$count = 0;
$tryIncrement = fn() => $count++; // erhöht nur die interne Kopie
$tryIncrement();
echo "count: $count\n"; // count: 0

// Vergleich:
//   function () use ($x) { ... }    Variablen ausdrücklich angeben,
//                                   mehrere Anweisungen möglich, & möglich
//   fn() => ...                     automatisch by value, nur EIN Ausdruck

// Frage:
// In Abschnitt 2 ist $bonus = 100 nach der Definition gesetzt. Was würde
// $addBonus(40) liefern, wenn $bonus = 100 VOR der Definition stünde?

// Probiere aus:
// Schreibe makeDiscount(float $percent): Closure, die einen Preis um den
// Prozentsatz reduziert. makeDiscount(10)(50.0) soll 45.0 ergeben.
