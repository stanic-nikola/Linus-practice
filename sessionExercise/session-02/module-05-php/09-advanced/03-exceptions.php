<?php
/*
 * Optionaler Ausblick 9c: Exceptions und Fehlerbehandlung
 *
 * Ausführen: php 03-exceptions.php
 *
 * Eine Exception unterbricht den normalen Ablauf. Sie "fliegt" so lange nach oben,
 * bis ein passender catch-Block sie auffängt. Ohne catch bricht das Skript ab.
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

function calculatePassRate(int $passed, int $total): float
{
    if ($total <= 0) {
        // Eigene Exception werfen: ungültige Eingabe
        throw new InvalidArgumentException('Die Gesamtzahl muss größer als 0 sein.');
    }
    return $passed / $total * 100;
}

try {
    echo calculatePassRate(3, 4) . " %\n";
    echo calculatePassRate(1, 0) . " %\n"; // wirft eine Exception
    echo "Diese Zeile wird nie erreicht.\n";
} catch (InvalidArgumentException $exception) {
    echo 'Fehler: ' . $exception->getMessage() . "\n";
} finally {
    echo "finally läuft immer, mit oder ohne Fehler.\n";
}

// PHP selbst wirft in PHP 8 viele Fehler als "Error"-Objekte, z. B.:
try {
    echo intdiv(10, 0);
} catch (DivisionByZeroError $error) {
    echo 'PHP-Fehler: ' . $error->getMessage() . "\n";
}

try {
    echo strlen(); // Pflichtparameter fehlt
} catch (ArgumentCountError $error) {
    echo 'PHP-Fehler: ' . get_class($error) . "\n";
}

// Exception und Error haben das gemeinsame Interface Throwable:
// catch (Throwable $t) fängt beides. Nutze das sparsam, z. B. ganz außen in einer Anwendung.

// Frage: Wann ist es besser, eine Exception zu werfen, als einfach 0 zurückzugeben?

// TODO: Schreibe eine Funktion parsePoints(string $input): int, die eine
//       InvalidArgumentException wirft, wenn $input keine Zahl zwischen 0 und 100 ist.
//       Tipp: is_numeric(). Teste sie mit '85', '150' und 'abc' in einem try/catch.
