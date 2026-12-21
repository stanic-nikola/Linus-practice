<?php

// =====================================================
// Gesamtübung, Schritt 3: Messwerte als Tabelle anzeigen
// =====================================================
//
// Diese Seite wird auf zwei Arten aufgerufen:
//   GET   über den Link "Alle Messwerte" in index.html
//   POST  über dein Formular in index.html (action="messwerte.php", method="post")
//
// Ansehen im Browser (im Ordner homework/session-05/gesamtuebung):
//   php -S localhost:8000
//   http://localhost:8000/messwerte.php
//
// Test:
//   php tests/run-tests.php

// Gegeben (nicht ändern): Grenzwerte in µg/m³. Dasselbe Muster wie in der Klausur (Farbmischung).
$grenzwertRechner = function () {
    $grenzwerte = array(
        "feinstaub" => array("tag" => 50, "jahr" => 40),
        "ozon"      => array("stunde" => 180, "tag" => 120)
    );

    return function ($stoff, $zeitraum) use ($grenzwerte) {
        return $grenzwerte[$stoff][$zeitraum];
    };
};

// Gegeben (nicht ändern): die bisher gespeicherten Messwerte.
$messwerte = [
    ["station" => "juelich", "datum" => "10.12.2026", "feinstaub" => "38"],
    ["station" => "aachen",  "datum" => "10.12.2026", "feinstaub" => "57"],
    ["station" => "juelich", "datum" => "11.12.2026", "feinstaub" => "71"],
    ["station" => "koeln",   "datum" => "11.12.2026", "feinstaub" => "50"],
];

// Gegeben (nicht ändern, aber lesen!): Kam der Request mit POST, stehen die
// Formulardaten aus dem Body des Requests in $_POST. Der neue Messwert wird angehängt.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $messwerte[] = [
        "station"   => $_POST["station"],
        "datum"     => $_POST["datum"],
        "feinstaub" => $_POST["feinstaub"],
    ];
}


// TODO 3a: Den Grenzwert für "feinstaub" pro "tag" mit $grenzwertRechner ermitteln.
//          Nicht die Zahl direkt hinschreiben, sondern die Funktion aufrufen.
$grenzwert = $grenzwertRechner()("feinstaub", "tag");

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Messwerte</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Messwerte</h1>
        <nav>
            <a href="index.html">Zur Startseite</a>
        </nav>
    </header>

    <main>
        <table>
            <tr><th>Station</th><th>Datum</th><th>Feinstaub</th></tr>
            <?php
            foreach($messwerte as $daten){ 
                if($daten["feinstaub"] > $grenzwert){ 
                    echo "<tr class=\"kritisch\">"; 
                    } else {
                        echo "<tr>";
                    }
                    echo "<td>" . htmlspecialchars($daten["station"]) . "</td><td>" . htmlspecialchars($daten["datum"]) . "</td><td>" . htmlspecialchars($daten["feinstaub"]) . "</td>";
                    echo "</tr>";
                }
            // TODO 3b: Für jeden Messwert eine Tabellenzeile mit drei <td> ausgeben.
            ?>

        </table>
    </main>
</body>
</html>
