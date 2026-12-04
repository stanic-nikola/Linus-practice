<?php
/*
 * Tests für Block 6.4 (POST-Formulare)
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 03-module-06-php/04-post-forms/tests/run-tests.php
 *
 * Teil A prüft die fertigen Lernbeispiele (sollte sofort grün sein).
 * Teil B prüft die Übung (schlägt fehl, solange die TODOs offen sind).
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';

// ---------------------------------------------------------------------------
printSection('Teil A: Lernbeispiele');
// ---------------------------------------------------------------------------
$contact = __DIR__ . '/../01-contact-form.php';

checkTrue('01-contact-form.php: GET zeigt das Formular mit method="post"', function () use ($contact): bool {
    $html = renderPage($contact);
    return str_contains($html, 'method="post"') && !str_contains($html, 'class="success"');
});
checkTrue('01-contact-form.php: POST mit Name und Nachricht → Erfolg, Newsletter nein', function () use ($contact): bool {
    $html = renderPage($contact, [], ['name' => 'Linus', 'message' => 'Hallo'], 'POST');
    return str_contains($html, 'Danke, Linus!') && str_contains($html, '<strong>Newsletter:</strong> nein');
});
checkTrue('01-contact-form.php: POST ohne Felder → Fehlermeldung, keine Warnung', fn() => str_contains(renderPage($contact, [], [], 'POST'), 'Bitte fülle noch aus: Name, Nachricht'));
checkTrue('01-contact-form.php: Arrays statt Strings → keine Warnung', fn() => str_contains(renderPage($contact, [], ['name' => ['x'], 'message' => ['y'], 'newsletter' => ['yes']], 'POST'), 'Bitte fülle noch aus'));
checkTrue('01-contact-form.php: Name wird escaped', fn() => str_contains(renderPage($contact, [], ['name' => '<b>Linus</b>', 'message' => 'Hi'], 'POST'), 'Danke, &lt;b&gt;Linus&lt;/b&gt;!'));

$queryAndBody = __DIR__ . '/../02-query-and-body.php';
checkTrue('02-query-and-body.php: Aktion aus $_GET, Name aus $_POST', fn() => str_contains(renderPage($queryAndBody, ['action' => 'unsubscribe'], ['nickname' => 'Linus'], 'POST'), 'Linus wurde abgemeldet'));
checkTrue('02-query-and-body.php: unbekannte Aktion → angemeldet', fn() => str_contains(renderPage($queryAndBody, ['action' => 'delete'], ['nickname' => 'Linus'], 'POST'), 'Linus wurde angemeldet'));

$stateless = __DIR__ . '/../04-stateless-requests.php';
checkTrue('04-stateless-requests.php: Zähler im Hidden-Feld wird erhöht', fn() => str_contains(renderPage($stateless, [], ['count' => '4'], 'POST'), 'name="count" value="5"'));
checkTrue('04-stateless-requests.php: manipulierter Wert "abc" → 1', fn() => str_contains(renderPage($stateless, [], ['count' => 'abc'], 'POST'), 'name="count" value="1"'));

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Funktionen');
// ---------------------------------------------------------------------------
require_once __DIR__ . '/../exercise/functions.php';

check('isPostMethod: POST → true', fn() => isPostMethod(['REQUEST_METHOD' => 'POST']), true);
check('isPostMethod: GET → false', fn() => isPostMethod(['REQUEST_METHOD' => 'GET']), false);
check('isPostMethod: fehlt (Terminal) → false', fn() => isPostMethod([]), false);

check('readTextField: Wert wird getrimmt', fn() => readTextField(['name' => '  Linus  '], 'name'), 'Linus');
check('readTextField: fehlendes Feld → ""', fn() => readTextField([], 'name'), '');
check('readTextField: Array → ""', fn() => readTextField(['name' => ['Linus']], 'name'), '');
check('readTextField: "0" bleibt "0"', fn() => readTextField(['name' => '0'], 'name'), '0');

check('readCheckbox: "yes" → true', fn() => readCheckbox(['certificate' => 'yes'], 'certificate'), true);
check('readCheckbox: fehlt (nicht angehakt) → false', fn() => readCheckbox([], 'certificate'), false);
check('readCheckbox: anderer Wert → false', fn() => readCheckbox(['certificate' => 'on'], 'certificate'), false);
check('readCheckbox: Array → false', fn() => readCheckbox(['certificate' => ['yes']], 'certificate'), false);

check('Zusammenfassung mit Bescheinigung', fn() => createRegistrationSummary('Linus', 'PHP-Grundlagen', true), 'Linus ist für den Workshop "PHP-Grundlagen" angemeldet. Teilnahmebescheinigung: ja');
check('Zusammenfassung ohne Bescheinigung', fn() => createRegistrationSummary('Anna', 'HTTP verstehen', false), 'Anna ist für den Workshop "HTTP verstehen" angemeldet. Teilnahmebescheinigung: nein');

// ---------------------------------------------------------------------------
printSection('Teil B: Übung – Seite (exercise/index.php)');
// ---------------------------------------------------------------------------
$page = __DIR__ . '/../exercise/index.php';

checkTrue('GET: Formular mit method="post" und den drei Feldern', function () use ($page): bool {
    $html = renderPage($page);
    return (bool) preg_match('/<form[^>]*method="post"/i', $html)
        && str_contains($html, 'name="name"')
        && str_contains($html, 'name="workshop"')
        && str_contains($html, 'name="certificate"');
});
checkTrue('POST vollständig → Bestätigung mit Anzeigetext (escaped)', function () use ($page): bool {
    $html = renderPage($page, [], ['name' => 'Linus', 'workshop' => 'http', 'certificate' => 'yes'], 'POST');
    return str_contains($html, 'Linus ist für den Workshop &quot;HTTP verstehen&quot; angemeldet. Teilnahmebescheinigung: ja');
});
checkTrue('POST ohne Workshop → Fehlermeldung', fn() => str_contains(renderPage($page, [], ['name' => 'Linus'], 'POST'), 'Bitte Name und Workshop angeben.'));
checkTrue('POST mit unbekanntem Workshop → Fehlermeldung', fn() => str_contains(renderPage($page, [], ['name' => 'Linus', 'workshop' => 'hacking'], 'POST'), 'Bitte Name und Workshop angeben.'));
checkTrue('POST mit <b> im Namen → escaped', fn() => str_contains(renderPage($page, [], ['name' => '<b>Linus</b>', 'workshop' => 'http'], 'POST'), '&lt;b&gt;Linus&lt;/b&gt;'));
checkTrue('POST mit Arrays → keine Warnung, Fehlermeldung', fn() => str_contains(renderPage($page, [], ['name' => ['x'], 'workshop' => ['http']], 'POST'), 'Bitte Name und Workshop angeben.'));

printSummary();
