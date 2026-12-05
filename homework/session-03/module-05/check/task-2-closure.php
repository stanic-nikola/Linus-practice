<?php
/*
 * Probeklausur Modul 5, Aufgabe 2: Closures und verschachtelte Arrays
 *
 * Schritt 2: Übertrage deine Papierlösung UNVERÄNDERT in die markierte Zeile,
 * führe die Datei aus und vergleiche. Erst danach korrigieren.
 *
 * Ausführen (im Ordner homework/session-03):
 *   php module-05/check/task-2-closure.php
 */

// Gegeben (nicht verändern)
$notenrechner = function () {
    $grenzen = array(
        "bachelor" => array("sehr gut" => 90, "gut" => 75, "bestanden" => 50),
        "master"   => array("sehr gut" => 92, "gut" => 80, "bestanden" => 60)
    );

    return function ($studiengang, $stufe) use ($grenzen) {
        return $grenzen[$studiengang][$stufe];
    };
};

// TODO (I): Dein Funktionsaufruf. Das Ergebnis steht danach in $ergebnis.


var_dump($ergebnis ?? 'noch kein $ergebnis');

// TODO (III): Entferne zum Ausprobieren in einer KOPIE der Funktion "use ($grenzen)".
// Was gibt PHP aus? Passt das zu deiner Antwort in exam.md?
