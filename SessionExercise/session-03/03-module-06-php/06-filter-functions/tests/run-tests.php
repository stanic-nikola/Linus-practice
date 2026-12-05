<?php
/*
 * Tests für Block 6.6 (Filter-Funktionen)
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 03-module-06-php/06-filter-functions/tests/run-tests.php
 *
 * Teil A prüft Grundannahmen zu filter_var() und die Lernbeispiele.
 * Teil B prüft die Übung (schlägt fehl, solange die TODOs offen sind).
 *
 * Hinweis: filter_input() liest den echten HTTP-Request. Im Terminal gibt es
 * keinen, deshalb liefert es hier immer null. Getestet werden darum Funktionen,
 * die mit filter_var() aus einem Array lesen.
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';

$range0to100 = ['options' => ['min_range' => 0, 'max_range' => 100]];

// ---------------------------------------------------------------------------
printSection('Teil A: Verhalten von filter_var()');
// ---------------------------------------------------------------------------
check('"0" im Bereich 0–100 → int(0)', fn() => filter_var('0', FILTER_VALIDATE_INT, $range0to100), 0);
check('"100" → int(100)', fn() => filter_var('100', FILTER_VALIDATE_INT, $range0to100), 100);
check('"101" → false', fn() => filter_var('101', FILTER_VALIDATE_INT, $range0to100), false);
check('" 42 " → int(42) (Leerzeichen am Rand)', fn() => filter_var(' 42 ', FILTER_VALIDATE_INT), 42);
check('"007" → false', fn() => filter_var('007', FILTER_VALIDATE_INT), false);
check('"4.0" → false', fn() => filter_var('4.0', FILTER_VALIDATE_INT), false);
check('"" → false', fn() => filter_var('', FILTER_VALIDATE_INT), false);
check('Array → false (keine Warnung)', fn() => filter_var(['5'], FILTER_VALIDATE_INT), false);
check('"1.85" → float(1.85)', fn() => filter_var('1.85', FILTER_VALIDATE_FLOAT), 1.85);
check('"1,85" → false', fn() => filter_var('1,85', FILTER_VALIDATE_FLOAT), false);
check('E-Mail gültig → String', fn() => filter_var('linus@example.org', FILTER_VALIDATE_EMAIL), 'linus@example.org');
check('E-Mail ohne @ → false', fn() => filter_var('linus.example.org', FILTER_VALIDATE_EMAIL), false);
check('filter_input() im Terminal → null', fn() => filter_input(INPUT_POST, 'points', FILTER_VALIDATE_INT), null);

require_once __DIR__ . '/../helpers.php';
check('describeFilterResult(0) erkennt 0 als gültig', fn() => describeFilterResult(0), 'gültig → int 0');
check('describeFilterResult(false)', fn() => describeFilterResult(false), 'false → ungültig');
check('describeFilterResult(null)', fn() => describeFilterResult(null), 'null  → Parameter fehlt');
checkTrue('02-filter-input-form.php: GET im Terminal ohne Warnung', fn() => str_contains(renderPage(__DIR__ . '/../02-filter-input-form.php'), 'Parameter &quot;height&quot; nicht gesetzt.'));

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – readIntInRange()');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../exercise/functions.php';

check('"3" in 1–5 → 3', fn() => readIntInRange(['rating' => '3'], 'rating', 1, 5), 3);
check('"0" in 0–5 → 0 (0 ist gültig!)', fn() => readIntInRange(['rating' => '0'], 'rating', 0, 5), 0);
check('"5" in 1–5 → 5 (obere Grenze)', fn() => readIntInRange(['rating' => '5'], 'rating', 1, 5), 5);
check('"6" in 1–5 → false', fn() => readIntInRange(['rating' => '6'], 'rating', 1, 5), false);
check('"0" in 1–5 → false', fn() => readIntInRange(['rating' => '0'], 'rating', 1, 5), false);
check('"2.5" → false', fn() => readIntInRange(['rating' => '2.5'], 'rating', 1, 5), false);
check('"" → false (Feld da, aber leer)', fn() => readIntInRange(['rating' => ''], 'rating', 1, 5), false);
check('Array → false', fn() => readIntInRange(['rating' => ['3']], 'rating', 1, 5), false);
check('Schlüssel fehlt → null', fn() => readIntInRange([], 'rating', 1, 5), null);

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – readEmail()');
// ---------------------------------------------------------------------------
check('Gültige Adresse', fn() => readEmail(['email' => 'linus@example.org'], 'email'), 'linus@example.org');
check('Ungültige Adresse → false', fn() => readEmail(['email' => 'linus.example.org'], 'email'), false);
check('Leer → false', fn() => readEmail(['email' => ''], 'email'), false);
check('Array → false', fn() => readEmail(['email' => ['a@b.de']], 'email'), false);
check('Schlüssel fehlt → null', fn() => readEmail([], 'email'), null);

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – createRatingMessage()');
// ---------------------------------------------------------------------------
check('null', fn() => createRatingMessage(null), 'Bitte gib eine Bewertung ab.');
check('false', fn() => createRatingMessage(false), 'Die Bewertung muss eine ganze Zahl von 1 bis 5 sein.');
check('3', fn() => createRatingMessage(3), 'Danke für deine Bewertung: 3 von 5 Sternen.');

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Seite (exercise/index.php)');
// ---------------------------------------------------------------------------
checkTrue('GET ohne Warnung, Formular vorhanden', fn() => str_contains(renderPage(__DIR__ . '/../exercise/index.php'), 'name="rating"'));
skip('POST-Auswertung mit filter_input() – im Browser oder mit curl testen (siehe README)');

printSummary();
