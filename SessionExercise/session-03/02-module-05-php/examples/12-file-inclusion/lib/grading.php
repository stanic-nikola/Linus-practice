<?php

// =====================================================
// Wiederverwendbare Funktionen für Prüfungsergebnisse
// =====================================================
//
// Diese Datei gibt nichts aus. Sie definiert nur Funktionen und eine
// Konstante, die andere Dateien mit require_once laden.
//
// Warum require_once und nicht require?
// Würde diese Datei zweimal geladen, versuchte PHP die Funktionen zweimal
// zu definieren:
//   Fatal error: Cannot redeclare passesExam()
// require_once lädt die Datei höchstens einmal und verhindert das.

const PASSING_THRESHOLD = 50;

function passesExam(int $points): bool
{
    return $points >= PASSING_THRESHOLD;
}

function gradeLabel(int $points): string
{
    return passesExam($points) ? 'Bestanden' : 'Nicht bestanden';
}
