<?php

// =====================================================
// Modul 6 · Block 6.5 · Beispiel 03
// Thema: Validierung vs. Casting vs. Bereinigung vs. Escaping
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 13 (Vertiefung)
//
// Ausführen (CLI, im Ordner sessionExercise/session-03):
//   php 03-module-06-php/05-validation/03-validation-casting-escaping.php
// =====================================================

// Vier Begriffe, die oft verwechselt werden:
//
//   Validierung  (validate)  "Ist der Wert so, wie ich ihn erwarte?"
//                            → ja oder nein. Der Wert wird NICHT verändert.
//                            Bei nein: Fehlermeldung, nicht weiterarbeiten.
//
//   Casting      (cast)      "Mach daraus einen int!"  (int) '12abc' → 12
//                            → PHP rät, verändert den Wert und meldet KEINEN
//                            Fehler. Casting ist deshalb KEINE Prüfung.
//
//   Bereinigung  (sanitize)  "Entferne alles, was nicht passt."
//                            → z. B. Leerzeichen trimmen, Ziffern herausfiltern.
//                            Der Wert wird verändert, aber nicht geprüft.
//
//   Escaping     (escape)    "Mach den Wert für einen bestimmten AUSGABE-Ort
//                            ungefährlich." htmlspecialchars() → für HTML.
//                            Passiert bei der AUSGABE, nicht bei der Eingabe.
//
// Faustregel:  Eingabe VALIDIEREN – Ausgabe ESCAPEN.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

require_once __DIR__ . '/validation.php';

// =====================================================
// 1. Casting ist keine Validierung
// =====================================================

echo "--- 1. Rohwert → (int)-Cast → Validierung ---" . PHP_EOL;

$rawInputs = ['42', '0', ' 7 ', '12abc', 'abc', '', '4.9', '-5', '150'];

foreach ($rawInputs as $raw) {
    $cast = (int) $raw;
    $error = validatePoints($raw);

    // str_pad() füllt einen String auf eine feste Breite auf (für eine Tabelle).
    echo str_pad("'" . $raw . "'", 8)
        . ' (int) → ' . str_pad((string) $cast, 4)
        . ' Validierung: ' . ($error === null ? 'gültig' : $error)
        . PHP_EOL;
}

// Erwartete Ausgabe:
// '42'     (int) → 42   Validierung: gültig
// '0'      (int) → 0    Validierung: gültig
// ' 7 '    (int) → 7    Validierung: gültig
// '12abc'  (int) → 12   Validierung: Die Punktzahl muss eine ganze Zahl sein.
// 'abc'    (int) → 0    Validierung: Die Punktzahl muss eine ganze Zahl sein.
// ''       (int) → 0    Validierung: Bitte gib die Punktzahl ein.
// '4.9'    (int) → 4    Validierung: Die Punktzahl muss eine ganze Zahl sein.
// '-5'     (int) → -5   Validierung: Die Punktzahl muss eine ganze Zahl sein.
// '150'    (int) → 150  Validierung: Die Punktzahl muss zwischen 0 und 100 liegen.

// Frage:
// 'abc' und '' werden beide zu 0 gecastet – genau wie das gültige '0'.
// Warum kann man nach einem Cast nicht mehr erkennen, ob jemand wirklich
// 0 Punkte eingegeben hat?

// =====================================================
// 2. Bereinigung (Sanitizing)
// =====================================================

echo PHP_EOL . "--- 2. Bereinigung ---" . PHP_EOL;

$rawName = '   Linus   ';
$sanitizedName = trim($rawName);
echo "trim():  '" . $rawName . "' → '" . $sanitizedName . "'" . PHP_EOL;

// Bereinigung kann Werte auch verfälschen: Aus "12abc" nur die Ziffern
// herauszuziehen ergibt "12" – obwohl die Eingabe offensichtlich falsch war.
// preg_replace('/[^0-9]/', '', ...) ersetzt alles, was KEINE Ziffer ist, durch nichts.
echo "Nur Ziffern behalten: '12abc' → '" . preg_replace('/[^0-9]/', '', '12abc') . "'" . PHP_EOL;

// Erwartete Ausgabe:
// trim():  '   Linus   ' → 'Linus'
// Nur Ziffern behalten: '12abc' → '12'

// =====================================================
// 3. Escaping hängt vom Ausgabe-Ort ab
// =====================================================

echo PHP_EOL . "--- 3. Escaping ---" . PHP_EOL;

// Ein GÜLTIGER Name kann trotzdem Zeichen enthalten, die in HTML eine
// Bedeutung haben. Validierung allein schützt also nicht vor XSS.
$validButDangerous = '<b>Max</b> "der Große"';
var_dump(validateName($validButDangerous)); // null → gültig!

echo htmlspecialchars($validButDangerous) . PHP_EOL;

// Erwartete Ausgabe:
// NULL
// &lt;b&gt;Max&lt;/b&gt; &quot;der Große&quot;

// htmlspecialchars() ist für HTML gemacht. Für andere Ausgabe-Orte (URL,
// JavaScript, SQL, Dateinamen) braucht man jeweils eigene Mittel, z. B.
// urlencode() für URL-Parameter. Es gibt kein "macht alles sicher".

// =====================================================
// Probiere selbst
// =====================================================
// 1. Ergänze in $rawInputs die Werte '007', '1e2' und '100 '. Sage vorher das
//    Ergebnis voraus.
// 2. Was liefert (int) '  42abc' ? Und validatePoints('  42abc') ?
