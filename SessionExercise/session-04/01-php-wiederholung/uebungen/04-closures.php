<?php

// =====================================================
// Übung 4: Closures aufrufen
// =====================================================
//
// Siehe 06-closures-aufrufen.php, Abschnitt 6.3.
// Ersetze jeweils null durch den richtigen Aufruf. Schreibe NICHT den Wert
// direkt hin (z. B. $ergebnis1 = 3.5;), sondern rufe die Funktion auf.
//
// Tests (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/tests/run-tests.php 4

// ---------------------------------------------------------------
// (a) Fahrpreis für Zone "B" mit einem "tag"-Ticket, in EINER Zeile.
// ---------------------------------------------------------------

$tarifrechner = function () {
    $preise = array(
        "A" => array("einzel" => 2.5, "tag" => 6.0),
        "B" => array("einzel" => 3.5, "tag" => 8.5)
    );

    return function ($zone, $ticket) use ($preise) {
        return $preise[$zone][$ticket];
    };
};

// TODO (a):
$ergebnis1 = $tarifrechner()("B", "tag");

// ---------------------------------------------------------------
// (b) Übersetzung von "danke" ins Englische ("en"), in ZWEI Schritten:
//     erst die innere Funktion in $uebersetze speichern, dann aufrufen.
// ---------------------------------------------------------------

$woerterbuch = function () {
    $woerter = array(
        "en" => array("hallo" => "hello", "danke" => "thank you"),
        "es" => array("hallo" => "hola", "danke" => "gracias")
    );

    return function ($sprache, $wort) use ($woerter) {
        return $woerter[$sprache][$wort];
    };
};

// TODO (b):
$uebersetze = $woerterbuch();
$ergebnis2 = $uebersetze("en", "danke");

// ---------------------------------------------------------------
// (c) Knobelaufgabe: Hier bekommt schon die ÄUSSERE Funktion einen Wert.
//     Erzeuge den Text "Guten Morgen, Linus!" in EINER Zeile.
// ---------------------------------------------------------------

$begruessung = function ($gruss) {
    return function ($name) use ($gruss) {
        return "$gruss, $name!";
    };
};

// TODO (c):
$ergebnis3 = $begruessung("Guten Morgen")("Linus");
