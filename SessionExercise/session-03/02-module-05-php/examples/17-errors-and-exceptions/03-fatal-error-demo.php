<?php

// =====================================================
// Thema: Ein nicht gefangener Fehler beendet das Skript
// Folien: Modul 5, Folie 43
// =====================================================
//
// ACHTUNG: Dieses Beispiel bricht ABSICHTLICH mit einem fatalen Fehler ab.
// Es ist deshalb eine eigene Datei.
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/17-errors-and-exceptions/03-fatal-error-demo.php

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

register_shutdown_function(function (): void {
    $error = error_get_last();
    if ($error !== null && $error['type'] === E_ERROR) {
        echo "\nShutdown-Funktion: fataler Fehler erkannt.\n";
        echo "Hier könnte man den Fehler protokollieren und eine freundliche\n";
        echo "Fehlerseite anzeigen. Fortsetzen lässt sich das Skript nicht.\n";
    }
});

function calculateGrade(int $points): string
{
    return $points >= 50 ? 'Bestanden' : 'Nicht bestanden';
}

echo "1. " . calculateGrade(70) . "\n";

// Ein Error, der NICHT mit try/catch gefangen wird:
// calculateGrade() erwartet int, bekommt aber einen nicht-numerischen String.
echo "2. " . calculateGrade('siebzig') . "\n";

echo "3. Diese Zeile wird nie ausgegeben.\n";

/*
 * Erwartete Ausgabe (gekürzt):
 *
 *   1. Bestanden
 *   Fatal error: Uncaught TypeError: calculateGrade(): Argument #1 ($points)
 *   must be of type int, string given ...
 *
 *   Shutdown-Funktion: fataler Fehler erkannt.
 *   ...
 *
 * Probiere aus:
 * Setze die Zeile mit 'siebzig' in einen try-Block mit catch (TypeError $e)
 * und gib $e->getMessage() aus. Jetzt läuft das Skript bis Zeile 3 weiter,
 * und die Shutdown-Funktion meldet keinen fatalen Fehler mehr.
 */
