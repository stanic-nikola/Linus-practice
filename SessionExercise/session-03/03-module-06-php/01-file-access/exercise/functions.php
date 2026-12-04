<?php
/*
 * Übung 6.1: Lernplan in einer Datei – Funktionen
 *
 * Setze die drei Funktionen um. index.php verwendet sie, und die Tests in
 * ../tests/run-tests.php prüfen sie mit eigenen, temporären Dateien.
 *
 * Regeln:
 *   - Funktionen geben ihr Ergebnis mit return zurück (kein echo).
 *   - Eine fehlende Datei darf zu KEINER Warnung führen.
 *   - Prüfe Rückgabewerte von Dateifunktionen strikt (=== false).
 *
 * Hilfreiche Beispiele: ../01-fopen-fread-fwrite.php, ../02-file-get-put-contents.php
 */

/**
 * Liest eine Textdatei und liefert ihre Zeilen als Array.
 *
 * - Zeilenumbrüche gehören NICHT zum Ergebnis.
 * - Leere Zeilen (auch Zeilen nur aus Leerzeichen) werden übersprungen.
 * - Fehlt die Datei, wird ein leeres Array zurückgegeben – ohne Warnung.
 *
 * Beispiel: Datei "HTML\nCSS\n\nPHP\n" → ['HTML', 'CSS', 'PHP']
 */
function readLines(string $file): array
{
    // TODO
    return [];
}

/**
 * Hängt eine neue Zeile an das Ende der Datei an.
 *
 * - Leerzeichen am Anfang und Ende von $line werden entfernt (trim).
 * - Ist $line danach leer, wird NICHTS geschrieben und false zurückgegeben.
 * - Sonst wird die Zeile mit einem "\n" am Ende angehängt (der bisherige
 *   Inhalt bleibt erhalten!) und true zurückgegeben.
 * - Existiert die Datei noch nicht, wird sie angelegt.
 */
function appendLine(string $file, string $line): bool
{
    // TODO
    return false;
}

/**
 * Erzeugt aus den Zeilen eine HTML-Liste.
 *
 * - ['HTML', 'CSS'] → '<ul><li>HTML</li><li>CSS</li></ul>'
 * - Jeder Eintrag wird mit htmlspecialchars() geschützt.
 * - Ein leeres Array ergibt '<p>Keine Einträge vorhanden.</p>'
 */
function renderList(array $lines): string
{
    // TODO
    return '';
}
