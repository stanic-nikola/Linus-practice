<?php

// =====================================================
// Übung 11: Exceptions – Funktionen
// =====================================================
//
// Eine Exception signalisiert: "Hier ist etwas schiefgelaufen, und ich
// (die Funktion) kann es nicht sinnvoll selbst lösen." Wer die Funktion
// aufruft, entscheidet mit try/catch, wie der Fehler behandelt wird.
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 11

/**
 * Prüft eine Punktzahl. Erlaubt sind 0 bis 100 (beide Grenzen inklusive).
 *
 * Gültig:   gibt die Punktzahl unverändert zurück.
 * Ungültig: wirft eine InvalidArgumentException mit der Nachricht
 *           "Ungültige Punktzahl: 120. Erlaubt sind 0 bis 100."
 *
 *   validateExamPoints(85)   →  85
 *   validateExamPoints(0)    →  0      (0 ist GÜLTIG!)
 *   validateExamPoints(120)  →  InvalidArgumentException
 */
function validateExamPoints(int $points): int
{
    // TODO: Wenn $points kleiner als 0 oder größer als 100 ist:
    //         throw new InvalidArgumentException("...");
    //       Sonst: $points zurückgeben.
    //
    //       Hinweis: Nach throw wird die Funktion sofort verlassen,
    //       ähnlich wie bei return. Ein else ist deshalb nicht nötig.
    return $points;
}

/**
 * Liefert einen lesbaren Text und stürzt NIE ab, auch nicht bei ungültigen Werten.
 *
 *   describeExamPoints(85)   →  "Gültige Punktzahl: 85"
 *   describeExamPoints(120)  →  "Fehler: Ungültige Punktzahl: 120. Erlaubt sind 0 bis 100."
 */
function describeExamPoints(int $points): string
{
    // TODO: Rufe validateExamPoints() in einem try-Block auf.
    //       Fange die InvalidArgumentException im catch-Block ab und
    //       verwende $exception->getMessage() für den Fehlertext.
    return '';
}

// ---------------------------------------------------------------------------
// Bonus: Eigene Exception-Klasse
// ---------------------------------------------------------------------------
// Lege hier die Klasse InvalidPointsException an. Sie erbt von
// InvalidArgumentException (class ... extends ...) und braucht keinen
// eigenen Inhalt. Wirf sie dann in validateExamPoints() statt der
// InvalidArgumentException. Die Tests prüfen das automatisch, sobald es
// die Klasse gibt.
