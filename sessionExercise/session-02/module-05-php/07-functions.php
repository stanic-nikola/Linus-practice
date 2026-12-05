<?php
/*
 * Übung 7: Funktionen
 *
 * Ausführen: php 07-functions.php
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// ---------------------------------------------------------------------------
// 1. Deklaration, Parameter und Rückgabewert
// ---------------------------------------------------------------------------
echo "--- 1. Grundlagen ---\n";

function calculateGross(float $netPrice, float $taxRate): float
{
    return $netPrice * (1 + $taxRate);
}

echo calculateGross(100, 0.19) . "\n";

// Aufbau:  function name(Typ $parameter, ...): Rückgabetyp { ... return ...; }
// Funktionsnamen schreiben wir in camelCase, wie bei Variablen.

// ---------------------------------------------------------------------------
// 2. Standardwerte für Parameter
// ---------------------------------------------------------------------------
echo "\n--- 2. Standardwerte ---\n";

function formatPrice(float $amount, string $currency = 'EUR'): string
{
    return number_format($amount, 2, ',', '.') . ' ' . $currency;
}

echo formatPrice(1234.5) . "\n";
echo formatPrice(1234.5, 'CHF') . "\n";

// Frage: Warum müssen Parameter mit Standardwert HINTER den Pflichtparametern stehen?

// ---------------------------------------------------------------------------
// 3. Typdeklarationen
// ---------------------------------------------------------------------------
echo "\n--- 3. Typen ---\n";

function isAdult(int $age): bool
{
    return $age >= 18;
}

var_dump(isAdult(21));
var_dump(isAdult('17'));  // Vorhersage: Fehler oder Ergebnis?
// var_dump(isAdult('siebzehn')); // Entferne // und probiere es aus. Was passiert?

// Hinweis: Ohne declare(strict_types=1) wandelt PHP '17' automatisch in 17 um.
// Mit strict_types=1 am Dateianfang wäre auch '17' ein TypeError.

// ---------------------------------------------------------------------------
// 4. echo vs. return
// ---------------------------------------------------------------------------
echo "\n--- 4. echo vs. return ---\n";

function greetWithEcho(string $name): void
{
    echo "Hallo, $name!\n"; // gibt direkt aus, liefert NICHTS zurück
}

function greetWithReturn(string $name): string
{
    return "Hallo, $name!"; // liefert einen Wert, gibt aber nichts aus
}

greetWithEcho('Linus');
$message = greetWithReturn('Linus');
echo strtoupper($message) . "\n";

// Vorhersage: Was passiert in den nächsten beiden Zeilen?
$result = greetWithEcho('Anna');
var_dump($result);
greetWithReturn('Max');

// Frage: Warum ist return fast immer die bessere Wahl? Denke an Tests und an HTML.

// ---------------------------------------------------------------------------
// 5. Gültigkeitsbereich (Scope)
// ---------------------------------------------------------------------------
echo "\n--- 5. Scope ---\n";
$passingThreshold = 50;

function hasPassedWrong(int $points): bool
{
    // $passingThreshold existiert hier NICHT. Funktionen sehen keine äußeren Variablen.
    // PHP warnt "Undefined variable" und rechnet mit null weiter.
    return $points >= $passingThreshold;
}

function hasPassedRight(int $points, int $threshold): bool
{
    return $points >= $threshold;
}

var_dump(hasPassedWrong(10));                      // Vorhersage:
var_dump(hasPassedRight(10, $passingThreshold));   // Vorhersage:

// Frage: Warum gibt hasPassedWrong(10) true zurück? Wie löst hasPassedRight das Problem?
// (Es gibt auch das Schlüsselwort "global". Das macht Code aber schwer nachvollziehbar.)

// ---------------------------------------------------------------------------
// TODO-Aufgaben
// ---------------------------------------------------------------------------
echo "\n--- TODO ---\n";

// TODO 1: Schreibe eine Funktion calculateAverage(array $numbers): float, die den
//         Durchschnitt zurückgibt. Bei einem leeren Array soll sie 0.0 zurückgeben.
//         Test: calculateAverage([1, 2, 3, 4]) → 2.5, calculateAverage([]) → 0.0

// TODO 2: Schreibe eine Funktion formatDuration(int $minutes): string, die z. B. für
//         135 den String "2 Std. 15 Min." zurückgibt. Tipp: intdiv() und %

// TODO 3: Schreibe eine Funktion createLink(string $url, string $text, bool $newTab = false): string,
//         die einen HTML-Link als String zurückgibt. Mit $newTab = true soll
//         target="_blank" ergänzt werden.
