<?php

// =====================================================
// Übung 06: Studierendenstatistik
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/06-student-statistics/exercise.php

require_once __DIR__ . '/functions.php';

// Ein mehrdimensionales Array: eine Liste (indiziert) aus Datensätzen
// (assoziativ). $students[0]['name'] ist also "Linus".
$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
    ['name' => 'Tom', 'points' => 50],
];

// Vorab-Fragen (als Kommentar beantworten, bevor du programmierst):
//   1. Wie greifst du auf die Punkte von Sarah zu?
//   2. Was liefert count($students)? Und was count($students[0])?
//   3. Hat Tom mit genau 50 Punkten bestanden?

// TODO 1: Gib alle Studierenden mit foreach und formatStudentLine() aus.
//
//   Linus: 85 Punkte (bestanden)
//   ...


// TODO 2: Gib die Statistik mit deinen Funktionen aus. Den Durchschnitt
//         mit genau einer Nachkommastelle (Tipp: number_format($wert, 1)).
//
//   Anzahl Studierende: 5
//   Bestanden: 4
//   Höchste Punktzahl: 92
//   Durchschnitt: 66.4
