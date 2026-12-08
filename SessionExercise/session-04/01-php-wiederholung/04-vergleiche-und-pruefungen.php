<?php

// =====================================================
// 4. Vergleiche, Typumwandlung, isset und empty
// Folien: Modul 5, Folien 12–16 und 27–28
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/04-vergleiche-und-pruefungen.php

// =====================================================
// 4.1 == und ===
// =====================================================
//
// ==   vergleicht nur den WERT. PHP wandelt die Typen vorher passend um.
// ===  vergleicht WERT UND TYP. Kein Umwandeln.
//
// Klausur-Antwort ("Erläutern Sie an einem eigenen Beispiel"):
//   1. Satz: was == macht
//   2. Satz: was === zusätzlich macht
//   3. Beispiel mit Ergebnis für BEIDE

echo "--- 4.1 == und === ---\n";

var_dump("5" == 5);      // bool(true)   Wert gleich (5 und 5)
var_dump("5" === 5);     // bool(false)  Typ verschieden (string und int)
var_dump(0 == false);    // bool(true)   false wird zu 0
var_dump(0 === false);   // bool(false)  int und bool

// =====================================================
// 4.2 Typumwandlung mit (int)
// =====================================================
//
// (int) liest Ziffern von LINKS, bis etwas kommt, das keine Ziffer ist.

echo "\n--- 4.2 (int) ---\n";

var_dump((int) "12abc");   // int(12)
var_dump((int) "abc12");   // int(0)    ← beginnt nicht mit einer Ziffer
var_dump((int) "305");     // int(305)  ← so wandelst du Zahlen-Strings um
var_dump((int) 7.9);       // int(7)    ← abgeschnitten, nicht gerundet

// =====================================================
// 4.3 isset und empty
// =====================================================
//
// isset($x)  → Gibt es $x, und ist es NICHT null?
// empty($x)  → Ist $x "leer"?
//
// Als "leer" zählen genau diese Werte (auswendig lernen!):
//   0     0.0     "0"     ""     null     false     []
//
// Achtung: "0" (der String mit der Ziffer Null) zählt auch als leer!

echo "\n--- 4.3 isset und empty ---\n";

$x = 0;
var_dump(isset($x));       // bool(true)   $x existiert und ist nicht null
var_dump(empty($x));       // bool(true)   0 ist leer

var_dump(empty("0"));      // bool(true)   "0" ist leer  ← Klausurfalle!
var_dump(empty("a"));      // bool(false)
var_dump(empty(" "));      // bool(false)  ein Leerzeichen ist NICHT leer

$nichts = null;
var_dump(isset($nichts));  // bool(false)  null zählt bei isset als "nicht gesetzt"
var_dump(isset($gibtEsNicht)); // bool(false) keine Warnung, isset darf das

// Übersicht:
//
//   Wert von $x     isset($x)   empty($x)
//   -----------     ---------   ---------
//   0               true        true
//   "0"             true        true
//   ""              true        true
//   null            false       true
//   "a"             true        false
//   nicht definiert false       true

// =====================================================
// ✏️ Probiere aus
// =====================================================
//
// 1. Fülle die Übersicht oben für $x = false und $x = [] selbst aus. Prüfe mit var_dump.
// 2. Denke dir ein EIGENES Beispiel für == und === aus (nicht "5" und 5) und
//    schreibe die Klausur-Antwort in drei Sätzen.
