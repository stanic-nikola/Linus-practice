<?php

// =====================================================
// Thema: Typumwandlung (Type Casting)
// Folien: Modul 5, Folien 12–13
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/03-type-casting.php

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Implizite Umwandlung (Type Juggling)
// =====================================================

// PHP wandelt Werte automatisch um, wenn eine Operation es verlangt.
// Der Operator + braucht Zahlen, also macht PHP aus einem String eine Zahl.

echo "--- 1. Implizite Umwandlung ---\n";

$value = '5';           // string
$value += 3;            // '5' wird zu 5, Ergebnis: int(8)
var_dump($value);

$value += true;         // true wird zu 1, Ergebnis: int(9)
var_dump($value);

$value += 1.5;          // int + float ergibt float(10.5)
var_dump($value);

// Der Punkt-Operator braucht Strings, also wird die Zahl zum String.
var_dump('Semester ' . 3); // string(10) "Semester 3"

// Division liefert einen float, wenn das Ergebnis nicht ganzzahlig ist.
var_dump(10 / 4); // float(2.5)
var_dump(10 / 5); // int(2)

// Erwartete Ausgabe:
// int(8)
// int(9)
// float(10.5)
// string(10) "Semester 3"
// float(2.5)
// int(2)

// -----------------------------------------------------
// Was die Folie 12 zeigt – und wie sich PHP 8 verhält
// -----------------------------------------------------
// Folie:  $foo = '10 Mann' + $foo;   // 18
// PHP 8 rechnet weiterhin mit der führenden Zahl 10, gibt aber
//   Warning: A non-numeric value encountered
// aus. Ganz ohne Zahl am Anfang wird es noch strenger:
//   'Mann' + 1   →  TypeError: Unsupported operand types: string + int
//
// Folie:  $foo += array();   // FATAL ERROR
// In PHP 8 ist das ein TypeError ("Unsupported operand types").
// Ein TypeError lässt sich mit try/catch abfangen (17-errors-and-exceptions/).
//
// Deshalb steht dieser Code hier nur als Kommentar. Die Folie fragt:
// "Dies gilt es zu vermeiden, warum?" – Antwort: Das Ergebnis hängt von
// Regeln ab, die man leicht übersieht. Ein Tippfehler in Daten führt dann
// nicht zu einer klaren Fehlermeldung, sondern zu einem falschen Ergebnis.

// =====================================================
// 2. Explizite Umwandlung (Casting)
// =====================================================

// Mit (int), (float), (string), (bool) und (array) bestimmst DU den Typ.
// Das macht den Code lesbarer: Man sieht sofort, was gemeint ist.
//
// Hinweis zu Folie 13: Dort steht (double) und (boolean). Das sind alte
// Schreibweisen. Ab PHP 8.5 gelten sie als veraltet (Deprecated).
// Verwende immer (float) und (bool).

echo "\n--- 2. Explizite Umwandlung ---\n";

$text = '1.5';
var_dump((float) $text);   // float(1.5)
var_dump((int) $text);     // int(1)  – Nachkommastellen werden abgeschnitten
var_dump((int) 3.99);      // int(3)  – NICHT gerundet!
var_dump((bool) $text);    // bool(true)
var_dump((string) 1);      // string(1) "1"

// =====================================================
// 3. Numerische Strings
// =====================================================

echo "\n--- 3. Numerische Strings ---\n";

// Ein "numerischer String" sieht vollständig wie eine Zahl aus.
// is_numeric() prüft genau das.
var_dump(is_numeric('42'));       // true
var_dump(is_numeric('4.2'));      // true
var_dump(is_numeric('1e3'));      // true – wissenschaftliche Schreibweise: 1000
var_dump(is_numeric('42 '));      // true – Leerzeichen am Ende erlaubt (seit PHP 8)
var_dump(is_numeric('12 Punkte')); // false
var_dump(is_numeric('4,2'));      // false – das Komma ist kein Dezimaltrenner!

// Casting schneidet ab, sobald keine Ziffer mehr kommt:
var_dump((int) '12 Punkte');   // int(12)
var_dump((int) 'Punkte: 12');  // int(0)  – keine Zahl am Anfang
var_dump((float) '4,2');       // float(4) – nach dem Komma ist Schluss

// =====================================================
// 4. Tabelle aus Folie 13 (geprüft mit PHP 8)
// =====================================================

echo "\n--- 4. Was wird woraus? ---\n";

// Vorhersage für jede Zeile: true oder false?
var_dump((bool) 0);       // false
var_dump((bool) -1.2);    // true  – jede Zahl außer 0 ist true
var_dump((bool) '');      // false
var_dump((bool) '0');     // false – Sonderfall!
var_dump((bool) '0.0');   // true  – nur genau '0' ist false
var_dump((bool) 'false'); // true  – ein nicht leerer String
var_dump((bool) []);      // false
var_dump((bool) null);    // false

// "Falsy" sind in PHP genau diese Werte:
//   false, 0, 0.0, '', '0', [], null
// Alles andere ist "truthy".

var_dump((int) 'php');    // int(0)
var_dump((string) false); // string(0) "" – leerer String, nicht "false"!
var_dump((string) true);  // string(1) "1"

// Folie 13 sagt bei (string) array(): ERROR.
// In PHP 8 kommt stattdessen der String "Array" plus die Warnung
// "Array to string conversion". Beides ist ein Fehler im Programm.

// =====================================================
// 5. Casting ist keine Validierung!
// =====================================================

echo "\n--- 5. Casting ist keine Validierung ---\n";

// Formulardaten kommen IMMER als String an (mehr in Modul 6).
// Viele casten einfach mit (int). Das "funktioniert" immer, aber es
// verschluckt Fehler:

$inputs = ['42', '42abc', 'abc', '', '4.7'];

foreach ($inputs as $input) {
    echo str_pad("'$input'", 8) . ' → (int): ' . (int) $input
        . ', is_numeric: ' . (is_numeric($input) ? 'ja' : 'nein') . "\n";
}

// Erwartete Ausgabe:
// '42'     → (int): 42, is_numeric: ja
// '42abc'  → (int): 42, is_numeric: nein
// 'abc'    → (int): 0, is_numeric: nein
// ''       → (int): 0, is_numeric: nein
// '4.7'    → (int): 4, is_numeric: ja
//
// Problem: Aus 'abc' wird 0. Wenn 0 Punkte ein gültiger Wert ist, kann man
// danach nicht mehr erkennen, ob jemand 0 eingegeben hat oder Unsinn.
// Merke:
// - Casting wandelt um.     Es sagt NICHT, ob die Eingabe sinnvoll war.
// - Validierung prüft.      Erst prüfen, dann umwandeln.
// In Modul 6 lernst du dafür filter_var() und filter_input().

// Frage:
// Welche zwei Ergebnisse aus Abschnitt 4 haben dich überrascht?

// Probiere aus:
// 1. Ergänze in $inputs den Wert ' 42' (Leerzeichen vorne) und '0x1A'.
//    Was liefern (int) und is_numeric()?
// 2. Entferne in Abschnitt 1 vor "$value += 3" das Pluszeichen, also
//    $value = 3; Wie ändert sich das Endergebnis?
