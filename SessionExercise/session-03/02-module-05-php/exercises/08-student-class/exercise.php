<?php

// =====================================================
// Übung 08: Die Klasse Student verwenden
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/08-student-class/exercise.php

require_once __DIR__ . '/Student.php';

// Mit new entsteht ein Objekt. Die Argumente gehen an __construct().
$linus = new Student('Linus', 85);
$max = new Student('Max', 40);

// Mit -> rufst du Methoden eines Objekts auf (in Java wäre das ein Punkt).
echo $linus->getDescription() . PHP_EOL;
echo $max->getDescription() . PHP_EOL;

// TODO 1: Lege ein Array $students mit vier Student-Objekten an:
//         Linus 85, Anna 92, Max 40, Sarah 65


// TODO 2: Gib für jedes Objekt im Array mit foreach die Beschreibung aus.


// TODO 3: Zähle mit einer Schleife und hasPassed(), wie viele bestanden haben,
//         und gib aus:  Bestanden: 3 von 4


// TODO 4: Entferne die beiden // in der nächsten Zeile und führe die Datei aus.
//         Welcher Fehler erscheint und warum? Schreibe die Antwort als Kommentar
//         darunter und setze die // danach wieder davor.
// echo $linus->points;
