<?php

// =====================================================
// Thema: Exceptions – try, catch, throw, eigene Exception-Klassen
// Folien: Modul 5, Folie 42
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/17-errors-and-exceptions/01-exceptions.php
//
// Exceptions funktionieren wie in Java: Eine Funktion "wirft" (throw) ein
// Objekt, wenn sie ihre Aufgabe nicht erfüllen kann. Der Aufrufer "fängt"
// (catch) es und entscheidet, was passieren soll.
// Unterschied zu Java: PHP kennt keine "checked exceptions". Man muss
// Exceptions nicht mit throws in der Signatur ankündigen.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Warnung, Error, Exception – was ist was?
// =====================================================
//
// Warnung (Warning, Notice, Deprecated):
//   PHP meldet ein Problem, das Skript läuft WEITER.
//   Beispiel: Zugriff auf einen fehlenden Array-Schlüssel.
//
// Error (Klasse Error und Unterklassen, seit PHP 7):
//   Ein Programmierfehler, den PHP selbst erkennt. Ohne catch bricht das
//   Skript ab. Beispiele: TypeError, DivisionByZeroError, Aufruf einer
//   nicht existierenden Funktion.
//
// Exception (Klasse Exception und Unterklassen):
//   Ein erwartbarer Fehlerfall, den DEIN Code meldet, z. B. eine ungültige
//   Eingabe. Ohne catch bricht das Skript ebenfalls ab.
//
// Beide implementieren das Interface Throwable:
//
//   Throwable
//   ├── Error
//   │   ├── TypeError
//   │   ├── ValueError
//   │   └── ArithmeticError
//   │       └── DivisionByZeroError
//   └── Exception
//       ├── ErrorException
//       ├── RuntimeException
//       └── LogicException
//           └── InvalidArgumentException

// =====================================================
// 2. throw und try/catch
// =====================================================

echo "--- 1. try/catch ---\n";

function validatePoints(int $points): int
{
    if ($points < 0 || $points > 100) {
        // throw beendet die Funktion sofort – wie return, nur für Fehler.
        // InvalidArgumentException ist die passende eingebaute Klasse für
        // "ungültiges Argument".
        throw new InvalidArgumentException("Ungültige Punktzahl: $points (erlaubt: 0–100)");
    }
    return $points;
}

foreach ([85, 0, 120, -5] as $input) {
    try {
        $valid = validatePoints($input);
        echo "OK: $valid Punkte\n";
    } catch (InvalidArgumentException $e) {
        // $e ist das geworfene Objekt. getMessage() liefert den Text.
        echo 'Fehler: ' . $e->getMessage() . "\n";
    }
}

// Erwartete Ausgabe:
// OK: 85 Punkte
// OK: 0 Punkte
// Fehler: Ungültige Punktzahl: 120 (erlaubt: 0–100)
// Fehler: Ungültige Punktzahl: -5 (erlaubt: 0–100)
//
// Der Ablauf springt bei throw direkt in den passenden catch-Block.
// Die Zeile echo "OK: ..." wird übersprungen.

// =====================================================
// 3. Division durch 0 und Error abfangen
// =====================================================

echo "\n--- 2. Division durch 0 ---\n";

function calculateAverage(array $numbers): float
{
    // intdiv(1, 0) oder 1 / 0 werfen in PHP 8 einen DivisionByZeroError.
    // Wir verhindern ihn lieber vorher mit einer eigenen, klaren Meldung.
    if (count($numbers) === 0) {
        throw new InvalidArgumentException('Durchschnitt einer leeren Liste ist nicht definiert.');
    }
    return array_sum($numbers) / count($numbers);
}

try {
    echo calculateAverage([85, 92, 40, 65]) . "\n"; // 70.5
    echo calculateAverage([]) . "\n";               // wirft
    echo "Diese Zeile wird nicht erreicht.\n";
} catch (InvalidArgumentException $e) {
    echo 'Fehler: ' . $e->getMessage() . "\n";
}

// Auch Errors von PHP lassen sich fangen:
try {
    echo intdiv(10, 0);
} catch (DivisionByZeroError $e) {
    echo get_class($e) . ': ' . $e->getMessage() . "\n";
}

// =====================================================
// 4. Mehrere catch-Blöcke, Throwable, finally
// =====================================================

echo "\n--- 3. Mehrere catch, finally ---\n";

function parsePoints(string $input): int
{
    if (!is_numeric($input)) {
        throw new InvalidArgumentException("'$input' ist keine Zahl.");
    }
    return validatePoints((int) $input);
}

foreach (['75', 'abc', '150'] as $input) {
    try {
        echo 'Ergebnis: ' . parsePoints($input) . "\n";
    } catch (InvalidArgumentException $e) {
        // Spezifische Klassen zuerst, allgemeine danach – wie in Java.
        echo 'Eingabefehler: ' . $e->getMessage() . "\n";
    } catch (Throwable $e) {
        // Throwable fängt ALLES: jede Exception und jeden Error.
        // Sinnvoll als letztes Sicherheitsnetz, z. B. für eine
        // "Es ist ein Fehler aufgetreten"-Seite.
        echo 'Unerwartet: ' . $e->getMessage() . "\n";
    } finally {
        // finally läuft IMMER, egal ob ein Fehler auftrat oder nicht.
        // Typisch: Datei schließen, aufräumen.
        echo "  (geprüft: $input)\n";
    }
}

// =====================================================
// 5. Eigene Exception-Klassen (Folie 42)
// =====================================================

echo "\n--- 4. Eigene Exception ---\n";

// Eigene Klassen machen Fehlerarten unterscheidbar. Man erbt von
// Exception (oder einer Unterklasse). Mehr braucht es oft nicht.
class InvalidPointsException extends InvalidArgumentException
{
    // Optional: Zusatzinformationen speichern.
    public function __construct(private int $points)
    {
        parent::__construct("Punktzahl $points liegt nicht zwischen 0 und 100.");
    }

    public function getPoints(): int
    {
        return $this->points;
    }
}

function setExamPoints(int $points): int
{
    if ($points < 0 || $points > 100) {
        throw new InvalidPointsException($points);
    }
    return $points;
}

try {
    setExamPoints(101);
} catch (InvalidPointsException $e) {
    echo $e->getMessage() . "\n";
    echo 'Gespeicherter Wert: ' . $e->getPoints() . "\n";
}

// Weil InvalidPointsException von InvalidArgumentException erbt, fängt
// auch catch (InvalidArgumentException $e) diesen Fehler.

// Hinweis zu Folie 42: "Die meisten PHP-Funktionen werfen im Fehlerfall
// leider keine Exceptions." Das gilt weiterhin für viele ältere
// Funktionen (z. B. fopen liefert false + Warnung). Wie man solche
// Warnungen in Exceptions umwandelt, zeigt 02-error-handlers.php.

// Frage:
// Was passiert, wenn validatePoints(120) OHNE try/catch aufgerufen wird?

// Probiere aus:
// Rufe außerhalb jedes try-Blocks setExamPoints(-1) auf und lies die
// Meldung "Uncaught InvalidPointsException". Entferne die Zeile danach.
