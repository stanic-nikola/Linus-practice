<?php
/*
 * Tests für Schritt 3 der Gesamtübung (messwerte.php).
 *
 * Im Ordner homework/session-05/gesamtuebung:
 *   php tests/run-tests.php
 *
 * Ändere diese Datei nicht. Am Anfang schlagen fast alle Tests fehl, das ist normal.
 */

$ergebnisse = ['bestanden' => 0, 'fehler' => 0];

/** Führt einen Test aus und vergleicht das Ergebnis strikt (===) mit dem erwarteten Wert. */
function check(string $beschreibung, callable $test, mixed $erwartet): void
{
    global $ergebnisse;

    try {
        $erhalten = $test();
        $gleich = $erhalten === $erwartet;
        $text = var_export($erhalten, true);
    } catch (Throwable $fehler) {
        $gleich = false;
        $text = get_class($fehler) . ': ' . $fehler->getMessage();
    }

    if ($gleich) {
        $ergebnisse['bestanden']++;
        echo "  [OK]     $beschreibung\n";
        return;
    }

    $ergebnisse['fehler']++;
    echo "  [FEHLER] $beschreibung\n";
    echo '           erwartet: ' . var_export($erwartet, true) . "\n";
    echo "           erhalten: $text\n";
}

/**
 * Ruft messwerte.php in einem eigenen PHP-Prozess auf (siehe tests/seite.php)
 * und liefert die Ausgabe. Leerzeichen und Zeilenumbrüche werden vereinheitlicht.
 */
function seite(string $szenario): string
{
    $befehl = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/seite.php') . ' ' . $szenario . ' 2>&1';
    $ausgabe = (string) shell_exec($befehl);
    return trim(preg_replace('/\s+/', ' ', $ausgabe));
}

/** Liefert 'ok', wenn die Seite vollständig und ohne PHP-Meldungen ausgegeben wurde. */
function ohneFehler(string $html): string
{
    if (preg_match('/(Warning|Notice|Deprecated|Fatal error|Parse error|Uncaught)[^<]{0,160}/', $html, $treffer)) {
        return trim($treffer[0]);
    }
    return str_contains($html, '</html>') ? 'ok' : 'Die Seite ist unvollständig (kein </html>).';
}

// ---------------------------------------------------------------
$quelle = file_get_contents(__DIR__ . '/../messwerte.php');

echo "\nSchritt 3: messwerte.php, Aufruf mit GET\n";
$get = seite('get');
check('Die Seite läuft ohne Fehler und Warnungen', fn() => ohneFehler($get), 'ok');
check('3a $grenzwert ist 50', fn() => json_decode(seite('variablen'), true)['grenzwert'] ?? null, 50);
check('3a $grenzwert kommt aus einem Funktionsaufruf, nicht als Zahl hingeschrieben', fn() => (bool) preg_match('/\$grenzwert\s*=\s*\$\w+\s*\(/', $quelle), true);
check('3b vier Zeilen mit je drei <td> (12 insgesamt)', fn() => substr_count($get, '<td>'), 12);
check('3b zwei Zeilen mit class="kritisch"', fn() => substr_count($get, '<tr class="kritisch">'), 2);
check('3b Zeile aachen (57) ist kritisch', fn() => (bool) preg_match('#<tr class="kritisch">\s*<td>aachen</td>\s*<td>10\.12\.2026</td>\s*<td>57</td>\s*</tr>#', $get), true);
check('3b Zeile koeln (genau 50) hat KEINE Klasse', fn() => (bool) preg_match('#<tr>\s*<td>koeln</td>\s*<td>11\.12\.2026</td>\s*<td>50</td>\s*</tr>#', $get), true);

echo "\nSchritt 3: messwerte.php, Aufruf mit POST (Formular abgeschickt)\n";
$post = seite('post');
check('Die Seite läuft ohne Fehler und Warnungen', fn() => ohneFehler($post), 'ok');
check('3b fünf Zeilen mit je drei <td> (15 insgesamt)', fn() => substr_count($post, '<td>'), 15);
check('3b der neue Messwert (62) ist die letzte Zeile und kritisch', fn() => (bool) preg_match('#<tr class="kritisch">\s*<td>juelich</td>\s*<td>14\.12\.2026</td>\s*<td>62</td>\s*</tr>\s*</table>#', $post), true);
check('3b ein neuer Messwert mit genau 50 ist NICHT kritisch', fn() => (bool) preg_match('#<tr>\s*<td>bonn</td>\s*<td>14\.12\.2026</td>\s*<td>50</td>\s*</tr>#', seite('grenze')), true);
check('3b HTML in der Eingabe wird maskiert (htmlspecialchars)', fn() => str_contains(seite('html'), '<td>&lt;b&gt;koeln&lt;/b&gt;</td>'), true);

$gesamt = $ergebnisse['bestanden'] + $ergebnisse['fehler'];
echo "\n{$ergebnisse['bestanden']} von $gesamt Tests bestanden.\n";
exit($ergebnisse['fehler'] === 0 ? 0 : 1);
