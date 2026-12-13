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
        foreach ($wetterdaten as $tag) {
            // Klasse "warm" nur bei Temperatur > 25, sonst keine Klasse
            $klasse = ((int) $tag["temperatur"] > 25) ? ' class="warm"' : '';

            echo "<tr$klasse>";
            echo "<td>" . htmlspecialchars($tag["datum"]) . "</td>";
            echo "<td>" . htmlspecialchars($tag["temperatur"]) . "</td>";
            echo "<td>" . htmlspecialchars($tag["regen"]) . "</td>";
            echo "</tr>\n";
      }
      ?>
    </table>
    <?php
    // TODO: Gib unter der Tabelle aus:  <p>Summe Regen: 12 mm</p>
    //       Die Zahl berechnest du mit summe().

    echo "<p>Summe Regen: " . summe($wetterdaten, "regen") . " mm</p>";
    ?>
</body>
</html>
