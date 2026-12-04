<?php
/*
 * Tests für Block 6.5 (Serverseitige Validierung)
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 03-module-06-php/05-validation/tests/run-tests.php
 *
 * Teil A prüft die fertigen Lernbeispiele (sollte sofort grün sein).
 * Teil B prüft die Übung (schlägt fehl, solange die TODOs offen sind).
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';

/**
 * Liefert die Schlüssel eines Fehler-Arrays sortiert, damit die Reihenfolge
 * der Prüfungen keine Rolle spielt.
 */
function errorFields(array $errors): array
{
    $fields = array_keys($errors);
    sort($fields);
    return $fields;
}

// ---------------------------------------------------------------------------
printSection('Teil A: Lernbeispiele (validation.php)');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../validation.php';

check('validatePoints("0") → gültig (0 ist erlaubt)', fn() => validatePoints('0'), null);
check('validatePoints("100") → gültig', fn() => validatePoints('100'), null);
check('validatePoints(" 42 ") → gültig', fn() => validatePoints(' 42 '), null);
checkTrue('validatePoints("101") → Fehler', fn() => validatePoints('101') !== null);
checkTrue('validatePoints("-1") → Fehler', fn() => validatePoints('-1') !== null);
checkTrue('validatePoints("4.5") → Fehler', fn() => validatePoints('4.5') !== null);
checkTrue('validatePoints("12abc") → Fehler', fn() => validatePoints('12abc') !== null);
checkTrue('validatePoints("") → Fehler', fn() => validatePoints('') !== null);
checkTrue('validatePoints(null) (Feld fehlt) → Fehler', fn() => validatePoints(null) !== null);
checkTrue('validatePoints(["50"]) (Array) → Fehler, keine Warnung', fn() => validatePoints(['50']) !== null);

check('validateEmailManually("linus@example.org") → gültig', fn() => validateEmailManually('linus@example.org'), null);
checkTrue('validateEmailManually("linus.example.org") → Fehler', fn() => validateEmailManually('linus.example.org') !== null);
checkTrue('validateEmailManually("a@@b.de") → Fehler', fn() => validateEmailManually('a@@b.de') !== null);
checkTrue('validateEmailManually("@b.de") → Fehler', fn() => validateEmailManually('@b.de') !== null);

check('Gültiges Formular → keine Fehler', fn() => validateExamForm(['name' => 'Linus', 'email' => 'linus@example.org', 'points' => '0']), []);
check('Leeres Formular → drei Fehler', fn() => errorFields(validateExamForm([])), ['email', 'name', 'points']);

$form = __DIR__ . '/../02-exam-form.php';
checkTrue('02-exam-form.php: 0 Punkte → gültig, nicht bestanden', fn() => str_contains(renderPage($form, [], ['name' => 'Linus', 'email' => 'linus@example.org', 'points' => '0'], 'POST'), 'hat 0 Punkte – nicht bestanden'));
checkTrue('02-exam-form.php: Werte werden escaped zurückgeschrieben', fn() => str_contains(renderPage($form, [], ['name' => '"><b>', 'email' => '', 'points' => ''], 'POST'), 'value="&quot;&gt;&lt;b&gt;"'));
checkTrue('02-exam-form.php: Array-Eingabe → Fehler, keine Warnung', fn() => str_contains(renderPage($form, [], ['name' => ['x'], 'email' => ['y'], 'points' => ['50']], 'POST'), 'die folgenden 3 Fehler'));

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – isWholeNumberInRange()');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../exercise/functions.php';

check('"3" in 1–14', fn() => isWholeNumberInRange('3', 1, 14), true);
check('" 0 " in 0–10 (0 ist gültig, Leerzeichen am Rand erlaubt)', fn() => isWholeNumberInRange(' 0 ', 0, 10), true);
check('"14" in 1–14 (obere Grenze inklusive)', fn() => isWholeNumberInRange('14', 1, 14), true);
check('"15" in 1–14', fn() => isWholeNumberInRange('15', 1, 14), false);
check('"0" in 1–14', fn() => isWholeNumberInRange('0', 1, 14), false);
check('"2.5"', fn() => isWholeNumberInRange('2.5', 1, 14), false);
check('"-1"', fn() => isWholeNumberInRange('-1', 0, 10), false);
check('"3abc"', fn() => isWholeNumberInRange('3abc', 1, 14), false);
check('""', fn() => isWholeNumberInRange('', 0, 10), false);
check('null (Feld fehlt)', fn() => isWholeNumberInRange(null, 0, 10), false);
check('Array', fn() => isWholeNumberInRange(['3'], 1, 14), false);

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – validateCourseRegistration()');
// ---------------------------------------------------------------------------
$valid = ['name' => 'Linus', 'course' => 'databases', 'semester' => '3', 'absences' => '0'];

check('Gültige Anmeldung mit 0 Fehlterminen → keine Fehler', fn() => validateCourseRegistration($valid), []);
check('Leeres Formular → vier Fehler', fn() => errorFields(validateCourseRegistration([])), ['absences', 'course', 'name', 'semester']);
check('Name zu kurz', fn() => errorFields(validateCourseRegistration(['name' => 'L'] + $valid)), ['name']);
check('Name nur Leerzeichen', fn() => errorFields(validateCourseRegistration(['name' => '    '] + $valid)), ['name']);
check('Name mit 51 Zeichen', fn() => errorFields(validateCourseRegistration(['name' => str_repeat('a', 51)] + $valid)), ['name']);
check('Name mit 50 Zeichen ist gültig', fn() => validateCourseRegistration(['name' => str_repeat('a', 50)] + $valid), []);
check('Unbekannter Kurs', fn() => errorFields(validateCourseRegistration(['course' => 'hacking'] + $valid)), ['course']);
check('Semester 0', fn() => errorFields(validateCourseRegistration(['semester' => '0'] + $valid)), ['semester']);
check('Semester 15', fn() => errorFields(validateCourseRegistration(['semester' => '15'] + $valid)), ['semester']);
check('Fehltermine 11', fn() => errorFields(validateCourseRegistration(['absences' => '11'] + $valid)), ['absences']);
check('Fehltermine 10 ist gültig', fn() => validateCourseRegistration(['absences' => '10'] + $valid), []);
check('Arrays statt Strings → Fehler bei allen vier Feldern, keine Warnung', fn() => errorFields(validateCourseRegistration([
    'name' => ['Linus'], 'course' => ['databases'], 'semester' => ['3'], 'absences' => ['0'],
])), ['absences', 'course', 'name', 'semester']);
checkTrue('Fehlermeldungen sind nicht leere Strings', function (): bool {
    foreach (validateCourseRegistration([]) as $message) {
        if (!is_string($message) || trim($message) === '') {
            return false;
        }
    }
    return true;
});

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Seite (exercise/index.php)');
// ---------------------------------------------------------------------------
$page = __DIR__ . '/../exercise/index.php';
checkTrue('Gültige Anmeldung → Erfolgsmeldung', fn() => str_contains(renderPage($page, [], $valid, 'POST'), 'class="success"'));
checkTrue('Ungültige Anmeldung → Fehlerbox, keine Erfolgsmeldung', function () use ($page, $valid): bool {
    $html = renderPage($page, [], ['semester' => '99'] + $valid, 'POST');
    return str_contains($html, 'class="error"') && !str_contains($html, 'class="success"');
});
checkTrue('GET → weder Fehler noch Erfolg', function () use ($page): bool {
    $html = renderPage($page);
    return !str_contains($html, 'class="error"') && !str_contains($html, 'class="success"');
});

printSummary();
