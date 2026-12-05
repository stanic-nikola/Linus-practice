<?php
/*
 * Tests für die Probeklausur Modul 6 (Aufgaben 4, 5, 6 und 7).
 *
 * Ausführen (im Ordner homework/session-03):
 *
 *   php module-06/tests/run-tests.php      → alle Aufgaben
 *   php module-06/tests/run-tests.php 5    → nur Aufgabe 5
 *
 * Für die Aufgaben 1, 2, 3 und 8 gibt es keine Tests: Aufgabe 3 kontrollierst
 * du mit check/task-3-output.php, die Theorie korrigieren wir gemeinsam.
 *
 * Ändere diese Datei nicht. Wenn ein Test fehlschlägt, liegt der Fehler in
 * deinem Code. Lies die Meldung: Was wurde erwartet, was kam heraus?
 */

require_once __DIR__ . '/../../tests/test-helpers.php';

$checkDir = dirname(__DIR__) . '/check';
$groups = ['4', '5', '6', '7'];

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

/** Text ohne HTML-Tags und mit zusammengefassten Leerzeichen. */
function plainText(string $html): string
{
    return trim(preg_replace('/\s+/', ' ', strip_tags($html)));
}

/** Liefert alle <option>-Elemente als ['value' => …, 'text' => …, 'selected' => bool]. */
function parseOptions(string $html): array
{
    preg_match_all('/<option\b([^>]*)>(.*?)<\/option>/is', $html, $matches, PREG_SET_ORDER);
    return array_map(function (array $match): array {
        preg_match('/\bvalue\s*=\s*["\']([^"\']*)["\']/i', $match[1], $value);
        return [
            'value' => $value[1] ?? null,
            'text' => trim($match[2]),
            'selected' => preg_match('/\bselected\b/i', $match[1]) === 1,
        ];
    }, $matches);
}

/** Liefert die value-Werte aller ausgewählten Optionen. */
function selectedValues(string $html): array
{
    $selected = array_filter(parseOptions($html), fn($option) => $option['selected']);
    return array_values(array_map(fn($option) => $option['value'], $selected));
}

// ===========================================================================
// Aufgabe 4: Fehler finden (form.html und greeting.php)
// ===========================================================================
if ($argv[1] === '4') {
    $form = file_get_contents($checkDir . '/form.html');
    $greeting = $checkDir . '/greeting.php';

    printSection('form.html');
    checkTrue(
        'Das Textfeld hat name="vorname"',
        fn() => preg_match('/<input\b[^>]*\bname\s*=\s*["\']vorname["\']/i', $form) === 1
    );
    checkTrue('Das Formular sendet weiterhin per GET an greeting.php', fn() => preg_match('/<form\b[^>]*action\s*=\s*["\']greeting\.php["\'][^>]*method\s*=\s*["\']get["\']/i', $form) === 1);

    printSection('greeting.php');
    check('?vorname=Linus', fn() => plainText(renderPage($greeting, ['vorname' => 'Linus'])), 'Hallo Linus!');
    check('?vorname=%20Linus%20 (Leerzeichen werden entfernt)', fn() => plainText(renderPage($greeting, ['vorname' => ' Linus '])), 'Hallo Linus!');
    check('leeres Feld', fn() => plainText(renderPage($greeting, ['vorname' => ''])), 'Bitte Vornamen eingeben.');
    check('nur Leerzeichen', fn() => plainText(renderPage($greeting, ['vorname' => '   '])), 'Bitte Vornamen eingeben.');
    check('Parameter fehlt (ohne Warnung)', fn() => plainText(renderPage($greeting)), 'Bitte Vornamen eingeben.');
    checkTrue(
        'HTML in der Eingabe wird maskiert (<b> erscheint als &lt;b&gt;)',
        fn() => str_contains(renderPage($greeting, ['vorname' => '<b>Linus</b>']), '&lt;b&gt;Linus&lt;/b&gt;')
    );
}

// ===========================================================================
// Aufgabe 5: Kursanmeldung
// ===========================================================================
if ($argv[1] === '5') {
    $page = $checkDir . '/course-registration.php';
    $post = fn(array $body) => renderPage($page, [], $body, 'POST');
    $hasErrorList = fn(string $html) => preg_match('/<ul\b[^>]*class\s*=\s*["\'][^"\']*\bfehler\b/i', $html) === 1;
    $hasSuccess = fn(string $html) => preg_match('/<p\b[^>]*class\s*=\s*["\'][^"\']*\berfolg\b/i', $html) === 1;

    printSection('Erster Aufruf (GET)');
    $html = renderPage($page);
    check('keine Fehlerliste', fn() => $hasErrorList($html), false);
    check('keine Erfolgsmeldung', fn() => $hasSuccess($html), false);
    checkTrue('Feld name="name" vorhanden', fn() => preg_match('/<input\b[^>]*\bname\s*=\s*["\']name["\']/i', $html) === 1);
    checkTrue('Feld name="semester" vorhanden', fn() => preg_match('/<input\b[^>]*\bname\s*=\s*["\']semester["\']/i', $html) === 1);
    check('zwei <label> vorhanden', fn() => preg_match_all('/<label\b/i', $html), 2);

    printSection('(I)–(III) Gültige Eingabe');
    $html = $post(['name' => '  Linus ', 'semester' => '3']);
    checkTrue('Erfolgsmeldung mit getrimmtem Namen', fn() => str_contains(plainText($html), 'Anmeldung gespeichert: Linus, Semester 3'));
    check('keine Fehlerliste', fn() => $hasErrorList($html), false);
    checkTrue('Semester 1 ist gültig', fn() => $hasSuccess($post(['name' => 'Linus', 'semester' => '1'])));
    checkTrue('Semester 12 ist gültig', fn() => $hasSuccess($post(['name' => 'Linus', 'semester' => '12'])));

    printSection('(I)–(II) Ungültige Eingaben');
    $html = $post(['name' => '   ', 'semester' => '5']);
    checkTrue('Name nur aus Leerzeichen: Fehlerliste', fn() => $hasErrorList($html));
    checkTrue('… mit "Bitte Namen eingeben."', fn() => str_contains($html, '<li>Bitte Namen eingeben.</li>'));
    check('… und ohne Erfolgsmeldung', fn() => $hasSuccess($html), false);
    foreach (['0', '13', 'abc', '2.5', ''] as $value) {
        checkTrue(
            "Semester \"$value\" wird abgelehnt",
            fn() => str_contains($post(['name' => 'Linus', 'semester' => $value]), '<li>Semester muss zwischen 1 und 12 liegen.</li>')
        );
    }
    $html = $post([]);
    checkTrue('Beide Felder fehlen: zwei Fehlermeldungen, keine Warnung', fn() => substr_count($html, '<li>') === 2);

    printSection('(IV) Sichere Ausgabe');
    checkTrue(
        'Der Name bleibt nach dem Absenden im Feld stehen',
        fn() => preg_match('/<input\b[^>]*\bvalue\s*=\s*["\']Linus["\']/i', $post(['name' => 'Linus', 'semester' => '99'])) === 1
    );
    $html = $post(['name' => '<b>"X"</b>', 'semester' => '2']);
    checkTrue('Kein ungefiltertes <b> in der Seite', fn() => !str_contains($html, '<b>'));
    checkTrue('Anführungszeichen im value werden maskiert', fn() => str_contains($html, '&quot;X&quot;'));
}

// ===========================================================================
// Aufgabe 6: Dateizugriff
// ===========================================================================
if ($argv[1] === '6') {
    ob_start();
    try {
        include $checkDir . '/task-6-courses.php';
    } catch (Throwable $error) {
        // Die Ausgabe am Ende der Datei ist hier nicht wichtig. Fehler zeigen die Tests unten.
    }
    ob_end_clean();

    // Die Tests arbeiten mit Kopien in einem temporären Ordner.
    $tempDir = sys_get_temp_dir() . '/homework-session-03-' . getmypid();
    @mkdir($tempDir);
    $coursesFile = $tempDir . '/courses.txt';
    $specialFile = $tempDir . '/special.txt';
    copy($checkDir . '/data/courses.txt', $coursesFile);
    file_put_contents($specialFile, "Recht & Ethik\n\n<b>Fett</b>\n");

    printSection('Ausgangsdatei');
    check(
        'data/courses.txt hat noch den Inhalt aus exam.md',
        fn() => file_get_contents($checkDir . '/data/courses.txt'),
        "Web Engineering\nDatenbanken\nMathematik 2\n"
    );

    printSection('(II) kursListe()');
    check(
        'Liste mit drei Kursen',
        fn() => preg_replace('/\s+/', '', kursListe($coursesFile)),
        '<ul><li>WebEngineering</li><li>Datenbanken</li><li>Mathematik2</li></ul>'
    );
    check(
        'Leere Zeile übersprungen, & und <b> maskiert',
        fn() => preg_replace('/\s+/', '', kursListe($specialFile)),
        '<ul><li>Recht&amp;Ethik</li><li>&lt;b&gt;Fett&lt;/b&gt;</li></ul>'
    );

    printSection('(III) kursHinzufuegen()');
    check(
        'Kurs wird als neue Zeile angehängt',
        function () use ($coursesFile) {
            kursHinzufuegen($coursesFile, 'PHP');
            return file_get_contents($coursesFile);
        },
        "Web Engineering\nDatenbanken\nMathematik 2\nPHP\n"
    );
    check(
        'Zweiter Aufruf hängt noch eine Zeile an',
        function () use ($coursesFile) {
            kursHinzufuegen($coursesFile, 'Statistik');
            return file_get_contents($coursesFile);
        },
        "Web Engineering\nDatenbanken\nMathematik 2\nPHP\nStatistik\n"
    );
    check(
        'kursListe() zeigt danach fünf Kurse',
        fn() => substr_count(kursListe($coursesFile), '<li>'),
        5
    );

    @unlink($coursesFile);
    @unlink($specialFile);
    @rmdir($tempDir);
}

// ===========================================================================
// Aufgabe 7: Dynamisches HTML (select)
// ===========================================================================
if ($argv[1] === '7') {
    $page = $checkDir . '/task-7-category-select.php';

    printSection('Optionen');
    check(
        'Drei Optionen mit value und Text aus $kategorien',
        fn() => array_map(fn($option) => [$option['value'], $option['text']], parseOptions(renderPage($page))),
        [['alle', 'Alle Kurse'], ['pflicht', 'Pflichtkurse'], ['wahl', 'Wahlkurse']]
    );
    checkTrue('select hat name="kategorie"', fn() => preg_match('/<select\b[^>]*\bname\s*=\s*["\']kategorie["\']/i', renderPage($page)) === 1);

    printSection('Vorauswahl');
    check('ohne Parameter: alle', fn() => selectedValues(renderPage($page)), ['alle']);
    check('?kategorie=wahl: wahl', fn() => selectedValues(renderPage($page, ['kategorie' => 'wahl'])), ['wahl']);
    check('?kategorie=pflicht: pflicht', fn() => selectedValues(renderPage($page, ['kategorie' => 'pflicht'])), ['pflicht']);
    check('?kategorie=xyz (unbekannt): alle', fn() => selectedValues(renderPage($page, ['kategorie' => 'xyz'])), ['alle']);
}

printSummary();
