<?php
/*
 * Hilfsskript für die HTTP-Übungen 3 und 4.
 *
 * Dieses Skript zeigt an, was beim Server angekommen ist: Methode, Pfad,
 * Query-Parameter, Header und Body. Du musst den Code jetzt noch nicht
 * verstehen. Nach Modul 5 kannst du ihn aber vollständig lesen.
 *
 * Aufruf (Server im Ordner sessionExercise/session-02 gestartet):
 *   http://localhost:8000/module-04-http/request-info.php?kurs=web
 */

// Die Antwort ist reiner Text. Der Browser stellt sie deshalb unverändert dar.
header('Content-Type: text/plain; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'] ?? 'unbekannt';
$target = $_SERVER['REQUEST_URI'] ?? '';
$protocol = $_SERVER['SERVER_PROTOCOL'] ?? '';

echo "=== Request-Zeile ===\n";
echo "$method $target $protocol\n\n";

echo "=== Request-Header ===\n";
$headers = function_exists('getallheaders') ? getallheaders() : [];
foreach ($headers as $name => $value) {
    echo "$name: $value\n";
}
echo "\n";

echo "=== Query-Parameter (\$_GET) ===\n";
echo $_GET === [] ? "(keine)\n" : print_r($_GET, true);
echo "\n";

echo "=== Body ===\n";
$body = file_get_contents('php://input');
echo $body === '' ? "(leer)\n" : $body . "\n";
echo "\n";

echo "=== Formulardaten aus dem Body (\$_POST) ===\n";
echo $_POST === [] ? "(keine)\n" : print_r($_POST, true);
