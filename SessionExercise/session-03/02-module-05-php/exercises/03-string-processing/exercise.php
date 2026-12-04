<?php

// =====================================================
// Übung 03: Strings verarbeiten
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/03-string-processing/exercise.php
//
// Diese Datei musst du nicht verändern. Sie ruft deine Funktionen aus
// functions.php auf und gibt die Ergebnisse aus. Die eckigen Klammern
// [ ] zeigen dir, ob noch Leerzeichen übrig sind.

require_once __DIR__ . '/functions.php';

// Beispieldaten, wie sie z. B. aus einem Formular kommen könnten:
// mit überflüssigen Leerzeichen und uneinheitlicher Schreibweise.
$rawFirstName = '   lINUS ';
$rawLastName = ' MEYER';
$courseTitle = '  Web Engineering Kurs ';
$sentence = 'PHP ist eine serverseitige Sprache';

echo '[' . cleanInput($rawFirstName) . ']' . PHP_EOL;
echo '[' . formatName($rawFirstName) . ']' . PHP_EOL;
echo '[' . formatName($rawLastName) . ']' . PHP_EOL;
echo '[' . createEmail($rawFirstName, $rawLastName) . ']' . PHP_EOL;
echo '[' . createSlug($courseTitle) . ']' . PHP_EOL;
echo '[' . describeLength($rawFirstName) . ']' . PHP_EOL;
echo '[' . describeLength('   ') . ']' . PHP_EOL;

echo 'Enthält "PHP": ' . (containsWord($sentence, 'PHP') ? 'ja' : 'nein') . PHP_EOL;
echo 'Enthält "Java": ' . (containsWord($sentence, 'Java') ? 'ja' : 'nein') . PHP_EOL;
