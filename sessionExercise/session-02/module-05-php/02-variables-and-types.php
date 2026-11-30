<?php
/*
 * Übung 2: Variablen und Datentypen
 *
 * Ausführen: php 02-variables-and-types.php
 *
 * Arbeitsweise: Lies jeden Abschnitt, notiere deine Vorhersage als Kommentar
 * (// Vorhersage: ...) und führe die Datei erst danach aus.
 */

// Nur für die Anzeige im Browser: Ausgabe als reinen Text darstellen.
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// ---------------------------------------------------------------------------
// 1. Die skalaren Datentypen
// ---------------------------------------------------------------------------
// Variablen beginnen in PHP immer mit $. Einen Typ schreibt man nicht dazu:
// PHP erkennt ihn am Wert (dynamische Typisierung).

$courseName = 'Web Engineering'; // string
$semester = 3;                   // int
$averageGrade = 1.7;             // float
$isEnrolled = true;              // bool
$nextExam = null;                // null: "kein Wert"

echo "--- 1. Datentypen ---\n";
// var_dump() zeigt Typ UND Wert. Bei Strings zusätzlich die Länge in Bytes.
var_dump($courseName);
var_dump($semester);
var_dump($averageGrade);
var_dump($isEnrolled);
var_dump($nextExam);

// Frage: Warum zeigt var_dump() bei 'Web Engineering' die Zahl 15?

// gettype() liefert den Typnamen als String.
echo gettype($averageGrade) . "\n";

// ---------------------------------------------------------------------------
// 2. Arrays (Überblick, mehr in Übung 5)
// ---------------------------------------------------------------------------
echo "\n--- 2. Arrays ---\n";
$topics = ['HTML', 'CSS', 'HTTP'];
var_dump($topics);

// TODO: Lege ein Array $grades mit drei Noten (floats) an und gib es mit var_dump() aus.

// ---------------------------------------------------------------------------
// 3. Dynamische Typisierung
// ---------------------------------------------------------------------------
// Eine Variable kann ihren Typ während der Laufzeit ändern.
echo "\n--- 3. Dynamische Typisierung ---\n";
$value = 42;
var_dump($value);
$value = 'zweiundvierzig';
var_dump($value);
$value = [4, 2];
var_dump($value);

// Frage: Welche Vorteile und welche Gefahren hat es, dass sich der Typ ändern kann?

// ---------------------------------------------------------------------------
// 4. Implizite Typumwandlung (Type Juggling)
// ---------------------------------------------------------------------------
// PHP wandelt Werte automatisch um, wenn eine Operation es verlangt.
echo "\n--- 4. Implizite Umwandlung ---\n";

// Vorhersage: Welcher Typ und welcher Wert?
var_dump('5' + 3);
// Vorhersage:
var_dump('1.5' + 1);
// Vorhersage:
var_dump(10 / 4);
// Vorhersage:
var_dump(10 / 5);
// Vorhersage:
var_dump('Semester ' . 3);

// Frage: Warum ist 10 / 5 ein float, obwohl das Ergebnis ganzzahlig ist?

// ---------------------------------------------------------------------------
// 5. Explizite Typumwandlung (Casting)
// ---------------------------------------------------------------------------
// Mit (int), (float), (string), (bool) und (array) erzwingst du einen Typ.
echo "\n--- 5. Explizite Umwandlung ---\n";

// Vorhersage:
var_dump((int) '12 Punkte');
// Vorhersage:
var_dump((int) 'Punkte: 12');
// Vorhersage:
var_dump((int) 3.99);
// Vorhersage:
var_dump((float) '2.5');
// Vorhersage:
var_dump((string) 7);
// Vorhersage:
var_dump((string) false);

echo "\n--- Was ist true, was ist false? ---\n";
// Vorhersage für jede Zeile: true oder false?
var_dump((bool) 0);
var_dump((bool) 1);
var_dump((bool) -1);
var_dump((bool) '');
var_dump((bool) '0');
var_dump((bool) '0.0');
var_dump((bool) 'false');
var_dump((bool) []);
var_dump((bool) [0]);
var_dump((bool) null);

// Frage: Welche Werte gelten in PHP als "falsy"? Welche zwei Ergebnisse haben dich überrascht?

// ---------------------------------------------------------------------------
// TODO-Aufgaben
// ---------------------------------------------------------------------------
echo "\n--- TODO ---\n";

// TODO 1: Ein Formular liefert Werte IMMER als String. Wandle $pointsFromForm in
//         einen int um, addiere 5 Bonuspunkte und gib das Ergebnis mit var_dump() aus.
//         Erwartet: int(47)
$pointsFromForm = '42';

// TODO 2: Wandle $priceText in einen float um und gib ihn mit var_dump() aus.
//         Erwartet: float(19.99)
$priceText = '19.99';

// TODO 3: Prüfe mit is_int(), is_string() und is_null(), welche Typen die Variablen
//         $semester, $courseName und $nextExam haben. Gib jeweils var_dump() des Ergebnisses aus.
