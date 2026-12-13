<?php
/*
 * Tests für die Übungen der PHP-Wiederholung.
 *
 * Im Ordner sessionExercise/session-04:
 *   php 01-php-wiederholung/tests/run-tests.php      → alle Übungen
 *   php 01-php-wiederholung/tests/run-tests.php 2    → nur Übung 2
 *
 * Ändere diese Datei nicht. Am Anfang schlagen alle Tests fehl, das ist normal.
 */

require __DIR__ . '/../../tests/test-helpers.php';

$uebungen = __DIR__ . '/../uebungen';

/**
 * Führt eine Übungsdatei aus und liefert ihre Ausgabe, oder die Fehlermeldung.
 */
function ausgabeVon(string $datei): string
{
    ob_start();
    try {
        include $datei;
        return ob_get_clean();
    } catch (Throwable $fehler) {
        ob_end_clean();
        return get_class($fehler) . ': ' . $fehler->getMessage() . ' (Zeile ' . $fehler->getLine() . ')';
    }
}

// ---------------------------------------------------------------
if (shouldRun('1') || shouldRun('2')) {
    require_once "$uebungen/01-wetter-funktionen.php";
}

$testdaten = [
    ["datum" => "01.07.2026", "temperatur" => "28", "regen" => "0"],
    ["datum" => "02.07.2026", "temperatur" => "22", "regen" => "5"],
    ["datum" => "03.07.2026", "temperatur" => "31", "regen" => "0"],
    ["datum" => "04.07.2026", "temperatur" => "19", "regen" => "7"],
];

if (shouldRun('1')) {
    printSection('Übung 1: Summe, Durchschnitt, Zählen');
    check('summe(..., "regen") ist 12', fn() => summe($testdaten, 'regen'), 12);
    check('summe(..., "temperatur") ist 100', fn() => summe($testdaten, 'temperatur'), 100);
    check('summe([], "regen") ist 0', fn() => summe([], 'regen'), 0);
    check('durchschnitt(..., "temperatur") ist 25.0', fn() => durchschnitt($testdaten, 'temperatur'), 25.0);
    check('durchschnitt(..., "regen") ist 3.0', fn() => durchschnitt($testdaten, 'regen'), 3.0);
    check('durchschnitt([], ...) ist 0.0 (keine Division durch 0)', fn() => durchschnitt([], 'regen'), 0.0);
    check('anzahlUeber(..., "temperatur", 25) ist 2', fn() => anzahlUeber($testdaten, 'temperatur', 25), 2);
    check('anzahlUeber(..., "temperatur", 28) ist 1 (28 ist nicht GRÖSSER als 28)', fn() => anzahlUeber($testdaten, 'temperatur', 28), 1);
    check('anzahlUeber(..., "regen", 10) ist 0', fn() => anzahlUeber($testdaten, 'regen', 10), 0);
}

// ---------------------------------------------------------------
if (shouldRun('2')) {
    printSection('Übung 2: HTML-Tabelle');
    $html = ausgabeVon("$uebungen/02-wetter-tabelle.php");
    $html = preg_replace('/\s+/', ' ', $html);

    check('Die Seite läuft ohne Fehler', fn() => str_contains($html, '</html>') ? 'ok' : $html, 'ok');
    check('4 Datenzeilen mit je 3 <td> (12 insgesamt)', fn() => substr_count($html, '<td>'), 12);
    check('2 Zeilen mit class="warm"', fn() => substr_count($html, '<tr class="warm">'), 2);
    checkTrue('Zeile 03.07.2026 hat die Klasse warm', fn() => (bool) preg_match('#<tr class="warm">\s*<td>03\.07\.2026</td>\s*<td>31</td>\s*<td>0</td>\s*</tr>#', $html));
    checkTrue('Zeile 02.07.2026 hat KEINE Klasse', fn() => (bool) preg_match('#<tr>\s*<td>02\.07\.2026</td>\s*<td>22</td>\s*<td>5</td>\s*</tr>#', $html));
    checkTrue('Unter der Tabelle steht "<p>Summe Regen: 12 mm</p>"', fn() => (bool) preg_match('#</table>\s*<p>Summe Regen: 12 mm</p>#', $html));
}

// ---------------------------------------------------------------
if (shouldRun('3')) {
    printSection('Übung 3: Fehler finden');
    $erwartet = "PHP lernen: empfohlen\n"
        . "HTML kompakt: nicht empfohlen\n"
        . "HTTP verstehen: empfohlen\n"
        . "Empfohlen: 2 von 3\n"
        . "Erstes Buch: PHP lernen\n";
    // Absichtlich im globalen Scope ausgeführt (nicht in einer Funktion),
    // damit auch eine Lösung mit "global" funktioniert.
    ob_start();
    try {
        include "$uebungen/03-fehler-finden.php";
        $ausgabe3 = ob_get_clean();
    } catch (Throwable $fehler) {
        ob_end_clean();
        $ausgabe3 = get_class($fehler) . ': ' . $fehler->getMessage() . ' (Zeile ' . $fehler->getLine() . ')';
    }
    check('Ausgabe stimmt genau', fn() => $ausgabe3, $erwartet);
}

// ---------------------------------------------------------------
if (shouldRun('4')) {
    printSection('Übung 4: Closures aufrufen');
    $quelle = file_get_contents("$uebungen/04-closures.php");
    $ausgabe = ausgabeVon("$uebungen/04-closures.php");
    check('Die Datei läuft ohne Fehler', fn() => $ausgabe, '');

    // Variablen der Übung einlesen
    $werte = (static function () use ($uebungen) {
        include "$uebungen/04-closures.php";
        return get_defined_vars();
    })();

    check('(a) $ergebnis1 ist 8.5', fn() => $werte['ergebnis1'] ?? null, 8.5);
    checkTrue('(a) mit Aufruf von $tarifrechner in einer Zeile', fn() => (bool) preg_match('/\$ergebnis1\s*=\s*\$tarifrechner\(\)\(/', $quelle));
    checkTrue('(b) $uebersetze ist eine Funktion', fn() => ($werte['uebersetze'] ?? null) instanceof Closure);
    check('(b) $ergebnis2 ist "thank you"', fn() => $werte['ergebnis2'] ?? null, 'thank you');
    checkTrue('(b) $ergebnis2 ruft $uebersetze auf', fn() => (bool) preg_match('/\$ergebnis2\s*=\s*\$uebersetze\(/', $quelle));
    check('(c) $ergebnis3 ist "Guten Morgen, Linus!"', fn() => $werte['ergebnis3'] ?? null, 'Guten Morgen, Linus!');
    checkTrue('(c) mit Aufruf von $begruessung in einer Zeile', fn() => (bool) preg_match('/\$ergebnis3\s*=\s*\$begruessung\(/', $quelle));
}

printSummary();
