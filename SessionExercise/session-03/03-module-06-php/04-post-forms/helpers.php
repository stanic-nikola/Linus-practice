<?php

// =====================================================
// Modul 6 · Block 6.4 · Hilfsfunktionen für die Lernbeispiele
// =====================================================

// Wird von den Beispielen in diesem Ordner mit require_once geladen.
// Gibt selbst nichts aus.

/**
 * Wurde die aktuelle Seite mit der Methode POST aufgerufen?
 *
 * $_SERVER['REQUEST_METHOD'] enthält die HTTP-Methode aus der Request-Line,
 * z. B. "GET" oder "POST". Im Terminal (php datei.php) gibt es keinen
 * HTTP-Request – dann fehlt der Schlüssel. ?? 'GET' verhindert die Warnung.
 */
function isPostRequest(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Liest ein Textfeld aus einem Array wie $_POST.
 *
 * Fehlt das Feld oder ist es kein String (z. B. ein Array durch name="x[]"),
 * kommt ein leerer String zurück. Sonst der Wert ohne Leerzeichen am Rand.
 */
function readTextInput(array $input, string $key): string
{
    $value = $input[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}
