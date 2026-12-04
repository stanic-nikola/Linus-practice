<?php

// =====================================================
// Modul 6 · Block 6.6 · Hilfsfunktion für die Lernbeispiele
// =====================================================

// Wird von den Beispielen in diesem Ordner mit require_once geladen.
// Gibt selbst nichts aus.

/**
 * Beschreibt das Ergebnis einer filter-Funktion in Worten.
 *
 * filter_input() und filter_var() liefern genau eine von drei Möglichkeiten:
 *   null   → der Parameter fehlt (nur bei filter_input())
 *   false  → der Parameter ist da, aber ungültig
 *   sonst  → der gültige, bereits umgewandelte Wert (z. B. int(0))
 *
 * Die Reihenfolge der Prüfungen ist wichtig, und sie MUSS strikt (===) sein.
 */
function describeFilterResult(mixed $result): string
{
    if ($result === null) {
        return 'null  → Parameter fehlt';
    }

    if ($result === false) {
        return 'false → ungültig';
    }

    // var_export() zeigt den Wert mit Typ-typischer Schreibweise:
    // 0 (int), 1.5 (float), 'text' (string)
    return 'gültig → ' . get_debug_type($result) . ' ' . var_export($result, true);
}
