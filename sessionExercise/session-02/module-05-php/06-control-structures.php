<?php
/*
 * Übung 6: Bedingungen und Schleifen
 *
 * Ausführen: php 06-control-structures.php
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// ---------------------------------------------------------------------------
// 1. if, elseif, else: Uhrzeit-abhängige Begrüßung
// ---------------------------------------------------------------------------
echo "--- 1. if / elseif / else ---\n";
$hour = 14; // TODO: Ersetze 14 durch die echte Stunde: (int) date('G')

if ($hour < 12) {
    echo "Guten Morgen!\n";
} elseif ($hour < 18) {
    echo "Guten Tag!\n";
} else {
    echo "Guten Abend!\n";
}

// TODO: Ein Akku-Stand $battery (0–100) soll so bewertet werden:
//       unter 20: "Bitte laden", 20 bis 79: "Okay", ab 80: "Voll".
//       Teste deine Lösung mit 15, 20, 79 und 80.
$battery = 15;

// ---------------------------------------------------------------------------
// 2. for: Zählschleife mit bekannter Anzahl
// ---------------------------------------------------------------------------
echo "\n--- 2. for ---\n";
// Countdown bis zur Pause
for ($minute = 5; $minute >= 1; $minute--) {
    echo "Noch $minute Minute(n) bis zur Pause\n";
}

// TODO: Gib mit einer for-Schleife die Sitzungstermine "Sitzung 1" bis "Sitzung 4" aus.

// ---------------------------------------------------------------------------
// 3. while: Wiederholen, solange eine Bedingung gilt
// ---------------------------------------------------------------------------
echo "\n--- 3. while ---\n";
// Sparziel: 500 Euro für einen neuen Laptop-Monitor, 120 Euro pro Monat
$savings = 0;
$months = 0;
while ($savings < 500) {
    $savings += 120;
    $months++;
}
echo "Nach $months Monaten sind $savings Euro gespart.\n";

// Frage: Was passiert, wenn du $savings += 120; löschst? Warum ist das gefährlich?

// ---------------------------------------------------------------------------
// 4. foreach: über Arrays laufen (in PHP die wichtigste Schleife)
// ---------------------------------------------------------------------------
echo "\n--- 4. foreach ---\n";
$shoppingList = ['Kaffee' => 4.99, 'Brot' => 2.49, 'Äpfel' => 3.20];

// nur Werte
foreach ($shoppingList as $price) {
    echo "$price Euro\n";
}

// Schlüssel und Werte
$total = 0;
foreach ($shoppingList as $product => $price) {
    echo "$product: $price Euro\n";
    $total += $price;
}
echo "Summe: $total Euro\n";

// TODO: Gib nur die Produkte aus, die mehr als 3 Euro kosten.

// ---------------------------------------------------------------------------
// 5. break und continue
// ---------------------------------------------------------------------------
echo "\n--- 5. break und continue ---\n";
$emails = ['anna@example.org', '', 'max@example.org', 'STOP', 'sarah@example.org'];

foreach ($emails as $email) {
    if ($email === '') {
        continue; // diesen Durchlauf überspringen, mit dem nächsten weitermachen
    }
    if ($email === 'STOP') {
        break;    // Schleife komplett beenden
    }
    echo "Sende Erinnerung an $email\n";
}

// Vorhersage: An welche Adressen wird gesendet? Wird sarah@example.org erreicht?

// TODO: Durchsuche $sessionsDone nach der ersten Sitzung mit dem Wert false,
//       gib "Nächste Sitzung: X" aus und beende die Schleife mit break.
//       Erwartet: "Nächste Sitzung: 2"
$sessionsDone = [1 => true, 2 => false, 3 => false];
