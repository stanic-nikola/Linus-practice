<?php
/*
 * Übung 6.2: Produktübersicht – Funktionen
 *
 * Setze die drei Funktionen um. index.php verwendet sie für die Tabelle,
 * die Tests in ../tests/run-tests.php prüfen sie.
 *
 * Regeln:
 *   - Funktionen geben ihr Ergebnis mit return zurück (kein echo).
 *   - Achte auf die Grenzen: 0, 1, 5 und 6 Stück.
 */

/**
 * Liefert den Verfügbarkeits-Text für einen Lagerbestand.
 *
 *   0        → 'Ausverkauft'
 *   1 bis 5  → 'Nur noch X Stück'   (z. B. 'Nur noch 3 Stück')
 *   ab 6     → 'Auf Lager'
 */
function getAvailabilityLabel(int $stock): string
{
    // TODO
    return '';
}

/**
 * Liefert die passende CSS-Klasse (siehe ../../assets/styles.css).
 *
 *   0        → 'sold-out'
 *   1 bis 5  → 'low-stock'
 *   ab 6     → 'in-stock'
 */
function getAvailabilityClass(int $stock): string
{
    // TODO
    return '';
}

/**
 * Formatiert einen Preis im deutschen Format mit zwei Nachkommastellen.
 *
 *   1299.0 → '1.299,00 €'
 *   9.5    → '9,50 €'
 *
 * Tipp: number_format($zahl, 2, ',', '.')
 */
function formatPrice(float $price): string
{
    // TODO
    return '';
}
