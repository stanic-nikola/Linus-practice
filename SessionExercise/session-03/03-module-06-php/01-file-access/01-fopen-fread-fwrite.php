<?php

// =====================================================
// Modul 6 · Block 6.1 · Beispiel 01
// Thema: Dateien öffnen, schreiben, lesen und schließen
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 2–3
//
// Ausführen (CLI, im Ordner sessionExercise/session-03):
//   php 03-module-06-php/01-file-access/01-fopen-fread-fwrite.php
// =====================================================

// Wofür braucht eine Webanwendung Dateizugriff?
//
// Daten speichert man meistens in einer Datenbank (kommt später im Kurs).
// Trotzdem gibt es viele Fälle, in denen PHP mit Dateien arbeitet:
//   - Konfigurationsdateien lesen
//   - Log-Dateien schreiben ("Wer hat wann was gemacht?")
//   - hochgeladene Dateien speichern
//   - Exporte erzeugen (z. B. CSV)
//
// Wichtig: Diese Beispiele schreiben NUR in den Ordner data/generated/.
// Er wird bei Bedarf angelegt und ist in Git ignoriert (.gitignore).

// Nur für die Anzeige im Browser: Ausgabe als reinen Text darstellen.
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// __DIR__ ist der Ordner, in dem DIESE Datei liegt. So funktioniert der Pfad
// unabhängig davon, aus welchem Ordner du das Skript startest.
$generatedDir = __DIR__ . '/data/generated';

// is_dir() prüft, ob der Ordner existiert. mkdir(..., true) legt ihn an,
// auch wenn mehrere Ebenen fehlen ("rekursiv").
if (!is_dir($generatedDir)) {
    mkdir($generatedDir, 0777, true);
}

$file = $generatedDir . '/learning-log.txt';

// =====================================================
// 1. Schreiben mit fopen($datei, 'w') und fwrite()
// =====================================================

// fopen() öffnet eine Datei und liefert einen "Dateizeiger" (Handle) zurück.
// Der Handle ist vom Typ resource: ein Verweis auf etwas außerhalb von PHP,
// hier eine geöffnete Datei des Betriebssystems.
//
// Der zweite Parameter ist der Modus:
//   'r' = lesen (read)       → Datei muss existieren
//   'w' = schreiben (write)  → Datei wird angelegt oder VORHER GELEERT!
//   'a' = anhängen (append)  → Datei wird angelegt, neuer Text kommt ans Ende
//
// Im Fehlerfall liefert fopen() false. Deshalb prüfen wir mit === false.

echo "--- 1. Schreiben mit 'w' ---" . PHP_EOL;

$handle = fopen($file, 'w');

if ($handle === false) {
    echo "Die Datei konnte nicht zum Schreiben geöffnet werden." . PHP_EOL;
    exit(1);
}

// fwrite() schreibt einen String in die Datei und liefert die Anzahl der
// geschriebenen BYTES zurück (oder false bei einem Fehler).
// "\n" ist ein Zeilenumbruch. Er funktioniert nur in doppelten Anführungszeichen.
$bytes = fwrite($handle, "Montag: HTML wiederholt\n");
echo "Geschrieben: $bytes Bytes" . PHP_EOL;

$bytes = fwrite($handle, "Dienstag: CSS Flexbox\n");
echo "Geschrieben: $bytes Bytes" . PHP_EOL;

// fclose() schließt die Datei wieder und gibt den Handle frei.
// Am Skriptende schließt PHP offene Dateien automatisch – trotzdem gehört
// fclose() zum sauberen Stil, besonders wenn danach noch weitergearbeitet wird.
fclose($handle);

// Erwartete Ausgabe:
// Geschrieben: 24 Bytes
// Geschrieben: 22 Bytes

// Frage:
// "Montag: HTML wiederholt" hat 23 Zeichen. Warum meldet fwrite() 24 Bytes?

// =====================================================
// 2. file_exists() und filesize()
// =====================================================

echo PHP_EOL . "--- 2. file_exists() und filesize() ---" . PHP_EOL;

// file_exists() liefert true oder false. Praktisch, um Fehler zu vermeiden,
// BEVOR man eine Datei zum Lesen öffnet.
var_dump(file_exists($file));
var_dump(file_exists($generatedDir . '/gibt-es-nicht.txt'));

// filesize() liefert die Größe in Bytes.
echo "Größe: " . filesize($file) . " Bytes" . PHP_EOL;

// Erwartete Ausgabe:
// bool(true)
// bool(false)
// Größe: 46 Bytes

// =====================================================
// 3. Lesen mit fopen($datei, 'r') und fread()
// =====================================================

echo PHP_EOL . "--- 3. Lesen mit 'r' ---" . PHP_EOL;

$handle = fopen($file, 'r');

if ($handle === false) {
    echo "Die Datei konnte nicht zum Lesen geöffnet werden." . PHP_EOL;
    exit(1);
}

// fread() liest BIS ZU so viele Bytes, wie im zweiten Parameter angegeben.
// Mit filesize() lesen wir die komplette Datei.
//
// Typischer Fehler: Bei einer LEEREN Datei ist filesize() 0. In PHP 8 wirft
// fread($handle, 0) dann einen ValueError ("must be greater than 0").
// Deshalb prüfen wir die Größe vorher.
$size = filesize($file);
$content = $size > 0 ? fread($handle, $size) : '';
fclose($handle);

echo $content;

// Erwartete Ausgabe:
// Montag: HTML wiederholt
// Dienstag: CSS Flexbox

// =====================================================
// 4. Anhängen mit fopen($datei, 'a')
// =====================================================

echo PHP_EOL . "--- 4. Anhängen mit 'a' ---" . PHP_EOL;

$handle = fopen($file, 'a');

if ($handle !== false) {
    fwrite($handle, "Mittwoch: HTTP-Requests gelesen\n");
    fclose($handle);
}

// Achtung, beliebter Stolperstein: PHP merkt sich Ergebnisse von filesize()
// und file_exists() für dieselbe Datei (Stat-Cache). Nachdem wir die Datei
// verändert haben, leeren wir diesen Zwischenspeicher mit clearstatcache().
// Ohne diese Zeile würde filesize() eventuell noch die alte Größe melden.
clearstatcache();

echo "Größe nach dem Anhängen: " . filesize($file) . " Bytes" . PHP_EOL;
echo file_get_contents($file); // Kurzform zum Lesen, siehe Beispiel 02

// Erwartete Ausgabe:
// Größe nach dem Anhängen: 78 Bytes
// Montag: HTML wiederholt
// Dienstag: CSS Flexbox
// Mittwoch: HTTP-Requests gelesen

// =====================================================
// 5. Vorsicht: 'w' überschreibt den bisherigen Inhalt
// =====================================================

echo PHP_EOL . "--- 5. 'w' überschreibt ---" . PHP_EOL;

// Wir öffnen dieselbe Datei erneut mit 'w'. PHP leert die Datei SOFORT beim
// Öffnen – noch bevor wir etwas schreiben. Die drei Zeilen von oben sind weg.
$handle = fopen($file, 'w');

if ($handle !== false) {
    fwrite($handle, "Donnerstag: neu angefangen\n");
    fclose($handle);
}

echo file_get_contents($file);

// Erwartete Ausgabe:
// Donnerstag: neu angefangen

// Frage:
// Du möchtest ein Besucher-Log führen, in dem jeder Besuch eine neue Zeile
// bekommt. Welchen Modus brauchst du, 'w' oder 'a'? Was passiert mit dem
// falschen Modus nach drei Besuchen?

// =====================================================
// 6. Fehlerfall: Datei existiert nicht
// =====================================================

echo PHP_EOL . "--- 6. Fehlende Datei ---" . PHP_EOL;

$missingFile = $generatedDir . '/does-not-exist.txt';

// fopen($missingFile, 'r') würde zwei Dinge tun:
//   1. eine Warnung ausgeben: "Failed to open stream: No such file or directory"
//   2. false zurückgeben
//
// Die Warnung wollen wir in einem Lernbeispiel nicht auslösen. Deshalb prüfen
// wir vorher mit file_exists(). Das ist die saubere Variante.
if (!file_exists($missingFile)) {
    echo "Die Datei does-not-exist.txt gibt es nicht. Nichts zu lesen." . PHP_EOL;
} else {
    $handle = fopen($missingFile, 'r');
    // ...
}

// Du wirst in fremdem Code manchmal das @-Zeichen sehen: @fopen(...).
// Es unterdrückt die Warnung. Das versteckt aber Probleme und erschwert die
// Fehlersuche. Prüfe lieber vorher und werte den Rückgabewert mit === false aus.

// Probiere aus (bewusst eine Warnung erzeugen):
// Entferne die beiden // in der nächsten Zeile, führe das Skript aus und
// lies die Warnung genau. Kommentiere die Zeile danach wieder aus.
// var_dump(fopen($missingFile, 'r'));

// =====================================================
// Probiere selbst
// =====================================================
// 1. Ändere in Abschnitt 4 den Modus 'a' in 'w'. Wie lautet jetzt die Ausgabe?
// 2. Schreibe in Abschnitt 1 einen Text mit Umlaut ("Prüfung"). Wie viele
//    Bytes meldet fwrite()? (Tipp: ü belegt in UTF-8 zwei Bytes.)
// 3. Öffne data/generated/learning-log.txt in VS Code und vergleiche.
