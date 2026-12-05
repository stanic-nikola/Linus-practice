<?php

// =====================================================
// Übung 07: Wiederverwendbare Funktionen (Refactoring)
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/07-refactoring/exercise.php
//
// Dieses Skript FUNKTIONIERT bereits. Es ist aber schlecht wartbar:
// Dieselbe Logik steht dreimal fast identisch hintereinander.
//
// Deine Aufgabe (Details in der README.md):
//   1. Finde die doppelten Code-Teile und markiere sie mit Kommentaren.
//   2. Lege eine neue Datei grade-functions.php in diesem Ordner an.
//   3. Schreibe dort die Funktionen calculateAverage(), countPassed()
//      und formatCourseSummary().
//   4. Lade die Datei hier mit require_once und ersetze die drei Blöcke.
//   5. Die Ausgabe muss danach EXAKT gleich bleiben.
//
// Refactoring bedeutet: Die Struktur des Codes verbessern, ohne sein
// Verhalten zu ändern. Führe das Skript deshalb VOR deinen Änderungen
// einmal aus und notiere die Ausgabe zum Vergleich.

// TODO: require_once für grade-functions.php (mit __DIR__)


$webEngineeringPoints = [85, 92, 40, 65];
$databasePoints = [55, 48, 77];
$mathematicsPoints = []; // Noch keine Ergebnisse eingetragen.

// -----------------------------------------------------
// Kurs 1: Web Engineering
// -----------------------------------------------------
$sum = 0;
foreach ($webEngineeringPoints as $points) {
    $sum = $sum + $points;
}
$average = $sum / count($webEngineeringPoints);

$passed = 0;
foreach ($webEngineeringPoints as $points) {
    if ($points >= 50) {
        $passed++;
    }
}

echo 'Web Engineering: ' . count($webEngineeringPoints) . ' Teilnehmende, Durchschnitt '
    . number_format($average, 1) . ' Punkte, ' . $passed . ' bestanden' . PHP_EOL;

// -----------------------------------------------------
// Kurs 2: Datenbanken
// -----------------------------------------------------
$sum = 0;
foreach ($databasePoints as $points) {
    $sum = $sum + $points;
}
$average = $sum / count($databasePoints);

$passed = 0;
foreach ($databasePoints as $points) {
    if ($points >= 50) {
        $passed++;
    }
}

echo 'Datenbanken: ' . count($databasePoints) . ' Teilnehmende, Durchschnitt '
    . number_format($average, 1) . ' Punkte, ' . $passed . ' bestanden' . PHP_EOL;

// -----------------------------------------------------
// Kurs 3: Mathematik
// -----------------------------------------------------
// Hier hat jemand nachträglich an die Division durch 0 gedacht –
// aber NUR in diesem Block. In den anderen beiden Blöcken fehlt die
// Prüfung. Genau solche Ungleichheiten entstehen durch kopierten Code.
$sum = 0;
foreach ($mathematicsPoints as $points) {
    $sum = $sum + $points;
}
if (count($mathematicsPoints) > 0) {
    $average = $sum / count($mathematicsPoints);
} else {
    $average = 0.0;
}

$passed = 0;
foreach ($mathematicsPoints as $points) {
    if ($points >= 50) {
        $passed++;
    }
}

echo 'Mathematik: ' . count($mathematicsPoints) . ' Teilnehmende, Durchschnitt '
    . number_format($average, 1) . ' Punkte, ' . $passed . ' bestanden' . PHP_EOL;
