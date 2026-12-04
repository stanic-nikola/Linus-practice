<?php
/*
 * Router für den PHP-Entwicklungsserver (nur für die lokale Entwicklung).
 *
 * Starten (im Ordner sessionExercise/session-03):
 *
 *   php -S localhost:8000 router.php
 *
 * Wozu? Ohne Router liefert "php -S" JEDE Datei im Ordner aus, also auch
 * Übungsdaten (data/), Testdateien (tests/) und versteckte Dateien (.gitignore).
 * Dieser Router sperrt solche Pfade mit "403 Forbidden".
 *
 * Für alle anderen Anfragen gibt der Router false zurück. Das bedeutet für den
 * eingebauten Server: "Mach normal weiter" – PHP-Dateien werden ausgeführt,
 * HTML-, CSS- und Bilddateien unverändert ausgeliefert.
 *
 * Ein echter Webserver (Apache, nginx) löst das anders: Dort liegen private
 * Dateien einfach AUSSERHALB des Document Roots.
 */

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$segments = explode('/', trim($path, '/'));

foreach ($segments as $segment) {
    $isHidden = str_starts_with($segment, '.');
    $isPrivateFolder = in_array($segment, ['data', 'tests'], true);

    if ($isHidden || $isPrivateFolder) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        echo "403 Forbidden: Dieser Pfad wird vom Entwicklungsserver nicht ausgeliefert.\n";
        return true;
    }
}

return false;
