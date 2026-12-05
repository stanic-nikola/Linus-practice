<?php

// =====================================================
// Übung 04: Warenkorb – Funktionen
// =====================================================
//
// Ein Warenkorb ist hier ein indiziertes Array mit Preisen (floats):
//
//   [12.99, 4.50, 24.00]
//
// Setze die Funktionen mit SCHLEIFEN um (for oder foreach), nicht mit
// array_sum() oder max(). Es geht darum, die Logik dahinter zu verstehen.
// Die eingebauten Funktionen darfst du danach im Bonus vergleichen.
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 04

/**
 * Zählt die Produkte im Warenkorb.
 *
 *   countProducts([12.99, 4.50])  →  2
 *   countProducts([])             →  0
 */
function countProducts(array $prices): int
{
    // TODO: Hier darfst du count() verwenden.
    return -1;
}

/**
 * Addiert alle Preise mit einer Schleife.
 *
 *   calculateTotal([12.99, 4.50, 24.00])  →  41.49
 *   calculateTotal([])                    →  0.0
 */
function calculateTotal(array $prices): float
{
    // TODO: Lege eine Summen-Variable mit 0.0 an und addiere in einer
    //       foreach-Schleife jeden Preis dazu.
    return -1.0;
}

/**
 * Berechnet den Durchschnittspreis.
 *
 *   calculateAverage([10.0, 20.0])  →  15.0
 *   calculateAverage([])            →  0.0   (keine Division durch 0!)
 */
function calculateAverage(array $prices): float
{
    // TODO: Verwende calculateTotal() und countProducts() wieder.
    //       Was passiert, wenn der Warenkorb leer ist?
    return -1.0;
}

/**
 * Findet den höchsten Preis mit einer Schleife.
 * Bei einem leeren Warenkorb gibt es keinen höchsten Preis: null.
 *
 *   findMostExpensive([12.99, 24.00, 4.50])  →  24.0
 *   findMostExpensive([])                    →  null
 */
function findMostExpensive(array $prices): ?float
{
    // TODO: Merke dir in einer Variable den bisher höchsten Preis und
    //       vergleiche in der Schleife jeden Preis damit.
    return -1.0;
}

/**
 * Formatiert einen Betrag deutsch mit zwei Nachkommastellen und Euro-Zeichen.
 * (Diese Funktion ist fertig. Du kannst sie für die Ausgabe verwenden.)
 *
 *   formatPrice(1234.5)  →  "1.234,50 €"
 */
function formatPrice(float $amount): string
{
    return number_format($amount, 2, ',', '.') . ' €';
}
