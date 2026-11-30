<?php
/*
 * Übung 3: Operatoren und Vergleiche
 *
 * Ausführen: php 03-operators.php
 *
 * Alle Beispiele entsprechen dem Verhalten von PHP 8. In älteren Anleitungen
 * (PHP 7) findest du teilweise andere Ergebnisse, z. B. bei 0 == 'a'.
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// ---------------------------------------------------------------------------
// 1. Arithmetische Operatoren
// ---------------------------------------------------------------------------
echo "--- 1. Arithmetik ---\n";
$pages = 17;
$pagesPerDay = 5;

echo 'Addition:        ' . ($pages + $pagesPerDay) . "\n";
echo 'Subtraktion:     ' . ($pages - $pagesPerDay) . "\n";
echo 'Multiplikation:  ' . ($pages * $pagesPerDay) . "\n";
echo 'Division:        ' . ($pages / $pagesPerDay) . "\n";
echo 'Ganzzahl-Div.:   ' . intdiv($pages, $pagesPerDay) . "\n";
echo 'Rest (Modulo):   ' . ($pages % $pagesPerDay) . "\n";
echo 'Potenz:          ' . (2 ** 10) . "\n";

// Kurzschreibweisen
$counter = 10;
$counter += 5;  // wie $counter = $counter + 5
$counter -= 3;
$counter *= 2;
$counter++;     // um 1 erhöhen
echo "Zähler: $counter\n";
// Frage: Welchen Wert hat $counter? Rechne zuerst selbst.

// TODO: Ein Skript hat 17 Seiten, du liest 5 Seiten pro Tag.
//       Berechne, wie viele Tage du brauchst (angefangene Tage zählen voll).
//       Tipp: ceil(). Erwartet: 4

// ---------------------------------------------------------------------------
// 2. Vergleichsoperatoren
// ---------------------------------------------------------------------------
echo "\n--- 2. Vergleiche ---\n";
$points = 50;
var_dump($points > 49);
var_dump($points >= 50);
var_dump($points < 50);
var_dump($points <= 50);
// Der "Spaceship"-Operator liefert -1, 0 oder 1 (praktisch zum Sortieren)
var_dump(3 <=> 7);

// ---------------------------------------------------------------------------
// 3. == (lose) vs. === (strikt)
// ---------------------------------------------------------------------------
// ==  vergleicht nur den WERT, nach automatischer Typumwandlung.
// === vergleicht WERT UND TYP. Es findet keine Umwandlung statt.
echo "\n--- 3. == vs. === ---\n";

// Schreibe für jede Zeile deine Vorhersage (true/false) dazu, bevor du ausführst.
var_dump(5 == '5');      // Vorhersage:
var_dump(5 === '5');     // Vorhersage:
var_dump(1 == 1.0);      // Vorhersage:
var_dump(1 === 1.0);     // Vorhersage:
var_dump('1' == '01');   // Vorhersage:
var_dump('10' == '1e1'); // Vorhersage:
var_dump(0 == 'a');      // Vorhersage: (PHP 8: anders als in PHP 7!)
var_dump(null == false); // Vorhersage:
var_dump(null === false); // Vorhersage:
var_dump('0' == false);  // Vorhersage:
var_dump('' == null);    // Vorhersage:

// ---------------------------------------------------------------------------
// 4. != (lose) vs. !== (strikt)
// ---------------------------------------------------------------------------
echo "\n--- 4. != vs. !== ---\n";
var_dump(5 != '5');      // Vorhersage:
var_dump(5 !== '5');     // Vorhersage:
var_dump(0 != '');       // Vorhersage:
var_dump(0 !== '');      // Vorhersage:

// Frage: Warum empfehlen viele Styleguides, standardmäßig === und !== zu verwenden?

// Praxisbeispiel: strpos() liefert die Position (ab 0) oder false.
$email = 'linus@example.org';
$position = strpos($email, 'l');
if ($position == false) {
    echo "Fehler? Mit == wird Position 0 als 'nicht gefunden' gewertet!\n";
}
// TODO: Korrigiere den Vergleich oben, sodass Position 0 als "gefunden" gilt.

// ---------------------------------------------------------------------------
// 5. Logische Operatoren
// ---------------------------------------------------------------------------
echo "\n--- 5. Logik ---\n";
$hasSubmittedHomework = true;
$attendedSession = false;

var_dump($hasSubmittedHomework && $attendedSession); // UND: beide müssen true sein
var_dump($hasSubmittedHomework || $attendedSession); // ODER: mindestens eins true
var_dump(!$attendedSession);                         // NICHT: kehrt um

// TODO: Ein Student darf zur Klausur, wenn er mindestens 50 Punkte hat UND
//       höchstens 2 Fehltermine. Lege $examPoints = 62 und $missedSessions = 3 an
//       und gib mit var_dump() aus, ob er zugelassen ist. Erwartet: bool(false)

// ---------------------------------------------------------------------------
// 6. Type Casting beim Vergleichen
// ---------------------------------------------------------------------------
echo "\n--- 6. Casting ---\n";
$ageFromForm = '21'; // Formulardaten sind immer Strings

var_dump($ageFromForm === 21);       // Vorhersage:
var_dump((int) $ageFromForm === 21); // Vorhersage:

// Frage: Welche der beiden Zeilen ist für die Prüfung von Formulardaten besser
//        geeignet, und warum ist lose Gleichheit (==) keine gute Alternative?
