<?php
/*
 * Prüft alle PHP-Dateien von Sitzung 3:
 *
 *   1. Syntaxprüfung (php -l) für JEDE .php-Datei, auch Übungen mit TODOs.
 *   2. Jedes vollständige Lernbeispiel wird ausgeführt. Es darf keine
 *      Warnung, keinen Deprecated-Hinweis und keinen fatalen Fehler geben.
 *      Ausnahme: Dateien, die absichtlich einen Fehler zeigen. Bei ihnen
 *      MUSS der Fehler auftreten.
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *   php tests/check-examples.php
 *
 * Übungen werden hier nur auf Syntax geprüft. Ob sie fertig gelöst sind,
 * zeigen ihre eigenen Tests (siehe README).
 */

$root = dirname(__DIR__);

// Lernbeispiele, die absichtlich mit Warnung oder Fehler enden.
$intentionalErrors = [
    '02-module-05-php/examples/12-file-inclusion/missing-file-demo.php',
    '02-module-05-php/examples/17-errors-and-exceptions/03-fatal-error-demo.php',
];

function runPhp(array $arguments): array
{
    $command = array_merge([PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1'], $arguments);
    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);
    return [$exitCode, $output];
}

$allFiles = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    if ($file->getExtension() === 'php') {
        $allFiles[] = substr($file->getPathname(), strlen($root) + 1);
    }
}
sort($allFiles);

$failures = 0;

echo "1. Syntaxprüfung (php -l)\n";
foreach ($allFiles as $relativePath) {
    [$exitCode, $output] = runPhp(['-l', $root . '/' . $relativePath]);
    if ($exitCode !== 0) {
        $failures++;
        echo "  [FEHLER] $relativePath\n" . $output;
    }
}
echo '  ' . count($allFiles) . " Dateien geprüft.\n";

// Vollständige Lernbeispiele: alle Dateien unter examples/ in Modul 5
// (ohne eingebundene Bausteine) und die nummerierten Beispiele in den
// Lernblöcken von Modul 6 (ohne exercise/ und tests/).
$examples = array_filter($allFiles, function (string $path): bool {
    $isModule5Example = str_starts_with($path, '02-module-05-php/examples/')
        && !str_contains($path, '/lib/')
        && !str_contains($path, '/partials/');
    $isModule6Example = preg_match('#^03-module-06-php/\d\d-[^/]+/\d\d-[^/]+\.php$#', $path) === 1;
    return $isModule5Example || $isModule6Example;
});

echo "\n2. Lernbeispiele ausführen\n";
foreach ($examples as $relativePath) {
    [$exitCode, $output] = runPhp([$root . '/' . $relativePath]);
    $hasProblem = $exitCode !== 0
        || preg_match('/(Warning|Notice|Deprecated|Fatal error|Parse error):/', $output) === 1;
    $expectsProblem = in_array($relativePath, $intentionalErrors, true);

    if ($hasProblem === $expectsProblem) {
        echo '  [OK]     ' . $relativePath . ($expectsProblem ? ' (Fehler absichtlich)' : '') . "\n";
        continue;
    }

    $failures++;
    echo "  [FEHLER] $relativePath\n";
    if ($expectsProblem) {
        echo "           Hier wurde absichtlich ein Fehler erwartet, es kam aber keiner.\n";
    } else {
        foreach (explode("\n", $output) as $line) {
            if (preg_match('/(Warning|Notice|Deprecated|Fatal error|Parse error):/', $line) === 1) {
                echo '           ' . trim($line) . "\n";
            }
        }
    }
}

echo $failures === 0 ? "\nAlles in Ordnung.\n" : "\n$failures Problem(e) gefunden.\n";
exit($failures === 0 ? 0 : 1);
