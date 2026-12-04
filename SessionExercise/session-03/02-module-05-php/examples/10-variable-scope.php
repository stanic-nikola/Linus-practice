<?php

// =====================================================
// Thema: Gültigkeitsbereich von Variablen (Scope)
// Folien: Modul 5, Folie 33 (static: Folie 40)
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/10-variable-scope.php
//
// In Java sieht eine Methode die Felder ihrer Klasse. In PHP ist eine
// Funktion dagegen eine "abgeschlossene Box": Sie sieht NUR ihre eigenen
// Variablen und ihre Parameter, nicht die Variablen außerhalb.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Variablen außerhalb und innerhalb von Funktionen
// =====================================================

echo "--- 1. Globaler und lokaler Scope ---\n";

$passingThreshold = 50;  // globaler Scope: außerhalb jeder Funktion

function describeScope(): string
{
    // $passingThreshold existiert hier NICHT.
    // isset() prüft das, ohne eine Warnung auszulösen.
    $insideOnly = 'nur hier sichtbar';  // lokale Variable
    return isset($passingThreshold) ? 'sichtbar' : 'nicht sichtbar';
}

echo 'Äußere Variable in der Funktion: ' . describeScope() . "\n";
echo 'Lokale Variable außerhalb: ' . (isset($insideOnly) ? 'sichtbar' : 'nicht sichtbar') . "\n";

// Erwartete Ausgabe:
// Äußere Variable in der Funktion: nicht sichtbar
// Lokale Variable außerhalb: nicht sichtbar
//
// Häufiger Fehler: In der Funktion einfach $passingThreshold verwenden.
// PHP 8 meldet dann "Warning: Undefined variable $passingThreshold" und
// rechnet mit null weiter. $points >= null ist für jede Zahl true – so
// "besteht" plötzlich jede Person. Ein sehr gemeiner Fehler!

// =====================================================
// 2. Besser: Werte als Parameter übergeben, Ergebnis zurückgeben
// =====================================================

echo "\n--- 2. Parameter und Rückgabewert ---\n";

function hasPassed(int $points, int $threshold): bool
{
    // $points und $threshold sind lokale Variablen dieser Funktion.
    // Sie bekommen beim Aufruf die übergebenen Werte.
    return $points >= $threshold;
}

var_dump(hasPassed(10, $passingThreshold)); // false
var_dump(hasPassed(75, $passingThreshold)); // true

// Vorteil: Man sieht an jedem Aufruf, welche Werte die Funktion benutzt.
// Die Funktion lässt sich testen, ohne globale Variablen vorzubereiten.

// =====================================================
// 3. Das Schlüsselwort global (Folie 33)
// =====================================================

echo "\n--- 3. global ---\n";

$a = 1;
$b = 2;

function incA(): void
{
    global $a;   // "Ich meine die globale Variable $a."
    $a++;        // verändert die Variable AUSSERHALB der Funktion
    // $b ist hier weiterhin unbekannt.
}

incA();
echo "a: $a\n"; // a: 2
echo "b: $b\n"; // b: 2

// Warum global vermeiden?
// - Man sieht beim Aufruf incA() nicht, dass sich $a ändert.
// - Jede Funktion könnte jede globale Variable ändern. Fehler sind schwer
//   zu finden, je größer das Programm wird.
// - Die Funktion ist schwer zu testen und wiederzuverwenden.
// Besser:
function increment(int $value): int
{
    return $value + 1;
}
$a = increment($a);
echo "a nach increment(): $a\n"; // 3

// =====================================================
// 4. Statische lokale Variablen
// =====================================================

echo "\n--- 4. static ---\n";

// Normale lokale Variablen werden bei jedem Aufruf neu angelegt.
function countCallsNormal(): int
{
    $calls = 0;
    $calls++;
    return $calls;
}

// Eine static-Variable wird nur beim ERSTEN Aufruf initialisiert und
// behält danach ihren Wert zwischen den Aufrufen.
function countCallsStatic(): int
{
    static $calls = 0;
    $calls++;
    return $calls;
}

echo countCallsNormal() . ' ' . countCallsNormal() . ' ' . countCallsNormal() . "\n"; // 1 1 1
echo countCallsStatic() . ' ' . countCallsStatic() . ' ' . countCallsStatic() . "\n"; // 1 2 3

// Wichtig für Webseiten:
// "Zwischen den Aufrufen" heißt: innerhalb EINER Ausführung des Skripts.
// Jede HTTP-Anfrage startet das Skript neu – static beginnt dann wieder
// bei 0. Ein Besucherzähler lässt sich so NICHT bauen. Daten über mehrere
// Anfragen hinweg speichert man in Dateien (Modul 6), Datenbanken oder
// Sessions (spätere Sitzungen).
//
// Mehr zu static und Closures: 16-static-closures-and-dependency-injection.php

// Frage:
// Wenn du diese Datei zweimal hintereinander ausführst: Was gibt
// countCallsStatic() beim ersten Aufruf des zweiten Laufs zurück?

// Probiere aus:
// Rufe die Datei im Browser auf und lade mehrmals neu:
// http://localhost:8000/02-module-05-php/examples/10-variable-scope.php
// Ändert sich die Ausgabe von countCallsStatic()?
