<?php
/*
 * Minimale Test-Hilfsfunktionen ohne externe Abhängigkeiten (kein PHPUnit, kein Composer).
 *
 * Diese Datei wird von allen Test-Dateien in Sitzung 4 geladen.
 * Du musst sie nicht verändern.
 *
 * Warum nicht assert()? Ob assert() überhaupt etwas prüft, hängt von der
 * PHP-Konfiguration ab (zend.assertions). Die Funktion check() unten prüft
 * dagegen immer – egal, wie PHP eingestellt ist.
 */

$testResults = ['passed' => 0, 'failed' => 0, 'skipped' => 0];

// Warnungen und Hinweise (z. B. "Undefined array key") gelten in Tests als Fehler.
// Der Error-Handler wandelt sie in eine ErrorException um, die check() abfängt.
set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

/**
 * Führt einen Test aus und vergleicht das Ergebnis strikt (===) mit dem erwarteten Wert.
 * Floats werden mit einer kleinen Toleranz verglichen (0.1 + 0.2 ist nicht exakt 0.3).
 */
function check(string $description, callable $test, mixed $expected): void
{
    global $testResults;

    try {
        $actual = $test();
        $isEqual = is_float($expected) && is_float($actual)
            ? abs($expected - $actual) < 0.001
            : $actual === $expected;
    } catch (Throwable $error) {
        $actual = new RuntimeException(get_class($error) . ': ' . $error->getMessage());
        $isEqual = false;
    }

    if ($isEqual) {
        $testResults['passed']++;
        echo "  [OK]     $description\n";
        return;
    }

    $testResults['failed']++;
    echo "  [FEHLER] $description\n";
    echo '           erwartet: ' . var_export($expected, true) . "\n";
    echo '           erhalten: ' . ($actual instanceof RuntimeException ? $actual->getMessage() : var_export($actual, true)) . "\n";
}

/**
 * Prüft, ob eine Bedingung zutrifft (Kurzform für check(..., true)).
 */
function checkTrue(string $description, callable $test): void
{
    check($description, $test, true);
}

/**
 * Prüft, ob der Aufruf eine Exception (oder einen Error) einer bestimmten Klasse wirft.
 * Unterklassen zählen auch: InvalidArgumentException ist z. B. auch eine Exception.
 */
function checkThrows(string $description, callable $test, string $expectedClass): void
{
    global $testResults;

    try {
        $test();
        $result = 'keine Exception';
    } catch (Throwable $error) {
        if ($error instanceof $expectedClass) {
            $testResults['passed']++;
            echo "  [OK]     $description\n";
            return;
        }
        $result = get_class($error) . ': ' . $error->getMessage();
    }

    $testResults['failed']++;
    echo "  [FEHLER] $description\n";
    echo "           erwartet: $expectedClass\n";
    echo "           erhalten: $result\n";
}

/**
 * Markiert Tests als übersprungen, z. B. weil eine Bonus-Funktion noch nicht existiert.
 */
function skip(string $description): void
{
    global $testResults;
    $testResults['skipped']++;
    echo "  [--]     übersprungen: $description\n";
}

/**
 * Soll diese Testgruppe laufen? Ohne Argument laufen alle Gruppen.
 *
 *   php run-tests.php       → alle Gruppen
 *   php run-tests.php 05    → nur Gruppe "05"
 */
function shouldRun(string $group): bool
{
    global $argv;
    $selected = $argv[1] ?? null;
    return $selected === null || $selected === $group;
}

/**
 * Führt eine PHP-Seite aus, als käme ein HTTP-Request, und liefert das erzeugte HTML.
 *
 * Hinweis: filter_input() liest NICHT aus $_GET/$_POST, sondern direkt aus dem
 * ursprünglichen Request. Seiten, die filter_input() verwenden, lassen sich
 * deshalb so nur eingeschränkt testen (filter_input() liefert dann null).
 */
function renderPage(string $file, array $query = [], array $body = [], string $method = 'GET'): string
{
    $_GET = $query;
    $_POST = $body;
    $_SERVER['REQUEST_METHOD'] = $method;

    ob_start();
    try {
        include $file;
    } finally {
        $html = ob_get_clean();
    }
    return $html;
}

function printSection(string $title): void
{
    echo "\n$title\n";
}

function printSummary(): void
{
    global $testResults;
    $total = $testResults['passed'] + $testResults['failed'];
    echo "\n{$testResults['passed']} von $total Tests bestanden.";
    if ($testResults['skipped'] > 0) {
        echo " ({$testResults['skipped']} übersprungen)";
    }
    echo "\n";
    exit($testResults['failed'] === 0 ? 0 : 1);
}
