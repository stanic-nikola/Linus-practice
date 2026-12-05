<?php

// =====================================================
// Modul 6 · Block 6.5 · Validierungsfunktionen (fertig implementiert)
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 13
// =====================================================

// Diese Datei wird von allen Beispielen in diesem Ordner mit require_once
// geladen. Sie gibt selbst nichts aus.
//
// Prinzip: Jede Funktion bekommt einen Rohwert aus $_POST (oder null, wenn das
// Feld fehlt) und liefert:
//   - null              → alles in Ordnung
//   - einen Fehlertext  → das stimmt nicht
//
// Der Parametertyp ist "mixed", weil aus $_POST alles kommen kann:
// null (Feld fehlt), ein String oder sogar ein Array (name="points[]").
//
// Bewusst verwenden wir hier noch KEINE filter-Funktionen. Erst wenn man die
// Prüfungen einmal selbst geschrieben hat, versteht man, was filter_var() in
// Block 6.6 für einen erledigt.

const NAME_MIN_LENGTH = 2;
const NAME_MAX_LENGTH = 50;
const POINTS_MIN = 0;
const POINTS_MAX = 100;

/**
 * Name: Pflichtfeld, 2 bis 50 Zeichen (nach trim).
 */
function validateName(mixed $value): ?string
{
    // Kein String? Dann fehlt das Feld (null) oder es wurde manipuliert (Array).
    if (!is_string($value) || trim($value) === '') {
        return 'Bitte gib deinen Namen ein.';
    }

    // strlen() zählt BYTES. "Jörg" hat 4 Zeichen, aber 5 Bytes (ö = 2 Bytes in UTF-8).
    // Für eine grobe Längenprüfung reicht das hier. Exakt zählt mb_strlen()
    // aus der Erweiterung mbstring.
    $length = strlen(trim($value));

    if ($length < NAME_MIN_LENGTH || $length > NAME_MAX_LENGTH) {
        return 'Der Name muss zwischen ' . NAME_MIN_LENGTH . ' und ' . NAME_MAX_LENGTH . ' Zeichen lang sein.';
    }

    return null;
}

/**
 * E-Mail: Pflichtfeld, sehr vereinfachte Prüfung "von Hand".
 *
 * Geprüft wird nur: genau ein @, davor etwas, danach ein Punkt, keine Leerzeichen.
 * In Block 6.6 ersetzen wir das durch filter_var(..., FILTER_VALIDATE_EMAIL).
 */
function validateEmailManually(mixed $value): ?string
{
    if (!is_string($value) || trim($value) === '') {
        return 'Bitte gib deine E-Mail-Adresse ein.';
    }

    $email = trim($value);

    // explode('@', ...) zerlegt am @. Genau ein @ bedeutet: genau zwei Teile.
    $parts = explode('@', $email);

    $hasExactlyOneAt = count($parts) === 2;
    $hasNoSpaces = !str_contains($email, ' ');
    $hasLocalPart = $hasExactlyOneAt && $parts[0] !== '';
    $domainHasDot = $hasExactlyOneAt && str_contains(trim($parts[1], '.'), '.');

    if (!$hasExactlyOneAt || !$hasNoSpaces || !$hasLocalPart || !$domainHasDot) {
        return 'Bitte gib eine gültige E-Mail-Adresse ein (z. B. linus@example.org).';
    }

    return null;
}

/**
 * Punkte: Pflichtfeld, ganze Zahl von 0 bis 100. 0 ist GÜLTIG!
 */
function validatePoints(mixed $value): ?string
{
    // Wichtig: NICHT mit empty() prüfen! empty('0') ist true – damit würde
    // jemand mit 0 Punkten fälschlich "Bitte Punkte eingeben" sehen.
    if (!is_string($value) || trim($value) === '') {
        return 'Bitte gib die Punktzahl ein.';
    }

    $points = trim($value);

    // ctype_digit() ist true, wenn der String NUR aus Ziffern 0–9 besteht.
    // Damit fallen "12abc", "-5", "4.5" und "1e2" heraus.
    if (!ctype_digit($points)) {
        return 'Die Punktzahl muss eine ganze Zahl sein.';
    }

    // Erst JETZT, nach der Prüfung, ist der Cast nach int sicher.
    $number = (int) $points;

    if ($number < POINTS_MIN || $number > POINTS_MAX) {
        return 'Die Punktzahl muss zwischen ' . POINTS_MIN . ' und ' . POINTS_MAX . ' liegen.';
    }

    return null;
}

/**
 * Prüft das ganze Formular und liefert ein Array mit Fehlermeldungen.
 * Schlüssel = Feldname. Ein leeres Array bedeutet: alles gültig.
 *
 * Beispiel: ['email' => 'Bitte gib deine E-Mail-Adresse ein.']
 */
function validateExamForm(array $input): array
{
    $errors = [];

    // ?? null: Fehlende Felder werden zu null – ohne Warnung.
    $checks = [
        'name' => validateName($input['name'] ?? null),
        'email' => validateEmailManually($input['email'] ?? null),
        'points' => validatePoints($input['points'] ?? null),
    ];

    foreach ($checks as $field => $error) {
        if ($error !== null) {
            $errors[$field] = $error;
        }
    }

    return $errors;
}

// =====================================================
// Hilfsfunktionen für die Anzeige
// =====================================================

/**
 * Liefert den bisherigen Wert eines Feldes zum Wiederbefüllen des Formulars.
 * Arrays oder fehlende Felder ergeben einen leeren String.
 *
 * Achtung: Der Rückgabewert ist NICHT escaped. Bei der Ausgabe im HTML
 * immer htmlspecialchars() verwenden.
 */
function oldValue(array $input, string $field): string
{
    $value = $input[$field] ?? '';
    return is_string($value) ? $value : '';
}

/**
 * Beschreibt einen Rohwert für die Anzeige: Typ, Inhalt und Länge (in Bytes).
 */
function describeRawValue(mixed $value): string
{
    if ($value === null) {
        return 'Feld fehlt (null)';
    }
    if (is_array($value)) {
        return 'Array! ' . var_export($value, true);
    }
    return 'String "' . $value . '" mit ' . strlen($value) . ' Zeichen';
}
