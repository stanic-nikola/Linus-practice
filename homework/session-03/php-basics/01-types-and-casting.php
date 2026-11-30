<?php
/*
 * Hausaufgabe B1: Variablen, Datentypen und Type Casting
 *
 * Ausführen: php 01-types-and-casting.php
 *
 * Löse die Aufgaben unter den TODO-Kommentaren. Vergleiche deine Ausgabe mit
 * der Zeile "Erwartete Ausgabe". Lass die TODO-Kommentare stehen.
 */

// ---------------------------------------------------------------------------
// Aufgabe 1: Variablen anlegen
// ---------------------------------------------------------------------------
// TODO: Lege diese Variablen an und gib jede mit var_dump() aus:
//   $libraryName  → der Text "Hochschulbibliothek"
//   $openingHour  → die ganze Zahl 8
//   $lateFee      → die Kommazahl 0.5
//   $isOpenToday  → wahr
//   $closedReason → kein Wert (null)
//
// Erwartete Ausgabe:
// string(19) "Hochschulbibliothek"
// int(8)
// float(0.5)
// bool(true)
// NULL


// ---------------------------------------------------------------------------
// Aufgabe 2: Formularwerte umwandeln
// ---------------------------------------------------------------------------
// Diese Werte kommen aus einem Formular und sind deshalb alle Strings.
$borrowedBooksInput = '3';
$daysLateInput = '4';
$wantsReminderInput = '1';

// TODO: Wandle die Werte mit Type Casting in passende Typen um
//       ($borrowedBooks: int, $daysLate: int, $wantsReminder: bool)
//       und gib alle drei mit var_dump() aus.
//
// Erwartete Ausgabe:
// int(3)
// int(4)
// bool(true)


// TODO: Berechne die Mahngebühr $totalFee = Anzahl Bücher * Tage * $lateFee
//       und gib sie mit var_dump() aus.
//
// Erwartete Ausgabe:
// float(6)


// ---------------------------------------------------------------------------
// Aufgabe 3: Vorhersagen
// ---------------------------------------------------------------------------
// TODO: Schreibe hinter jede Zeile deine Vorhersage als Kommentar, BEVOR du die
//       Datei ausführst. Erkläre danach in einem Satz, warum (int) '7 Tage' eine 7
//       ergibt, (int) 'Tage: 7' aber nicht.
var_dump((int) '7 Tage');   // Vorhersage:
var_dump((int) 'Tage: 7');  // Vorhersage:
var_dump((float) '2.75');   // Vorhersage:
var_dump((bool) '0');       // Vorhersage:
var_dump((bool) 'nein');    // Vorhersage:
var_dump((string) 12.0);    // Vorhersage:

// Deine Erklärung:
//
