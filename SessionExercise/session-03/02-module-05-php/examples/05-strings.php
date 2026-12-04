<?php

// =====================================================
// Thema: Strings
// Folien: Modul 5, Folien 17–20
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/05-strings.php
//
// Warum sind Strings so wichtig? (Folie 18)
// Fast alles, was PHP an den Browser schickt, ist Text: HTML.
// Wer dynamische Seiten baut, setzt ständig Strings zusammen.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Einfache Anführungszeichen
// =====================================================

echo "--- 1. Einfache Anführungszeichen ---\n";

// In 'einfachen' Anführungszeichen wird fast nichts interpretiert:
// Variablen und \n bleiben genau so stehen, wie sie dastehen.
$five = 5;
echo '2 + 3 = $five' . "\n";  // 2 + 3 = $five
echo 'Zeile\nimmer noch dieselbe Zeile' . "\n";

// Nur zwei Escape-Sequenzen gelten: \' und \\
echo 'I\'ll be back' . "\n";  // I'll be back
echo 'Pfad: C:\\Kurse' . "\n"; // Pfad: C:\Kurse

// =====================================================
// 2. Doppelte Anführungszeichen und Interpolation
// =====================================================

echo "\n--- 2. Doppelte Anführungszeichen ---\n";

// In "doppelten" Anführungszeichen werden Variablen ersetzt
// (Interpolation) und Escape-Sequenzen ausgewertet.
echo "2 + 3 = $five\n";       // 2 + 3 = 5

// Geschweifte Klammern trennen den Variablennamen vom folgenden Text.
// Ohne Klammern würde PHP eine Variable $fiveth suchen.
echo "Platz {$five}th\n";     // Platz 5th

// Bei Array-Elementen sind die Klammern ebenfalls am klarsten:
$student = ['name' => 'Anna', 'points' => 92];
echo "{$student['name']} hat {$student['points']} Punkte.\n";

// Wichtige Escape-Sequenzen:
//   \n  Zeilenumbruch     \t  Tabulator
//   \"  Anführungszeichen \$  Dollarzeichen   \\  Backslash
echo "Sie sagte: \"Hallo\" und zahlte \$5.\n";
echo "Name:\tLinus\n";

// Hinweis (Folie 19): \n erzeugt im HTML-Quelltext einen Umbruch, aber
// der Browser stellt ihn nicht als neue Zeile dar. Dafür braucht es <br>
// oder ein Blockelement wie <p>.
//
// Faustregel: Einfache Anführungszeichen für festen Text, doppelte, wenn
// Variablen oder \n darin vorkommen.

// =====================================================
// 3. Verkettung mit . und .=
// =====================================================

echo "\n--- 3. Verkettung ---\n";

// Der Punkt verbindet Strings. In Java wäre das +.
// In PHP rechnet + immer! 'FH' + 'Aachen' wäre ein TypeError.
$university = 'FH' . ' ' . 'Aachen';
echo $university . "\n";        // FH Aachen

$room = 305;
$location = 'Raum ' . $room;    // int wird automatisch zum String
$location .= ' (3. OG)';        // .= hängt an: wie $location = $location . '...'
echo $location . "\n";          // Raum 305 (3. OG)

// .= ist praktisch, um Text schrittweise aufzubauen:
$html = '<ul>';
$html .= '<li>HTML</li>';
$html .= '<li>CSS</li>';
$html .= '</ul>';
echo $html . "\n";

// =====================================================
// 4. Nützliche String-Funktionen
// =====================================================

echo "\n--- 4. String-Funktionen ---\n";

$input = '   Web Engineering   ';

// strlen() zählt Bytes. Bei reinen ASCII-Zeichen (ohne Umlaute) ist das
// dasselbe wie die Anzahl der Zeichen.
echo 'strlen:      ' . strlen($input) . "\n";            // 21

// trim() entfernt Leerzeichen (und Tabs, Zeilenumbrüche) am Anfang und Ende.
// Sehr wichtig für Formulareingaben!
$clean = trim($input);
echo 'trim:        "' . $clean . '"' . "\n";             // "Web Engineering"
echo 'strlen trim: ' . strlen($clean) . "\n";            // 15

echo 'lower:       ' . strtolower($clean) . "\n";        // web engineering
echo 'upper:       ' . strtoupper($clean) . "\n";        // WEB ENGINEERING

// str_replace(suchen, ersetzen, text)
echo 'replace:     ' . str_replace('Web', 'Software', $clean) . "\n";

// strpos(text, suchen) liefert die Position (ab 0) oder false.
var_dump(strpos($clean, 'Engineering')); // int(4)
var_dump(strpos($clean, 'Web'));         // int(0)  ← Achtung!
var_dump(strpos($clean, 'PHP'));         // bool(false)

// Warum strikt mit false vergleichen?
// Position 0 ist ein gültiger Treffer, aber 0 == false ist true.
// Deshalb IMMER so prüfen:
if (strpos($clean, 'Web') !== false) {
    echo "'Web' kommt vor.\n";
}

// Seit PHP 8 gibt es str_contains(). Es liefert direkt true oder false
// und vermeidet die Falle ganz. Die Vorlesung zeigt strpos(), weil es in
// viel bestehendem Code vorkommt.
var_dump(str_contains($clean, 'Web'));  // bool(true)

// =====================================================
// 5. Achtung bei Umlauten
// =====================================================

echo "\n--- 5. Umlaute ---\n";

// PHP-Strings sind Bytefolgen. In UTF-8 belegt ein Umlaut 2 Bytes.
echo strlen('Muller') . "\n";       // 6
echo strlen('Müller') . "\n";       // 7 – ü zählt doppelt!
echo strtoupper('Müller') . "\n";   // MüLLER – ü bleibt klein

// Für echte Zeichen gibt es die mb_-Funktionen (mb_strlen, mb_strtoupper).
// Sie brauchen die Erweiterung "mbstring", die nicht überall installiert ist.
// In den Übungen verwenden wir deshalb Texte ohne Umlaute.

// Frage:
// Was gibt echo 'Hallo $five\n'; aus? Und echo "Hallo $five\n"; ?

// Probiere aus:
// 1. Baue mit .= einen Satz aus drei Teilen.
// 2. Prüfe mit strpos(), ob in 'anna@example.org' ein @ vorkommt, und an
//    welcher Position.
