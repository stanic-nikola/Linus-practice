<?php

// =====================================================
// Übung 1: Summe, Durchschnitt, Zählen
// =====================================================
//
// Das gleiche Muster wie in Probeklausur-Aufgabe 5, mit anderen Daten.
// Siehe 03-arrays.php, Abschnitt 3.5.
//
// Tests (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/tests/run-tests.php 1
//
// Ein Datensatz sieht so aus. Die Zahlen sind STRINGS (wie bei einer REST-Schnittstelle):
//
//   ["datum" => "01.07.2026", "temperatur" => "28", "regen" => "0"]

/**
 * Gibt die Summe des Feldes $feld über alle Datensätze als int zurück.
 *
 *   summe($daten, "regen")  →  z. B. 12
 */
function summe(array $datensaetze, string $feld): int
{
    // TODO: Startwert, foreach, (int) umwandeln und addieren, Ergebnis zurückgeben.
    $ergebnis = 0;
    foreach($datensaetze as $daten){
        $ergebnis += (int) ($daten[$feld]);
    }
    return $ergebnis;
}

/**
 * Gibt den Durchschnitt des Feldes $feld als float zurück.
 * Bei einem leeren Array: 0.0 (keine Division durch 0).
 */
function durchschnitt(array $datensaetze, string $feld): float
{
    if(count($datensaetze) === 0){
        return 0.0;
    }

    // TODO: Leeres Array zuerst abfangen. Dann summe() wiederverwenden.
    return summe($datensaetze, $feld) / count($datensaetze);
}

/**
 * Zählt, bei wie vielen Datensätzen der Wert von $feld GRÖSSER als $grenze ist.
 *
 *   anzahlUeber($daten, "temperatur", 25)  →  Anzahl der Tage über 25 Grad
 */
function anzahlUeber(array $datensaetze, string $feld, int $grenze): int
{
    // TODO: Zähler vor der Schleife, in der Schleife mit if prüfen und hochzählen.
    $anzahl=0;
    foreach($datensaetze as $daten){
        if((int)$daten[$feld] > $grenze){
            $anzahl++;
        }
    }
    return $anzahl;
}
