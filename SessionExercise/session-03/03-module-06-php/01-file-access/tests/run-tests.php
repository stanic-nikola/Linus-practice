<?php
/*
 * Tests für Block 6.1 (Dateizugriff) – Übung
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php 03-module-06-php/01-file-access/tests/run-tests.php
 *
 * Die Tests arbeiten in einem eigenen, temporären Ordner des Betriebssystems
 * (sys_get_temp_dir()) und löschen ihn am Ende wieder. Dateien im Repository
 * werden nicht verändert.
 *
 * Solange die TODOs offen sind, schlagen die Tests fehl. Das ist gewollt.
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';
require_once __DIR__ . '/../exercise/functions.php';

$tempDir = sys_get_temp_dir() . '/session03-file-access-' . uniqid();
mkdir($tempDir);

// ---------------------------------------------------------------------------
printSection('readLines()');
// ---------------------------------------------------------------------------
$file = $tempDir . '/plan.txt';
file_put_contents($file, "HTML\nCSS\n\n   \nPHP\n");

check('Liest Zeilen ohne Zeilenumbrüche und überspringt leere Zeilen', fn() => readLines($file), ['HTML', 'CSS', 'PHP']);
check('Fehlende Datei → leeres Array (ohne Warnung)', fn() => readLines($tempDir . '/missing.txt'), []);

$noNewlineFile = $tempDir . '/no-newline.txt';
file_put_contents($noNewlineFile, "Nur eine Zeile");
check('Datei ohne abschließenden Zeilenumbruch', fn() => readLines($noNewlineFile), ['Nur eine Zeile']);

$emptyFile = $tempDir . '/empty.txt';
file_put_contents($emptyFile, '');
check('Leere Datei → leeres Array', fn() => readLines($emptyFile), []);

// ---------------------------------------------------------------------------
printSection('appendLine()');
// ---------------------------------------------------------------------------
$appendFile = $tempDir . '/append.txt';
file_put_contents($appendFile, "Erste Zeile\n");

check('Gibt true zurück', fn() => appendLine($appendFile, 'Zweite Zeile'), true);
check('Bisheriger Inhalt bleibt erhalten, neue Zeile kommt ans Ende', fn() => file_get_contents($appendFile), "Erste Zeile\nZweite Zeile\n");
check('Entfernt Leerzeichen am Rand', function () use ($appendFile): string {
    appendLine($appendFile, '   Dritte Zeile   ');
    return file_get_contents($appendFile);
}, "Erste Zeile\nZweite Zeile\nDritte Zeile\n");
check('Leere Zeile → false', fn() => appendLine($appendFile, '   '), false);
check('Leere Zeile → Datei bleibt unverändert', fn() => file_get_contents($appendFile), "Erste Zeile\nZweite Zeile\nDritte Zeile\n");

$newFile = $tempDir . '/new.txt';
check('Legt eine fehlende Datei an', function () use ($newFile): string {
    appendLine($newFile, 'Neu');
    return file_exists($newFile) ? file_get_contents($newFile) : 'Datei fehlt';
}, "Neu\n");

// ---------------------------------------------------------------------------
printSection('renderList()');
// ---------------------------------------------------------------------------
check('Zwei Einträge', fn() => renderList(['HTML', 'CSS']), '<ul><li>HTML</li><li>CSS</li></ul>');
check('HTML im Eintrag wird entschärft', fn() => renderList(['<b>PHP</b>']), '<ul><li>&lt;b&gt;PHP&lt;/b&gt;</li></ul>');
check('Leeres Array → Hinweis', fn() => renderList([]), '<p>Keine Einträge vorhanden.</p>');

// ---------------------------------------------------------------------------
// Aufräumen: temporären Ordner löschen
// ---------------------------------------------------------------------------
foreach (glob($tempDir . '/*') as $tempFile) {
    unlink($tempFile);
}
rmdir($tempDir);

printSummary();
