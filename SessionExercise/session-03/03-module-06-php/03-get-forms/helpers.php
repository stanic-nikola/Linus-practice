<?php

// =====================================================
// Modul 6 · Block 6.3 · Hilfsfunktionen für die Lernbeispiele
// =====================================================

// Diese Datei wird von 01-greeting.php und 02-course-search.php mit
// require_once geladen. Sie gibt selbst nichts aus.
//
// Warum eine eigene Funktion zum Lesen von Parametern?
//
// Alles, was über die URL kommt, kontrolliert der BENUTZER. Er kann:
//   - den Parameter weglassen               → $_GET['name'] existiert nicht
//   - einen leeren Wert schicken            → ?name=
//   - nur Leerzeichen schicken              → ?name=%20%20
//   - statt eines Strings ein Array schicken → ?name[]=Linus
//
// Der letzte Fall überrascht viele: Eckige Klammern im Parameternamen sorgen
// dafür, dass PHP ein ARRAY in $_GET ablegt. Ruft man dann trim() oder
// htmlspecialchars() damit auf, gibt es in PHP 8 einen TypeError.
//
// Die Funktion fängt alle diese Fälle an EINER Stelle ab.

/**
 * Liest einen Text-Parameter aus einem Array wie $_GET.
 *
 * Gibt den getrimmten String zurück oder $default, wenn der Parameter fehlt,
 * kein String ist oder nach trim() leer ist.
 */
function readQueryString(array $query, string $key, string $default = ''): string
{
    // 1. Fehlt der Schlüssel? Der Operator ?? liefert dann null, ohne Warnung.
    $value = $query[$key] ?? null;

    // 2. Ist es überhaupt ein String? (fängt null UND Arrays ab)
    if (!is_string($value)) {
        return $default;
    }

    // 3. Leerzeichen am Rand entfernen. Bleibt nichts übrig → Standardwert.
    $value = trim($value);

    return $value === '' ? $default : $value;
}
