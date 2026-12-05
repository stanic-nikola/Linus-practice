<?php

// =====================================================
// Thema: Funktionen
// Folien: Modul 5, Folien 31–32
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/09-functions.php
//
// Eine Funktion ist ein benannter Codeblock, den man mehrfach aufrufen
// kann. Sie bekommt Werte (Parameter) und liefert ein Ergebnis (return).
// Vorteil: Logik steht an EINER Stelle, ist testbar und wiederverwendbar.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Deklaration, Parameter, Rückgabewert
// =====================================================

echo "--- 1. Grundlagen ---\n";

// Aufbau:
//   function name(Typ $parameter, ...): Rückgabetyp
//   {
//       ...
//       return wert;
//   }
//
// Parameter = die Variablen in der Definition ($a, $b).
// Argumente = die konkreten Werte beim Aufruf (3, 4).

function add(int $a, int $b): int
{
    return $a + $b;
}

echo add(3, 4) . "\n"; // 7

// Funktionen dürfen schon VOR ihrer Definition im Code aufgerufen werden,
// weil PHP die ganze Datei zuerst einliest.
echo greet('Linus') . "\n";

function greet(string $name): string
{
    return "Hallo, $name!";
}

// =====================================================
// 2. Standardwerte (Folie 31)
// =====================================================

echo "\n--- 2. Standardwerte ---\n";

// Hat ein Parameter einen Standardwert, darf man ihn beim Aufruf weglassen.
function makeCoffee(string $type = 'Kaffee'): string
{
    return 'Eine Tasse ' . $type;
}

echo makeCoffee() . "\n";             // Eine Tasse Kaffee
echo makeCoffee('Cappuccino') . "\n"; // Eine Tasse Cappuccino

// Parameter mit Standardwert stehen HINTER den Pflichtparametern.
function hasPassed(int $points, int $threshold = 50): bool
{
    return $points >= $threshold;
}

var_dump(hasPassed(50));      // true  (Grenze 50)
var_dump(hasPassed(50, 60));  // false (Grenze 60)

// =====================================================
// 3. Typdeklarationen
// =====================================================

echo "\n--- 3. Typdeklarationen ---\n";

// Folie 31: "Wie Variablen sind auch Funktionen nicht typsicher!"
// Ohne Typangaben stimmt das. Seit PHP 7 kann man aber Typen für
// Parameter und Rückgabewert angeben – das machen wir ab jetzt immer.
//
// Wichtig: Ohne weitere Einstellung wandelt PHP passende Werte
// automatisch um ("Coercion"):
var_dump(add('5', 3));  // int(8): '5' ist ein numerischer String → 5

// Nicht passende Werte führen zu einem TypeError:
//   add('fünf', 3)   →  TypeError: Argument #1 ($a) must be of type int
//
// Mit  declare(strict_types=1);  als ERSTER Anweisung einer Datei schaltet
// man diese automatische Umwandlung ab. Dann wäre auch add('5', 3) ein
// TypeError. (Ausnahme: int wird weiterhin zu float, wenn float erwartet wird.)
// Wir lassen strict_types in den Lernbeispielen weg, damit du siehst, wie
// PHP sich standardmäßig verhält.

// Rückgabetyp void: Die Funktion gibt nichts zurück.
// Rückgabetyp ?int: int ODER null (das ? bedeutet "darf null sein").
function findPoints(array $results, string $name): ?int
{
    foreach ($results as $entry) {
        if ($entry['name'] === $name) {
            return $entry['points']; // return beendet die Funktion sofort
        }
    }
    return null;
}

$results = [['name' => 'Linus', 'points' => 85], ['name' => 'Anna', 'points' => 92]];
var_dump(findPoints($results, 'Anna'));  // int(92)
var_dump(findPoints($results, 'Max'));   // NULL

// =====================================================
// 4. echo vs. return
// =====================================================

echo "\n--- 4. echo vs. return ---\n";

function greetWithEcho(string $name): void
{
    echo "Hallo, $name!\n"; // gibt aus, liefert aber NICHTS zurück
}

function greetWithReturn(string $name): string
{
    return "Hallo, $name!"; // liefert einen Wert, gibt aber nichts aus
}

greetWithEcho('Anna');                     // Ausgabe: Hallo, Anna!
$message = greetWithReturn('Max');         // keine Ausgabe!
echo strtoupper($message) . "\n";          // HALLO, MAX!

// return ist fast immer besser: Der Aufrufer entscheidet, was mit dem
// Ergebnis passiert (ausgeben, weiterverarbeiten, in HTML einsetzen,
// testen). Eine Funktion mit echo kann man nur ausgeben lassen.

// =====================================================
// 5. Funktionen mit Arrays – leere Arrays beachten
// =====================================================

echo "\n--- 5. Durchschnitt und Zählen ---\n";

function calculateAverage(array $numbers): float
{
    // Ohne diese Prüfung: Division durch 0 → DivisionByZeroError.
    if (count($numbers) === 0) {
        return 0.0;
    }
    return array_sum($numbers) / count($numbers);
}

function countPassed(array $pointsList): int
{
    $count = 0;
    foreach ($pointsList as $points) {
        if (hasPassed($points)) { // Funktionen dürfen andere Funktionen aufrufen
            $count++;
        }
    }
    return $count;
}

$allPoints = [85, 92, 40, 65];
var_dump(calculateAverage($allPoints)); // float(70.5)
var_dump(calculateAverage([]));         // float(0)
var_dump(countPassed($allPoints));      // int(3)
var_dump(countPassed([]));              // int(0)

// =====================================================
// 6. Call-by-Value und Call-by-Reference (Folie 32)
// =====================================================

echo "\n--- 6. Wert oder Referenz ---\n";

// Standard: Call-by-Value. Die Funktion bekommt eine KOPIE des Wertes.
// Änderungen in der Funktion wirken sich außen nicht aus.
function addBonusCopy(int $points): void
{
    $points += 5;
}

$myPoints = 45;
addBonusCopy($myPoints);
echo "Nach addBonusCopy: $myPoints\n"; // 45 – unverändert

// Mit & vor dem Parameter: Call-by-Reference. Die Funktion arbeitet mit
// der ORIGINAL-Variable.
function addBonus(int &$points): void
{
    $points += 5;
}

addBonus($myPoints);
echo "Nach addBonus: $myPoints\n"; // 50 – verändert!

// Beispiel von Folie 32: toggle schaltet zwischen 0 und 1 um.
function toggle(int &$value): void
{
    $value = ($value + 1) % 2;
}

$switch = 1;
toggle($switch);
var_dump($switch === 0); // true

// Referenzen machen Code schwerer nachvollziehbar, weil eine Funktion
// "heimlich" Variablen ändert. Besser ist meist: Wert zurückgeben.

// =====================================================
// 7. Variable Anzahl von Argumenten (Folie 32)
// =====================================================

echo "\n--- 7. Variable Anzahl von Argumenten ---\n";

// Alte Variante (Folie 32): func_num_args(), func_get_arg(), func_get_args()
// Die Funktion hat keine Parameter, liest die Argumente aber trotzdem aus.
function tolerant(): void
{
    $count = func_num_args();   // Anzahl der übergebenen Argumente
    $first = func_get_arg(0);   // erstes Argument (Index ab 0)
    $all = func_get_args();     // alle Argumente als Array
    echo "Anzahl: $count, erstes: $first, alle: " . implode(', ', $all) . "\n";
}

tolerant(1, 2, 4); // Anzahl: 3, erstes: 1, alle: 1, 2, 4

// Moderne Variante: variadischer Parameter mit ...
// Alle übergebenen Werte landen in einem Array. Mit Typangabe!
function sumAll(int ...$numbers): int
{
    return array_sum($numbers);
}

echo sumAll(1, 2, 4) . "\n"; // 7
echo sumAll() . "\n";        // 0 – auch ohne Argumente erlaubt

// Mit ... kann man ein Array auch "auspacken":
$values = [10, 20, 30];
echo sumAll(...$values) . "\n"; // 60

// Die moderne Schreibweise ist vorzuziehen: Man sieht an der Signatur,
// dass beliebig viele Werte erwartet werden, und Typen werden geprüft.

// Frage:
// Was gibt var_dump(greetWithEcho('Tom')); aus? Es sind zwei Dinge.

// Probiere aus:
// 1. Schreibe eine Funktion isEven(int $number): bool.
// 2. Rufe add(2.5, 1) auf. Was passiert? (Tipp: float → int verliert die
//    Nachkommastellen. PHP 8.1+ meldet das als "Deprecated".)
