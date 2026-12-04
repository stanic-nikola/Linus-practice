<?php

// =====================================================
// Übung 02: Vorhersage – Was gibt PHP aus?
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/02-predict-the-output/exercise.php
//
// WICHTIG: Führe diese Datei erst aus, wenn du ALLE Vorhersagen
// aufgeschrieben hast. Sonst übst du nur das Abschreiben.
//
// Vorgehen:
//   1. Lies jeden Ausdruck in der Liste unten.
//   2. Schreibe deine Vorhersage in die Zeile "Vorhersage:" darunter,
//      und zwar MIT Datentyp, so wie var_dump() ihn anzeigen würde,
//      z. B. int(8), float(2.5), string(1) "5" oder bool(true).
//   3. Führe die Datei aus und vergleiche.
//   4. Korrigiere falsche Vorhersagen NICHT, sondern schreibe unter
//      "Erklärung:" in eigenen Worten, warum PHP so rechnet.
//
// Alle Ausdrücke verhalten sich so wie in PHP 8. Ältere Tabellen aus dem
// Internet oder aus den Vorlesungsfolien zeigen teilweise andere Ergebnisse.

// -----------------------------------------------------
// A) Typumwandlung (Casting)
// -----------------------------------------------------
//
// A1:  (int) "42"
//      Vorhersage:
//      Erklärung:
//
// A2:  (int) "12 Punkte"
//      Vorhersage:
//      Erklärung:
//
// A3:  (int) "Punkte: 12"
//      Vorhersage:
//      Erklärung:
//
// A4:  (int) 9.99
//      Vorhersage:
//      Erklärung:
//
// A5:  (float) "3.5"
//      Vorhersage:
//      Erklärung:
//
// A6:  (bool) "0"
//      Vorhersage:
//      Erklärung:
//
// A7:  (bool) "false"
//      Vorhersage:
//      Erklärung:
//
// A8:  (string) true
//      Vorhersage:
//      Erklärung:

// -----------------------------------------------------
// B) Operatoren
// -----------------------------------------------------
//
// B1:  "5" + 3
//      Vorhersage:
//      Erklärung:
//
// B2:  "5" . 3
//      Vorhersage:
//      Erklärung:
//
// B3:  10 / 4
//      Vorhersage:
//      Erklärung:
//
// B4:  10 / 5
//      Vorhersage:
//      Erklärung:
//
// B5:  17 % 5
//      Vorhersage:
//      Erklärung:
//
// B6:  2 ** 3 + 1
//      Vorhersage:
//      Erklärung:

// -----------------------------------------------------
// C) Lose (==) und strikte (===) Vergleiche
// -----------------------------------------------------
//
// C1:  5 == "5"
//      Vorhersage:
//      Erklärung:
//
// C2:  5 === "5"
//      Vorhersage:
//      Erklärung:
//
// C3:  0 == "a"
//      Vorhersage:
//      Erklärung:
//
// C4:  "1" == "01"
//      Vorhersage:
//      Erklärung:
//
// C5:  null == false
//      Vorhersage:
//      Erklärung:
//
// C6:  null === false
//      Vorhersage:
//      Erklärung:
//
// C7:  "abc" != "ABC"
//      Vorhersage:
//      Erklärung:
//
// C8:  1.0 !== 1
//      Vorhersage:
//      Erklärung:

// -----------------------------------------------------
// D) Logische Operatoren
// -----------------------------------------------------
//
// D1:  true && false
//      Vorhersage:
//      Erklärung:
//
// D2:  true || false
//      Vorhersage:
//      Erklärung:
//
// D3:  !(5 > 3)
//      Vorhersage:
//      Erklärung:
//
// D4:  $points >= 50 && $points <= 100      (mit $points = 50)
//      Vorhersage:
//      Erklärung:
//
// D5:  $points < 0 || $points > 100         (mit $points = 50)
//      Vorhersage:
//      Erklärung:


// =====================================================
// Ab hier wird ausgewertet. Diesen Teil musst du nicht verändern.
// =====================================================

$points = 50;

echo "--- A) Typumwandlung ---" . PHP_EOL;
echo 'A1: '; var_dump((int) "42");
echo 'A2: '; var_dump((int) "12 Punkte");
echo 'A3: '; var_dump((int) "Punkte: 12");
echo 'A4: '; var_dump((int) 9.99);
echo 'A5: '; var_dump((float) "3.5");
echo 'A6: '; var_dump((bool) "0");
echo 'A7: '; var_dump((bool) "false");
echo 'A8: '; var_dump((string) true);

echo PHP_EOL . "--- B) Operatoren ---" . PHP_EOL;
echo 'B1: '; var_dump("5" + 3);
echo 'B2: '; var_dump("5" . 3);
echo 'B3: '; var_dump(10 / 4);
echo 'B4: '; var_dump(10 / 5);
echo 'B5: '; var_dump(17 % 5);
echo 'B6: '; var_dump(2 ** 3 + 1);

echo PHP_EOL . "--- C) Vergleiche ---" . PHP_EOL;
echo 'C1: '; var_dump(5 == "5");
echo 'C2: '; var_dump(5 === "5");
echo 'C3: '; var_dump(0 == "a");
echo 'C4: '; var_dump("1" == "01");
echo 'C5: '; var_dump(null == false);
echo 'C6: '; var_dump(null === false);
echo 'C7: '; var_dump("abc" != "ABC");
echo 'C8: '; var_dump(1.0 !== 1);

echo PHP_EOL . "--- D) Logik ---" . PHP_EOL;
echo 'D1: '; var_dump(true && false);
echo 'D2: '; var_dump(true || false);
echo 'D3: '; var_dump(!(5 > 3));
echo 'D4: '; var_dump($points >= 50 && $points <= 100);
echo 'D5: '; var_dump($points < 0 || $points > 100);

// -----------------------------------------------------
// Abschlussfragen (schriftlich beantworten)
// -----------------------------------------------------
//
// 1. Bei welchen Ausdrücken lagst du falsch? Was war der Grund?
//
// 2. Warum ist === bei Formulardaten (immer Strings!) sicherer als ==?
//
// 3. Formuliere eine Regel: Wann ist ein String in PHP "falsy"?
