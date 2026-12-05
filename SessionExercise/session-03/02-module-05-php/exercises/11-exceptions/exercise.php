<?php

// =====================================================
// Übung 11: Ungültige Punktzahlen mit Exceptions ablehnen
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/11-exceptions/exercise.php

require_once __DIR__ . '/functions.php';

// -----------------------------------------------------
// Teil 1: describeExamPoints() fängt Fehler selbst ab
// -----------------------------------------------------
$inputs = [85, 0, 100, -5, 120];

foreach ($inputs as $points) {
    echo describeExamPoints($points) . PHP_EOL;
}

// -----------------------------------------------------
// Teil 2: Eine Exception selbst abfangen
// -----------------------------------------------------

// TODO 1: Entferne die beiden // vor der nächsten Zeile und führe die Datei aus.
//         Was passiert mit der Zeile "Das Skript läuft weiter." darunter?
//         Notiere die Antwort als Kommentar und setze die // wieder davor.
// validateExamPoints(150);

// TODO 2: Rufe validateExamPoints(150) jetzt in einem try-Block auf.
//         Fange die Exception ab und gib aus:
//
//   Abgefangen: Ungültige Punktzahl: 150. Erlaubt sind 0 bis 100.


echo 'Das Skript läuft weiter.' . PHP_EOL;

// Frage: Warum ist es besser, eine Exception zu werfen, als in
//        validateExamPoints() direkt eine Fehlermeldung mit echo auszugeben?
