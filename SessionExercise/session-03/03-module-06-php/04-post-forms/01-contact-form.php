<?php

// =====================================================
// Modul 6 · Block 6.4 · Beispiel 01
// Thema: Ein Kontaktformular mit POST verarbeiten ($_POST)
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 10 und 12
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/04-post-forms/01-contact-form.php
// =====================================================

// Unterschied zu GET (Block 6.3):
//
//   GET:  Werte stehen in der URL          → ?name=Linus
//   POST: Werte stehen im Body des Requests → name=Linus
//
// Ein POST-Request für dieses Formular sieht ungefähr so aus:
//
//   POST /03-module-06-php/04-post-forms/01-contact-form.php HTTP/1.1
//   Host: localhost:8000
//   Content-Type: application/x-www-form-urlencoded
//   Content-Length: 75
//
//   name=Linus&email=linus%40example.org&topic=php&message=Hallo&newsletter=yes
//
// Content-Type sagt dem Server, WIE der Body kodiert ist. Für einfache
// Textformulare ist das application/x-www-form-urlencoded (dieselbe
// Schreibweise wie im Query-String, mit & und %-Kodierung).
//
// PHP liest den Body und legt die Werte in der Superglobalen $_POST ab.
//
// Wann POST? Wenn Daten an den Server GESCHICKT werden, die etwas auslösen
// (Nachricht senden, Bestellung aufgeben) oder nicht in der URL, im
// Browserverlauf oder in Server-Logs landen sollen.
//
// Hinweis: POST ist NICHT verschlüsselt. Ohne HTTPS kann man den Body
// genauso mitlesen wie die URL. POST versteckt die Daten nur aus der URL.

require_once __DIR__ . '/helpers.php';

$topics = [
    'html' => 'HTML und CSS',
    'http' => 'HTTP',
    'php' => 'PHP',
];

// ---------------------------------------------------------------------
// 1. Ist das Formular abgeschickt worden?
// ---------------------------------------------------------------------
// Beim ersten Aufruf (Link, Adresszeile) kommt ein GET-Request → Formular zeigen.
// Nach dem Absenden kommt ein POST-Request → Daten verarbeiten.
$isSubmitted = isPostRequest();

// ---------------------------------------------------------------------
// 2. Werte lesen (nur bei POST sinnvoll)
// ---------------------------------------------------------------------
$name = readTextInput($_POST, 'name');
$email = readTextInput($_POST, 'email');
$topic = readTextInput($_POST, 'topic');
$message = readTextInput($_POST, 'message');

// Checkbox: Ist sie NICHT angehakt, sendet der Browser das Feld gar nicht.
// Ist sie angehakt, sendet er den Wert aus value="yes".
$wantsNewsletter = readTextInput($_POST, 'newsletter') === 'yes';

// Unbekanntes Thema (manipuliertes Formular)? Dann gilt es als nicht gewählt.
if (!array_key_exists($topic, $topics)) {
    $topic = '';
}

// Ganz einfache Pflichtfeld-Prüfung. Ausführliche Validierung folgt in Block 6.5.
$missingFields = [];
if ($name === '') {
    $missingFields[] = 'Name';
}
if ($message === '') {
    $missingFields[] = 'Nachricht';
}
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kontaktformular mit POST</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Kontakt</h1>

      <?php if ($isSubmitted && $missingFields === []): ?>
        <!-- Erfolgsfall: Daten anzeigen. Jede Ausgabe ist mit htmlspecialchars() geschützt. -->
        <p class="success">Danke, <?= htmlspecialchars($name) ?>! Deine Nachricht ist angekommen.</p>
        <div class="card">
          <p><strong>E-Mail:</strong> <?= $email === '' ? '(keine Angabe)' : htmlspecialchars($email) ?></p>
          <p><strong>Thema:</strong> <?= $topic === '' ? '(keins gewählt)' : $topics[$topic] ?></p>
          <p><strong>Newsletter:</strong> <?= $wantsNewsletter ? 'ja' : 'nein' ?></p>
          <p><strong>Nachricht:</strong></p>
          <!-- nl2br() wandelt Zeilenumbrüche in <br> um – NACH dem Escaping. -->
          <p><?= nl2br(htmlspecialchars($message)) ?></p>
        </div>
        <p class="hint">Die Nachricht wird nirgends gespeichert. Sobald die Seite
           fertig ausgeliefert ist, sind alle PHP-Variablen wieder verschwunden.</p>
        <p><a href="01-contact-form.php">Neue Nachricht schreiben</a></p>
      <?php else: ?>
        <?php if ($isSubmitted): ?>
          <p class="error">Bitte fülle noch aus: <?= implode(', ', $missingFields) ?></p>
        <?php endif; ?>

        <!-- Kein required-Attribut: So kannst du die serverseitige Prüfung ausprobieren. -->
        <form action="01-contact-form.php" method="post">
          <label for="name">Name *</label>
          <input id="name" type="text" name="name" value="<?= htmlspecialchars($name) ?>" />

          <label for="email">E-Mail (optional)</label>
          <input id="email" type="email" name="email" value="<?= htmlspecialchars($email) ?>" />

          <label for="topic">Thema</label>
          <select id="topic" name="topic">
            <option value="">– bitte wählen –</option>
            <?php foreach ($topics as $value => $label): ?>
              <option value="<?= $value ?>" <?= $value === $topic ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>

          <label for="message">Nachricht *</label>
          <textarea id="message" name="message" rows="4"><?= htmlspecialchars($message) ?></textarea>

          <p>
            <input id="newsletter" type="checkbox" name="newsletter" value="yes" <?= $wantsNewsletter ? 'checked' : '' ?> />
            <label class="inline" for="newsletter">Newsletter abonnieren</label>
          </p>

          <button type="submit">Absenden</button>
        </form>
      <?php endif; ?>

      <?php if ($isSubmitted): ?>
        <h2>So kam der Request an</h2>
        <pre>REQUEST_METHOD = <?= htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? '') ?>

$_POST = <?= htmlspecialchars(var_export($_POST, true)) ?></pre>
      <?php endif; ?>
    </main>
  </body>
</html>
<?php
/*
 * Ausprobieren:
 * 1. Sende das Formular ab und öffne im Network-Tab den Request.
 *    Wo stehen die Daten (Tab "Payload": Form Data)? Welcher Content-Type?
 * 2. Lade die Ergebnisseite neu (F5). Was fragt der Browser – und warum?
 * 3. Sende das Formular einmal MIT und einmal OHNE Haken bei "Newsletter".
 *    Vergleiche $_POST. Was fehlt beim zweiten Mal?
 * 4. Rufe die Seite mit ?name=Linus in der URL auf. Warum steht der Name
 *    trotzdem nicht im Formular? (Tipp: $_GET vs. $_POST)
 *
 * Mit curl (zweites Terminal) kannst du einen POST-Request "von Hand" senden:
 *   curl -i -d "name=Linus&message=Hallo" http://localhost:8000/03-module-06-php/04-post-forms/01-contact-form.php
 * -d setzt automatisch POST und Content-Type: application/x-www-form-urlencoded.
 *
 * Häufige Fehler:
 * - method="post" vergessen → Standard ist GET, die Daten landen in der URL.
 * - $_POST['newsletter'] direkt lesen → Warnung, wenn die Checkbox nicht angehakt ist.
 * - Werte im value-Attribut ohne htmlspecialchars() → ein " im Namen zerstört das HTML.
 */
