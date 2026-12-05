<?php

// =====================================================
// Übung 06: Studierendenstatistik – Funktionen
// =====================================================
//
// Ein Datensatz ist ein assoziatives Array:
//
//   ['name' => 'Linus', 'points' => 85]
//
// Die Liste aller Studierenden ist ein Array aus solchen Arrays
// (ein mehrdimensionales Array).
//
// Regeln:
//   - Verwende foreach-Schleifen statt fertiger Array-Funktionen
//     (count() ist erlaubt).
//   - Bestanden ist man AB 50 Punkten. Verwende die Konstante PASSING_THRESHOLD.
//   - Ein leeres Array darf nie zu einem Fehler führen.
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 06

const PASSING_THRESHOLD = 50;

/**
 * Anzahl der Studierenden.
 */
function countStudents(array $students): int
{
    // TODO
    return -1;
}

/**
 * Anzahl der Studierenden mit mindestens PASSING_THRESHOLD Punkten.
 */
function countPassed(array $students): int
{
    // TODO: Zähler-Variable + foreach + if
    return -1;
}

/**
 * Höchste Punktzahl. Leeres Array → null (es gibt keine höchste Punktzahl).
 */
function findHighestScore(array $students): ?int
{
    // TODO: Merke dir den bisher höchsten Wert. Starte mit null.
    return -1;
}

/**
 * Durchschnitt der Punkte. Leeres Array → 0.0
 */
function calculateAverage(array $students): float
{
    // TODO: Summe in einer Schleife bilden, dann durch die Anzahl teilen.
    return -1.0;
}

/**
 * Eine Ausgabezeile für eine Person.
 *
 *   ['name' => 'Linus', 'points' => 85]  →  "Linus: 85 Punkte (bestanden)"
 *   ['name' => 'Max', 'points' => 40]    →  "Max: 40 Punkte (nicht bestanden)"
 */
function formatStudentLine(array $student): string
{
    // TODO: Zugriff auf die Werte mit $student['name'] und $student['points'].
    return '';
}
