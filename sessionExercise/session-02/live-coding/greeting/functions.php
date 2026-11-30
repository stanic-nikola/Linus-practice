<?php
/*
 * Live Coding: Begrüßung – Funktionen
 *
 * Wichtig: Alles, was aus $_GET oder $_POST kommt, ist eine Benutzereingabe.
 * Der Wert kann fehlen, leer sein oder sogar ein Array sein (z. B. bei ?name[]=x).
 */

/**
 * Liest den Namen aus den Formulardaten ($_GET oder $_POST).
 *
 * Gibt den bereinigten Namen zurück (ohne Leerzeichen am Anfang und Ende)
 * oder null, wenn kein brauchbarer Name übergeben wurde:
 *   - Schlüssel 'name' fehlt               → null
 *   - Wert ist leer oder nur Leerzeichen   → null
 *   - Wert ist kein String (z. B. Array)   → null
 */
function readName(array $formData): ?string
{
    // TODO 1: Wert mit ?? lesen, damit ein fehlender Schlüssel keine Warnung auslöst.

    // TODO 2: Mit is_string() prüfen, ob wirklich ein String angekommen ist.

    // TODO 3: Mit trim() Leerzeichen entfernen und prüfen, ob noch etwas übrig ist.

    return null;
}

/**
 * Erzeugt den Begrüßungstext.
 *   readName() liefert 'Linus' → "Hallo, Linus!"
 *   readName() liefert null    → "Hallo, Gast!"
 *
 * Achtung: Diese Funktion gibt reinen Text zurück. Das Escapen für HTML
 * (htmlspecialchars) passiert erst bei der Ausgabe in index.php.
 */
function buildGreeting(?string $name): string
{
    // TODO 4: Begrüßung mit Namen oder Standardbegrüßung zurückgeben.
    return '';
}
