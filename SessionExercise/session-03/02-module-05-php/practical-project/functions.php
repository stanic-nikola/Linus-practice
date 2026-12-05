<?php

// =====================================================
// Praxisprojekt Studierendenverwaltung – Funktionen
// =====================================================
//
// Hier steht die wiederverwendbare Logik (Schritt 4 und 5 der README).
// index.php lädt diese Datei mit require_once, und die Tests in
// tests/run-tests.php prüfen jede Funktion.
//
// Ein Datensatz sieht so aus:  ['name' => 'Linus', 'points' => 85]
//
// Regeln:
//   - Funktionen geben ihr Ergebnis mit return zurück (kein echo).
//   - Verwende die Konstante PASSING_THRESHOLD statt der Zahl 50.
//   - Ein leeres Array darf zu keinem Fehler führen (keine Division durch 0).
//   - Verwende bereits geschriebene Funktionen wieder, statt Code zu kopieren.
//
// Die Funktionen liefern vorerst Platzhalter. Ersetze jedes TODO.

const PASSING_THRESHOLD = 50;

/**
 * Hat jemand mit dieser Punktzahl bestanden? Bestanden ist man AB 50 Punkten.
 */
function hasPassed(int $points): bool
{
    // TODO
    return false;
}

/**
 * Status-Text für die Tabelle: "Bestanden" oder "Nicht bestanden".
 */
function getStatusLabel(int $points): string
{
    // TODO: hasPassed() wiederverwenden.
    return '';
}

/**
 * Anzahl der Studierenden, die bestanden haben.
 */
function countPassed(array $students): int
{
    // TODO
    return 0;
}

/**
 * Anzahl der Studierenden, die nicht bestanden haben.
 */
function countFailed(array $students): int
{
    // TODO: Geht es auch ohne eigene Schleife? (Gesamtzahl minus bestanden)
    return 0;
}

/**
 * Durchschnitt der Punkte. Leeres Array → 0.0
 */
function calculateAverage(array $students): float
{
    // TODO
    return 0.0;
}

/**
 * Bestehensquote in Prozent (z. B. 3 von 4 → 75.0). Leeres Array → 0.0
 */
function calculatePassRate(array $students): float
{
    // TODO
    return 0.0;
}

// ---------------------------------------------------------------------------
// Schritt 8 (optional): Ergänze hier z. B. sortStudentsByPoints().
// Die Tests prüfen optionale Funktionen automatisch, sobald es sie gibt.
// ---------------------------------------------------------------------------
