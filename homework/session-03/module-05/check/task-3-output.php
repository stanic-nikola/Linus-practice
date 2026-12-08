<?php
/*
 * Probeklausur Modul 5, Aufgabe 3: Ausgabe vorhersagen
 *
 * Schritt 2: Führe die Datei aus und vergleiche jede Zeile mit deiner Tabelle
 * in exam.md. Bei jeder Abweichung: Schreibe in exam.md unter die Tabelle,
 * WARUM PHP diese Ausgabe erzeugt.
 *
 * Ausführen (im Ordner homework/session-03):
 *   php module-05/check/task-3-output.php
 *
 * Gegenüber der Klausur steht nur zusätzlich die Zeilennummer vor jeder
 * Ausgabe, damit du sie leichter zuordnen kannst.
 */

$name = "Linus";
$liste = [3, 8, 1];

echo "(1) "; var_dump("5" == 5);
echo "(2) "; var_dump("5" === 5);
echo "(3) "; echo 'Hallo $name'; echo PHP_EOL;
echo "(4) "; var_dump((int) "12abc");
echo "(5) "; var_dump(empty("0"));
echo "(6) "; echo count($liste) . " / " . $liste[1]; echo PHP_EOL;
