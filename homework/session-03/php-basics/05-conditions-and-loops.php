<?php
/*
 * Hausaufgabe B5: Bedingungen und Schleifen
 *
 * Ausführen: php 05-conditions-and-loops.php
 */

// ---------------------------------------------------------------------------
// Aufgabe 1: if, elseif, else
// ---------------------------------------------------------------------------
$temperatures = [-3, 8, 19, 27];

// TODO: Gib für jede Temperatur mit foreach eine Kleidungsempfehlung aus:
//       unter 5 Grad: "Winterjacke", 5 bis 17 Grad: "Pullover",
//       18 bis 25 Grad: "T-Shirt", über 25 Grad: "Sonnencreme".
//
// Erwartete Ausgabe:
// -3 Grad: Winterjacke
// 8 Grad: Pullover
// 19 Grad: T-Shirt
// 27 Grad: Sonnencreme


// ---------------------------------------------------------------------------
// Aufgabe 2: for
// ---------------------------------------------------------------------------
// TODO: Gib mit einer for-Schleife die Übungsblätter 1 bis 5 aus.
//       Blatt 3 fällt aus: Überspringe es mit continue.
//
// Erwartete Ausgabe:
// Übungsblatt 1
// Übungsblatt 2
// Übungsblatt 4
// Übungsblatt 5


// ---------------------------------------------------------------------------
// Aufgabe 3: while
// ---------------------------------------------------------------------------
// Ein Akku hat 100 %. Jede Stunde Videostreaming verbraucht 15 %.
// TODO: Berechne mit einer while-Schleife, nach wie vielen vollen Stunden der
//       Akku unter 20 % fällt, und gib das Ergebnis aus.
//
// Erwartete Ausgabe:
// Nach 6 Stunden: 10 %


// ---------------------------------------------------------------------------
// Aufgabe 4: foreach mit Schlüssel und break
// ---------------------------------------------------------------------------
$queue = ['Anna' => 'wartend', 'Max' => 'wartend', 'Sarah' => 'krank', 'Linus' => 'wartend'];

// TODO: Gib nacheinander "Aufruf: <Name>" aus. Sobald eine Person den Status
//       "krank" hat, gib "Sprechstunde beendet" aus und beende die Schleife mit break.
//
// Erwartete Ausgabe:
// Aufruf: Anna
// Aufruf: Max
// Sprechstunde beendet
