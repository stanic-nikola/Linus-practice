<?php

// =====================================================
// Modul 6 · Block 6.3 · Beispiel 01
// Thema: Ein GET-Formular verarbeiten ($_GET)
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 10–11
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/03-get-forms/01-greeting.php
// =====================================================

// Der Weg eines Formularwertes – vom Eingabefeld bis in PHP:
//
//   1. HTML:   <input name="name">          Der name-Attributwert wird zum
//                                           Parameternamen.
//   2. URL:    01-greeting.php?name=Linus   Bei method="get" hängt der Browser
//                                           die Werte nach einem ? an die URL.
//   3. HTTP:   GET /03-module-06-php/03-get-forms/01-greeting.php?name=Linus HTTP/1.1
//              Host: localhost:8000         Die Daten stehen in der Request-Line,
//                                           es gibt KEINEN Body.
//   4. PHP:    $_GET['name'] === 'Linus'    PHP zerlegt den Query-String und
//                                           legt die Werte im Array $_GET ab.
//
// $_GET ist eine "Superglobale": ein Array, das PHP automatisch füllt und das
// überall verfügbar ist, auch innerhalb von Funktionen.
//
// Wichtig: Werte in $_GET sind IMMER Strings (oder Arrays, siehe helpers.php),
// nie int oder bool. Auch ?age=21 liefert den String "21".
// (Auf Folie 11 steht $_GET['id'] // 5 – gemeint ist der String "5".)

require_once __DIR__ . '/helpers.php';

// ---------------------------------------------------------------------
// 1. Parameter lesen – mit Standardwert
// ---------------------------------------------------------------------

// FALSCH wäre:   $name = $_GET['name'];
// Ohne Parameter in der URL gibt PHP 8 dann die Warnung
// "Undefined array key "name"" aus.
//
// RICHTIG: Wir lesen über unsere Hilfsfunktion. Fehlt der Name, ist er leer
// oder ein Array, verwenden wir den Standardwert "Gast".
$name = readQueryString($_GET, 'name', 'Gast');

// Wurde das Formular überhaupt abgeschickt? Dann gibt es den Schlüssel.
// array_key_exists() prüft nur, OB der Schlüssel existiert – unabhängig vom Wert.
$wasSubmitted = array_key_exists('name', $_GET);
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Begrüßung mit GET</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Hallo, <?= htmlspecialchars($name) ?>!</h1>

      <!--
        action: WOHIN wird gesendet? Hier an diese Seite selbst.
        method: WIE wird gesendet? get = Werte in der URL.
      -->
      <form action="01-greeting.php" method="get">
        <label for="name">Dein Name</label>
        <input id="name" type="text" name="name" value="<?= $name === 'Gast' ? '' : htmlspecialchars($name) ?>" />
        <button type="submit">Begrüßen</button>
      </form>

      <?php if ($wasSubmitted): ?>
        <div class="card">
          <p>Das Formular wurde abgeschickt. So kam der Wert an:</p>
          <!-- var_export() zeigt den Wert so, wie man ihn in PHP schreiben würde.
               Auch diese Ausgabe muss geschützt werden. -->
          <pre>$_GET = <?= htmlspecialchars(var_export($_GET, true)) ?></pre>
          <p>Query-String aus der URL: <code><?= htmlspecialchars($_SERVER['QUERY_STRING'] ?? '') ?></code></p>
        </div>
      <?php endif; ?>

      <h2>Ausprobieren</h2>
      <p>Rufe diese Adressen auf und erkläre jeweils das Ergebnis:</p>
      <ul>
        <li><a href="01-greeting.php">ohne Parameter</a> → Hallo, Gast!</li>
        <li><a href="01-greeting.php?name=Linus">?name=Linus</a> → Hallo, Linus!</li>
        <li><a href="01-greeting.php?name=%20%20">?name=%20%20</a> (nur Leerzeichen) → Hallo, Gast!</li>
        <li><a href="01-greeting.php?name[]=Linus">?name[]=Linus</a> (Array) → Hallo, Gast! – ohne Warnung</li>
        <li><a href="01-greeting.php?name=%3Cb%3ELinus%3C%2Fb%3E">?name=&lt;b&gt;Linus&lt;/b&gt;</a> → wird als Text angezeigt, nicht fett</li>
        <li><a href="01-greeting.php?name=Anna+Lena">?name=Anna+Lena</a> → Was bedeutet das +?</li>
      </ul>
    </main>
  </body>
</html>
<?php
/*
 * Häufige Fehler:
 * - name-Attribut im <input> vergessen → der Wert wird gar nicht gesendet.
 * - $_GET['name'] ohne Prüfung lesen → Warnung "Undefined array key".
 * - Ausgabe ohne htmlspecialchars() → fremdes HTML/JavaScript landet in der Seite.
 * - $_GET['age'] === 21 vergleichen → immer false, weil der Wert ein String ist.
 *
 * Fragen:
 * 1. Warum eignet sich GET für eine Begrüßung oder Suche, aber nicht für ein Passwort?
 * 2. Kopiere die URL mit ?name=Linus in einen neuen Tab. Was passiert? Was sagt
 *    das über Lesezeichen und GET aus?
 * 3. Schau im Network-Tab der Developer Tools nach: Hat der Request einen Body?
 */
