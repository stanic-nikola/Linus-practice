<?php
/*
 * Minimale Test-Hilfsfunktionen ohne externe Abhängigkeiten.
 * Du musst diese Datei nicht verändern.
 */

$testResults = ['passed' => 0, 'failed' => 0];

// Warnungen und Hinweise (z. B. "Undefined array key") gelten in Tests als Fehler.
set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

/**
 * Führt einen Test aus und vergleicht das Ergebnis strikt (===) mit dem erwarteten Wert.
 * Floats werden mit einer kleinen Toleranz verglichen.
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
        $actual = get_class($error) . ': ' . $error->getMessage();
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
    echo '           erhalten: ' . (is_string($actual) && str_contains($actual, 'Error') ? $actual : var_export($actual, true)) . "\n";
}

/**
 * Prüft, ob eine Bedingung über die gerenderte Seite zutrifft.
 */
function checkTrue(string $description, callable $test): void
{
    check($description, $test, true);
}

/**
 * Führt eine PHP-Seite aus, als käme ein HTTP-Request, und liefert das erzeugte HTML.
 * $formData wird sowohl in $_GET als auch in $_POST gesetzt, damit der Test
 * vor und nach der Umstellung von GET auf POST funktioniert.
 */
function renderPage(string $file, array $formData = []): string
{
    $_GET = $formData;
    $_POST = $formData;
    $_SERVER['REQUEST_METHOD'] = $formData === [] ? 'GET' : 'POST';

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
    echo "\n{$testResults['passed']} von $total Tests bestanden.\n";
    exit($testResults['failed'] === 0 ? 0 : 1);
}
