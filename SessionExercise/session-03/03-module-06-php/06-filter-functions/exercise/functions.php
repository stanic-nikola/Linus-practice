<?php
/*
 * Übung 6.6: Filter-Funktionen – Funktionen
 *
 * Die beiden Funktionen verhalten sich wie filter_input(), lesen aber aus
 * einem übergebenen Array (z. B. $_POST). So kann man sie im Terminal testen.
 * Verwende darin filter_var().
 *
 * Rückgabe – genau wie bei filter_input():
 *   null   → Schlüssel fehlt im Array
 *   false  → Schlüssel ist da, aber der Wert ist ungültig (auch '' oder ein Array)
 *   sonst  → gültiger, umgewandelter Wert
 *
 * Hilfreich: ../01-filter-var-basics.php
 */

/**
 * Liest eine ganze Zahl im Bereich $min bis $max.
 *
 *   readIntInRange(['rating' => '3'], 'rating', 1, 5)   → 3 (int)
 *   readIntInRange(['rating' => '0'], 'rating', 0, 5)   → 0 (int, gültig!)
 *   readIntInRange(['rating' => '6'], 'rating', 1, 5)   → false
 *   readIntInRange([], 'rating', 1, 5)                  → null
 *
 * Tipp: array_key_exists(), FILTER_VALIDATE_INT, min_range/max_range
 */
function readIntInRange(array $input, string $key, int $min, int $max): int|false|null
{
    // TODO
    return null;
}

/**
 * Liest eine E-Mail-Adresse (nur Syntaxprüfung).
 *
 *   readEmail(['email' => 'linus@example.org'], 'email') → 'linus@example.org'
 *   readEmail(['email' => 'linus.example.org'], 'email') → false
 *   readEmail([], 'email')                               → null
 */
function readEmail(array $input, string $key): string|false|null
{
    // TODO
    return null;
}

/**
 * Erzeugt eine Meldung für die Bewertung (1 bis 5 Sterne).
 *
 *   null   → 'Bitte gib eine Bewertung ab.'
 *   false  → 'Die Bewertung muss eine ganze Zahl von 1 bis 5 sein.'
 *   3      → 'Danke für deine Bewertung: 3 von 5 Sternen.'
 *
 * Achte auf strikte Vergleiche (=== null, === false).
 */
function createRatingMessage(int|false|null $rating): string
{
    // TODO
    return '';
}
