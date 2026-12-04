<?php
/*
 * Tests für Block 6.3 (GET-Formulare)
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 03-module-06-php/03-get-forms/tests/run-tests.php
 *
 * Teil A prüft die fertigen Lernbeispiele (sollte sofort grün sein).
 * Teil B prüft die Übung (schlägt fehl, solange die TODOs offen sind).
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';

// ---------------------------------------------------------------------------
printSection('Teil A: Lernbeispiele');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../helpers.php';

check('readQueryString: Wert vorhanden', fn() => readQueryString(['name' => 'Linus'], 'name', 'Gast'), 'Linus');
check('readQueryString: Wert wird getrimmt', fn() => readQueryString(['name' => '  Anna '], 'name', 'Gast'), 'Anna');
check('readQueryString: fehlender Parameter → Standardwert', fn() => readQueryString([], 'name', 'Gast'), 'Gast');
check('readQueryString: nur Leerzeichen → Standardwert', fn() => readQueryString(['name' => '   '], 'name', 'Gast'), 'Gast');
check('readQueryString: Array → Standardwert', fn() => readQueryString(['name' => ['Linus']], 'name', 'Gast'), 'Gast');
check('readQueryString: "0" ist ein gültiger Wert', fn() => readQueryString(['name' => '0'], 'name', 'Gast'), '0');

$greeting = __DIR__ . '/../01-greeting.php';
checkTrue('01-greeting.php ohne Parameter → Hallo, Gast!', fn() => str_contains(renderPage($greeting), 'Hallo, Gast!'));
checkTrue('01-greeting.php ?name=Linus → Hallo, Linus!', fn() => str_contains(renderPage($greeting, ['name' => 'Linus']), 'Hallo, Linus!'));
checkTrue('01-greeting.php ?name[]=x → keine Warnung, Gast', fn() => str_contains(renderPage($greeting, ['name' => ['x']]), 'Hallo, Gast!'));
checkTrue('01-greeting.php escaped <b>', fn() => str_contains(renderPage($greeting, ['name' => '<b>Linus</b>']), 'Hallo, &lt;b&gt;Linus&lt;/b&gt;!'));

$search = __DIR__ . '/../02-course-search.php';
checkTrue('02-course-search.php ?q=php → 2 Treffer', fn() => str_contains(renderPage($search, ['q' => 'php']), '2 Treffer'));
checkTrue('02-course-search.php ?q=html → 1 Treffer (Position 0)', fn() => str_contains(renderPage($search, ['q' => 'html']), '1 Treffer'));
checkTrue('02-course-search.php ?level=admin → 5 Treffer', fn() => str_contains(renderPage($search, ['level' => 'admin']), '5 Treffer'));

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – readCategory()');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../exercise/functions.php';

$allowed = ['audio', 'office', 'video'];
check('Gültige Kategorie', fn() => readCategory(['category' => 'audio'], $allowed), 'audio');
check('Fehlender Parameter → all', fn() => readCategory([], $allowed), 'all');
check('Leerer Parameter → all', fn() => readCategory(['category' => ''], $allowed), 'all');
check('Unbekannte Kategorie → all', fn() => readCategory(['category' => 'garden'], $allowed), 'all');
check('Falsche Groß-/Kleinschreibung → all', fn() => readCategory(['category' => 'Audio'], $allowed), 'all');
check('Array (?category[]=audio) → all, ohne Warnung', fn() => readCategory(['category' => ['audio']], $allowed), 'all');

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – filterProductsByCategory()');
// ---------------------------------------------------------------------------
$products = [
    ['name' => 'A', 'category' => 'audio', 'price' => 10.0],
    ['name' => 'B', 'category' => 'office', 'price' => 20.0],
    ['name' => 'C', 'category' => 'audio', 'price' => 30.0],
];
check('Nur audio, neu durchnummeriert', fn() => filterProductsByCategory($products, 'audio'), [$products[0], $products[2]]);
check('all → alle Produkte', fn() => filterProductsByCategory($products, 'all'), $products);
check('Kategorie ohne Treffer → []', fn() => filterProductsByCategory($products, 'video'), []);
check('Leeres Produkt-Array → []', fn() => filterProductsByCategory([], 'audio'), []);

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Seite (exercise/index.php)');
// ---------------------------------------------------------------------------
$page = __DIR__ . '/../exercise/index.php';
checkTrue('?category=audio zeigt die 2 Audio-Produkte, aber keine Lampe', function () use ($page): bool {
    $html = renderPage($page, ['category' => 'audio']);
    return str_contains($html, 'Kopfhörer Studio')
        && str_contains($html, 'Bluetooth-Lautsprecher')
        && !str_contains($html, 'Schreibtischlampe');
});
checkTrue('Formular verwendet method="get" und name="category"', function () use ($page): bool {
    $html = renderPage($page);
    return (bool) preg_match('/<form[^>]*method="get"/i', $html) && str_contains($html, 'name="category"');
});
checkTrue('Gewählte Option ist selected', fn() => (bool) preg_match('/value="office"[^>]*selected/', renderPage($page, ['category' => 'office'])));
checkTrue('?category[]=audio → alle Produkte, keine Warnung', function () use ($page): bool {
    $html = renderPage($page, ['category' => ['audio']]);
    return str_contains($html, 'Webcam HD') && str_contains($html, 'Notizbuch A5');
});

// ---------------------------------------------------------------------------
printSection('Bonus (wird übersprungen, solange die Funktionen fehlen)');
// ---------------------------------------------------------------------------
if (function_exists('readMaxPrice') && function_exists('filterProductsByMaxPrice')) {
    check('readMaxPrice: "50" → 50.0', fn() => readMaxPrice(['maxPrice' => '50']), 50.0);
    check('readMaxPrice: "19.99" → 19.99', fn() => readMaxPrice(['maxPrice' => '19.99']), 19.99);
    check('readMaxPrice: fehlt → null', fn() => readMaxPrice([]), null);
    check('readMaxPrice: "abc" → null', fn() => readMaxPrice(['maxPrice' => 'abc']), null);
    check('readMaxPrice: "-5" → null', fn() => readMaxPrice(['maxPrice' => '-5']), null);
    check('readMaxPrice: Array → null', fn() => readMaxPrice(['maxPrice' => ['5']]), null);
    check('filterProductsByMaxPrice: <= 20', fn() => filterProductsByMaxPrice($products, 20.0), [$products[0], $products[1]]);
    check('filterProductsByMaxPrice: null → alle', fn() => filterProductsByMaxPrice($products, null), $products);
} else {
    skip('readMaxPrice / filterProductsByMaxPrice');
}

printSummary();
