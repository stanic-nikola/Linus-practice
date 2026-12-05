<?php

// =====================================================
// Thema: Bedingungen – if, elseif, else, Ternary
// Folien: Modul 5, Folie 23
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/07-conditions.php
//
// Bedingungen funktionieren wie in Java. Neu sind nur Kleinigkeiten:
// elseif wird zusammengeschrieben (else if geht auch) und PHP wandelt
// Bedingungen automatisch in bool um (truthy/falsy, siehe 03-type-casting.php).

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. if, elseif, else
// =====================================================

echo "--- 1. Notenstufen ---\n";

$points = 75;

// PHP prüft die Bedingungen von oben nach unten.
// Die ERSTE zutreffende gewinnt, alle weiteren werden übersprungen.
// Deshalb beginnen wir mit der höchsten Grenze.
if ($points >= 90) {
    echo "Sehr gut\n";
} elseif ($points >= 75) {
    echo "Gut\n";
} elseif ($points >= 50) {
    echo "Bestanden\n";
} else {
    echo "Nicht bestanden\n";
}

// Erwartete Ausgabe:
// Gut

// Häufiger Fehler: falsche Reihenfolge.
// if ($points >= 50) { ... } elseif ($points >= 90) { ... }
// Hier würde 95 Punkte als "Bestanden" gelten, weil die erste Bedingung
// schon zutrifft und die zweite nie geprüft wird.

// =====================================================
// 2. Grenzfälle – sage das Ergebnis vorher!
// =====================================================

echo "\n--- 2. Grenzfälle ---\n";

// Vorhersage: Welche Ausgabe erwartest du für 49, 50, 74, 90?
foreach ([49, 50, 74, 90] as $testPoints) {
    if ($testPoints >= 90) {
        $grade = 'Sehr gut';
    } elseif ($testPoints >= 75) {
        $grade = 'Gut';
    } elseif ($testPoints >= 50) {
        $grade = 'Bestanden';
    } else {
        $grade = 'Nicht bestanden';
    }
    echo "$testPoints Punkte: $grade\n";
}

// Grenzen testet man immer direkt an der Kante: 49 UND 50, 74 UND 75.
// So fällt auf, ob >= oder > richtig ist.

// =====================================================
// 3. Mehrere Bedingungen kombinieren
// =====================================================

echo "\n--- 3. Logische Operatoren ---\n";

$stock = 3;          // Lagerbestand
$isActive = true;    // Produkt im Shop freigeschaltet
$quantity = 5;       // gewünschte Menge

// && : beide Bedingungen müssen zutreffen
if ($isActive && $stock >= $quantity) {
    echo "Bestellung möglich.\n";
} elseif ($isActive && $stock > 0) {
    echo "Nur noch $stock Stück verfügbar.\n";
} else {
    echo "Nicht lieferbar.\n";
}

// Erwartete Ausgabe:
// Nur noch 3 Stück verfügbar.

// || : mindestens eine Bedingung muss zutreffen
$isWeekend = false;
$isHoliday = true;
if ($isWeekend || $isHoliday) {
    echo "Heute keine Vorlesung.\n";
}

// ! (Negation): kehrt true und false um
$hasErrors = false;
if (!$hasErrors) {
    echo "Formular ist fehlerfrei.\n";
}

// Klammern machen komplexe Bedingungen lesbar:
$points = 48;
$hasBonus = true;
if ($points >= 50 || ($points >= 45 && $hasBonus)) {
    echo "Mit Bonus bestanden.\n";
}

// =====================================================
// 4. Ternärer Operator (Bedingungsoperator)
// =====================================================

echo "\n--- 4. Ternärer Operator ---\n";

// bedingung ? wert_wenn_true : wert_wenn_false
// Praktisch für kurze Entscheidungen, z. B. einen Text auswählen.
$points = 62;
$status = $points >= 50 ? 'bestanden' : 'nicht bestanden';
echo "Status: $status\n"; // Status: bestanden

// Gut lesbar ist der Operator nur bei EINER einfachen Bedingung.
// Verschachtelte Ternäre ohne Klammern sind in PHP 8 sogar verboten.

// =====================================================
// 5. Strikte Vergleiche in Bedingungen
// =====================================================

echo "\n--- 5. Vorsicht bei Formularwerten ---\n";

$quantityFromForm = '0';   // Formulardaten sind Strings

// '0' ist falsy! Diese Prüfung hält 0 für "nicht ausgefüllt":
if (!$quantityFromForm) {
    echo "Mit !: 'nicht ausgefüllt' (ungenau, '0' wurde eingegeben!)\n";
}

// Genauer: auf den leeren String prüfen.
if ($quantityFromForm === '') {
    echo "Feld ist leer.\n";
} else {
    echo "Eingegeben wurde: $quantityFromForm\n";
}

// Frage:
// Welche Note bekommt jemand mit 89.5 Punkten? Und mit -5 Punkten?
// Ist das sinnvoll? Wie müsste man den Code erweitern?

// Probiere aus:
// Ergänze eine Bedingung, die für Punkte unter 0 oder über 100
// "Ungültige Punktzahl" ausgibt. Wo muss sie stehen?
