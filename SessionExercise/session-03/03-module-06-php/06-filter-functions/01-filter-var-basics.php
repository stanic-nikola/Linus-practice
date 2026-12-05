<?php

// =====================================================
// Modul 6 · Block 6.6 · Beispiel 01
// Thema: Werte mit filter_var() validieren
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 14–16
//
// Ausführen (CLI, im Ordner sessionExercise/session-03):
//   php 03-module-06-php/06-filter-functions/01-filter-var-basics.php
// =====================================================

// In Block 6.5 haben wir Zahlen und E-Mail-Adressen "von Hand" geprüft.
// PHP bringt dafür fertige Filter mit:
//
//   filter_var($wert, $filter, $optionen)
//       prüft einen beliebigen Wert (Variable, Array-Element, Konstante …)
//
//   filter_input($quelle, $name, $filter, $optionen)
//       liest einen Parameter DIREKT aus dem Request (INPUT_GET, INPUT_POST)
//       und prüft ihn → siehe Beispiel 02 (braucht einen echten HTTP-Request)
//
// Es gibt zwei Arten von Filtern:
//   FILTER_VALIDATE_*  prüfen: "alles oder nichts" → gültiger Wert oder false
//   FILTER_SANITIZE_*  bereinigen: entfernen/umwandeln Zeichen → Beispiel 03

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

require_once __DIR__ . '/helpers.php';

// =====================================================
// 1. FILTER_VALIDATE_INT
// =====================================================

echo "--- 1. FILTER_VALIDATE_INT ---" . PHP_EOL;

// Formularwerte sind Strings. Der Filter prüft, ob der String eine ganze
// Zahl darstellt, und liefert sie dann als ECHTEN int zurück.
//
// Frage: Sage für jeden Wert voraus, ob er gültig ist, BEVOR du ausführst.
$inputs = ['42', '0', ' 42 ', '+7', '-3', '007', '4.0', '12abc', 'abc', ''];

foreach ($inputs as $input) {
    $result = filter_var($input, FILTER_VALIDATE_INT);
    echo str_pad("'" . $input . "'", 8) . ' → ' . describeFilterResult($result) . PHP_EOL;
}

// Erwartete Ausgabe:
// '42'     → gültig → int 42
// '0'      → gültig → int 0
// ' 42 '   → gültig → int 42       (Leerzeichen am Rand werden ignoriert)
// '+7'     → gültig → int 7
// '-3'     → gültig → int -3
// '007'    → false → ungültig      (führende Nullen sind nicht erlaubt)
// '4.0'    → false → ungültig      (kein Dezimalpunkt bei int)
// '12abc'  → false → ungültig      (anders als der (int)-Cast!)
// 'abc'    → false → ungültig
// ''       → false → ungültig

// Unerwartete Typen: Ein Array (z. B. aus ?points[]=5) ist immer ungültig –
// ohne Warnung.
echo "Array ['5']  → " . describeFilterResult(filter_var(['5'], FILTER_VALIDATE_INT)) . PHP_EOL;

// =====================================================
// 2. Wertebereich mit min_range und max_range
// =====================================================

echo PHP_EOL . "--- 2. Bereich 0 bis 100 ---" . PHP_EOL;

// Optionen übergibt man als verschachteltes Array mit dem Schlüssel 'options'.
$pointsOptions = [
    'options' => [
        'min_range' => 0,
        'max_range' => 100,
    ],
];

foreach (['0', '100', '101', '-1', '50'] as $input) {
    $points = filter_var($input, FILTER_VALIDATE_INT, $pointsOptions);
    echo str_pad("'" . $input . "'", 6) . ' → ' . describeFilterResult($points) . PHP_EOL;
}

// Erwartete Ausgabe:
// '0'    → gültig → int 0
// '100'  → gültig → int 100
// '101'  → false → ungültig
// '-1'   → false → ungültig
// '50'   → gültig → int 50

// =====================================================
// 3. Die 0-Falle: Warum strikte Vergleiche nötig sind
// =====================================================

echo PHP_EOL . "--- 3. Die 0-Falle ---" . PHP_EOL;

$points = filter_var('0', FILTER_VALIDATE_INT, $pointsOptions);

// FALSCH: !$points ist auch bei int(0) true, denn 0 ist "falsy".
// Wer 0 Punkte hat, würde als "ungültig" abgewiesen.
if (!$points) {
    echo "Falsch geprüft: 0 Punkte gelten als ungültig." . PHP_EOL;
}

// RICHTIG: strikt mit === false vergleichen.
if ($points === false) {
    echo "Ungültig." . PHP_EOL;
} else {
    echo "Richtig geprüft: gültige Punktzahl " . $points . PHP_EOL;
}

// Erwartete Ausgabe:
// Falsch geprüft: 0 Punkte gelten als ungültig.
// Richtig geprüft: gültige Punktzahl 0

// Auf Folie 15 steht für E-Mails: if (! filter_input(..., FILTER_VALIDATE_EMAIL))
// Bei E-Mails geht das zufällig gut, weil eine gültige Adresse nie "falsy" ist.
// Gewöhne dir trotzdem überall === null / === false an – dann passt es auch
// bei Zahlen.

// =====================================================
// 4. FILTER_VALIDATE_FLOAT
// =====================================================

echo PHP_EOL . "--- 4. FILTER_VALIDATE_FLOAT ---" . PHP_EOL;

foreach (['1.85', '185', '1,85', '1e2', 'groß'] as $input) {
    $height = filter_var($input, FILTER_VALIDATE_FLOAT);
    echo str_pad("'" . $input . "'", 7) . ' → ' . describeFilterResult($height) . PHP_EOL;
}

// Erwartete Ausgabe:
// '1.85'  → gültig → float 1.85
// '185'   → gültig → float 185.0
// '1,85'  → false → ungültig     (Komma ist standardmäßig kein Dezimaltrenner)
// '1e2'   → gültig → float 100.0
// 'groß' → false → ungültig     (ß belegt 2 Bytes, deshalb verrutscht die Spalte)

// Mit der Option 'decimal' akzeptiert der Filter ein deutsches Komma:
$germanHeight = filter_var('1,85', FILTER_VALIDATE_FLOAT, ['options' => ['decimal' => ',']]);
echo "'1,85' mit decimal ',' → " . describeFilterResult($germanHeight) . PHP_EOL;

// =====================================================
// 5. FILTER_VALIDATE_EMAIL
// =====================================================

echo PHP_EOL . "--- 5. FILTER_VALIDATE_EMAIL ---" . PHP_EOL;

$emails = ['linus@example.org', 'anna.lena+kurs@uni.example', 'linus.example.org', 'linus@', 'li nus@example.org'];

foreach ($emails as $email) {
    echo str_pad($email, 28) . ' → ' . describeFilterResult(filter_var($email, FILTER_VALIDATE_EMAIL)) . PHP_EOL;
}

// Erwartete Ausgabe:
// linus@example.org            → gültig → string 'linus@example.org'
// anna.lena+kurs@uni.example   → gültig → string 'anna.lena+kurs@uni.example'
// linus.example.org            → false → ungültig
// linus@                       → false → ungültig
// li nus@example.org           → false → ungültig

// WICHTIG (Folie 15): Der Filter prüft nur die SCHREIBWEISE.
// Ob es die Adresse oder den Mailserver wirklich gibt, weiß er nicht.
// "erfunden@example.org" ist syntaktisch gültig. Ob eine Adresse existiert,
// erfährt man nur, indem man eine Mail mit Bestätigungslink schickt.

// =====================================================
// Probiere selbst
// =====================================================
// 1. Ergänze in Abschnitt 1 die Werte '1e3', '0x1A' und '99999999999999999999'.
// 2. Ändere in Abschnitt 2 den Bereich auf 1 bis 6 (Schulnoten). Welche Werte
//    aus der Liste sind jetzt gültig?
// 3. Was liefert filter_var('ja', FILTER_VALIDATE_INT) im Vergleich zu (int) 'ja'?
