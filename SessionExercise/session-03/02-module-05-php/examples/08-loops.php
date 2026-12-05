<?php

// =====================================================
// Thema: Schleifen – for, while, do-while, foreach, break, continue
// Folien: Modul 5, Folien 23–24
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/08-loops.php

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
];

// =====================================================
// 1. for – wenn die Anzahl der Durchläufe feststeht
// =====================================================

echo "--- 1. for ---\n";

// for (Start; Bedingung; Schritt) – genau wie in Java.
for ($i = 1; $i <= 5; $i++) {
    echo "Durchlauf $i\n";
}

// for über ein indiziertes Array: count() vorher berechnen, damit es
// nicht bei jedem Durchlauf neu gezählt wird.
$topics = ['HTML', 'CSS', 'HTTP', 'PHP'];
$topicCount = count($topics);
for ($i = 0; $i < $topicCount; $i++) {
    echo ($i + 1) . ". $topics[$i]\n";
}

// Häufiger Fehler: $i <= count($topics). Dann greift die Schleife auf
// $topics[4] zu, den es nicht gibt → Warning: Undefined array key 4.

// =====================================================
// 2. while – solange eine Bedingung gilt
// =====================================================

echo "\n--- 2. while ---\n";

// Nützlich, wenn man vorher nicht weiß, wie oft es läuft.
// Beispiel: Wie viele Jahre dauert es, bis sich 1000 € bei 5 % Zinsen
// verdoppeln?
$balance = 1000.0;
$years = 0;
while ($balance < 2000) {
    $balance *= 1.05;
    $years++;
}
echo "Nach $years Jahren: " . round($balance, 2) . " €\n";

// Erwartete Ausgabe:
// Nach 15 Jahren: 2078.93 €
//
// Häufiger Fehler: die Variable in der Bedingung wird nie verändert.
// Dann läuft die Schleife endlos. Abbrechen mit Strg + C.

// =====================================================
// 3. do-while – mindestens ein Durchlauf
// =====================================================

echo "\n--- 3. do-while ---\n";

// Die Bedingung wird erst NACH dem Durchlauf geprüft.
$attempt = 10;
do {
    echo "Versuch $attempt\n";
    $attempt++;
} while ($attempt < 3);

// Erwartete Ausgabe:
// Versuch 10
//
// Mit while statt do-while gäbe es keine Ausgabe, weil 10 < 3 von Anfang
// an false ist.

// =====================================================
// 4. foreach – der Standard für Arrays (Folie 24)
// =====================================================

echo "\n--- 4. foreach ---\n";

// foreach ($array as $value) geht jedes Element der Reihe nach durch.
// Man braucht keinen Zähler und keine Länge.
foreach ($topics as $topic) {
    echo "- $topic\n";
}

// foreach ($array as $key => $value) liefert zusätzlich den Schlüssel.
$student = ['name' => 'Linus', 'course' => 'Web Engineering', 'semester' => 3];
foreach ($student as $field => $value) {
    echo "$field: $value\n";
}

// Bei mehrdimensionalen Arrays ist $value selbst ein Array:
foreach ($students as $index => $entry) {
    echo ($index + 1) . ". {$entry['name']}: {$entry['points']} Punkte\n";
}

// =====================================================
// 5. Mit Schleifen rechnen
// =====================================================

echo "\n--- 5. Zählen und Rechnen ---\n";

// Erst die Logik selbst bauen, damit man versteht, was passiert:
$sum = 0;
$passedCount = 0;
$highest = null;

foreach ($students as $entry) {
    $sum += $entry['points'];

    if ($entry['points'] >= 50) {
        $passedCount++;
    }

    // Beim ersten Durchlauf ist $highest noch null.
    if ($highest === null || $entry['points'] > $highest) {
        $highest = $entry['points'];
    }
}

$average = count($students) > 0 ? $sum / count($students) : 0;

echo "Summe: $sum\n";              // 282
echo "Bestanden: $passedCount\n";  // 3
echo "Höchste: $highest\n";        // 92
echo "Durchschnitt: $average\n";   // 70.5

// Danach die eingebauten Abkürzungen von PHP:
$allPoints = array_column($students, 'points'); // [85, 92, 40, 65]
echo 'Mit Funktionen: Summe ' . array_sum($allPoints) . ', Höchste ' . max($allPoints) . "\n";

// Achtung: max([]) wirft in PHP 8 einen ValueError. Bei leeren Arrays
// vorher mit count() oder empty() prüfen.

// =====================================================
// 6. break und continue
// =====================================================

echo "\n--- 6. break und continue ---\n";

// continue: diesen Durchlauf überspringen, mit dem nächsten weitermachen.
echo "Nur bestandene:\n";
foreach ($students as $entry) {
    if ($entry['points'] < 50) {
        continue;
    }
    echo "  {$entry['name']}\n";
}

// break: die Schleife sofort ganz verlassen.
// Beispiel: die erste Person mit mehr als 90 Punkten finden.
$firstTopStudent = null;
foreach ($students as $entry) {
    if ($entry['points'] > 90) {
        $firstTopStudent = $entry['name'];
        break; // weitersuchen ist unnötig
    }
}
echo 'Erste Person über 90: ' . ($firstTopStudent ?? 'niemand') . "\n";

// Erwartete Ausgabe:
// Nur bestandene:
//   Linus
//   Anna
//   Sarah
// Erste Person über 90: Anna

// Welche Schleife wann?
//   foreach   → über ein Array laufen (meistens die richtige Wahl)
//   for       → feste Anzahl, Zähler wird gebraucht
//   while     → Anzahl unbekannt, Bedingung entscheidet
//   do-while  → wie while, aber mindestens ein Durchlauf

// Frage:
// Was passiert, wenn du im Beispiel "Nur bestandene" continue durch break
// ersetzt? Erst vorhersagen, dann ausprobieren.

// Probiere aus:
// 1. Berechne mit einer Schleife die niedrigste Punktzahl.
// 2. Gib mit for nur jedes zweite Thema aus $topics aus.
