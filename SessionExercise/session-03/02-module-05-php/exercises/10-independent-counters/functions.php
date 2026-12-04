<?php

// =====================================================
// Übung 10: Unabhängige Zähler – Funktionen
// =====================================================
//
// Zwei Wege, einen Wert zwischen Funktionsaufrufen zu "merken":
//
//   1. eine statische Variable in einer normalen Funktion
//   2. eine Closure, die eine Variable per Referenz einfängt (use (&$count))
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 10

/**
 * Zählt bei jedem Aufruf um 1 hoch und liefert den neuen Stand.
 *
 *   countWithStatic()  →  1
 *   countWithStatic()  →  2
 *   countWithStatic()  →  3
 */
function countWithStatic(): int
{
    // TODO: Verwende eine statische lokale Variable:
    //         static $count = 0;
    //       Die Zeile mit "static" wird nur beim ERSTEN Aufruf ausgeführt.
    //       Danach behält $count seinen Wert bis zum Ende des Skripts.
    return 0;
}

/**
 * Closure-Fabrik: Erzeugt bei jedem Aufruf einen NEUEN, unabhängigen Zähler.
 *
 *   $a = makeCounter();
 *   $a();  →  1
 *   $a();  →  2
 *
 *   $b = makeCounter(10);
 *   $b();  →  11
 *   $a();  →  3      ($a zählt unabhängig von $b weiter)
 */
function makeCounter(int $start = 0): Closure
{
    // TODO: 1. Lege eine lokale Variable $count mit dem Startwert an.
    //       2. Gib eine anonyme Funktion zurück, die $count mit
    //          use (&$count) einfängt, um 1 erhöht und zurückgibt.
    //
    //       Frage: Was passiert, wenn du das & weglässt? Probiere es aus.
    return function (): int {
        return 0;
    };
}
