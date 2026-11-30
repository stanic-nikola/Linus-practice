<?php
/*
 * Tests für die Live-Coding-Anwendungen.
 *
 * Ausführen (im Ordner sessionExercise/session-02):
 *   php live-coding/tests/run-tests.php
 */

require_once __DIR__ . '/test-helpers.php';
require_once __DIR__ . '/../course-overview/functions.php';
require_once __DIR__ . '/../greeting/functions.php';

$sampleModules = [
    ['id' => 1, 'title' => 'Web-Grundlagen', 'completed' => true],
    ['id' => 2, 'title' => 'HTML', 'completed' => true],
    ['id' => 3, 'title' => 'CSS', 'completed' => true],
    ['id' => 4, 'title' => 'HTTP Protocol', 'completed' => false],
    ['id' => 5, 'title' => 'PHP Grundlagen', 'completed' => false],
    ['id' => 6, 'title' => 'PHP Vertiefung', 'completed' => false],
    ['id' => 7, 'title' => 'PHP, Datenbanken und Sessions', 'completed' => false],
];

// ---------------------------------------------------------------------------
printSection('Kursübersicht: Funktionen');
// ---------------------------------------------------------------------------
check('getStatusLabel(true) liefert "Abgeschlossen"', fn() => getStatusLabel(true), 'Abgeschlossen');
check('getStatusLabel(false) liefert "Offen"', fn() => getStatusLabel(false), 'Offen');
check('getStatusClass(true) liefert "completed"', fn() => getStatusClass(true), 'completed');
check('getStatusClass(false) liefert "open"', fn() => getStatusClass(false), 'open');
check('3 von 7 Modulen sind abgeschlossen', fn() => countCompletedModules($sampleModules), 3);
check('Fortschritt bei 3 von 7 Modulen: 42.9 %', fn() => calculateCompletionPercentage($sampleModules), 42.9);
check('Fortschritt bei 1 von 2 Modulen: 50 %', fn() => calculateCompletionPercentage([
    ['id' => 1, 'title' => 'A', 'completed' => true],
    ['id' => 2, 'title' => 'B', 'completed' => false],
]), 50.0);
check('Fortschritt, wenn alle abgeschlossen sind: 100 %', fn() => calculateCompletionPercentage([
    ['id' => 1, 'title' => 'A', 'completed' => true],
]), 100.0);
check('Leeres Array: 0 abgeschlossene Module', fn() => countCompletedModules([]), 0);
check('Leeres Array: Fortschritt 0 % ohne Division durch 0', fn() => calculateCompletionPercentage([]), 0.0);

// ---------------------------------------------------------------------------
printSection('Kursübersicht: Seite');
// ---------------------------------------------------------------------------
$overviewPage = __DIR__ . '/../course-overview/index.php';
checkTrue('Seite zeigt alle 7 Modultitel', function () use ($overviewPage, $sampleModules): bool {
    $html = renderPage($overviewPage);
    foreach ($sampleModules as $module) {
        if (!str_contains($html, htmlspecialchars($module['title']))) {
            return false;
        }
    }
    return true;
});
checkTrue('Seite zeigt den Fortschritt 42.9 (oder 42,9)', function () use ($overviewPage): bool {
    $html = renderPage($overviewPage);
    return str_contains($html, '42.9') || str_contains($html, '42,9');
});
checkTrue('Seite enthält 3x "Abgeschlossen" und 4x "Offen"', function () use ($overviewPage): bool {
    $html = renderPage($overviewPage);
    return substr_count($html, 'Abgeschlossen') === 3 && substr_count($html, 'Offen') === 4;
});

// ---------------------------------------------------------------------------
printSection('Begrüßung: readName()');
// ---------------------------------------------------------------------------
check('Name wird gelesen', fn() => readName(['name' => 'Linus']), 'Linus');
check('Leerzeichen werden entfernt', fn() => readName(['name' => '  Anna  ']), 'Anna');
check('Fehlender Schlüssel → null (ohne Warnung)', fn() => readName([]), null);
check('Leerer String → null', fn() => readName(['name' => '']), null);
check('Nur Leerzeichen → null', fn() => readName(['name' => '   ']), null);
check('Unerwarteter Typ: Array statt String → null', fn() => readName(['name' => ['Linus']]), null);
check('Name "0" ist ein gültiger Name', fn() => readName(['name' => '0']), '0');

// ---------------------------------------------------------------------------
printSection('Begrüßung: buildGreeting()');
// ---------------------------------------------------------------------------
check('Begrüßung mit Namen', fn() => buildGreeting('Linus'), 'Hallo, Linus!');
check('Standardbegrüßung ohne Namen', fn() => buildGreeting(null), 'Hallo, Gast!');

// ---------------------------------------------------------------------------
printSection('Begrüßung: Seite');
// ---------------------------------------------------------------------------
$greetingPage = __DIR__ . '/../greeting/index.php';
checkTrue('Ohne Eingabe erscheint "Hallo, Gast!"', fn() => str_contains(renderPage($greetingPage), 'Hallo, Gast!'));
checkTrue('Mit Namen erscheint "Hallo, Linus!"', fn() => str_contains(renderPage($greetingPage, ['name' => 'Linus']), 'Hallo, Linus!'));
checkTrue('HTML in der Eingabe wird escaped', function () use ($greetingPage): bool {
    $html = renderPage($greetingPage, ['name' => '<b>Linus</b>']);
    return str_contains($html, '&lt;b&gt;Linus&lt;/b&gt;') && !str_contains($html, '<b>Linus</b>');
});
checkTrue('Array als Eingabe: keine Warnung, Standardbegrüßung', fn() => str_contains(renderPage($greetingPage, ['name' => ['x']]), 'Hallo, Gast!'));

printSummary();
