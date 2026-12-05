<?php

// =====================================================
// Übung 05: Prüfungsergebnisse – Funktion
// =====================================================
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 05

/**
 * Ordnet einer Punktzahl eine Bewertung zu.
 *
 *   90 bis 100       →  "Sehr gut"
 *   75 bis 89        →  "Gut"
 *   50 bis 74        →  "Bestanden"
 *   0 bis 49         →  "Nicht bestanden"
 *   alles andere     →  "Ungültige Punktzahl"   (z. B. -1 oder 101)
 */
function getGrade(int $points): string
{
    // TODO: Setze die Tabelle mit if / elseif / else um.
    //
    //       Überlege zuerst: In welcher Reihenfolge prüfst du die Fälle?
    //       Es ist sinnvoll, die ungültigen Werte ZUERST auszuschließen.
    //       Dann musst du in den weiteren Bedingungen nicht mehr an
    //       negative Zahlen oder Werte über 100 denken.
    return '';
}
