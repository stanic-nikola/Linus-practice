<?php
/*
 * Live Coding: Begrüßung – wie HTTP und PHP zusammenarbeiten
 *
 * Starten (im Ordner sessionExercise/session-02):  php -S localhost:8000
 * Öffnen:  http://localhost:8000/live-coding/greeting/
 *
 * Ablauf:
 *   1. Der Browser lädt die Seite mit GET (noch ohne Namen).
 *   2. Beim Absenden schickt der Browser einen neuen Request an dieselbe Seite,
 *      diesmal mit ?name=... in der URL.
 *   3. PHP liest den Wert aus $_GET und erzeugt eine neue HTML-Antwort.
 *
 * Schritt A: Mit GET umsetzen.
 * Schritt B: Formular auf POST umstellen und $_POST statt $_GET verwenden.
 *            Danach beide Varianten im Network-Tab vergleichen (siehe README).
 */

require_once __DIR__ . '/functions.php';

// TODO 5: Namen mit readName($_GET) lesen.
$name = null;

// TODO 6: Begrüßungstext mit buildGreeting() erzeugen.
$greeting = '';
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Begrüßung</title>
    <style>
      body {
        margin: 0;
        padding: 24px 16px;
        font-family: system-ui, sans-serif;
        color: #1d2a35;
        background-color: #f3f7fb;
      }

      main {
        max-width: 480px;
        margin: 0 auto;
      }

      label,
      input,
      button {
        display: block;
        margin-bottom: 12px;
      }
    </style>
  </head>
  <body>
    <main>
      <?php
      /*
       * TODO 7: Gib $greeting in der h1 aus. Verwende dabei htmlspecialchars(),
       *         damit Eingaben wie <b>Linus</b> als Text und nicht als HTML erscheinen:
       *         <?= htmlspecialchars($greeting) ?>
       */
      ?>
      <h1>Hallo!</h1>

      <!-- action="" bedeutet: an dieselbe URL schicken. TODO 8 (Schritt B): method="post" -->
      <form action="" method="get">
        <label for="name">Wie heißt du?</label>
        <input id="name" name="name" type="text" />
        <button type="submit">Begrüßen</button>
      </form>
    </main>
  </body>
</html>
