<?php
/*
 * Optionale Übung 8a: isset(), empty() und ??
 *
 * Ausführen: php isset-empty-null.php
 *
 * Diese drei Werkzeuge brauchst du ständig, sobald Daten aus Formularen kommen.
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$formData = [
    'name' => 'Linus',
    'comment' => '',
    'age' => '0',
    'newsletter' => null,
];

// isset(): Existiert die Variable bzw. der Schlüssel UND ist der Wert nicht null?
// empty(): Fehlt der Wert ODER ist er "falsy" ('', '0', 0, null, false, [])?

echo "Schlüssel    | isset | empty\n";
echo "-------------|-------|------\n";
foreach (['name', 'comment', 'age', 'newsletter', 'email'] as $key) {
    $isSet = isset($formData[$key]) ? 'true ' : 'false';
    $isEmpty = empty($formData[$key]) ? 'true' : 'false';
    echo str_pad($key, 12) . " | $isSet | $isEmpty\n";
}

// Frage: Warum ist empty() bei 'age' => '0' gefährlich? Welches Alter wäre betroffen?

echo "\n--- Null-Coalescing-Operator ?? ---\n";
// $a ?? $b  bedeutet: isset($a) ? $a : $b
echo ($formData['name'] ?? 'Gast') . "\n";
echo ($formData['email'] ?? 'keine Angabe') . "\n";
echo ($formData['newsletter'] ?? 'nein') . "\n";

// Vorhersage: Was gibt die nächste Zeile aus? ('' ist nicht null!)
echo '[' . ($formData['comment'] ?? 'kein Kommentar') . "]\n";

// Zuweisung mit ??= (nur setzen, wenn noch nicht gesetzt)
$formData['language'] ??= 'de';
echo $formData['language'] . "\n";

// TODO: Lies $formData['city'] mit ?? und dem Standardwert 'Aachen' und gib ihn aus.
