<?php
$grenze = 50;

$studierende = [
    ["name" => "Anna", "punkte" => 82],
    ["name" => "Ben", "punkte" => 45],
    ["name" => "Cem", "punkte" => 67],
];

function hatBestanden(int $punkte): bool
{
    return $punkte >= $grenze;
}

$anzahlBestanden = 0;

foreach ($studierende as student) {
    if (hatBestanden($student["punkte"])) {
        echo $student["name"] + ": bestanden\n";
        $anzahlBestanden++;
    } else {
        echo $student["name"] . ": nicht bestanden\n";
    }
}

echo 'Bestanden: $anzahlBestanden von ' . count($studierende) . "\n";

/*
 * Probeklausur Modul 5, Aufgabe 4: Fehler finden
 *
 * Dieser Kommentar steht absichtlich am ENDE, damit die Zeilennummern oben
 * genau wie in exam.md sind (Zeile 1 = "<?php").
 *
 * Schritt 2:
 *   1. Ausführen und die Meldung lesen:  php module-05/check/task-4-find-errors.php
 *      PHP meldet immer nur den ERSTEN Fehler. Stimmt die Zeile mit deiner Tabelle überein?
 *   2. Korrigiere einen Fehler nach dem anderen und führe die Datei jedes Mal neu aus.
 *   3. Fertig, wenn die Ausgabe genau so aussieht wie in exam.md und keine Warnung erscheint.
 *
 * Test:  php module-05/tests/run-tests.php 4
 */
