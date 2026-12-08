<?php

// =====================================================
// 3. Arrays
// Folien: Modul 5, Folien 21–24
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04):
//   php 01-php-wiederholung/03-arrays.php
//
// Vor jedem Abschnitt: erst vorhersagen, dann ausführen.

// =====================================================
// 3.1 Indizierte Arrays beginnen bei 0
// =====================================================

echo "--- 3.1 Index beginnt bei 0 ---\n";

$liste = [3, 8, 1];
//  Index:  0  1  2

echo $liste[0] . "\n";                 // 3   ← das ERSTE Element
echo $liste[1] . "\n";                 // 8   ← das ZWEITE Element
echo count($liste) . "\n";             // 3   ← Anzahl der Elemente
echo $liste[count($liste) - 1] . "\n"; // 1   ← das LETZTE Element: Index = Anzahl - 1

// Merksatz: count() zählt ab 1, der Index zählt ab 0.

// =====================================================
// 3.2 Assoziative Arrays: Schlüssel IMMER in Anführungszeichen
// =====================================================

echo "\n--- 3.2 Assoziative Arrays ---\n";

$person = ["name" => "Anna", "punkte" => 82];

echo $person["name"] . "\n";           // Anna
echo $person["punkte"] . "\n";         // 82

// ❌ $person[name]   → name ohne Anführungszeichen ist eine Konstante → Error
// ✅ $person["name"]

// Einen Schlüssel lesen, den es nicht gibt:
//   echo $person["note"];   → Warning: Undefined array key "note"
// Mit ?? gibst du einen Ersatzwert an, ohne Warnung:
echo ($person["note"] ?? "keine Note") . "\n";     // keine Note

// =====================================================
// 3.3 Verschachtelte Arrays: mehrere [ ] hintereinander
// =====================================================

echo "\n--- 3.3 Verschachtelte Arrays ---\n";

$grenzen = [
    "bachelor" => ["sehr gut" => 90, "gut" => 75],
    "master"   => ["sehr gut" => 92, "gut" => 80],
];

// Von außen nach innen lesen:
//   $grenzen["master"]          → ["sehr gut" => 92, "gut" => 80]
//   $grenzen["master"]["gut"]   → 80

echo $grenzen["master"]["gut"] . "\n";             // 80
echo $grenzen["bachelor"]["sehr gut"] . "\n";      // 90

// Auch "Liste von Datensätzen" ist verschachtelt:
$studierende = [
    ["name" => "Anna", "punkte" => 82],    // Index 0
    ["name" => "Ben",  "punkte" => 45],    // Index 1
    ["name" => "Cem",  "punkte" => 67],    // Index 2
];

echo $studierende[1]["name"] . "\n";               // Ben

// =====================================================
// 3.4 foreach: das wichtigste Werkzeug für die Klausur
// =====================================================

echo "\n--- 3.4 foreach ---\n";

// Form 1: nur der Wert
//   foreach ($ARRAY as $EINZELNES) { ... }
//   Lies es so: "Für jedes Element in $studierende, nenne es $student."

foreach ($studierende as $student) {
    echo $student["name"] . ": " . $student["punkte"] . "\n";
}
// Anna: 82
// Ben: 45
// Cem: 67

// Form 2: Schlüssel UND Wert
//   foreach ($ARRAY as $SCHLUESSEL => $WERT) { ... }

foreach ($grenzen["master"] as $stufe => $mindestpunkte) {
    echo "$stufe ab $mindestpunkte\n";
}
// sehr gut ab 92
// gut ab 80

// =====================================================
// 3.5 Das Klausur-Muster: summieren mit foreach
// =====================================================
//
// Fast jede Programmieraufgabe braucht dieses Muster:
//   1. Startwert VOR der Schleife
//   2. In der Schleife addieren (oder zählen)
//   3. Ergebnis NACH der Schleife verwenden

echo "\n--- 3.5 Summieren ---\n";

$summe = 0;                                 // 1. Startwert
foreach ($studierende as $student) {
    $summe += $student["punkte"];           // 2. addieren
}
echo "Summe: $summe\n";                     // 3. Summe: 194

$anzahlBestanden = 0;
foreach ($studierende as $student) {
    if ($student["punkte"] >= 50) {
        $anzahlBestanden++;                 // zählen
    }
}
echo "Bestanden: $anzahlBestanden\n";       // Bestanden: 2

// Zahlen als Strings (z. B. von einer REST-Schnittstelle): erst umwandeln!
$tage = [["neu" => "411"], ["neu" => "97"]];
$summeNeu = 0;
foreach ($tage as $tag) {
    $summeNeu += (int) $tag["neu"];         // (int) macht aus "411" die Zahl 411
}
echo "Neu: $summeNeu\n";                    // Neu: 508

// =====================================================
// ✏️ Probiere aus
// =====================================================
//
// 1. Gib mit foreach nur die Namen der Personen aus, die NICHT bestanden haben.
// 2. Berechne den Durchschnitt der Punkte (Summe / count). Was passiert,
//    wenn $studierende leer ist? Wie verhinderst du die Division durch 0?
