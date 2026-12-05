<?php
/*
 * Probeklausur Modul 6, Aufgabe 5: Vorlage vervollständigen
 *
 * Schritt 2: Übertrage zuerst deine Papierlösung UNVERÄNDERT, committe sie
 * (siehe README) und teste erst dann.
 *
 * Im Browser ansehen (im Ordner homework/session-03):
 *   php -S localhost:8000
 *   → http://localhost:8000/module-06/check/course-registration.php
 *
 * Probiere auch, die Browser-Prüfung zu umgehen (Aufgabe 8): Entferne in den
 * DevTools "required" bzw. "min"/"max" aus dem Feld und sende ab. Dein PHP-Code
 * muss die Eingabe trotzdem ablehnen.
 *
 * Test:  php module-06/tests/run-tests.php 5
 */

$fehler = [];
$name = "";
$semester = "";
$gesendet = $_SERVER["REQUEST_METHOD"] === "POST";

if ($gesendet) {
    // (I)

}
?>
<!doctype html>
<html lang="de">
<head><meta charset="utf-8"><title>Kursanmeldung</title></head>
<body>
    <h1>Kursanmeldung</h1>

    <?php // (II) und (III) ?>

    <form action="course-registration.php" method="post">
        <!-- (IV) -->

        <button type="submit">Anmelden</button>
    </form>
</body>
</html>
