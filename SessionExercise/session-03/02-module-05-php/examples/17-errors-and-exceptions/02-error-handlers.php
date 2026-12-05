<?php

// =====================================================
// Thema: Warnungen in Exceptions umwandeln – set_error_handler,
//        ErrorException, register_shutdown_function
// Folien: Modul 5, Folie 43
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/17-errors-and-exceptions/02-error-handlers.php
//
// Problem: Viele PHP-Funktionen werfen keine Exception, sondern geben
// nur eine Warnung aus und machen weiter (z. B. fehlender Array-Schlüssel,
// fopen() auf eine fehlende Datei). Eine Warnung kann man nicht mit
// try/catch fangen.
//
// Lösung von Folie 43: Ein eigener Error-Handler wandelt jede Warnung in
// eine ErrorException um. Die kann man dann ganz normal fangen.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Ohne Handler: Warnung, Skript läuft weiter
// =====================================================
//
// $student = ['name' => 'Anna'];
// echo $student['email'];
//   → Warning: Undefined array key "email"
//   → danach geht es einfach weiter, mit null als Wert
//
// (Hier nur als Kommentar, damit diese Datei ohne Warnungen läuft.)

// =====================================================
// 2. Eigener Error-Handler
// =====================================================

echo "--- 1. set_error_handler ---\n";

// Der Handler bekommt Schweregrad, Meldung, Datei und Zeile.
// Er wirft eine ErrorException mit genau diesen Informationen.
// (Auf Folie 43 fehlt vor errorHandler das Wort function.)
function errorHandler(int $errLevel, string $errMsg, string $errFile, int $errLine): bool
{
    throw new ErrorException($errMsg, 0, $errLevel, $errFile, $errLine);
}

// Ab jetzt ruft PHP bei jeder Warnung/Notice errorHandler() auf.
set_error_handler('errorHandler');

$student = ['name' => 'Anna'];

try {
    echo $student['email'];      // Warnung → wird zur ErrorException
    echo "Wird nicht erreicht.\n";
} catch (ErrorException $e) {
    echo 'Gefangen: ' . $e->getMessage() . "\n";
    echo 'In Zeile: ' . $e->getLine() . "\n";
}

// Erwartete Ausgabe:
// Gefangen: Undefined array key "email"
// In Zeile: (Zeilennummer der echo-Zeile oben)

// Auch die Warnung von fopen() lässt sich so fangen:
try {
    $handle = fopen(__DIR__ . '/does-not-exist.txt', 'r');
} catch (ErrorException $e) {
    echo 'Datei-Fehler gefangen: ' . (str_contains($e->getMessage(), 'Failed to open stream') ? 'Failed to open stream' : $e->getMessage()) . "\n";
}

// Den vorherigen Zustand wiederherstellen (Warnungen wieder normal):
restore_error_handler();

// Wann ist das sinnvoll?
// - In Tests: Jede Warnung soll als Fehler auffallen. Genau das macht
//   tests/test-helpers.php in dieser Sitzung.
// - In Anwendungen: An EINER Stelle entscheiden, wie Fehler behandelt
//   werden, statt Warnungen zu übersehen.

// =====================================================
// 3. register_shutdown_function
// =====================================================

echo "\n--- 2. register_shutdown_function ---\n";

// Eine Shutdown-Funktion läuft, wenn das Skript endet – normal ODER
// wegen eines fatalen Fehlers. Mit error_get_last() kann sie prüfen, ob
// ein schwerer Fehler die Ursache war.
//
// Folie 43: "Fatal-Errors (nicht alle!) können oftmals abgefangen werden."
// Genauer:
// - Viele frühere Fatal Errors sind seit PHP 7 Error-Objekte (TypeError,
//   Aufruf einer unbekannten Funktion ...). Die fängt man mit try/catch.
// - Echte fatale Fehler (z. B. Speicher voll, Zeitlimit überschritten)
//   kann man NICHT fangen. Die Shutdown-Funktion kann dann nur noch
//   aufräumen oder eine Meldung protokollieren – das Skript ist trotzdem
//   beendet.
// - Parse Errors (Syntaxfehler) in der Datei selbst verhindern, dass
//   überhaupt Code läuft, also auch die Registrierung.

register_shutdown_function(function (): void {
    $error = error_get_last();
    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];

    if ($error !== null && in_array($error['type'], $fatalTypes, true)) {
        echo "Shutdown: Skript wegen eines fatalen Fehlers beendet.\n";
        return;
    }
    echo "Shutdown: Skript normal beendet.\n";
});

echo "Letzte Zeile des Skripts.\n";

// Erwartete Ausgabe am Ende:
// Letzte Zeile des Skripts.
// Shutdown: Skript normal beendet.
//
// Wie es bei einem fatalen Fehler aussieht, zeigt 03-fatal-error-demo.php.

// Frage:
// Warum steht "Shutdown: ..." NACH "Letzte Zeile des Skripts."?
