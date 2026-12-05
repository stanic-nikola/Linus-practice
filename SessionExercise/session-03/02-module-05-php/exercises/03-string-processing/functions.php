<?php

// =====================================================
// Übung 03: Strings verarbeiten – Funktionen
// =====================================================
//
// Setze die Funktionen unten um. Jede Funktion gibt ihr Ergebnis mit
// return zurück (kein echo). exercise.php ruft sie auf, und die Tests
// prüfen sie:
//
//   php 02-module-05-php/exercises/tests/run-tests.php 03
//
// Solange ein TODO offen ist, liefert die Funktion einen Platzhalter.
// Die Tests schlagen dann fehl. Das ist gewollt.
//
// Alle Beispieldaten enthalten nur einfache Buchstaben ohne Umlaute.
// strlen(), strtolower() und strtoupper() arbeiten byteweise und
// behandeln Umlaute nicht zuverlässig (dafür gäbe es mb_strlen() usw.).

/**
 * Entfernt Leerzeichen am Anfang und am Ende.
 *
 *   cleanInput("   Linus  ")  →  "Linus"
 */
function cleanInput(string $text): string
{
    // TODO: trim()
    return $text;
}

/**
 * Bringt einen Namen in eine einheitliche Form:
 * Leerzeichen außen entfernen, alles klein, erster Buchstabe groß.
 *
 *   formatName("  lINUS ")  →  "Linus"
 *   formatName("ANNA")      →  "Anna"
 */
function formatName(string $name): string
{
    // TODO: cleanInput(), strtolower() und ucfirst() kombinieren.
    //       Verwende deine Funktion cleanInput() wieder, statt trim() erneut zu schreiben.
    return '';
}

/**
 * Erzeugt eine E-Mail-Adresse im Format vorname.nachname@domain (alles klein).
 *
 *   createEmail(" Linus ", "MEYER")              →  "linus.meyer@example.org"
 *   createEmail("Anna", "Schmidt", "uni.test")   →  "anna.schmidt@uni.test"
 */
function createEmail(string $firstName, string $lastName, string $domain = 'example.org'): string
{
    // TODO: Beide Namen säubern, kleinschreiben und mit "." und "@" verketten.
    return '';
}

/**
 * Prüft, ob $word in $text vorkommt (Groß-/Kleinschreibung wird beachtet).
 *
 *   containsWord("PHP ist toll", "PHP")    →  true   (Achtung: Position 0!)
 *   containsWord("PHP ist toll", "Java")   →  false
 */
function containsWord(string $text, string $word): bool
{
    // TODO: strpos() verwenden. strpos() liefert die Position (ab 0) oder false.
    //       Überlege genau, welcher Vergleich hier der richtige ist.
    return false;
}

/**
 * Erzeugt aus einem Titel einen "Slug" für URLs:
 * Leerzeichen außen entfernen, alles klein, Leerzeichen durch "-" ersetzen.
 *
 *   createSlug("  Web Engineering Kurs ")  →  "web-engineering-kurs"
 */
function createSlug(string $title): string
{
    // TODO: cleanInput(), strtolower() und str_replace() kombinieren.
    return '';
}

/**
 * Beschreibt die Länge eines Textes NACH dem Entfernen der äußeren Leerzeichen.
 *
 *   describeLength("  Linus ")  →  "Linus hat 5 Zeichen."
 *   describeLength("")          →  "Der Text ist leer."
 */
function describeLength(string $text): string
{
    // TODO: cleanInput() und strlen() verwenden. Leeren Text gesondert behandeln.
    return '';
}
