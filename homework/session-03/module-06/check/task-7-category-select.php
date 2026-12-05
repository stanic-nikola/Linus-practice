<?php
/*
 * Probeklausur Modul 6, Aufgabe 7: Dynamisches HTML
 *
 * Schritt 2: Übertrage zuerst deine Papierlösung UNVERÄNDERT, committe sie
 * (siehe README) und teste erst dann. Dein Code darf oben im PHP-Block und
 * im Formular stehen.
 *
 * Im Browser ansehen (im Ordner homework/session-03):
 *   php -S localhost:8000
 *   → http://localhost:8000/module-06/check/task-7-category-select.php
 *   Probiere auch ?kategorie=wahl, ?kategorie=xyz und ganz ohne Parameter.
 *
 * Test:  php module-06/tests/run-tests.php 7
 */

$kategorien = ["alle" => "Alle Kurse", "pflicht" => "Pflichtkurse", "wahl" => "Wahlkurse"];

// Dein Code (falls du vor dem HTML etwas vorbereiten möchtest)

?>
<!doctype html>
<html lang="de">
<head><meta charset="utf-8"><title>Kursübersicht</title></head>
<body>
    <h1>Kursübersicht</h1>
    <form method="get">
        <!-- Dein <select name="kategorie"> -->

        <button type="submit">Filtern</button>
    </form>
</body>
</html>
