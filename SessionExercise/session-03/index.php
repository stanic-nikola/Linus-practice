<?php

// =====================================================
// Übersichtsseite für Sitzung 3
// =====================================================
//
// Starten (im Ordner sessionExercise/session-03):
//   php -S localhost:8000 router.php
// Öffnen:
//   http://localhost:8000/
//
// Diese Seite ist selbst ein kleines Beispiel für dynamisches HTML:
// Die Links stehen in einem Array und werden mit foreach ausgegeben.

$sections = [
    'HTTP-Wiederholung' => [
        ['01-http-recap/combined-example.html', 'Beispiel-Shop (Formulare GET und POST)'],
    ],
    'Modul 5: Lernbeispiele (Browser)' => [
        ['02-module-05-php/examples/01-introduction/01-hello-world.php', '01 Hello World'],
        ['02-module-05-php/examples/01-introduction/03-php-in-html.php', '01 PHP in HTML, statisch vs. dynamisch'],
        ['02-module-05-php/examples/12-file-inclusion/main.php', '12 Dateien einbinden'],
        ['02-module-05-php/examples/18-dynamic-html/', '18 Dynamisches HTML'],
        ['02-module-05-php/examples/18-dynamic-html/?name=Linus', '18 Dynamisches HTML mit ?name=Linus'],
    ],
    'Modul 5: Praxisprojekt' => [
        ['02-module-05-php/practical-project/', 'Studierendenverwaltung'],
    ],
    'Modul 6, Block 6.1: Dateizugriff' => [
        ['03-module-06-php/01-file-access/03-display-file-safely.php', '03 Dateiinhalt sicher anzeigen'],
        ['03-module-06-php/01-file-access/exercise/', 'Übung: Lernplan'],
    ],
    'Modul 6, Block 6.2: Dynamische Webseiten' => [
        ['03-module-06-php/02-dynamic-html/01-static-page.html', '01 Statische Seite'],
        ['03-module-06-php/02-dynamic-html/02-dynamic-page.php', '02 Dynamische Seite'],
        ['03-module-06-php/02-dynamic-html/03-course-catalog.php', '03 Kurskatalog'],
        ['03-module-06-php/02-dynamic-html/exercise/', 'Übung: Produktübersicht'],
    ],
    'Modul 6, Block 6.3: GET-Formulare' => [
        ['03-module-06-php/03-get-forms/01-greeting.php', '01 Begrüßung'],
        ['03-module-06-php/03-get-forms/02-course-search.php', '02 Kurssuche'],
        ['03-module-06-php/03-get-forms/exercise/', 'Übung: Produktfilter'],
    ],
    'Modul 6, Block 6.4: POST-Formulare' => [
        ['03-module-06-php/04-post-forms/01-contact-form.php', '01 Kontaktformular'],
        ['03-module-06-php/04-post-forms/02-query-and-body.php', '02 Query-String und Body'],
        ['03-module-06-php/04-post-forms/03-form-encodings.php', '03 urlencoded vs. multipart'],
        ['03-module-06-php/04-post-forms/04-stateless-requests.php', '04 Zustandslose Anfragen'],
        ['03-module-06-php/04-post-forms/exercise/', 'Übung: Workshop-Anmeldung'],
    ],
    'Modul 6, Block 6.5: Serverseitige Validierung' => [
        ['03-module-06-php/05-validation/01-client-side-limits.php', '01 Clientseitige Grenzen umgehen'],
        ['03-module-06-php/05-validation/02-exam-form.php', '02 Prüfungsformular'],
        ['03-module-06-php/05-validation/exercise/', 'Übung: Kursanmeldung'],
    ],
    'Modul 6, Block 6.6: Filter-Funktionen' => [
        ['03-module-06-php/06-filter-functions/02-filter-input-form.php', '02 filter_input()'],
        ['03-module-06-php/06-filter-functions/exercise/', 'Übung: Bewertung'],
    ],
];
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sitzung 3 – Übersicht</title>
    <style>
      body {
        max-width: 720px;
        margin: 0 auto;
        padding: 24px 16px;
        font-family: system-ui, sans-serif;
        line-height: 1.5;
        color: #1d2a35;
      }
      h2 {
        margin-top: 28px;
        font-size: 1.1rem;
      }
      .note {
        color: #51606d;
      }
    </style>
  </head>
  <body>
    <h1>Sitzung 3: HTTP-Wiederholung und PHP</h1>
    <p class="note">
      Alle Beispiele, die einen Browser brauchen. Beispiele für das Terminal
      stehen in der README. Server: PHP <?= htmlspecialchars(PHP_VERSION) ?>.
    </p>

    <?php foreach ($sections as $title => $links): ?>
      <h2><?= htmlspecialchars($title) ?></h2>
      <ul>
        <?php foreach ($links as [$path, $label]): ?>
          <li><a href="<?= htmlspecialchars($path) ?>"><?= htmlspecialchars($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  </body>
</html>
