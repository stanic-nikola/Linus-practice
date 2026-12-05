<?php

// =====================================================
// Übung 10: Unabhängige Zähler
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/10-independent-counters/exercise.php

require_once __DIR__ . '/functions.php';

// -----------------------------------------------------
// Teil 1: Zähler mit static
// -----------------------------------------------------
echo '--- static ---' . PHP_EOL;
echo countWithStatic() . PHP_EOL;
echo countWithStatic() . PHP_EOL;
echo countWithStatic() . PHP_EOL;

// Frage 1: Kannst du mit countWithStatic() einen ZWEITEN Zähler anlegen,
//          der wieder bei 1 beginnt? Warum nicht?

// -----------------------------------------------------
// Teil 2: Zähler mit Closures
// -----------------------------------------------------
echo '--- Closures ---' . PHP_EOL;

// TODO 1: Erzeuge mit makeCounter() zwei Zähler: $visitorCounter (Start 0)
//         und $downloadCounter (Start 100).


// TODO 2: Rufe die Zähler in dieser Reihenfolge auf und gib jedes Ergebnis
//         in einer eigenen Zeile aus:
//         Besucher, Besucher, Downloads, Besucher, Downloads
//
//   Besucher: 1
//   Besucher: 2
//   Downloads: 101
//   Besucher: 3
//   Downloads: 102


// Frage 2: Warum beeinflussen sich die beiden Zähler nicht gegenseitig?
// Frage 3: Wird der Stand eines Zählers beim nächsten Aufruf der Seite im
//          Browser (neuer HTTP-Request) weitergezählt? Begründe.
