<?php
/*
 * Tests für das Praxisprojekt Studierendenverwaltung.
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 02-module-05-php/practical-project/tests/run-tests.php
 *
 * Die Tests zeigen nur, WELCHES Ergebnis erwartet wird, nicht WIE du es
 * berechnest. Ändere diese Datei nicht, um Tests "grün" zu machen.
 * Solange die TODOs offen sind, schlagen die meisten Tests fehl.
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';
require_once __DIR__ . '/../functions.php';

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
];

// ---------------------------------------------------------------------------
printSection('Schritt 3/4: Bestehensgrenze');
// ---------------------------------------------------------------------------
check('Konstante PASSING_THRESHOLD ist 50', fn() => PASSING_THRESHOLD, 50);
check('49 Punkte: nicht bestanden', fn() => hasPassed(49), false);
check('50 Punkte: bestanden (Grenze inklusive)', fn() => hasPassed(50), true);
check('0 Punkte: nicht bestanden', fn() => hasPassed(0), false);
check('100 Punkte: bestanden', fn() => hasPassed(100), true);
check('Status-Text bei 50 Punkten', fn() => getStatusLabel(50), 'Bestanden');
check('Status-Text bei 49 Punkten', fn() => getStatusLabel(49), 'Nicht bestanden');

// ---------------------------------------------------------------------------
printSection('Schritt 5: Statistik');
// ---------------------------------------------------------------------------
check('3 Studierende haben bestanden', fn() => countPassed($students), 3);
check('1 Person hat nicht bestanden', fn() => countFailed($students), 1);
check('Durchschnitt: 70.5', fn() => calculateAverage($students), 70.5);
check('Bestehensquote: 75 %', fn() => calculatePassRate($students), 75.0);
check('Grenzfall: 49 und 50 → 1 bestanden', fn() => countPassed([
    ['name' => 'A', 'points' => 49],
    ['name' => 'B', 'points' => 50],
]), 1);
check('Grenzfall: 49 und 50 → 1 nicht bestanden', fn() => countFailed([
    ['name' => 'A', 'points' => 49],
    ['name' => 'B', 'points' => 50],
]), 1);
check('Durchschnitt bei einer Person mit 33 Punkten: 33.0', fn() => calculateAverage([
    ['name' => 'A', 'points' => 33],
]), 33.0);
check('Bestehensquote, wenn niemand besteht: 0 %', fn() => calculatePassRate([
    ['name' => 'A', 'points' => 10],
]), 0.0);

// ---------------------------------------------------------------------------
printSection('Schritt 5: Leeres Array');
// ---------------------------------------------------------------------------
check('Leeres Array: 0 bestanden', fn() => countPassed([]), 0);
check('Leeres Array: 0 nicht bestanden', fn() => countFailed([]), 0);
check('Leeres Array: Durchschnitt 0.0 (keine Division durch 0)', fn() => calculateAverage([]), 0.0);
check('Leeres Array: Bestehensquote 0.0 (keine Division durch 0)', fn() => calculatePassRate([]), 0.0);

// ---------------------------------------------------------------------------
printSection('Schritt 6/7: Seite (index.php)');
// ---------------------------------------------------------------------------
$page = __DIR__ . '/../index.php';

checkTrue('Alle vier Namen stehen in Tabellenzellen', function () use ($page): bool {
    $html = renderPage($page);
    foreach (['Linus', 'Anna', 'Max', 'Sarah'] as $name) {
        if (!preg_match("/<td[^>]*>\\s*$name\\s*<\\/td>/", $html)) {
            return false;
        }
    }
    return true;
});
checkTrue('Zeilen haben die Klassen "passed" (3x) und "failed" (1x)', function () use ($page): bool {
    $html = renderPage($page);
    return preg_match_all('/<tr[^>]*class="[^"]*\bpassed\b/', $html) === 3
        && preg_match_all('/<tr[^>]*class="[^"]*\bfailed\b/', $html) === 1;
});
checkTrue('Die Statistik steht ÜBER der Tabelle', function () use ($page): bool {
    $html = renderPage($page);
    $statisticsPosition = strpos($html, '70.5') !== false ? strpos($html, '70.5') : strpos($html, '70,5');
    $tablePosition = strpos($html, '<table');
    return $statisticsPosition !== false && $tablePosition !== false && $statisticsPosition < $tablePosition;
});
checkTrue('Bestehensquote 75 wird angezeigt', fn() => str_contains(renderPage($page), '75'));

// ---------------------------------------------------------------------------
printSection('Schritt 8 (optional)');
// ---------------------------------------------------------------------------
if (function_exists('sortStudentsByPoints')) {
    check('Sortierung absteigend nach Punkten', fn() => array_column(sortStudentsByPoints($students), 'name'), ['Anna', 'Linus', 'Sarah', 'Max']);
    check('Sortieren eines leeren Arrays', fn() => sortStudentsByPoints([]), []);
} else {
    skip('sortStudentsByPoints() existiert noch nicht');
}

printSummary();
