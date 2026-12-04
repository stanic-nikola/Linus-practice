<?php

// =====================================================
// Übung 04: Warenkorb
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/04-shopping-cart/exercise.php

require_once __DIR__ . '/functions.php';

// Ein indiziertes Array: Die Schlüssel sind automatisch 0, 1, 2.
$prices = [12.99, 4.50, 24.00];

// TODO 1: Füge einen weiteren Preis von 8.51 am Ende des Arrays hinzu.
//         Verwende dafür die Schreibweise mit leeren eckigen Klammern [].


// TODO 2: Gib jeden Preis mit einer for-Schleife aus, zusammen mit seiner
//         Position. Die Zählung soll für Menschen bei 1 beginnen:
//
//   Produkt 1: 12,99 €
//   Produkt 2: 4,50 €
//   ...
//
//   Tipp: Die Schleife läuft von 0 bis count($prices) - 1.
//         Für die Formatierung gibt es formatPrice() in functions.php.


// TODO 3: Gib mit deinen Funktionen aus functions.php aus:
//
//   Anzahl Produkte: 4
//   Gesamtsumme: 50,00 €
//   Durchschnitt: 12,50 €
//   Teuerstes Produkt: 24,00 €


// TODO 4: Ab 50 € ist der Versand kostenlos, sonst kostet er 4,90 €.
//         Gib eine der beiden Zeilen aus:
//
//   Versand: kostenlos
//   Versand: 4,90 €
//
//   Frage: Ist der Versand bei genau 50,00 € kostenlos? Wie muss die
//          Bedingung lauten (> oder >=)?
