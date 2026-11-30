<?php
/*
 * Optionaler Ausblick 9b: Anonyme Funktionen, Callbacks und Closures
 *
 * Ausführen: php 02-anonymous-functions-and-closures.php
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
];

// ---------------------------------------------------------------------------
// 1. Anonyme Funktion: eine Funktion ohne Namen, gespeichert in einer Variable
// ---------------------------------------------------------------------------
$double = function (int $number): int {
    return $number * 2;
};
echo $double(21) . "\n";

// ---------------------------------------------------------------------------
// 2. Callbacks: eine Funktion als Argument an eine andere Funktion übergeben
// ---------------------------------------------------------------------------
// array_map ruft den Callback für jedes Element auf und sammelt die Ergebnisse.
$names = array_map(function (array $student): string {
    return $student['name'];
}, $students);
print_r($names);

// usort sortiert mit einem Vergleichs-Callback (<=> liefert -1, 0 oder 1).
usort($students, function (array $a, array $b): int {
    return $b['points'] <=> $a['points'];
});
echo 'Beste Person: ' . $students[0]['name'] . "\n";

// ---------------------------------------------------------------------------
// 3. Closures und use: Variablen von außen "mitnehmen"
// ---------------------------------------------------------------------------
$threshold = 50;

// Ohne "use" würde die Funktion $threshold nicht kennen (siehe Scope in Übung 7).
$passed = array_filter($students, function (array $student) use ($threshold): bool {
    return $student['points'] >= $threshold;
});
echo count($passed) . " bestanden\n";

// Arrow Functions (fn) übernehmen äußere Variablen automatisch, sind aber auf einen Ausdruck beschränkt.
$failed = array_filter($students, fn(array $student): bool => $student['points'] < $threshold);
echo count($failed) . " nicht bestanden\n";

// Vorhersage: use kopiert den Wert zum Zeitpunkt der Definition. Was wird ausgegeben?
$bonus = 5;
$addBonus = function (int $points) use ($bonus): int {
    return $points + $bonus;
};
$bonus = 100;
echo $addBonus(40) . "\n";

// TODO: Erzeuge mit array_map ein Array mit Strings wie "Linus: 85 Punkte".
