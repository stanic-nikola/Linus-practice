<?php

// =====================================================
// Modul 6 · Block 6.4 · Beispiel 02
// Thema: Query-Parameter UND POST-Body im selben Request
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 10 (do.php?q=login)
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/04-post-forms/02-query-and-body.php
// =====================================================

// Auf Folie 10 steht ein Login-Formular mit
//   <form action="do.php?q=login" method="post">
//
// Das ist ein POST-Request, dessen URL TROTZDEM einen Query-String enthält.
// PHP verteilt die Daten dann auf ZWEI Arrays:
//
//   Query-String (URL)  → $_GET   (hier: q=...)
//   Body                → $_POST  (hier: die Formularfelder)
//
// Der Name $_GET ist also etwas irreführend: Er enthält die Parameter aus der
// URL – unabhängig von der HTTP-Methode.
//
// Wozu? Ein einziges Skript kann so mehrere "Aktionen" anbieten, z. B.
// ?action=subscribe und ?action=unsubscribe, während die eigentlichen Daten
// im Body stehen.
//
// Unser Beispiel: Anmeldung zu einem fiktiven Newsletter. Kein Passwort, keine
// echte Speicherung.

require_once __DIR__ . '/helpers.php';

$allowedActions = [
    'subscribe' => 'angemeldet',
    'unsubscribe' => 'abgemeldet',
];

// Aktion aus der URL ($_GET), mit Whitelist und Standardwert
$action = $_GET['action'] ?? 'subscribe';
if (!is_string($action) || !array_key_exists($action, $allowedActions)) {
    $action = 'subscribe';
}

// Daten aus dem Body ($_POST)
$nickname = readTextInput($_POST, 'nickname');
$isSubmitted = isPostRequest();
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Query-String und Body</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Newsletter (fiktiv)</h1>

      <?php if ($isSubmitted && $nickname !== ''): ?>
        <p class="success"><?= htmlspecialchars($nickname) ?> wurde <?= $allowedActions[$action] ?> (nur Anzeige, nichts gespeichert).</p>
      <?php elseif ($isSubmitted): ?>
        <p class="error">Bitte gib einen Spitznamen ein.</p>
      <?php endif; ?>

      <!-- Zwei Formulare, die an dieselbe Seite senden – mit unterschiedlichem Query-String. -->
      <form action="02-query-and-body.php?action=subscribe" method="post">
        <label for="nickname-subscribe">Spitzname</label>
        <input id="nickname-subscribe" type="text" name="nickname" />
        <button type="submit">Anmelden</button>
      </form>

      <form action="02-query-and-body.php?action=unsubscribe" method="post">
        <label for="nickname-unsubscribe">Spitzname</label>
        <input id="nickname-unsubscribe" type="text" name="nickname" />
        <button type="submit">Abmelden</button>
      </form>

      <?php if ($isSubmitted): ?>
        <h2>Was ist wo angekommen?</h2>
        <pre>Methode:  <?= htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? '') ?>

$_GET  (aus der URL):  <?= htmlspecialchars(var_export($_GET, true)) ?>

$_POST (aus dem Body): <?= htmlspecialchars(var_export($_POST, true)) ?></pre>
      <?php endif; ?>
    </main>
  </body>
</html>
<?php
/*
 * Der Request beim Klick auf "Abmelden" sieht so aus:
 *
 *   POST /03-module-06-php/04-post-forms/02-query-and-body.php?action=unsubscribe HTTP/1.1
 *   Host: localhost:8000
 *   Content-Type: application/x-www-form-urlencoded
 *   Content-Length: 14
 *
 *   nickname=Linus
 *
 * Fragen:
 * 1. Welche Werte stehen danach in $_GET und welche in $_POST?
 * 2. Was passiert, wenn du die URL mit ?action=delete aufrufst?
 * 3. Gibt es eine Superglobale, die BEIDES enthält? (Ja: $_REQUEST. Man
 *    verwendet sie selten, weil dann unklar ist, woher ein Wert stammt.)
 *
 * Mit curl:
 *   curl -d "nickname=Linus" "http://localhost:8000/03-module-06-php/04-post-forms/02-query-and-body.php?action=unsubscribe"
 */
