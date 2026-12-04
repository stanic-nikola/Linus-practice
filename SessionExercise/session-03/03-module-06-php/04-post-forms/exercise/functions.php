<?php
/*
 * Übung 6.4: Workshop-Anmeldung per POST – Funktionen
 *
 * Setze die Funktionen um. index.php verwendet sie, die Tests in
 * ../tests/run-tests.php prüfen sie.
 *
 * Regeln:
 *   - Keine Warnungen bei fehlenden Feldern oder Arrays statt Strings.
 *   - Funktionen geben ihr Ergebnis mit return zurück (kein echo).
 *
 * Hilfreich: ../helpers.php und ../01-contact-form.php
 */

/**
 * Prüft, ob ein Request die Methode POST hat.
 *
 * $server ist ein Array wie $_SERVER. Fehlt 'REQUEST_METHOD' (z. B. im
 * Terminal), gilt das als "kein POST".
 *
 * Beispiel: isPostMethod(['REQUEST_METHOD' => 'POST']) → true
 */
function isPostMethod(array $server): bool
{
    // TODO
    return false;
}

/**
 * Liest ein Textfeld aus einem Array wie $_POST.
 *
 * - Fehlt das Feld oder ist es kein String → ''
 * - Sonst der Wert ohne Leerzeichen am Rand (trim)
 */
function readTextField(array $input, string $key): string
{
    // TODO
    return '';
}

/**
 * Liest eine Checkbox mit value="yes".
 *
 * - true NUR, wenn der Wert exakt der String 'yes' ist
 * - fehlt das Feld (Checkbox nicht angehakt), anderer Wert oder Array → false
 */
function readCheckbox(array $input, string $key): bool
{
    // TODO
    return false;
}

/**
 * Erzeugt den Bestätigungstext (ohne HTML, das Escaping passiert in index.php).
 *
 * createRegistrationSummary('Linus', 'PHP-Grundlagen', true)
 *   → 'Linus ist für den Workshop "PHP-Grundlagen" angemeldet. Teilnahmebescheinigung: ja'
 *
 * createRegistrationSummary('Anna', 'HTTP verstehen', false)
 *   → 'Anna ist für den Workshop "HTTP verstehen" angemeldet. Teilnahmebescheinigung: nein'
 */
function createRegistrationSummary(string $name, string $workshop, bool $needsCertificate): string
{
    // TODO
    return '';
}
