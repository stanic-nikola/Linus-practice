<?php
/*
 * Optionale Übung 8b: Konstanten
 *
 * Ausführen: php constants.php
 *
 * Konstanten haben einen festen Wert, der sich nach der Definition nicht mehr
 * ändern lässt. Sie haben kein $ und werden üblicherweise GROSS geschrieben.
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const PASSING_THRESHOLD = 50;           // bevorzugte Schreibweise
define('APP_NAME', 'Kursübersicht');    // ältere Schreibweise, geht auch in if-Blöcken

echo APP_NAME . "\n";
echo 'Bestanden ab ' . PASSING_THRESHOLD . " Punkten\n";

// Konstanten sind auch in Funktionen sichtbar (anders als normale Variablen):
function hasPassed(int $points): bool
{
    return $points >= PASSING_THRESHOLD;
}
var_dump(hasPassed(50));

// Eingebaute Konstanten
echo PHP_VERSION . "\n";
echo PHP_INT_MAX . "\n";
echo __FILE__ . "\n"; // "magische" Konstante: Pfad dieser Datei
echo __DIR__ . "\n";  // Ordner dieser Datei, wichtig für include/require

// Vorhersage: Was passiert, wenn du die nächste Zeile aktivierst?
// PASSING_THRESHOLD = 40;

// TODO: Lege eine Konstante MAX_POINTS = 100 an und gib aus, wie viel Prozent
//       65 Punkte sind. Erwartet: 65
