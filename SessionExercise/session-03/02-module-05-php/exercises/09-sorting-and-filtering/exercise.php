<?php

// =====================================================
// Übung 09: Sortieren und Filtern mit Callbacks
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/09-sorting-and-filtering/exercise.php

require_once __DIR__ . '/functions.php';

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
    ['name' => 'Tom', 'points' => 50],
];

// implode() verbindet die Elemente eines Arrays zu einem String.
echo 'Original:          ' . implode(', ', getNames($students)) . PHP_EOL;
echo 'Nach Punkten:      ' . implode(', ', getNames(sortByPointsDescending($students))) . PHP_EOL;
echo 'Nach Namen:        ' . implode(', ', getNames(sortByName($students))) . PHP_EOL;

// TODO 1: Lege eine anonyme Funktion in der Variable $hasPassed ab.
//         Sie bekommt einen Datensatz und liefert true ab 50 Punkten.


// TODO 2: Filtere mit filterStudents() und $hasPassed und gib die Namen aus:
//
//   Bestanden:         Linus, Anna, Sarah, Tom


// TODO 3: Filtere mit einer anonymen Funktion, die du DIREKT beim Aufruf
//         schreibst (ohne Variable), alle Personen mit mindestens 80 Punkten:
//
//   Mindestens 80:     Linus, Anna


// TODO 4: Kombiniere: Erst filtern (bestanden), dann sortieren (nach Punkten):
//
//   Bestanden, sortiert: Anna, Linus, Sarah, Tom


// TODO 5: Prüfe, ob das Original noch unverändert ist:
//
//   Original danach:   Linus, Anna, Max, Sarah, Tom
