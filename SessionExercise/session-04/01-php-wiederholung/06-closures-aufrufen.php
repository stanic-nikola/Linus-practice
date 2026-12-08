<?php

// =====================================================
// 6. Closures aufrufen: das Klausur-Muster
// Folien: Modul 5, Folien 34–39
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/06-closures-aufrufen.php
//
// Diese Aufgabe kam in der echten Klausur (4 P) und in der Probeklausur (4 P):
// "Geben Sie den zugehörigen Funktionsaufruf an und speichern Sie das
//  Ergebnis in einer Variablen $ergebnis."
//
// Du musst Closures nicht im Detail verstehen. Du musst nur das MUSTER
// erkennen und den Aufruf richtig hinschreiben.

// =====================================================
// 6.1 Eine anonyme Funktion in einer Variable
// =====================================================

echo "--- 6.1 Anonyme Funktion ---\n";

$verdoppeln = function ($zahl) {
    return $zahl * 2;
};

// Die Variable $verdoppeln enthält eine FUNKTION. Aufrufen mit ():
echo $verdoppeln(21) . "\n";          // 42

// =====================================================
// 6.2 use: Werte von außen mitnehmen
// =====================================================
//
// Eine anonyme Funktion ist auch eine "geschlossene Box" (siehe Scope).
// Mit use ($variable) nimmt sie eine äußere Variable mit hinein.

echo "\n--- 6.2 use ---\n";

$faktor = 3;

$malFaktor = function ($zahl) use ($faktor) {
    return $zahl * $faktor;
};
echo $malFaktor(5) . "\n";            // 15

// Ohne use kennt die Funktion $faktor nicht:
//   Warning: Undefined variable $faktor
//   → gerechnet wird mit null, das Ergebnis ist 0 (bei Arrays: null)
//
// Klausur-Antwort "Wozu dient use? Was passiert ohne?":
//   use übernimmt die äußere Variable in den Gültigkeitsbereich der
//   anonymen Funktion. Ohne use ist die Variable dort undefiniert:
//   PHP gibt eine Warnung "Undefined variable" aus, und es wird mit null
//   weitergerechnet (das Ergebnis ist falsch bzw. null).

// =====================================================
// 6.3 DAS Klausur-Muster: eine Funktion, die eine Funktion zurückgibt
// =====================================================

echo "\n--- 6.3 Funktion gibt Funktion zurück ---\n";

$notenrechner = function () {                         // ← äußere Funktion (1)
    $grenzen = array(
        "bachelor" => array("sehr gut" => 90, "gut" => 75, "bestanden" => 50),
        "master"   => array("sehr gut" => 92, "gut" => 80, "bestanden" => 60)
    );

    return function ($studiengang, $stufe) use ($grenzen) {   // ← innere Funktion (2)
        return $grenzen[$studiengang][$stufe];
    };
};

// So liest du das:
//   $notenrechner()        ruft die ÄUSSERE Funktion auf.
//                          Ergebnis: die INNERE Funktion (noch keine Zahl!)
//   (...)("master", "gut") ruft die INNERE Funktion mit den Werten auf.
//                          Ergebnis: 80
//
// Merkregel: Zähle die "function"-Wörter. Zwei Mal "function" → zwei Mal ().

// Schritt für Schritt:
$rechner = $notenrechner();                 // 1. Aufruf: holt die innere Funktion
var_dump($rechner instanceof Closure);      // bool(true)  ← es ist eine Funktion, keine Zahl
$ergebnis = $rechner("master", "gut");      // 2. Aufruf: holt den Wert
echo $ergebnis . "\n";                      // 80

// In einer Zeile (gleiches Ergebnis):
$ergebnis = $notenrechner()("master", "gut");
echo $ergebnis . "\n";                      // 80

// Beide Schreibweisen geben in der Klausur volle Punkte.
//
// ❌ Typische Fehler:
//   $ergebnis = $grenzen["master"]["gut"];      $grenzen gibt es außen nicht
//   $ergebnis = $notenrechner("master", "gut"); nur EIN Aufruf → liefert die innere Funktion
//   $ergebnis = $notenrechner()(master, gut);   Strings ohne Anführungszeichen
//   $ergebnis = $notenrechner()("master", "gut")  ← Semikolon fehlt

// =====================================================
// 6.4 Gleiches Muster, anderer Inhalt (aus der echten Klausur)
// =====================================================

echo "\n--- 6.4 Farbmischung ---\n";

$farbmischung = function () {
    $sekundaerfarben = array(
        "rot"  => array("blau" => "violett", "gelb" => "orange"),
        "blau" => array("rot" => "violett", "gelb" => "grün"),
        "gelb" => array("blau" => "grün", "rot" => "orange")
    );

    return function ($farbe1, $farbe2) use ($sekundaerfarben) {
        return $sekundaerfarben[$farbe1][$farbe2];
    };
};

$ergebnis = $farbmischung()("rot", "blau");
echo $ergebnis . "\n";                      // violett

// =====================================================
// ✏️ Probiere aus
// =====================================================
//
// 1. Schreibe den Aufruf für "gelb" und "blau" in ZWEI Schritten
//    (erst $mischer = ..., dann $ergebnis = ...).
// 2. Entferne in 6.3 "use ($grenzen)" und führe die Datei aus.
//    Welche Warnungen erscheinen? Welchen Wert hat $ergebnis?
