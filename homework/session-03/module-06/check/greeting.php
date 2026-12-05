<?php
$vorname = trim($_POST["vorname"]);

if ($vorname = "") {
    echo "<p>Bitte Vornamen eingeben.</p>";
} else {
    echo "<p>Hallo $vorname!</p>";
}

/*
 * Probeklausur Modul 6, Aufgabe 4: Fehler finden (Datei greeting.php)
 *
 * Dieser Kommentar steht absichtlich am ENDE, damit die Zeilennummern oben
 * genau wie in exam.md sind (Zeile 1 = "<?php").
 *
 * Schritt 2:
 *   1. Server starten (im Ordner homework/session-03):  php -S localhost:8000
 *   2. http://localhost:8000/module-06/check/form.html öffnen und absenden.
 *      Probiere auch: leeres Feld, http://localhost:8000/module-06/check/greeting.php
 *      ohne Parameter und den Vornamen <b>Linus</b>.
 *   3. Korrigiere form.html und greeting.php, bis alles wie in exam.md beschrieben funktioniert.
 *
 * Test:  php module-06/tests/run-tests.php 4
 */
