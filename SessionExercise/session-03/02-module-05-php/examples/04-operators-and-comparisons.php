<?php

// =====================================================
// Thema: Operatoren und Vergleiche (== vs. ===)
// Folien: Modul 5, Folien 14–16
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/04-operators-and-comparisons.php
//
// Alle Ergebnisse gelten für PHP 8. Die Tabellen auf Folie 15 stammen aus
// älteren PHP-Versionen und weichen an einigen Stellen ab (siehe Abschnitt 5).

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Arithmetische Operatoren
// =====================================================

echo "--- 1. Arithmetik ---\n";

$pages = 17;
$pagesPerDay = 5;

echo 'Addition:        ' . ($pages + $pagesPerDay) . "\n";  // 22
echo 'Subtraktion:     ' . ($pages - $pagesPerDay) . "\n";  // 12
echo 'Multiplikation:  ' . ($pages * $pagesPerDay) . "\n";  // 85
echo 'Division:        ' . ($pages / $pagesPerDay) . "\n";  // 3.4
echo 'Ganzzahl-Div.:   ' . intdiv($pages, $pagesPerDay) . "\n"; // 3
echo 'Rest (Modulo):   ' . ($pages % $pagesPerDay) . "\n";  // 2
echo 'Potenz:          ' . (2 ** 10) . "\n";                // 1024

// Warum die Klammern? Der Punkt (Verkettung) und das Plus haben in PHP 8
// unterschiedliche Vorrangregeln. Mit Klammern ist immer klar, dass zuerst
// gerechnet und dann verkettet wird.

// =====================================================
// 2. Zuweisungsoperatoren, Inkrement und Dekrement
// =====================================================

echo "\n--- 2. Zuweisung ---\n";

$counter = 10;
$counter += 5;  // wie $counter = $counter + 5   → 15
$counter -= 3;  // wie $counter = $counter - 3   → 12
$counter *= 2;  // wie $counter = $counter * 2   → 24
$counter /= 4;  // wie $counter = $counter / 4   → 6
$counter++;     // um 1 erhöhen                  → 7
$counter--;     // um 1 verringern               → 6
echo "Zähler: $counter\n";

// Vorher oder nachher erhöhen?
$a = 5;
echo $a++ . "\n"; // gibt 5 aus, DANACH ist $a 6   (Post-Inkrement)
echo ++$a . "\n"; // erhöht ZUERST auf 7, gibt 7 aus (Prä-Inkrement)

// Erwartete Ausgabe:
// Zähler: 6
// 5
// 7

// =====================================================
// 3. Vergleichsoperatoren
// =====================================================

echo "\n--- 3. Vergleiche ---\n";

$points = 50;
var_dump($points > 49);   // true
var_dump($points >= 50);  // true
var_dump($points < 50);   // false
var_dump($points <= 50);  // true

// Der "Spaceship"-Operator <=> liefert -1, 0 oder 1.
// Wir brauchen ihn später zum Sortieren (14-anonymous-functions...).
var_dump(3 <=> 7);  // int(-1): links kleiner
var_dump(7 <=> 7);  // int(0):  gleich
var_dump(9 <=> 7);  // int(1):  links größer

// =====================================================
// 4. == (lose) vs. === (strikt)
// =====================================================

// ==  vergleicht nur den WERT. Vorher wandelt PHP die Typen ggf. um.
// === vergleicht WERT UND TYP. Es findet keine Umwandlung statt.
//
// In Java vergleicht == bei Objekten die Referenz. In PHP ist === der
// "typstarke" Vergleich (Folie 14), == der "typschwache".

echo "\n--- 4. Gleich aussehende Werte, verschiedene Typen ---\n";

$fromForm = '5';   // Formulardaten sind immer Strings
$inCode = 5;       // int

var_dump($fromForm);
var_dump($inCode);
var_dump($fromForm == $inCode);   // true:  '5' wird zu 5 umgewandelt
var_dump($fromForm === $inCode);  // false: string ist nicht int

var_dump(1 == 1.0);       // true
var_dump(1 === 1.0);      // false: int vs. float
var_dump('1' == '01');    // true:  beide numerisch, werden als Zahlen verglichen!
var_dump('1' === '01');   // false: unterschiedliche Strings
var_dump('10' == '1e1');  // true:  1e1 ist 10
var_dump(null == false);  // true
var_dump(null === false); // false
var_dump('' == null);     // true
var_dump([] == false);    // true

// Ungleichheit funktioniert genauso:
// !=  ist das Gegenteil von ==     !== ist das Gegenteil von ===
var_dump(5 != '5');   // false: lose sind sie gleich
var_dump(5 !== '5');  // true:  strikt sind sie verschieden

// =====================================================
// 5. Was sich in PHP 8 geändert hat
// =====================================================

echo "\n--- 5. Zahl vs. nicht-numerischer String ---\n";

// Folie 14 zeigt:
//   if (true == 'php' && 'php' == 0 && 0 != true) { ... }
// In PHP 7 war die Bedingung wahr, weil 'php' == 0 true ergab.
// Seit PHP 8 gilt: Vergleicht man eine Zahl mit einem NICHT-numerischen
// String, wird die Zahl zum String gemacht und als Text verglichen.
// '0' ist nicht 'php', also false.

var_dump(0 == 'php');  // PHP 7: true  | PHP 8: false
var_dump(0 == '');     // PHP 7: true  | PHP 8: false
var_dump(true == 'php' && 'php' == 0 && 0 != true); // PHP 8: false

// Auf Folie 15 sind deshalb diese Felder in PHP 8 anders:
//   0 == "php"   und   "php" == 0   → FALSE (Folie: TRUE)
//   0 == ""      und   "" == 0      → FALSE (Folie: TRUE)
// Alle anderen Felder der Tabellen auf Folie 15 und 16 stimmen auch in PHP 8.

// =====================================================
// 6. Logische Operatoren
// =====================================================

echo "\n--- 6. Logik ---\n";

$hasSubmittedHomework = true;
$attendedSession = false;

var_dump($hasSubmittedHomework && $attendedSession); // UND:   false
var_dump($hasSubmittedHomework || $attendedSession); // ODER:  true
var_dump(!$attendedSession);                         // NICHT: true

// && und || werten "kurzschließend" aus: Steht das Ergebnis nach der
// linken Seite fest, wird die rechte Seite gar nicht mehr ausgewertet.
// false && irgendwas  → sofort false
// true  || irgendwas  → sofort true
//
// Es gibt auch "and" und "or" als Wörter. Sie haben eine sehr niedrige
// Priorität und führen leicht zu Fehlern. Verwende && und ||.

// =====================================================
// 7. Praxisbeispiel: strpos() und die Position 0
// =====================================================

echo "\n--- 7. strpos() richtig prüfen ---\n";

// strpos() liefert die Position eines Textes (ab 0 gezählt) oder false.
$email = 'linus@example.org';
$position = strpos($email, 'l');   // 'l' steht ganz vorne: Position 0

if ($position == false) {
    echo "Mit ==  : nicht gefunden (FALSCH! 0 == false ist true)\n";
}

if ($position !== false) {
    echo "Mit !== : gefunden an Position $position (richtig)\n";
}

// Erwartete Ausgabe:
// Mit ==  : nicht gefunden (FALSCH! 0 == false ist true)
// Mit !== : gefunden an Position 0 (richtig)

// Merke: Verwende standardmäßig === und !==.
// == nur dann, wenn du die Umwandlung bewusst willst und erklären kannst.

// Frage:
// Was ergibt var_dump('abc' == 'ABC')? Und var_dump('1e3' == '1000')?
// Erst vorhersagen, dann unten einfügen und ausführen.

// Probiere aus:
// Schreibe die Zulassungsregel: zugelassen ist, wer mindestens 50 Punkte
// UND höchstens 2 Fehltermine hat. Teste mit 62 Punkten und 3 Fehlterminen.
