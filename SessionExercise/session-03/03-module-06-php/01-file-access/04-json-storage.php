<?php

// =====================================================
// Modul 6 · Block 6.1 · Beispiel 04  (ZUSATZ – nicht Teil der Vorlesung)
// Thema: Strukturierte Daten als JSON-Datei speichern
//
// Ausführen (CLI, im Ordner sessionExercise/session-03):
//   php 03-module-06-php/01-file-access/04-json-storage.php
// =====================================================

// Dieses Beispiel geht über die Vorlesung hinaus. Es zeigt, wie man nicht nur
// Text, sondern ein ganzes PHP-Array in einer Datei speichern und später
// wieder laden kann ("Persistenz" = Daten überleben das Skriptende).
//
// JSON (JavaScript Object Notation) ist ein Textformat für strukturierte
// Daten. Du kennst es vielleicht schon aus HTTP-Antworten von APIs
// (Content-Type: application/json).
//
// In echten Anwendungen übernimmt diese Aufgabe meist eine Datenbank.
// Für kleine Datenmengen ist eine JSON-Datei aber eine einfache Alternative.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$generatedDir = __DIR__ . '/data/generated';
$file = $generatedDir . '/students.json';

if (!is_dir($generatedDir)) {
    mkdir($generatedDir, 0777, true);
}

// =====================================================
// 1. Array → JSON-String → Datei
// =====================================================

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
];

// json_encode() wandelt ein PHP-Array in einen JSON-String um.
// JSON_PRETTY_PRINT sorgt für Einrückungen (besser lesbar).
// JSON_UNESCAPED_UNICODE lässt Umlaute lesbar (sonst z. B. ü statt ü).
$json = json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

file_put_contents($file, $json);

echo "--- Inhalt der Datei students.json ---" . PHP_EOL;
echo file_get_contents($file) . PHP_EOL;

// Erwartete Ausgabe:
// [
//     {
//         "name": "Linus",
//         "points": 85
//     },
//     {
//         "name": "Anna",
//         "points": 92
//     }
// ]

// =====================================================
// 2. Datei → JSON-String → Array, ändern, wieder speichern
// =====================================================

// json_decode($json, true) liefert ein assoziatives Array.
// Ohne true bekämst du Objekte (stdClass) statt Arrays.
$loadedStudents = json_decode(file_get_contents($file), true);

// Ist die Datei kaputt (kein gültiges JSON), liefert json_decode() null.
if (!is_array($loadedStudents)) {
    echo "Die JSON-Datei konnte nicht gelesen werden." . PHP_EOL;
    exit(1);
}

$loadedStudents[] = ['name' => 'Sarah', 'points' => 65];
file_put_contents($file, json_encode($loadedStudents, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo PHP_EOL . "--- Nach dem Hinzufügen ---" . PHP_EOL;
foreach ($loadedStudents as $student) {
    echo $student['name'] . ': ' . $student['points'] . ' Punkte' . PHP_EOL;
}

// Erwartete Ausgabe:
// Linus: 85 Punkte
// Anna: 92 Punkte
// Sarah: 65 Punkte

// Frage:
// Bei jedem Start schreibt Abschnitt 1 die Datei neu. Was müsstest du ändern,
// damit Sarah nicht bei jedem Start erneut, sondern nur einmal hinzukommt
// und die Liste über mehrere Starts wächst?

// Wichtige Einschränkung:
// Wenn zwei Requests gleichzeitig dieselbe Datei lesen und schreiben, kann
// eine Änderung verloren gehen. Datenbanken lösen dieses Problem für uns.
