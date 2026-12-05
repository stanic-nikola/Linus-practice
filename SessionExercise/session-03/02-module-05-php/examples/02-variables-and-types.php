<?php

// =====================================================
// Thema: Variablen und Datentypen
// Folien: Modul 5, Folien 10–11
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/02-variables-and-types.php

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Variablen anlegen
// =====================================================

// In PHP beginnen Variablennamen mit einem Dollarzeichen.
//
// Bei der Zuweisung eines Wertes muss der Datentyp nicht
// explizit angegeben werden. PHP ermittelt den Typ anhand
// des zugewiesenen Wertes.
//
// Vergleich mit Java:
//   Java:  String name = "Linus";   int points = 85;
//   PHP:   $name = 'Linus';         $points = 85;
// Java prüft Typen beim Kompilieren (statische Typisierung).
// PHP bestimmt den Typ erst zur Laufzeit am Wert (dynamische Typisierung).

$name = 'Linus';      // string: eine Zeichenkette
$points = 85;         // int: eine ganze Zahl
$average = 1.7;       // float: eine Kommazahl (mit Punkt geschrieben!)
$isPassed = true;     // bool: true oder false
$nextExam = null;     // null: "kein Wert"

// Namensregeln: Nach dem $ folgt ein Buchstabe oder Unterstrich,
// danach Buchstaben, Ziffern oder Unterstriche. Groß-/Kleinschreibung zählt:
// $points und $Points sind zwei verschiedene Variablen.
// Wir schreiben Variablennamen in camelCase: $examPoints, $isPassed.

echo "--- 1. Skalare Datentypen ---\n";

// var_dump() zeigt sowohl den Wert als auch den Datentyp.
// Dies ist besonders beim Lernen und Debuggen hilfreich.
var_dump($name);
var_dump($points);
var_dump($average);
var_dump($isPassed);
var_dump($nextExam);

// Erwartete Ausgabe:
// string(5) "Linus"
// int(85)
// float(1.7)
// bool(true)
// NULL
//
// Die Zahl bei string(5) ist die Länge in Bytes.

// gettype() liefert den Typnamen als String.
// Achtung: Aus historischen Gründen heißt float hier "double".
echo 'gettype($average): ' . gettype($average) . "\n";
echo 'gettype($points):  ' . gettype($points) . "\n";

// Erwartete Ausgabe:
// gettype($average): double
// gettype($points):  integer

// Frage:
// Was passiert, wenn wir die Zahl 85 in Anführungszeichen
// setzen und erneut var_dump() aufrufen?

// =====================================================
// 2. Arrays
// =====================================================

echo "\n--- 2. Arrays ---\n";

// Ein Array speichert mehrere Werte in einer Variable.
// Ausführlich behandeln wir Arrays in 06-arrays.php.
$topics = ['HTML', 'CSS', 'HTTP'];
var_dump($topics);

// Erwartete Ausgabe:
// array(3) {
//   [0]=>
//   string(4) "HTML"
//   ...
// }

// =====================================================
// 3. Dynamische Typisierung: Typ ändert sich mit dem Wert
// =====================================================

echo "\n--- 3. Dynamische Typisierung ---\n";

$value = 42;
var_dump($value);        // int(42)

$value = 'zweiundvierzig';
var_dump($value);        // string(14) "zweiundvierzig"

$value = [4, 2];
echo gettype($value) . "\n"; // array

// In Java wäre das ein Compilerfehler: Eine int-Variable kann keinen String
// aufnehmen. In PHP ist es erlaubt.
//
// Vorteil: schnell zu schreiben, wenig Code.
// Gefahr:  Eine Variable hat plötzlich einen Typ, mit dem man nicht rechnet.
//          Deshalb verwenden wir später Typdeklarationen bei Funktionen
//          (09-functions.php) und gute Variablennamen.

// =====================================================
// 4. Weitere Typen: object, resource, callable
// =====================================================

echo "\n--- 4. object, resource, callable ---\n";

// object: eine Instanz einer Klasse (ausführlich in 13-oop/).
// stdClass ist eine leere Standardklasse von PHP.
$student = new stdClass();
$student->name = 'Anna';
echo 'object:   ' . gettype($student) . "\n";

// resource: eine Verbindung zu etwas außerhalb von PHP, z. B. eine
// geöffnete Datei. Auf Folie 11 steht als Beispiel mysql_connect().
// Diese Funktion gibt es seit PHP 7 nicht mehr. Wir nehmen deshalb fopen().
// 'php://memory' ist eine "Datei" im Arbeitsspeicher, die nichts auf der
// Festplatte anlegt. Dateizugriff behandeln wir in Modul 6.
$handle = fopen('php://memory', 'r');
echo 'resource: ' . gettype($handle) . "\n";
fclose($handle);

// callable: etwas, das man aufrufen kann, z. B. eine anonyme Funktion.
// Ausführlich in 14-anonymous-functions-and-callbacks.php.
$sayHello = function () {
    return 'Hallo!';
};
echo 'callable: ' . (is_callable($sayHello) ? 'ja' : 'nein') . ', Ergebnis: ' . $sayHello() . "\n";

// Erwartete Ausgabe:
// object:   object
// resource: resource
// callable: ja, Ergebnis: Hallo!

// =====================================================
// 5. Nicht initialisierte Variablen
// =====================================================

// Folie 10 zeigt:   $foo += 5;   // 5!
// Das funktioniert zwar, PHP 8 gibt dabei aber eine Warnung aus:
//   Warning: Undefined variable $foo
// Wir zeigen das hier deshalb NICHT als ausführbaren Code.
// Merke: Variablen immer zuerst mit einem Startwert anlegen.

$total = 0;  // Startwert setzen ...
$total += 5; // ... dann erst verändern
echo "\n--- 5. Startwerte ---\n";
echo "total: $total\n"; // total: 5

// Probiere aus:
// 1. Setze $points = '85'; (mit Anführungszeichen) und vergleiche var_dump().
// 2. Schreibe $average = 1,7; (mit Komma). Was meldet "php -l"?
// 3. Entferne die Zeile $total = 0; und führe die Datei aus. Welche Warnung
//    erscheint? Stelle die Zeile danach wieder her.
