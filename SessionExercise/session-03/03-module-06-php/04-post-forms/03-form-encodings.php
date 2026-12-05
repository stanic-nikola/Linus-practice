<?php

// =====================================================
// Modul 6 · Block 6.4 · Beispiel 03
// Thema: Kodierung des Bodys – urlencoded vs. multipart/form-data
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 12
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/04-post-forms/03-form-encodings.php
// =====================================================

// Ein Formular kann den Body auf zwei Arten kodieren. Gesteuert wird das
// über das Attribut enctype am <form>-Element:
//
//   application/x-www-form-urlencoded  (Standard, wenn enctype fehlt)
//     Body:  course=PHP&level=beginner
//     Gut für reine Textdaten. Kompakt, aber Sonderzeichen werden %-kodiert.
//
//   multipart/form-data
//     Body:  mehrere "Teile", getrennt durch eine Grenzmarke (boundary):
//
//       ------WebKitFormBoundaryAbc123
//       Content-Disposition: form-data; name="course"
//
//       PHP
//       ------WebKitFormBoundaryAbc123--
//
//     Nötig für Datei-Uploads (<input type="file">), weil Dateien beliebige
//     Bytes enthalten können.
//
// Für PHP ist das Ergebnis bei Textfeldern GLEICH: Die Werte landen in
// beiden Fällen in $_POST. PHP erledigt das Dekodieren für uns.
// (Datei-Uploads würden in $_FILES landen – nicht Teil dieser Sitzung.)

require_once __DIR__ . '/helpers.php';

$course = readTextInput($_POST, 'course');

// Den Content-Type des Requests stellt PHP in $_SERVER['CONTENT_TYPE'] bereit.
// Bei GET-Requests ohne Body fehlt der Eintrag → ?? liefert einen Ersatztext.
$contentType = $_SERVER['CONTENT_TYPE'] ?? '(kein Body)';
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Formular-Kodierungen</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>urlencoded vs. multipart/form-data</h1>

      <form action="03-form-encodings.php" method="post">
        <label for="course-a">Kurs (Formular A, ohne enctype)</label>
        <input id="course-a" type="text" name="course" value="Web Engineering" />
        <button type="submit">Als urlencoded senden</button>
      </form>

      <form action="03-form-encodings.php" method="post" enctype="multipart/form-data">
        <label for="course-b">Kurs (Formular B, enctype="multipart/form-data")</label>
        <input id="course-b" type="text" name="course" value="Web Engineering" />
        <button type="submit">Als multipart senden</button>
      </form>

      <?php if (isPostRequest()): ?>
        <div class="card">
          <p><strong>Content-Type des Requests:</strong> <code><?= htmlspecialchars($contentType) ?></code></p>
          <p><strong>$_POST['course']:</strong> <?= htmlspecialchars($course) ?></p>
        </div>
      <?php endif; ?>

      <h2>Fragen</h2>
      <ol>
        <li>Sende beide Formulare ab und vergleiche im Network-Tab den Request-Header <code>Content-Type</code>.</li>
        <li>Schau dir im Network-Tab den rohen Body an („view source“). Wie unterscheiden sie sich?</li>
        <li>Warum ist das Ergebnis in <code>$_POST</code> trotzdem identisch?</li>
      </ol>
    </main>
  </body>
</html>
