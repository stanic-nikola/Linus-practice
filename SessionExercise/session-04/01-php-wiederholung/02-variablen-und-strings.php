<?php

// =====================================================
// 2. Variablen und Strings
// Folien: Modul 5, Folien 10–11 und 17–20
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/02-variablen-und-strings.php
//
// So arbeitest du mit dieser Datei:
//   1. Lies einen Abschnitt.
//   2. Sage VORHER laut (oder schreibe auf), was ausgegeben wird.
//   3. Führe die Datei aus und vergleiche.

// =====================================================
// 2.1 Die Dollar-Regel
// =====================================================
//
// JEDE Variable in PHP beginnt mit $. Immer. Beim Zuweisen UND beim Lesen.
//
//   $name = "Linus";   // zuweisen: mit $
//   echo $name;        // lesen:    mit $
//
// Es gibt KEINEN Unterschied "mit $ = Variable, ohne $ = Wert".
// Ein Wort OHNE $ ist für PHP der Name einer Konstante oder einer Funktion.

echo "--- 2.1 Dollar-Regel ---\n";

$student = "Anna";
echo $student . "\n";              // Anna

try {
    echo student;                  // ohne $: PHP sucht eine KONSTANTE "student"
} catch (Error $fehler) {
    echo "Fehler: " . $fehler->getMessage() . "\n";
}
// Ausgabe: Fehler: Undefined constant "student"
//
// Das gilt auch in foreach:
//   foreach ($studierende as student)    ❌  (student ohne $)
//   foreach ($studierende as $student)   ✅
//
// Ohne $ schreibst du nur: Funktionsnamen (count, echo, strlen),
// Schlüsselwörter (if, foreach, function, return) und Konstanten (PHP_EOL).

// =====================================================
// 2.2 Einfache und doppelte Anführungszeichen
// =====================================================
//
// "doppelt"  → PHP ersetzt Variablen durch ihren Wert (Interpolation)
// 'einfach'  → PHP gibt den Text GENAU SO aus, wie er dasteht

echo "\n--- 2.2 Anführungszeichen ---\n";

$name = "Linus";
echo "Hallo $name\n";              // Hallo Linus
echo 'Hallo $name';                // Hallo $name   ← kein Ersetzen!
echo "\n";
echo 'Zeile 1\nZeile 2';           // Zeile 1\nZeile 2   ← auch \n wird nicht ersetzt
echo "\n";

// Merksatz: In einfachen Anführungszeichen passiert NICHTS.
//           Weder $variablen noch \n werden ersetzt.

// =====================================================
// 2.3 Strings verbinden: der Punkt
// =====================================================
//
// In Java verbindest du Strings mit +.
// In PHP mit .   (Punkt)
// + ist in PHP NUR für Zahlen.

echo "\n--- 2.3 Verketten mit . ---\n";

$punkte = 82;
echo $student . ": " . $punkte . " Punkte\n";   // Anna: 82 Punkte

try {
    echo $student + ": bestanden\n";             // + mit Text
} catch (TypeError $fehler) {
    echo "Fehler: " . $fehler->getMessage() . "\n";
}
// Ausgabe: Fehler: Unsupported operand types: string + string

echo "5" + "3";                                  // 8   ← + rechnet!
echo "\n";
echo "5" . "3";                                  // 53  ← . verbindet
echo "\n";

// =====================================================
// 2.4 Strings Stück für Stück aufbauen: .=
// =====================================================

echo "\n--- 2.4 .= ---\n";

$html = "<ul>";
$html .= "<li>PHP</li>";           // gleich wie: $html = $html . "<li>PHP</li>";
$html .= "<li>HTTP</li>";
$html .= "</ul>";
echo $html . "\n";                 // <ul><li>PHP</li><li>HTTP</li></ul>

// =====================================================
// 2.5 Array-Werte in doppelten Anführungszeichen
// =====================================================

echo "\n--- 2.5 Array in String ---\n";

$person = ["name" => "Ben", "punkte" => 45];
echo "Name: {$person["name"]}\n";                  // Name: Ben   (geschweifte Klammern!)
echo "Name: " . $person["name"] . "\n";            // Name: Ben   (sicherer Weg: verketten)

// Tipp für die Klausur: Wenn du unsicher bist, VERKETTE mit dem Punkt.
// Das ist immer richtig.

// =====================================================
// ✏️ Probiere aus
// =====================================================
//
// 1. Ändere in 2.2 die einfachen in doppelte Anführungszeichen. Was ändert sich?
// 2. Schreibe eine Zeile, die "Ben hat 45 Punkte" ausgibt. Einmal mit
//    Interpolation, einmal mit Verketten.
