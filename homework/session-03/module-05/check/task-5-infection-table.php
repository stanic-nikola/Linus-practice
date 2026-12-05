<?php
/*
 * Probeklausur Modul 5, Aufgabe 5: Vorlage vervollständigen
 *
 * Schritt 2: Übertrage zuerst deine Papierlösung UNVERÄNDERT, committe sie
 * (siehe README) und teste erst dann.
 *
 * Im Browser ansehen (im Ordner homework/session-03):
 *   php -S localhost:8000
 *   → http://localhost:8000/module-05/check/task-5-infection-table.php
 *
 * Test:  php module-05/tests/run-tests.php 5
 */

$datensaetze = [
    ["datum" => "08.01.2021", "neuinfiziert" => "411", "genesen" => "103", "verstorben" => "8"],
    ["datum" => "09.01.2021", "neuinfiziert" => "97",  "genesen" => "120", "verstorben" => "3"],
    ["datum" => "10.01.2021", "neuinfiziert" => "64",  "genesen" => "88",  "verstorben" => "1"],
    ["datum" => "11.01.2021", "neuinfiziert" => "305", "genesen" => "99",  "verstorben" => "5"],
];

function summe(array $datensaetze, string $feld): int
{
    // (I)

}

function durchschnitt(array $datensaetze, string $feld): float
{
    // (II)

}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Infektionszahlen</title>
    <style> .rot { color: red; } </style>
</head>
<body>
    <table>
        <tr><th>Datum</th><th>Neuinfiziert</th><th>Genesen</th><th>Verstorben</th></tr>
        <!-- (III) -->

    </table>
    <!-- (III) Summe -->

</body>
</html>
