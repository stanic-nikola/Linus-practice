<?php

// =====================================================
// Übung 05: Prüfungsergebnisse und Grenzfälle
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/05-exam-results/exercise.php

require_once __DIR__ . '/functions.php';

// Diese Punktzahlen liegen genau AN den Grenzen der Bewertungstabelle.
// Fehler in Bedingungen (z. B. > statt >=) zeigen sich fast immer genau hier.
//
// Aufgabe vor dem Ausführen: Schreibe hinter jede Zahl als Kommentar,
// welche Bewertung du erwartest.
$testScores = [
    -1,   // Vorhersage:
    0,    // Vorhersage:
    49,   // Vorhersage:
    50,   // Vorhersage:
    74,   // Vorhersage:
    75,   // Vorhersage:
    89,   // Vorhersage:
    90,   // Vorhersage:
    100,  // Vorhersage:
    101,  // Vorhersage:
];

// TODO 1: Gib für jede Punktzahl in $testScores eine Zeile aus:
//
//   -1 Punkte: Ungültige Punktzahl
//   0 Punkte: Nicht bestanden
//   ...
//
//   Verwende eine foreach-Schleife und die Funktion getGrade().


// TODO 2: Zähle in derselben oder einer zweiten Schleife, wie viele der
//         Punktzahlen GÜLTIG sind, also nicht "Ungültige Punktzahl" ergeben.
//         Gib danach aus:
//
//   Gültige Punktzahlen: 8 von 10
