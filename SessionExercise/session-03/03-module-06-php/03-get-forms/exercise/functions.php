<?php
/*
 * Übung 6.3: Produktfilter per GET – Funktionen
 *
 * Setze die Funktionen um. index.php verwendet sie, die Tests in
 * ../tests/run-tests.php prüfen sie.
 *
 * Regeln:
 *   - Keine Warnungen, auch nicht bei fehlenden Parametern oder Arrays (?category[]=x).
 *   - Funktionen geben ihr Ergebnis mit return zurück (kein echo).
 *
 * Hilfreich: ../helpers.php und ../02-course-search.php
 */

/**
 * Liest den Parameter "category" aus einem Array wie $_GET.
 *
 * - Ist der Wert ein String, der in $allowedCategories vorkommt, wird er zurückgegeben.
 * - In allen anderen Fällen (fehlt, leer, unbekannt, Array) → 'all'.
 * - Groß-/Kleinschreibung muss exakt passen ('Audio' ist nicht 'audio').
 *
 * Beispiel: readCategory(['category' => 'audio'], ['audio', 'office']) → 'audio'
 */
function readCategory(array $query, array $allowedCategories): string
{
    // TODO
    return '';
}

/**
 * Liefert nur die Produkte der gewünschten Kategorie.
 *
 * - Bei 'all' werden alle Produkte zurückgegeben.
 * - Das Ergebnis ist ein neu durchnummeriertes Array (Indizes 0, 1, 2, ...).
 */
function filterProductsByCategory(array $products, string $category): array
{
    // TODO
    return [];
}

// ---------------------------------------------------------------------------
// Bonus (optional): Die Tests prüfen diese Funktionen nur, wenn es sie gibt.
//
// function readMaxPrice(array $query): ?float
//   ?maxPrice=50     → 50.0
//   ?maxPrice=19.99  → 19.99
//   fehlt, leer, keine Zahl, negativ oder Array → null
//   Tipp: is_numeric()
//
// function filterProductsByMaxPrice(array $products, ?float $maxPrice): array
//   null → alle Produkte, sonst nur Produkte mit price <= $maxPrice (neu durchnummeriert)
// ---------------------------------------------------------------------------
