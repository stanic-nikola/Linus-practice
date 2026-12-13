<?php
/*
 * Hilfsskript für run-tests.php. Du musst diese Datei nicht verändern.
 *
 * Ruft messwerte.php so auf, als käme ein Request vom Browser:
 *   php tests/seite.php get          → GET ohne Parameter
 *   php tests/seite.php post         → POST mit einem neuen Messwert (Feinstaub 62)
 *   php tests/seite.php grenze       → POST mit Feinstaub genau 50
 *   php tests/seite.php html         → POST mit HTML im Feld station
 *   php tests/seite.php variablen    → gibt nur den Wert von $grenzwert aus
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('html_errors', '0');

$szenarien = [
    'get'       => ['GET', []],
    'post'      => ['POST', ['station' => 'juelich', 'datum' => '14.12.2026', 'feinstaub' => '62']],
    'grenze'    => ['POST', ['station' => 'bonn', 'datum' => '14.12.2026', 'feinstaub' => '50']],
    'html'      => ['POST', ['station' => '<b>koeln</b>', 'datum' => '14.12.2026', 'feinstaub' => '10']],
    'variablen' => ['GET', []],
];

$name = $argv[1] ?? 'get';
if (!isset($szenarien[$name])) {
    echo "Unbekanntes Szenario: $name\n";
    exit(1);
}

[$methode, $daten] = $szenarien[$name];
$_SERVER['REQUEST_METHOD'] = $methode;
$_POST = $methode === 'POST' ? $daten : [];
$_GET = [];
$_REQUEST = $_POST;

chdir(__DIR__ . '/..');

if ($name === 'variablen') {
    ob_start();
    include __DIR__ . '/../messwerte.php';
    ob_end_clean();
    echo json_encode(['grenzwert' => $grenzwert ?? null]);
    exit(0);
}

include __DIR__ . '/../messwerte.php';
