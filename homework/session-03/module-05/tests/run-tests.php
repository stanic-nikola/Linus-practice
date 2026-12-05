<?php
/*
 * Tests für die Probeklausur Modul 5 (Aufgaben 2, 4, 5 und 7).
 *
 * Ausführen (im Ordner homework/session-03):
 *
 *   php module-05/tests/run-tests.php      → alle Aufgaben
 *   php module-05/tests/run-tests.php 5    → nur Aufgabe 5
 *
 * Für die Aufgaben 1, 3 und 6 gibt es keine Tests: Aufgabe 3 kontrollierst du
 * mit check/task-3-output.php, die Theorie korrigieren wir gemeinsam.
 *
 * Ändere diese Datei nicht. Wenn ein Test fehlschlägt, liegt der Fehler in
 * deinem Code. Lies die Meldung: Was wurde erwartet, was kam heraus?
 */

require_once __DIR__ . '/../../tests/test-helpers.php';

$checkDir = dirname(__DIR__) . '/check';
$groups = ['2', '4', '5', '7'];

// Ohne Argument: jede Aufgabe in einem eigenen PHP-Prozess testen, damit ein
// Syntaxfehler in einer Aufgabe die anderen Tests nicht abbricht.
if (!isset($argv[1])) {
    $failedGroups = [];
    foreach ($groups as $group) {
        passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . $group, $exitCode);
        if ($exitCode !== 0) {
            $failedGroups[] = $group;
        }
    }
    echo "\n==========================================\n";
    echo $failedGroups === []
        ? "Alle getesteten Aufgaben sind korrekt.\n"
        : 'Noch offen oder fehlerhaft: Aufgabe ' . implode(', ', $failedGroups) . "\n";
    exit($failedGroups === [] ? 0 : 1);
}

if (!in_array($argv[1], $groups, true)) {
    echo "Unbekannte Aufgabe '{$argv[1]}'. Möglich: " . implode(', ', $groups) . "\n";
    exit(1);
}

echo "\n==========================================\n";
echo "Aufgabe {$argv[1]}\n";
echo "==========================================";

/**
 * Führt eine PHP-Datei in einem eigenen Prozess aus und liefert die Ausgabe
 * (inklusive Warnungen und Fehlermeldungen).
 */
function runPhpFile(string $file): string
{
    $command = escapeshellarg(PHP_BINARY) . ' -d display_errors=1 -d error_reporting=-1 ' . escapeshellarg($file) . ' 2>&1';
    return (string) shell_exec($command);
}

/**
 * Bindet eine Aufgabendatei ein und fängt ihre Ausgabe ab. Wirft die Datei
 * einen Fehler, wird er angezeigt und als fehlgeschlagener Test gezählt.
 */
function includeTaskFile(string $file): string
{
    global $testResults;
    ob_start();
    try {
        include $file;
    } catch (Throwable $error) {
        ob_end_clean();
        $testResults['failed']++;
        echo "\n  [FEHLER] Die Datei läuft nicht fehlerfrei durch\n";
        echo '           ' . get_class($error) . ': ' . $error->getMessage() . ' (Zeile ' . $error->getLine() . ")\n";
        return '';
    }
    return (string) ob_get_clean();
}

// ===========================================================================
// Aufgabe 2: Closures
// ===========================================================================
if ($argv[1] === '2') {
    $file = $checkDir . '/task-2-closure.php';
    $source = file_get_contents($file);

    printSection('Funktionsaufruf');
    ob_start();
    try {
        include $file;
        $includeError = null;
    } catch (Throwable $error) {
        $includeError = $error;
    }
    ob_end_clean();

    check('Die Datei läuft ohne Fehler', fn() => $includeError === null ? true : $includeError->getMessage(), true);
    check('$ergebnis hat den Wert 80', fn() => $ergebnis ?? null, 80);
    checkTrue(
        'Der Wert wird über $notenrechner ermittelt, nicht fest eingetragen',
        fn() => preg_match('/\$ergebnis\s*=\s*80\s*;/', $source) === 0
    );
}

// ===========================================================================
// Aufgabe 4: Fehler finden
// ===========================================================================
if ($argv[1] === '4') {
    $file = $checkDir . '/task-4-find-errors.php';
    $expected = "Anna: bestanden\nBen: nicht bestanden\nCem: bestanden\nBestanden: 2 von 3\n";

    printSection('Ausgabe des Skripts');
    check('Ausgabe stimmt genau (ohne Warnungen)', fn() => runPhpFile($file), $expected);
}

// ===========================================================================
// Aufgabe 5: Infektionszahlen
// ===========================================================================
if ($argv[1] === '5') {
    $html = includeTaskFile($checkDir . '/task-5-infection-table.php');

    $data = [
        ['datum' => '08.01.2021', 'neuinfiziert' => '411', 'genesen' => '103', 'verstorben' => '8'],
        ['datum' => '09.01.2021', 'neuinfiziert' => '97', 'genesen' => '120', 'verstorben' => '3'],
        ['datum' => '10.01.2021', 'neuinfiziert' => '64', 'genesen' => '88', 'verstorben' => '1'],
        ['datum' => '11.01.2021', 'neuinfiziert' => '305', 'genesen' => '99', 'verstorben' => '5'],
    ];

    printSection('(I) summe()');
    check('Summe Neuinfizierte ist 877', fn() => summe($data, 'neuinfiziert'), 877);
    check('Summe Genesene ist 410', fn() => summe($data, 'genesen'), 410);
    check('leeres Array ergibt 0', fn() => summe([], 'genesen'), 0);

    printSection('(II) durchschnitt()');
    check('Durchschnitt Neuinfizierte ist 219.25', fn() => durchschnitt($data, 'neuinfiziert'), 219.25);
    check('Durchschnitt Verstorbene ist 4.25', fn() => durchschnitt($data, 'verstorben'), 4.25);
    check('leeres Array ergibt 0.0 (keine Division durch 0)', fn() => durchschnitt([], 'genesen'), 0.0);

    printSection('(III) HTML-Tabelle');
    preg_match_all('/<tr\b[^>]*>(.*?)<\/tr>/is', $html, $rows, PREG_SET_ORDER);
    $dataRows = array_values(array_filter($rows, fn($row) => stripos($row[1], '<th') === false));

    check('4 Datenzeilen (plus Kopfzeile)', fn() => count($dataRows), 4);
    check(
        'Erste Zeile enthält Datum und alle drei Zahlen',
        fn() => isset($dataRows[0])
            && preg_match('/08\.01\.2021.*\b411\b.*\b103\b.*\b8\b/s', strip_tags($dataRows[0][1])) === 1,
        true
    );
    $redRows = array_values(array_filter($dataRows, fn($row) => preg_match('/class\s*=\s*["\'][^"\']*\brot\b/', $row[0]) === 1));
    check('Genau 2 Zeilen haben class="rot" am <tr>', fn() => count($redRows), 2);
    check(
        'Rot sind die Zeilen mit 411 und 305 (nicht 97 und 64)',
        fn() => count($redRows) === 2 && str_contains($redRows[0][1], '411') && str_contains($redRows[1][1], '305'),
        true
    );
    checkTrue('Unter der Tabelle steht "Summe Neuinfizierte: 877"', fn() => str_contains($html, 'Summe Neuinfizierte: 877'));
}

// ===========================================================================
// Aufgabe 7: Klasse InfektionsDaten
// ===========================================================================
if ($argv[1] === '7') {
    includeTaskFile($checkDir . '/task-7-infection-data.php');

    printSection('(I) private Eigenschaft');
    checkTrue('Die Klasse InfektionsDaten existiert', fn() => class_exists('InfektionsDaten'));
    if (!class_exists('InfektionsDaten')) {
        printSummary();
    }
    check(
        'Die Klasse hat Eigenschaften, und alle sind private',
        function () {
            $properties = (new ReflectionClass('InfektionsDaten'))->getProperties();
            return $properties !== [] && array_filter($properties, fn($property) => !$property->isPrivate()) === [];
        },
        true
    );

    printSection('(II) addData()');
    check('erste ID ist 1', fn() => (new InfektionsDaten())->addData('juelich', '11.01.2021', 305, 99, 5), 1);
    check(
        'zweite ID ist 2',
        function () {
            $daten = new InfektionsDaten();
            $daten->addData('juelich', '11.01.2021', 305, 99, 5);
            return $daten->addData('aachen', '11.01.2021', 120, 40, 2);
        },
        2
    );

    // Testdaten für (III) und (IV). Solange addData() fehlt, schlagen diese Tests fehl.
    $daten = new InfektionsDaten();
    try {
        $daten->addData('juelich', '08.01.2021', 411, 103, 8);
        $daten->addData('aachen', '08.01.2021', 97, 120, 3);
        $daten->addData('juelich', '11.01.2021', 305, 99, 5);
    } catch (Throwable $error) {
        // Fehler zeigen die Tests unten.
    }

    printSection('(III) getDataById()');
    check(
        'ID 2 liefert den Datensatz aus Aachen',
        fn() => $daten->getDataById(2),
        ['region' => 'aachen', 'datum' => '08.01.2021', 'neuinfiziert' => 97, 'genesen' => 120, 'verstorben' => 3]
    );
    check('unbekannte ID 99 liefert null', fn() => $daten->getDataById(99), null);
    check('ID 0 liefert null', fn() => $daten->getDataById(0), null);

    printSection('(IV) getDataByRegionAndDate()');
    check(
        'juelich / 11.01.2021',
        fn() => $daten->getDataByRegionAndDate('juelich', '11.01.2021'),
        ['region' => 'juelich', 'datum' => '11.01.2021', 'neuinfiziert' => 305, 'genesen' => 99, 'verstorben' => 5]
    );
    check('richtige Region, falsches Datum liefert null', fn() => $daten->getDataByRegionAndDate('aachen', '11.01.2021'), null);
    check('unbekannte Region liefert null', fn() => $daten->getDataByRegionAndDate('koeln', '08.01.2021'), null);
}

printSummary();
