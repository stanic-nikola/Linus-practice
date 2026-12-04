<?php
/*
 * Tests für Block 6.2 (Dynamische Webseiten)
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 03-module-06-php/02-dynamic-html/tests/run-tests.php
 *
 * Teil A prüft die fertigen Lernbeispiele (sollte sofort grün sein).
 * Teil B prüft die Übung (schlägt fehl, solange die TODOs offen sind).
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';

// ---------------------------------------------------------------------------
printSection('Teil A: Lernbeispiele');
// ---------------------------------------------------------------------------
checkTrue('03-course-catalog.php: Titel mit <Formulare> ist entschärft', function (): bool {
    $html = renderPage(__DIR__ . '/../03-course-catalog.php');
    return str_contains($html, 'PHP: Dateien &amp; &lt;Formulare&gt;')
        && !str_contains($html, '<Formulare>');
});
checkTrue('03-course-catalog.php: 4 Zeilen "completed", 2 Zeilen "open"', function (): bool {
    $html = renderPage(__DIR__ . '/../03-course-catalog.php');
    return preg_match_all('/<tr class="completed">/', $html) === 4
        && preg_match_all('/<tr class="open">/', $html) === 2;
});
checkTrue('02-dynamic-page.php: kein PHP-Code in der Ausgabe', function (): bool {
    $html = renderPage(__DIR__ . '/../02-dynamic-page.php');
    return !str_contains($html, '<?') && str_contains($html, 'Willkommen im Kurs');
});

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Funktionen');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../exercise/functions.php';

check('0 Stück → Ausverkauft', fn() => getAvailabilityLabel(0), 'Ausverkauft');
check('1 Stück → Nur noch 1 Stück', fn() => getAvailabilityLabel(1), 'Nur noch 1 Stück');
check('5 Stück → Nur noch 5 Stück (Grenze)', fn() => getAvailabilityLabel(5), 'Nur noch 5 Stück');
check('6 Stück → Auf Lager (Grenze)', fn() => getAvailabilityLabel(6), 'Auf Lager');
check('Klasse bei 0', fn() => getAvailabilityClass(0), 'sold-out');
check('Klasse bei 5', fn() => getAvailabilityClass(5), 'low-stock');
check('Klasse bei 6', fn() => getAvailabilityClass(6), 'in-stock');
check('Preis 1299.0', fn() => formatPrice(1299.0), '1.299,00 €');
check('Preis 9.5', fn() => formatPrice(9.5), '9,50 €');
check('Preis 0.0', fn() => formatPrice(0.0), '0,00 €');

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Seite (exercise/index.php)');
// ---------------------------------------------------------------------------
$page = __DIR__ . '/../exercise/index.php';

checkTrue('Vier Tabellenzeilen mit passenden Klassen', function () use ($page): bool {
    $html = renderPage($page);
    return preg_match_all('/<tr[^>]*class="[^"]*\bin-stock\b/', $html) === 1
        && preg_match_all('/<tr[^>]*class="[^"]*\blow-stock\b/', $html) === 2
        && preg_match_all('/<tr[^>]*class="[^"]*\bsold-out\b/', $html) === 1;
});
checkTrue('Produktname mit < > ist entschärft', function () use ($page): bool {
    $html = renderPage($page);
    return str_contains($html, 'Tastatur &lt;Compact&gt;') && !str_contains($html, '<Compact>');
});
checkTrue('Anführungszeichen im Namen sind entschärft (Monitor 27&quot;)', fn() => str_contains(renderPage($page), 'Monitor 27&quot;'));
checkTrue('Preise sind formatiert', function () use ($page): bool {
    $html = renderPage($page);
    return str_contains($html, '1.299,00 €') && str_contains($html, '279,99 €');
});
checkTrue('"3 von 4 Produkten sind vorrätig." wird angezeigt', fn() => str_contains(renderPage($page), '3 von 4 Produkten sind vorrätig.'));

printSummary();
