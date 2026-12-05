<?php

// =====================================================
// Thema: Arrays
// Folien: Modul 5, Folien 21–22
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/06-arrays.php
//
// Ein PHP-Array ist eine geordnete Liste von Schlüssel-Wert-Paaren.
// Es hat keine feste Größe und kann beliebige Werte enthalten.
// Unterschied zu Java: Dort hat ein Array eine feste Länge und einen
// festen Typ. PHP-Arrays verhalten sich eher wie Javas ArrayList und
// HashMap in einem.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Indizierte Arrays (numerische Schlüssel)
// =====================================================

echo "--- 1. Indizierte Arrays ---\n";

// Kurzschreibweise mit [] (die alte Schreibweise ist array(...)).
$courses = ['HTML', 'CSS', 'HTTP'];

// Ohne Angabe vergibt PHP die Schlüssel 0, 1, 2, ...
echo $courses[0] . "\n";        // HTML
echo $courses[2] . "\n";        // HTTP

// Element hinzufügen: [] ohne Schlüssel hängt hinten an.
$courses[] = 'PHP';

// Element ändern: über den Schlüssel.
$courses[0] = 'HTML5';

// count() liefert die Anzahl der Elemente.
echo 'Anzahl: ' . count($courses) . "\n"; // 4

// print_r() zeigt ein Array übersichtlicher als var_dump(), aber ohne Typen.
print_r($courses);

// Erwartete Ausgabe:
// Array
// (
//     [0] => HTML5
//     [1] => CSS
//     [2] => HTTP
//     [3] => PHP
// )

// =====================================================
// 2. Elemente entfernen mit unset()
// =====================================================

echo "\n--- 2. unset() ---\n";

unset($courses[1]); // entfernt 'CSS'
print_r($courses);

// Erwartete Ausgabe:
// Array
// (
//     [0] => HTML5
//     [2] => HTTP
//     [3] => PHP
// )
//
// Wichtig: Die Schlüssel werden NICHT neu nummeriert! Schlüssel 1 fehlt
// jetzt. Ein Zugriff auf $courses[1] würde eine Warnung auslösen.
// Brauchst du wieder 0, 1, 2, ..., hilft array_values():
$courses = array_values($courses);
print_r($courses); // [0] => HTML5, [1] => HTTP, [2] => PHP

// =====================================================
// 3. Assoziative Arrays (benannte Schlüssel)
// =====================================================

echo "\n--- 3. Assoziative Arrays ---\n";

// Mit => ordnest du einem Schlüssel einen Wert zu.
$student = [
    'name' => 'Linus',
    'course' => 'Web Engineering',
    'points' => 85,
    'isEnrolled' => true,   // Werte dürfen verschiedene Typen haben
];

echo $student['name'] . ' hat ' . $student['points'] . " Punkte.\n";

$student['points'] = 88;           // ändern
$student['semester'] = 3;          // neuen Schlüssel hinzufügen
unset($student['isEnrolled']);     // entfernen

print_r($student);

// =====================================================
// 4. Gemischte Schlüssel (Folie 21)
// =====================================================

echo "\n--- 4. Gemischte Schlüssel ---\n";

// Numerische und benannte Schlüssel lassen sich mischen.
// Erlaubt, aber selten sinnvoll (Folie 21: "Bedeutet nicht, dass dies auch
// sinnvoll ist").
$mixed = [];
$mixed[] = 'EINS';       // Schlüssel 0
$mixed[] = 'ZWEI';       // Schlüssel 1
$mixed[0] = 'NEU';       // überschreibt Schlüssel 0
$mixed['a'] = 5;         // benannter Schlüssel
$mixed[] = 'DREI';       // nächster freier Zahlenschlüssel: 2
print_r($mixed);

// Erwartete Ausgabe:
// Array
// (
//     [0] => NEU
//     [1] => ZWEI
//     [a] => 5
//     [2] => DREI
// )

// =====================================================
// 5. Mehrdimensionale Arrays
// =====================================================

echo "\n--- 5. Mehrdimensionale Arrays ---\n";

// Ein Array kann weitere Arrays enthalten. So bilden wir Tabellen ab:
// jede "Zeile" ist ein assoziatives Array.
$examResults = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
];

// Zugriff mit zwei Schlüsseln: erst die Zeile, dann die Spalte.
echo $examResults[1]['name'] . ': ' . $examResults[1]['points'] . "\n"; // Anna: 92

// Neue Zeile anhängen:
$examResults[] = ['name' => 'Sarah', 'points' => 65];
echo 'Anzahl Ergebnisse: ' . count($examResults) . "\n"; // 4

// Schleifen über Arrays zeigt 08-loops.php.

// =====================================================
// 6. Nützliche Array-Funktionen
// =====================================================

echo "\n--- 6. Array-Funktionen ---\n";

$points = [85, 92, 40, 65];

echo 'Summe:        ' . array_sum($points) . "\n";                  // 282
echo 'Durchschnitt: ' . array_sum($points) / count($points) . "\n"; // 70.5

// in_array(wert, array, true) prüft, ob ein Wert vorkommt.
// Das dritte Argument true sorgt für einen strikten Vergleich (===).
var_dump(in_array(40, $points, true));    // true
var_dump(in_array('40', $points, true));  // false: '40' ist ein String
var_dump(in_array('40', $points));        // true:  loser Vergleich!

// =====================================================
// 7. Fehlende Schlüssel
// =====================================================

echo "\n--- 7. Fehlende Schlüssel ---\n";

// Folie 21 sagt: "PHP gibt keine Warnungen aus, wenn Sie auf nicht
// definierte Array-Indizes zugreifen." Das galt für alte Versionen.
// PHP 8 meldet:   Warning: Undefined array key "email"
// und liefert null. Deshalb vorher prüfen:

if (isset($student['email'])) {
    echo $student['email'] . "\n";
} else {
    echo "Keine E-Mail-Adresse hinterlegt.\n";
}

// Kürzer mit dem Null-Coalescing-Operator ?? (mehr in 11-variable-checks...):
echo 'E-Mail: ' . ($student['email'] ?? 'unbekannt') . "\n";

// array_key_exists() prüft, ob der Schlüssel existiert – auch wenn der
// Wert null ist. Den Unterschied zu isset() zeigt 11-variable-checks...
var_dump(array_key_exists('name', $student));  // true

// Frage:
// $list = [10, 20, 30]; unset($list[0]); $list[] = 40;
// Welchen Schlüssel bekommt die 40? Erst überlegen, dann ausprobieren.

// Probiere aus:
// 1. Füge $examResults eine Person mit 0 Punkten hinzu. Wie ändern sich
//    Anzahl, Summe und Durchschnitt?
// 2. Greife bewusst auf $student['email'] ohne Prüfung zu und lies die
//    Warnung. Entferne die Zeile danach wieder.
