<?php

// =====================================================
// Modul 6 · Block 6.1 · Beispiel 02
// Thema: Vereinfachter Dateizugriff mit file_get_contents() und file_put_contents()
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 4
//
// Ausführen (CLI, im Ordner sessionExercise/session-03):
//   php 03-module-06-php/01-file-access/02-file-get-put-contents.php
// =====================================================

// In Beispiel 01 brauchten wir für jede Aktion vier Schritte:
// fopen() → prüfen → fread()/fwrite() → fclose().
//
// Für die häufigsten Fälle gibt es zwei Kurzformen, die das alles in EINEM
// Aufruf erledigen:
//
//   file_get_contents($datei)          → ganzen Inhalt als String lesen
//   file_put_contents($datei, $daten)  → Inhalt schreiben (wie Modus 'w')
//
// fopen() & Co. brauchst du trotzdem, z. B. bei sehr großen Dateien, die man
// Stück für Stück liest, statt sie komplett in den Speicher zu laden.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$sourceFile = __DIR__ . '/data/study-plan.txt';      // wird nur GELESEN
$generatedDir = __DIR__ . '/data/generated';
$targetFile = $generatedDir . '/study-plan-copy.txt'; // wird geschrieben

if (!is_dir($generatedDir)) {
    mkdir($generatedDir, 0777, true);
}

// =====================================================
// 1. Datei lesen mit file_get_contents()
// =====================================================

echo "--- 1. Lesen ---" . PHP_EOL;

// file_get_contents() liefert den Inhalt als string – oder false, wenn die
// Datei nicht gelesen werden kann (zusätzlich gibt PHP eine Warnung aus).
// Deshalb prüfen wir vorher, ob die Datei existiert.
if (!file_exists($sourceFile)) {
    echo "Die Datei study-plan.txt fehlt." . PHP_EOL;
    exit(1);
}

$studyPlan = file_get_contents($sourceFile);

echo $studyPlan;

// Erwartete Ausgabe:
// HTML wiederholen
// CSS Flexbox ueben
// HTTP-Request erklaeren

// =====================================================
// 2. Datei schreiben mit file_put_contents()
// =====================================================

echo PHP_EOL . "--- 2. Schreiben (überschreibt) ---" . PHP_EOL;

// file_put_contents() legt die Datei an, falls sie fehlt, und ÜBERSCHREIBT
// sonst den bisherigen Inhalt – genau wie fopen() mit 'w'.
// Rückgabewert: Anzahl geschriebener Bytes oder false bei einem Fehler.
$bytes = file_put_contents($targetFile, $studyPlan);

if ($bytes === false) {
    echo "Schreiben fehlgeschlagen." . PHP_EOL;
    exit(1);
}

echo "Kopie geschrieben: $bytes Bytes" . PHP_EOL;

// Erwartete Ausgabe:
// Kopie geschrieben: 58 Bytes

// Frage:
// Warum prüfen wir mit $bytes === false und nicht mit if (!$bytes)?
// Denke an eine leere Datei: Wie viele Bytes werden dann geschrieben?

// =====================================================
// 3. Anhängen mit dem Flag FILE_APPEND
// =====================================================

echo PHP_EOL . "--- 3. Anhängen mit FILE_APPEND ---" . PHP_EOL;

// Der dritte Parameter steuert das Verhalten. FILE_APPEND bedeutet:
// "Hänge an, statt zu überschreiben" – wie fopen() mit 'a'.
file_put_contents($targetFile, "PHP-Grundlagen anwenden\n", FILE_APPEND);

echo file_get_contents($targetFile);

// Erwartete Ausgabe:
// HTML wiederholen
// CSS Flexbox ueben
// HTTP-Request erklaeren
// PHP-Grundlagen anwenden

// =====================================================
// 4. Zeilen verarbeiten
// =====================================================

echo PHP_EOL . "--- 4. Zeilen zählen ---" . PHP_EOL;

// Oft will man nicht den ganzen Text, sondern einzelne Zeilen.
// explode() trennt einen String an einem Trennzeichen in ein Array.
// trim() entfernt vorher den letzten Zeilenumbruch, sonst gäbe es am Ende
// eine leere "Zeile".
$lines = explode("\n", trim(file_get_contents($targetFile)));

echo "Anzahl Zeilen: " . count($lines) . PHP_EOL;

foreach ($lines as $number => $line) {
    // $number beginnt bei 0, für Menschen zählen wir ab 1.
    echo ($number + 1) . ". " . $line . PHP_EOL;
}

// Erwartete Ausgabe:
// Anzahl Zeilen: 4
// 1. HTML wiederholen
// 2. CSS Flexbox ueben
// 3. HTTP-Request erklaeren
// 4. PHP-Grundlagen anwenden

// Hinweis: Es gibt auch die Funktion file(), die eine Datei direkt als Array
// von Zeilen liefert. Sie ist nicht Teil der Vorlesung, aber praktisch:
// file($datei, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)

// =====================================================
// Probiere selbst
// =====================================================
// 1. Führe das Skript zweimal aus. Warum hat die Kopie trotzdem nur 4 Zeilen?
//    (Tipp: Was macht Abschnitt 2 bei jedem Start?)
// 2. Entferne in Abschnitt 3 das FILE_APPEND. Was ändert sich?
// 3. Ändere $sourceFile auf einen Namen, den es nicht gibt. Was passiert?
