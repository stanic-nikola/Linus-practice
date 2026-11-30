<?php
/*
 * Übung 5: Arrays
 *
 * Ausführen: php 05-arrays.php
 *
 * print_r() zeigt Arrays übersichtlich an, var_dump() zusätzlich mit Typen.
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// ---------------------------------------------------------------------------
// 1. Indizierte Arrays (Schlüssel 0, 1, 2, …)
// ---------------------------------------------------------------------------
echo "--- 1. Indizierte Arrays ---\n";
$weekdays = ['Montag', 'Dienstag', 'Mittwoch'];

echo $weekdays[0] . "\n";            // lesen
$weekdays[1] = 'Di';                 // ändern
$weekdays[] = 'Donnerstag';          // hinten anhängen
echo count($weekdays) . " Elemente\n";
print_r($weekdays);

// Vorhersage: Welchen Index bekommt 'Donnerstag'?

// TODO: Hänge 'Freitag' an und gib das LETZTE Element aus, ohne den Index fest
//       hineinzuschreiben. Tipp: count($weekdays) - 1

// ---------------------------------------------------------------------------
// 2. Assoziative Arrays (eigene Schlüssel)
// ---------------------------------------------------------------------------
echo "\n--- 2. Assoziative Arrays ---\n";
$course = [
    'title' => 'Web Engineering',
    'credits' => 5,
    'lecturer' => 'Prof. Beispiel',
];

echo $course['title'] . "\n";
$course['credits'] = 6;               // ändern
$course['room'] = 'H 101';            // neuen Schlüssel hinzufügen
print_r($course);

// TODO: Füge den Schlüssel 'semester' mit dem Wert 3 hinzu und gib
//       "Web Engineering hat 6 Credits." mit Interpolation aus.

// ---------------------------------------------------------------------------
// 3. Mehrdimensionale Arrays
// ---------------------------------------------------------------------------
// Ein Array aus assoziativen Arrays ist wie eine Tabelle: jede Zeile ein Datensatz.
echo "\n--- 3. Mehrdimensionale Arrays ---\n";
$sessions = [
    ['number' => 1, 'topic' => 'HTML und CSS', 'done' => true],
    ['number' => 2, 'topic' => 'HTTP und PHP', 'done' => false],
];

echo $sessions[1]['topic'] . "\n";
$sessions[1]['done'] = true;
$sessions[] = ['number' => 3, 'topic' => 'Datenbanken und Sessions', 'done' => false];
echo count($sessions) . " Sitzungen\n";

// Vorhersage: Was gibt die nächste Zeile aus?
echo $sessions[2]['number'] . "\n";

// TODO: Gib das Thema der ersten Sitzung aus.

// ---------------------------------------------------------------------------
// 4. Fehlende Schlüssel sicher abfragen
// ---------------------------------------------------------------------------
echo "\n--- 4. Fehlende Schlüssel ---\n";

// Ein Zugriff auf einen fehlenden Schlüssel erzeugt eine Warnung und liefert null:
// echo $course['email'];   // Entferne // und probiere es aus. Was erscheint?

// Sicher prüfen:
var_dump(isset($course['room']));             // existiert und ist nicht null?
var_dump(array_key_exists('email', $course)); // existiert der Schlüssel?

// Sicher lesen mit Standardwert (Null-Coalescing-Operator ??):
echo ($course['email'] ?? 'keine E-Mail hinterlegt') . "\n";

// Frage: Warum ist das bei Formulardaten ($_GET, $_POST) besonders wichtig?

// ---------------------------------------------------------------------------
// 5. Nützliche Array-Funktionen
// ---------------------------------------------------------------------------
echo "\n--- 5. Funktionen ---\n";
$points = [85, 92, 40, 65];
var_dump(count($points));
var_dump(array_sum($points));
var_dump(max($points));
var_dump(in_array(40, $points, true)); // true als 3. Parameter: strikter Vergleich
var_dump(array_keys($course));

// TODO: Berechne den Durchschnitt von $points mit array_sum() und count().
//       Erwartet: float(70.5)
