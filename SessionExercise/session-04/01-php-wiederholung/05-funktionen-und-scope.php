<?php

// =====================================================
// 5. Funktionen, Scope, include und require
// Folien: Modul 5, Folien 25–26 und 31–33
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/05-funktionen-und-scope.php

// =====================================================
// 5.1 Aufbau einer Funktion
// =====================================================
//
//   function NAME(TYP $parameter1, TYP $parameter2): RÜCKGABETYP
//   {
//       ... rechnen ...
//       return ERGEBNIS;
//   }
//
// Aufruf:  $variable = NAME(wert1, wert2);

echo "--- 5.1 Funktion ---\n";

function note(int $punkte): string
{
    if ($punkte >= 90) {
        return "sehr gut";
    } elseif ($punkte >= 50) {
        return "bestanden";
    } else {
        return "nicht bestanden";
    }
}

$ergebnis = note(82);
echo $ergebnis . "\n";               // bestanden

// =====================================================
// 5.2 Scope: Eine Funktion ist eine geschlossene Box
// =====================================================
//
// Eine Funktion sieht NUR:
//   - ihre Parameter
//   - Variablen, die sie selbst anlegt
//
// Sie sieht NICHT die Variablen außerhalb (anders als in Java,
// wo eine Methode die Felder ihrer Klasse sieht).

echo "\n--- 5.2 Scope ---\n";

$grenze = 50;                         // außerhalb (globaler Scope)

function hatBestandenFalsch(int $punkte): bool
{
    // $grenze gibt es hier NICHT. PHP meldet:
    //   Warning: Undefined variable $grenze
    // und rechnet mit null weiter: 45 >= null ist true.
    // → Jeder "besteht". Ein sehr gemeiner Fehler!
    return $punkte >= @$grenze;       // @ unterdrückt hier nur die Warnung für die Demo
}

var_dump(hatBestandenFalsch(45));     // bool(true)  ← falsch!

// =====================================================
// 5.3 Zwei Wege, den Wert trotzdem zu verwenden
// =====================================================

echo "\n--- 5.3 Lösung 1: Parameter (der beste Weg) ---\n";

function hatBestanden(int $punkte, int $grenze): bool
{
    return $punkte >= $grenze;
}

var_dump(hatBestanden(45, $grenze));  // bool(false) ✅
var_dump(hatBestanden(82, $grenze));  // bool(true)  ✅

echo "\n--- 5.3 Lösung 2: global ---\n";

function hatBestandenGlobal(int $punkte): bool
{
    global $grenze;                   // holt die äußere Variable in die Funktion
    return $punkte >= $grenze;
}

var_dump(hatBestandenGlobal(45));     // bool(false) ✅

// Lösung 3 (nur bei anonymen Funktionen): use, siehe 06-closures-aufrufen.php
//
// Klausur-Antwort "Nennen Sie zwei Möglichkeiten":
//   1. als Parameter übergeben
//   2. mit global $grenze; in der Funktion
//   (bei anonymen Funktionen: use ($grenze))

// =====================================================
// 5.4 include und require
// =====================================================
//
// Beide binden eine andere PHP-Datei ein. Der Unterschied zeigt sich nur,
// wenn die Datei NICHT existiert:
//
//   include  → Warning, das Skript LÄUFT WEITER
//   require  → Fatal Error, das Skript BRICHT AB
//
// Merkhilfe: require = "erforderlich". Ohne die Datei geht es nicht weiter.
// *_once (include_once, require_once): Datei wird höchstens einmal eingebunden.

echo "\n--- 5.4 include ---\n";

$ok = @include 'gibt-es-nicht.php';   // @ nur, damit die Demo-Ausgabe übersichtlich bleibt
var_dump($ok);                        // bool(false)
echo "Das Skript läuft nach include weiter.\n";

// Mit require 'gibt-es-nicht.php'; würde das Skript hier abbrechen,
// und die nächste Zeile käme nie.

// =====================================================
// ✏️ Probiere aus
// =====================================================
//
// 1. Entferne das @ in 5.2 und lies die Warnung genau. Welche Zeile? Welche Variable?
// 2. Ersetze in 5.4 include durch require (ohne @). Was passiert mit der echo-Zeile?
