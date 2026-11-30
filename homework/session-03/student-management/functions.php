<?php
/*
 * Hausaufgabe C: Studierendenverwaltung – Funktionen
 *
 * Setze hier die wiederverwendbare Logik um. index.php lädt diese Datei mit
 * require_once, und die Tests in ../tests/run-tests.php prüfen jede Funktion.
 *
 * Ein Studierenden-Datensatz sieht so aus: ['name' => 'Linus', 'points' => 85]
 *
 * Regeln:
 *   - Funktionen geben ihr Ergebnis mit return zurück (kein echo).
 *   - Verwende die Konstante PASSING_THRESHOLD statt der Zahl 50.
 *   - Ein leeres Array darf zu keinem Fehler führen (keine Division durch 0).
 *   - Verwende bereits geschriebene Funktionen wieder, statt Code zu kopieren.
 */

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
 * Liefert den Status-Text für die Tabelle: "Bestanden" oder "Nicht bestanden".
 */
function getStatusLabel(int $points): string
{
    // TODO
    return '';
}

/**
 * Zählt, wie viele Studierende bestanden haben.
 */
function countPassed(array $students): int
{
    // TODO
    return 0;
}

/**
 * Zählt, wie viele Studierende nicht bestanden haben.
 */
function countFailed(array $students): int
{
    // TODO
    return 0;
}

/**
 * Berechnet den Durchschnitt der Punkte. Leeres Array → 0.0
 */
function calculateAverage(array $students): float
{
    // TODO
    return 0.0;
}

/**
 * Berechnet die Bestehensquote in Prozent (z. B. 3 von 4 → 75.0). Leeres Array → 0.0
 */
function calculatePassRate(array $students): float
{
    // TODO
    return 0.0;
}

// ---------------------------------------------------------------------------
// Bonus-Funktionen (optional): Ergänze sie hier, wenn du die Bonusaufgaben
// bearbeitest. Die Tests prüfen sie automatisch, sobald sie existieren.
// Namen und Signaturen stehen in der README.
// ---------------------------------------------------------------------------
