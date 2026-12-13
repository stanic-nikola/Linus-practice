<?php

// =====================================================
// Übung 3: Fehler finden
// =====================================================
//
// Erst auf Papier: Arbeitsblatt, Aufgabe 4. DANN hier korrigieren.
//
// Das Skript soll genau das ausgeben:
//
//   PHP lernen: empfohlen
//   HTML kompakt: nicht empfohlen
//   HTTP verstehen: empfohlen
//   Empfohlen: 2 von 3
//   Erstes Buch: PHP lernen
//
// Im Code stecken FÜNF Fehler. Korrigiere sie, bis die Tests bestanden sind.
// Schreibe zu jedem Fehler einen kurzen Kommentar, WARUM er falsch war.
//
// Ausführen und testen (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/uebungen/03-fehler-finden.php
//   php 01-php-wiederholung/tests/run-tests.php 3

$mindestSterne = 4;

$buecher = [
    ["titel" => "PHP lernen", "sterne" => 5],
    ["titel" => "HTML kompakt", "sterne" => 3],
    ["titel" => "HTTP verstehen", "sterne" => 4],
];

function istEmpfohlen(int $sterne, int $mindestSterne): bool
{
    return $sterne >= $mindestSterne;
}

$anzahl = 0;

foreach($buecher as $buch) {
    if (istEmpfohlen($buch["sterne"], $mindestSterne)) {
        echo $buch["titel"] . ": empfohlen\n";
        $anzahl++;
    } else {
        echo $buch["titel"] . ": nicht empfohlen\n";
    }
}

echo "Empfohlen: $anzahl von " . count($buecher) . "\n";
echo "Erstes Buch: " . $buecher[0]["titel"] . "\n";
