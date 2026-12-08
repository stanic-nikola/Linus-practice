<?php

// =====================================================
// Übung 2: HTML-Tabelle mit PHP erzeugen
// =====================================================
//
// Das gleiche Muster wie in Probeklausur-Aufgabe 5 (III).
// Löse zuerst Übung 1, diese Seite verwendet summe().
//
// Ansehen im Browser (im Ordner sessionExercise/session-04):
//   php -S localhost:8000
//   http://localhost:8000/01-php-wiederholung/uebungen/02-wetter-tabelle.php
//
// Tests:
//   php 01-php-wiederholung/tests/run-tests.php 2

require_once __DIR__ . '/01-wetter-funktionen.php';

$wetterdaten = [
    ["datum" => "01.07.2026", "temperatur" => "28", "regen" => "0"],
    ["datum" => "02.07.2026", "temperatur" => "22", "regen" => "5"],
    ["datum" => "03.07.2026", "temperatur" => "31", "regen" => "0"],
    ["datum" => "04.07.2026", "temperatur" => "19", "regen" => "7"],
];
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Wetter</title>
    <style> .warm { color: red; } </style>
</head>
<body>
    <table>
        <tr><th>Datum</th><th>Temperatur</th><th>Regen</th></tr>
        <?php
        // TODO: Gib mit foreach für jeden Datensatz eine Zeile aus:
        //         <tr><td>DATUM</td><td>TEMPERATUR</td><td>REGEN</td></tr>
        //
        //       Ist die Temperatur GRÖSSER als 25, bekommt die Zeile die Klasse "warm":
        //         <tr class="warm"> ... </tr>
        //
        //       Tipp: Baue zuerst nur die Zeilen ohne Klasse. Wenn das klappt,
        //       ergänze das if für die Klasse.
        ?>
    </table>
    <?php
    // TODO: Gib unter der Tabelle aus:  <p>Summe Regen: 12 mm</p>
    //       Die Zahl berechnest du mit summe().
    ?>
</body>
</html>
