<?php

// =====================================================
// Modul 6 · Block 6.6 · Beispiel 03
// Thema: FILTER_VALIDATE_* vs. FILTER_SANITIZE_* und FILTER_UNSAFE_RAW
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 14 und 16
//
// Ausführen (CLI, im Ordner sessionExercise/session-03):
//   php 03-module-06-php/06-filter-functions/03-validate-vs-sanitize.php
// =====================================================

// VALIDATE  prüft und sagt ja/nein. Ergebnis: gültiger Wert oder false.
// SANITIZE  "repariert": entfernt oder kodiert Zeichen. Ergebnis: fast immer
//           ein String – auch wenn die Eingabe Unsinn war.
//
// Bereinigen ersetzt also KEINE Prüfung. Meist ist es besser, eine falsche
// Eingabe abzulehnen (und eine Fehlermeldung zu zeigen), als sie stillschweigend
// zu "reparieren".

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

require_once __DIR__ . '/helpers.php';

// =====================================================
// 1. Dieselbe Eingabe: validieren vs. bereinigen
// =====================================================

echo "--- 1. VALIDATE_INT vs. SANITIZE_NUMBER_INT ---" . PHP_EOL;

foreach (['42', '12abc', '4.9', 'a1b2c3'] as $input) {
    $validated = filter_var($input, FILTER_VALIDATE_INT);
    $sanitized = filter_var($input, FILTER_SANITIZE_NUMBER_INT);

    echo str_pad("'" . $input . "'", 9)
        . ' VALIDATE: ' . str_pad(describeFilterResult($validated), 20)
        . ' SANITIZE: ' . var_export($sanitized, true)
        . PHP_EOL;
}

// Erwartete Ausgabe:
// '42'      VALIDATE: gültig → int 42   SANITIZE: '42'
// '12abc'   VALIDATE: false → ungültig  SANITIZE: '12'
// '4.9'     VALIDATE: false → ungültig  SANITIZE: '49'
// 'a1b2c3'  VALIDATE: false → ungültig  SANITIZE: '123'
// (Die Spalten sind nicht ganz bündig: str_pad() zählt Bytes, und "ü" und
//  "→" belegen in UTF-8 mehrere Bytes.)
//
// Frage: Aus "4.9" macht SANITIZE "49". Warum ist das bei einer Punktzahl
// gefährlich? Was ist besser: ablehnen oder reparieren?

// =====================================================
// 2. Sonderzeichen für HTML kodieren
// =====================================================

echo PHP_EOL . "--- 2. SANITIZE_SPECIAL_CHARS ---" . PHP_EOL;

$comment = '<b>Toll</b> & "super"';

// FILTER_SANITIZE_SPECIAL_CHARS kodiert < > & " ähnlich wie htmlspecialchars().
// FILTER_SANITIZE_FULL_SPECIAL_CHARS entspricht htmlspecialchars() mit ENT_QUOTES.
echo filter_var($comment, FILTER_SANITIZE_SPECIAL_CHARS) . PHP_EOL;
echo filter_var($comment, FILTER_SANITIZE_FULL_SPECIAL_CHARS) . PHP_EOL;
echo htmlspecialchars($comment) . PHP_EOL;

// Erwartete Ausgabe:
// &#60;b&#62;Toll&#60;/b&#62; &#38; &#34;super&#34;
// &lt;b&gt;Toll&lt;/b&gt; &amp; &quot;super&quot;
// &lt;b&gt;Toll&lt;/b&gt; &amp; &quot;super&quot;

// Warum kodiert man trotzdem lieber erst bei der AUSGABE mit htmlspecialchars()?
//   - Der Wert ist danach nur noch für HTML geeignet. In einer Textdatei,
//     einer E-Mail oder einer JSON-Antwort stünde plötzlich "&lt;b&gt;".
//   - Wer später bei der Ausgabe noch einmal htmlspecialchars() aufruft,
//     erhält doppelt kodierten Text: "&amp;lt;b&amp;gt;".
//   - Für andere Ausgabe-Orte (URL, JavaScript, SQL) passt die HTML-Kodierung
//     gar nicht. Bereinigung macht einen Wert also NICHT "überall sicher".

// =====================================================
// 3. FILTER_UNSAFE_RAW
// =====================================================

echo PHP_EOL . "--- 3. FILTER_UNSAFE_RAW ---" . PHP_EOL;

// FILTER_UNSAFE_RAW verändert nichts. Er ist der Standardfilter, wenn man
// keinen angibt. Nützlich, wenn man den Rohwert z. B. zum Wiederbefüllen
// eines Formulars braucht. Der Name erinnert daran: Dieser Wert ist UNGEPRÜFT.
var_dump(filter_var($comment, FILTER_UNSAFE_RAW));

// Erwartete Ausgabe:
// string(21) "<b>Toll</b> & "super""

// =====================================================
// 4. Veraltete Filter
// =====================================================

// In älteren Anleitungen findest du FILTER_SANITIZE_STRING bzw.
// FILTER_SANITIZE_MAGIC_QUOTES. Beide sind veraltet bzw. entfernt:
//   - FILTER_SANITIZE_STRING ist seit PHP 8.1 "deprecated" (PHP gibt eine
//     Deprecated-Meldung aus). Ersatz: htmlspecialchars() bei der Ausgabe.
//   - FILTER_SANITIZE_MAGIC_QUOTES wurde in PHP 8.0 entfernt.
// Verwende sie nicht.
//
// Probiere aus (erzeugt absichtlich eine Deprecated-Meldung):
// Entferne die beiden // vor der nächsten Zeile, führe das Skript aus und
// kommentiere sie danach wieder aus.
// var_dump(filter_var($comment, FILTER_SANITIZE_STRING));

// =====================================================
// 5. E-Mail bereinigen vs. prüfen
// =====================================================

echo PHP_EOL . "--- 5. SANITIZE_EMAIL ---" . PHP_EOL;

$messyEmail = ' linus (at) example.org ';
$sanitizedEmail = filter_var($messyEmail, FILTER_SANITIZE_EMAIL);

echo "Bereinigt: '" . $sanitizedEmail . "'" . PHP_EOL;
echo "Danach gültig? " . describeFilterResult(filter_var($sanitizedEmail, FILTER_VALIDATE_EMAIL)) . PHP_EOL;

// Erwartete Ausgabe:
// Bereinigt: 'linusatexample.org'
// Danach gültig? false → ungültig
//
// Die Bereinigung hat Leerzeichen und Klammern entfernt – aus der Eingabe ist
// trotzdem keine gültige Adresse geworden. Prüfen musst du immer zusätzlich.
