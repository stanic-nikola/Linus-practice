<?php
/*
 * Hausaufgabe B2: Strikte und lose Vergleiche
 *
 * Ausführen: php 02-comparisons.php
 */

// ---------------------------------------------------------------------------
// Aufgabe 1: == oder ===?
// ---------------------------------------------------------------------------
// TODO: Schreibe zu jeder Zeile deine Vorhersage (true/false) als Kommentar.
//       Führe die Datei danach aus und vergleiche.
var_dump(42 == '42');      // Vorhersage:
var_dump(42 === '42');     // Vorhersage:
var_dump(0 == '');         // Vorhersage:
var_dump(null == 0);       // Vorhersage:
var_dump(null === 0);      // Vorhersage:
var_dump('abc' == 0);      // Vorhersage:
var_dump(1.5 == '1.50');   // Vorhersage:
var_dump(true != 'true');  // Vorhersage:
var_dump(true !== 'true'); // Vorhersage:

// TODO: Erkläre in zwei Sätzen den Unterschied zwischen == und ===
//       sowie zwischen != und !==.
//
// Deine Erklärung:
//


// ---------------------------------------------------------------------------
// Aufgabe 2: Fehler finden
// ---------------------------------------------------------------------------
// Ein Login-Formular liefert den PIN-Code immer als String. Der Vergleich unten
// liefert ein falsches Ergebnis.
$storedPin = '0123';
$enteredPin = '123';

if ($storedPin == $enteredPin) {
    echo "PIN korrekt\n";
} else {
    echo "PIN falsch\n";
}

// TODO: Was wird ausgegeben, und warum ist das ein Problem?
//       Korrigiere den Vergleich, sodass "PIN falsch" ausgegeben wird.
//
// Erwartete Ausgabe nach der Korrektur:
// PIN falsch


// ---------------------------------------------------------------------------
// Aufgabe 3: Logische Operatoren
// ---------------------------------------------------------------------------
$age = 20;
$hasStudentId = true;
$isWeekend = false;

// TODO: Lege $getsDiscount an. Rabatt gibt es, wenn die Person einen
//       Studierendenausweis hat UND jünger als 27 ist, ODER wenn Wochenende ist.
//       Gib $getsDiscount mit var_dump() aus.
//
// Erwartete Ausgabe:
// bool(true)
