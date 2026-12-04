<?php

// =====================================================
// Thema: Variablen prüfen (isset, empty, ??) und Konstanten
// Folien: Modul 5, Folien 27–28
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/11-variable-checks-and-constants.php
//
// Diese Werkzeuge brauchst du ständig bei Formularen (Modul 6):
// Wurde ein Feld überhaupt gesendet? Ist es leer? Welcher Standardwert gilt?

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. isset() – existiert die Variable und ist sie nicht null?
// =====================================================

echo "--- 1. isset() ---\n";

$name = 'Linus';
$nothing = null;

var_dump(isset($name));          // true
var_dump(isset($nothing));       // false: existiert, ist aber null
var_dump(isset($neverDefined));  // false: existiert nicht

// isset() ist ein Sprachkonstrukt, keine normale Funktion. Deshalb löst
// isset($neverDefined) KEINE Warnung aus, obwohl die Variable fehlt.
// Direktes Lesen, z. B. echo $neverDefined; würde warnen:
//   Warning: Undefined variable $neverDefined

// =====================================================
// 2. empty() – ist der Wert "leer"?
// =====================================================

echo "\n--- 2. empty() ---\n";

// empty($x) ist dasselbe wie !isset($x) || $x == false.
// "Leer" sind genau die falsy-Werte (siehe 03-type-casting.php).
//
// Korrektur zu Folie 27: Dort steht, dass empty('0.0') true liefert.
// Das stimmt nicht. Nur der String '0' gilt als leer, '0.0' nicht.

$values = [
    "''"     => '',
    "'0'"    => '0',
    "'0.0'"  => '0.0',
    '0'      => 0,
    '0.0'    => 0.0,
    'false'  => false,
    'null'   => null,
    '[]'     => [],
    "' '"    => ' ',
    "'abc'"  => 'abc',
];

echo str_pad('Wert', 8) . str_pad('isset', 8) . str_pad('empty', 8) . "is_null\n";
foreach ($values as $label => $value) {
    echo str_pad((string) $label, 8)
        . str_pad(isset($value) ? 'true' : 'false', 8)
        . str_pad(empty($value) ? 'true' : 'false', 8)
        . (is_null($value) ? 'true' : 'false') . "\n";
}

// Erwartete Ausgabe:
// Wert    isset   empty   is_null
// ''      true    true    false
// '0'     true    true    false
// '0.0'   true    false   false
// 0       true    true    false
// 0.0     true    true    false
// false   true    true    false
// null    false   true    true
// []      true    true    false
// ' '     true    false   false
// 'abc'   true    false   false
//
// Wichtig: empty() hält 0 und '0' für "leer". Bei Punkten, Mengen oder
// Preisen ist 0 aber oft ein GÜLTIGER Wert. Dann ist empty() die falsche
// Prüfung. Besser: gezielt mit === vergleichen.

// =====================================================
// 3. Typprüfungen: is_null(), is_string(), is_int()
// =====================================================

echo "\n--- 3. is_*-Funktionen ---\n";

var_dump(is_null(null));    // true
var_dump(is_string('42'));  // true
var_dump(is_int('42'));     // false: ein String, auch wenn er wie eine Zahl aussieht
var_dump(is_int(42));       // true

// is_null($x) ist dasselbe wie $x === null.
// Aber Achtung: is_null($neverDefined) würde warnen, isset() nicht.

// =====================================================
// 4. Fehlende Array-Schlüssel: isset() vs. array_key_exists()
// =====================================================

echo "\n--- 4. Schlüssel prüfen ---\n";

$student = ['name' => 'Anna', 'email' => null];

var_dump(isset($student['name']));               // true
var_dump(isset($student['email']));              // false: Wert ist null
var_dump(array_key_exists('email', $student));   // true:  Schlüssel existiert
var_dump(isset($student['phone']));              // false: Schlüssel fehlt
var_dump(array_key_exists('phone', $student));   // false

// Faustregel:
// - isset(): "Gibt es einen brauchbaren Wert?" (meist das, was man will)
// - array_key_exists(): "Gibt es den Schlüssel?", auch wenn der Wert null ist

// =====================================================
// 5. Null-Coalescing-Operator ??
// =====================================================

echo "\n--- 5. ?? ---\n";

// $a ?? $b liefert $a, wenn $a existiert und nicht null ist, sonst $b.
// Wie isset(), aber kürzer – und ebenfalls ohne Warnung.
$query = ['search' => 'Notebook'];  // so ähnlich sieht später $_GET aus

$search = $query['search'] ?? '';
$page = $query['page'] ?? 1;
echo "Suche: $search, Seite: $page\n"; // Suche: Notebook, Seite: 1

// Unterschied zu ?: (Elvis-Operator):
//   ?? prüft nur auf "existiert und nicht null"
//   ?: prüft auf "truthy" (dann wird auch '0' oder 0 ersetzt!)
$quantity = ['amount' => '0'];
var_dump($quantity['amount'] ?? 'Standard');  // string(1) "0"
var_dump($quantity['amount'] ?: 'Standard');  // string(8) "Standard"

// =====================================================
// 6. Konstanten mit const und define() (Folie 28)
// =====================================================

echo "\n--- 6. Konstanten ---\n";

// Konstanten sind Werte, die sich nach der Definition nicht mehr ändern.
// Konvention: GROSSBUCHSTABEN mit Unterstrichen. Kein $ davor.
const PASSING_THRESHOLD = 50;
define('APP_VERSION', '3.1.24');

echo 'Bestehensgrenze: ' . PASSING_THRESHOLD . "\n";
echo 'Version: ' . APP_VERSION . "\n";

// Konstanten gelten überall, auch in Funktionen – ohne global.
function hasPassed(int $points): bool
{
    return $points >= PASSING_THRESHOLD;
}
var_dump(hasPassed(50)); // true

// const vs. define():
// - const wird beim Einlesen der Datei festgelegt. Es muss auf oberster
//   Ebene stehen (nicht in if oder Funktionen). Üblich in modernem Code
//   und in Klassen.
// - define() ist eine Funktion und läuft erst bei der Ausführung. Es darf
//   deshalb auch in einem if stehen.
if (!defined('DEBUG_MODE')) {
    define('DEBUG_MODE', false);
}
var_dump(DEBUG_MODE); // bool(false)

// Eine Konstante neu zu setzen ist ein Fehler:
//   define('APP_VERSION', '4.0');  → Warning: Constant APP_VERSION already defined
//   PASSING_THRESHOLD = 60;        → Parse error

// Wofür Konstanten? Für Werte, die für die ganze Anwendung gelten
// (Grenzwerte, Versionsnummer). Eine Zahl wie 50 an zehn Stellen im Code
// ist schwer zu ändern. Eine Konstante ändert man an EINER Stelle.

// Frage:
// Was liefert empty($student['phone'])? Gibt es eine Warnung?

// Probiere aus:
// Ändere PASSING_THRESHOLD auf 60 und führe die Datei aus. Welche Ausgabe
// ändert sich?
