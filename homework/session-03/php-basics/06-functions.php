<?php
/*
 * Hausaufgabe B6: Funktionen
 *
 * Ausführen: php 06-functions.php
 *
 * Alle Funktionen sollen ihr Ergebnis mit return zurückgeben, NICHT mit echo.
 * Die Ausgabe passiert nur im Testbereich unten.
 */

// ---------------------------------------------------------------------------
// Aufgabe 1: Parameter und Rückgabewert
// ---------------------------------------------------------------------------
// TODO: Schreibe eine Funktion calculateBmi(float $weightKg, float $heightM): float,
//       die den BMI (Gewicht / Größe²) auf eine Nachkommastelle gerundet zurückgibt.


// ---------------------------------------------------------------------------
// Aufgabe 2: Standardwerte
// ---------------------------------------------------------------------------
// TODO: Schreibe eine Funktion formatGrade(float $grade, string $prefix = 'Note'): string,
//       die z. B. "Note: 1,7" zurückgibt (Komma statt Punkt, eine Nachkommastelle).
//       Tipp: number_format()


// ---------------------------------------------------------------------------
// Aufgabe 3: Funktion mit Array-Parameter
// ---------------------------------------------------------------------------
// TODO: Schreibe eine Funktion countLongWords(array $words, int $minLength = 5): int,
//       die zählt, wie viele Wörter mindestens $minLength Zeichen lang sind.


// ---------------------------------------------------------------------------
// Aufgabe 4: echo vs. return
// ---------------------------------------------------------------------------
// TODO: Erkläre in eigenen Worten, warum calculateBmi() return statt echo verwendet.
//       Was könntest du mit dem Ergebnis sonst nicht mehr machen?
//
// Deine Erklärung:
//


// ---------------------------------------------------------------------------
// Testbereich: Entferne die // vor den Zeilen, wenn deine Funktionen fertig sind.
// ---------------------------------------------------------------------------
// echo calculateBmi(70, 1.75) . "\n";                    // Erwartet: 22.9
// echo formatGrade(1.7) . "\n";                          // Erwartet: Note: 1,7
// echo formatGrade(2.25, 'Durchschnitt') . "\n";         // Erwartet: Durchschnitt: 2,3
// echo countLongWords(['PHP', 'Server', 'HTTP', 'Browser']) . "\n";     // Erwartet: 2
// echo countLongWords(['PHP', 'Server', 'HTTP', 'Browser'], 3) . "\n";  // Erwartet: 4
// echo countLongWords([]) . "\n";                        // Erwartet: 0
