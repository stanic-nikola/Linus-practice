<?php

// =====================================================
// Thema: Fehlende Dateien – include vs. require
// Folien: Modul 5, Folie 25
// =====================================================
//
// ACHTUNG: Dieses Beispiel löst ABSICHTLICH eine Warnung und einen
// fatalen Fehler aus. Es ist deshalb eine eigene Datei.
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/12-file-inclusion/missing-file-demo.php

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

echo "1. Vor include\n";

// include einer fehlenden Datei:
// PHP gibt zwei Warnungen aus ("Failed to open stream" und
// "Failed opening ... for inclusion") und macht DANN weiter.
// include liefert in diesem Fall false zurück.
$result = include __DIR__ . '/partials/sidebar.php';
var_dump($result);

echo "2. Nach include – das Skript läuft weiter\n";

// require einer fehlenden Datei:
// PHP gibt eine Warnung und danach einen fatalen Fehler aus.
// Das Skript bricht SOFORT ab.
require __DIR__ . '/partials/sidebar.php';

echo "3. Diese Zeile wird nie ausgegeben\n";

/*
 * Erwartete Ausgabe (gekürzt):
 *
 *   1. Vor include
 *   Warning: include(.../partials/sidebar.php): Failed to open stream: No such file or directory
 *   Warning: include(): Failed opening '.../partials/sidebar.php' for inclusion
 *   bool(false)
 *   2. Nach include – das Skript läuft weiter
 *   Warning: require(.../partials/sidebar.php): Failed to open stream: No such file or directory
 *   Fatal error: Uncaught Error: Failed opening required '.../partials/sidebar.php'
 *
 * Seit PHP 8 ist der "fatale Fehler" von require ein Error-Objekt.
 * Man KÖNNTE es mit try/catch (Error $e) abfangen. In der Praxis lässt man
 * require aber bewusst scheitern: Fehlt eine wichtige Datei, ist die
 * Anwendung kaputt und soll nicht halb weiterlaufen.
 *
 * Folie 25 fragt: "Was aber ist mit der eigentlich anzuzeigenden Web-Seite?"
 * Bei require bekommt die Person eine leere oder halbe Seite bzw. eine
 * Fehlermeldung. Auf einem echten Server sollte display_errors aus sein,
 * damit keine Pfade und Details nach außen gelangen. Die Fehler landen dann
 * im Log.
 *
 * Frage:
 * Welche der beiden Varianten würdest du für lib/grading.php verwenden,
 * welche für ein optionales Werbebanner? Warum?
 */
