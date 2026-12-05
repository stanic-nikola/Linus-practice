<?php
/*
 * Übung 4: Strings
 *
 * Ausführen: php 04-strings.php
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$firstName = 'Linus';
$module = 'PHP';

// ---------------------------------------------------------------------------
// 1. Einfache vs. doppelte Anführungszeichen
// ---------------------------------------------------------------------------
echo "--- 1. Anführungszeichen ---\n";

// Vorhersage: Was wird jeweils ausgegeben?
echo 'Hallo $firstName\n';
echo "\n";
echo "Hallo $firstName\n";

// Frage: Was passiert in einfachen Anführungszeichen mit $firstName und mit \n?

// ---------------------------------------------------------------------------
// 2. Variablen-Interpolation
// ---------------------------------------------------------------------------
echo "\n--- 2. Interpolation ---\n";
$student = ['name' => 'Linus', 'semester' => 3];

echo "Modul: $module\n";
// Geschweifte Klammern trennen die Variable eindeutig vom restlichen Text:
echo "Wir lernen {$module}-Grundlagen\n";
// Für Array-Werte mit String-Schlüssel sind die Klammern am sichersten:
echo "{$student['name']} ist im {$student['semester']}. Semester\n";

// TODO: Gib mit EINEM echo in doppelten Anführungszeichen aus:
//       "Linus lernt PHP im 3. Semester."
//       Verwende dafür $firstName, $module und $student['semester'].

// ---------------------------------------------------------------------------
// 3. Verkettung mit . und .=
// ---------------------------------------------------------------------------
echo "\n--- 3. Verkettung ---\n";
// Der Punkt . verbindet Strings (in JavaScript wäre das +).
$greeting = 'Hallo, ' . $firstName . '!';
echo $greeting . "\n";

// .= hängt etwas an eine bestehende Variable an.
$html = '<ul>';
$html .= '<li>HTML</li>';
$html .= '<li>CSS</li>';
$html .= '</ul>';
echo $html . "\n";

// Seit PHP 8 rechnet + vor dem Verketten mit . (in PHP 7 war das anders).
// Setze bei gemischten Ausdrücken trotzdem Klammern, damit der Code eindeutig lesbar ist.
echo 'Summe: ' . (2 + 3) . "\n";
// Vorhersage: Was ergibt diese Zeile?
echo 'Version ' . 8 . 3 . "\n";

// TODO: Baue mit einer for-Schleife oder drei .=-Anweisungen den String
//       "HTML > CSS > HTTP" in der Variable $path zusammen und gib ihn aus.

// ---------------------------------------------------------------------------
// 4. Wichtige String-Funktionen
// ---------------------------------------------------------------------------
echo "\n--- 4. String-Funktionen ---\n";
$input = '  Web Engineering  ';

var_dump(strlen($input));         // Länge in Bytes
var_dump(trim($input));           // Leerzeichen am Anfang und Ende entfernen
var_dump(strtoupper($input));
var_dump(strtolower($input));
var_dump(str_contains($input, 'Web'));   // PHP 8
var_dump(str_starts_with('index.php', 'index')); // PHP 8
var_dump(str_replace('Web', 'Software', $input));
var_dump(substr('Engineering', 0, 3));
var_dump(ucfirst('linus'));
var_dump(explode(',', 'HTML,CSS,HTTP'));  // String → Array
var_dump(implode(' | ', ['HTML', 'CSS'])); // Array → String

// Umlaute: strlen() zählt Bytes, mb_strlen() zählt Zeichen.
var_dump(strlen('Müller'));
var_dump(mb_strlen('Müller'));
// Frage: Warum unterscheiden sich die beiden Ergebnisse?

// TODO 1: Bereinige $rawName: Leerzeichen entfernen und den ersten Buchstaben groß schreiben.
//         Erwartet: string(5) "Linus"
$rawName = '   linus ';

// TODO 2: Prüfe mit str_ends_with(), ob $fileName auf ".php" endet, und gib das Ergebnis aus.
$fileName = 'index.php';

// TODO 3: Zähle mit count() und explode(), wie viele Wörter in $sentence stehen.
//         Erwartet: int(5)
$sentence = 'PHP läuft auf dem Server';
