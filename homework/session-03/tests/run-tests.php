<?php
/*
 * Tests für Hausaufgabe C (Studierendenverwaltung).
 *
 * Ausführen (im Ordner homework/session-02):
 *   php tests/run-tests.php
 *
 * Die Tests zeigen nur, WELCHES Ergebnis erwartet wird, nicht WIE du es berechnest.
 * Ändere diese Datei nicht, um Tests "grün" zu machen.
 */

require_once __DIR__ . '/test-helpers.php';
require_once __DIR__ . '/../student-management/functions.php';

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
];

// ---------------------------------------------------------------------------
printSection('Bestehensgrenze');
// ---------------------------------------------------------------------------
check('49 Punkte: nicht bestanden', fn() => hasPassed(49), false);
check('50 Punkte: bestanden (Grenze inklusive)', fn() => hasPassed(50), true);
check('0 Punkte: nicht bestanden', fn() => hasPassed(0), false);
check('100 Punkte: bestanden', fn() => hasPassed(100), true);
check('Status-Text bei 50 Punkten', fn() => getStatusLabel(50), 'Bestanden');
check('Status-Text bei 49 Punkten', fn() => getStatusLabel(49), 'Nicht bestanden');

// ---------------------------------------------------------------------------
printSection('Zählen');
// ---------------------------------------------------------------------------
check('3 Studierende haben bestanden', fn() => countPassed($students), 3);
check('1 Person hat nicht bestanden', fn() => countFailed($students), 1);
check('Grenzfall: 49 und 50 Punkte → 1 bestanden', fn() => countPassed([
    ['name' => 'A', 'points' => 49],
    ['name' => 'B', 'points' => 50],
]), 1);
check('Grenzfall: 49 und 50 Punkte → 1 nicht bestanden', fn() => countFailed([
    ['name' => 'A', 'points' => 49],
    ['name' => 'B', 'points' => 50],
]), 1);

// ---------------------------------------------------------------------------
printSection('Durchschnitt und Bestehensquote');
// ---------------------------------------------------------------------------
check('Durchschnitt: 70.5', fn() => calculateAverage($students), 70.5);
check('Durchschnitt bei einer Person mit 33 Punkten: 33.0', fn() => calculateAverage([
    ['name' => 'A', 'points' => 33],
]), 33.0);
check('Bestehensquote: 75 %', fn() => calculatePassRate($students), 75.0);
check('Bestehensquote, wenn niemand besteht: 0 %', fn() => calculatePassRate([
    ['name' => 'A', 'points' => 10],
]), 0.0);

// ---------------------------------------------------------------------------
printSection('Leeres Array');
// ---------------------------------------------------------------------------
check('Leeres Array: 0 bestanden', fn() => countPassed([]), 0);
check('Leeres Array: 0 nicht bestanden', fn() => countFailed([]), 0);
check('Leeres Array: Durchschnitt 0.0 (keine Division durch 0)', fn() => calculateAverage([]), 0.0);
check('Leeres Array: Bestehensquote 0.0 (keine Division durch 0)', fn() => calculatePassRate([]), 0.0);

// ---------------------------------------------------------------------------
printSection('Seite (index.php)');
// ---------------------------------------------------------------------------
$page = __DIR__ . '/../student-management/index.php';
checkTrue('Alle vier Namen stehen in der Tabelle', function () use ($page): bool {
    $html = renderPage($page);
    foreach (['Linus', 'Anna', 'Max', 'Sarah'] as $name) {
        if (!str_contains($html, "<td>$name</td>") && !preg_match("/<td[^>]*>\\s*$name\\s*<\\/td>/", $html)) {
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
checkTrue('Durchschnitt 70.5 (oder 70,5) wird angezeigt', function () use ($page): bool {
    $html = renderPage($page);
    return str_contains($html, '70.5') || str_contains($html, '70,5');
});
checkTrue('Bestehensquote 75 wird angezeigt', fn() => str_contains(renderPage($page), '75'));

// ---------------------------------------------------------------------------
printSection('Bonus (wird übersprungen, solange die Funktion nicht existiert)');
// ---------------------------------------------------------------------------
$skipped = [];

if (function_exists('readStatusFilter')) {
    check('Filter: ?status=passed → "passed"', fn() => readStatusFilter(['status' => 'passed']), 'passed');
    check('Filter: ?status=failed → "failed"', fn() => readStatusFilter(['status' => 'failed']), 'failed');
    check('Filter: fehlender Parameter → "all"', fn() => readStatusFilter([]), 'all');
    check('Filter: leerer Parameter → "all"', fn() => readStatusFilter(['status' => '']), 'all');
    check('Filter: unbekannter Wert → "all"', fn() => readStatusFilter(['status' => 'admin']), 'all');
    check('Filter: Array statt String (?status[]=x) → "all"', fn() => readStatusFilter(['status' => ['passed']]), 'all');
} else {
    $skipped[] = 'readStatusFilter';
}

if (function_exists('filterStudentsByStatus')) {
    check('Nur bestandene Personen', fn() => array_column(filterStudentsByStatus($students, 'passed'), 'name'), ['Linus', 'Anna', 'Sarah']);
    check('Nur nicht bestandene Personen', fn() => array_column(filterStudentsByStatus($students, 'failed'), 'name'), ['Max']);
    check('Status "all" liefert alle', fn() => count(filterStudentsByStatus($students, 'all')), 4);
    check('Leeres Array bleibt leer', fn() => filterStudentsByStatus([], 'passed'), []);
} else {
    $skipped[] = 'filterStudentsByStatus';
}

if (function_exists('sortStudentsByPoints')) {
    check('Sortierung absteigend nach Punkten', fn() => array_column(sortStudentsByPoints($students), 'name'), ['Anna', 'Linus', 'Sarah', 'Max']);
    check('Sortieren eines leeren Arrays', fn() => sortStudentsByPoints([]), []);
} else {
    $skipped[] = 'sortStudentsByPoints';
}

if (function_exists('findHighestPoints') && function_exists('findLowestPoints')) {
    check('Höchste Punktzahl: 92', fn() => findHighestPoints($students), 92);
    check('Niedrigste Punktzahl: 40', fn() => findLowestPoints($students), 40);
    check('Höchste Punktzahl bei leerem Array: null', fn() => findHighestPoints([]), null);
    check('Niedrigste Punktzahl bei leerem Array: null', fn() => findLowestPoints([]), null);
} else {
    $skipped[] = 'findHighestPoints/findLowestPoints';
}

if ($skipped !== []) {
    echo '  [--]     übersprungen: ' . implode(', ', $skipped) . "\n";
}

printSummary();
