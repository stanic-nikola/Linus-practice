<?php
/*
 * Probeklausur Modul 6, Aufgabe 3: Ausgabe vorhersagen
 *
 * Schritt 2: Führe die Datei aus und vergleiche jede Zeile mit deiner Tabelle
 * in exam.md. Bei jeder Abweichung: Schreibe in exam.md unter die Tabelle,
 * WARUM PHP diese Ausgabe erzeugt.
 *
 * Ausführen (im Ordner homework/session-03):
 *   php module-06/check/task-3-output.php
 */

$bereich = ["options" => ["min_range" => 1, "max_range" => 10]];

echo "(1) "; var_dump(filter_var("42", FILTER_VALIDATE_INT));
echo "(2) "; var_dump(filter_var("4.2", FILTER_VALIDATE_INT));
echo "(3) "; var_dump(filter_var("0", FILTER_VALIDATE_INT, $bereich));
echo "(4) "; var_dump(filter_var("linus.example.org", FILTER_VALIDATE_EMAIL));
echo "(5) "; echo htmlspecialchars("<b>Hallo</b>"); echo PHP_EOL;
