<?php
/*
 * Live Coding: Kursübersicht Web Engineering
 *
 * Starten (im Ordner sessionExercise/session-02):  php -S localhost:8000
 * Öffnen:  http://localhost:8000/live-coding/course-overview/
 *
 * Ziel: Die Module werden NICHT von Hand ins HTML geschrieben, sondern von PHP
 *       aus dem Array $modules erzeugt.
 */

require_once __DIR__ . '/functions.php';

// Die Daten: ein mehrdimensionales assoziatives Array.
// In Sitzung 3 kommen diese Daten aus einer Datenbank. Der Rest der Seite bleibt gleich.
$modules = [
    ['id' => 1, 'title' => 'Web-Grundlagen', 'completed' => true],
    ['id' => 2, 'title' => 'HTML', 'completed' => true],
    ['id' => 3, 'title' => 'CSS', 'completed' => true],
    ['id' => 4, 'title' => 'HTTP Protocol', 'completed' => false],
    ['id' => 5, 'title' => 'PHP Grundlagen', 'completed' => false],
    ['id' => 6, 'title' => 'PHP Vertiefung', 'completed' => false],
    ['id' => 7, 'title' => 'PHP, Datenbanken und Sessions', 'completed' => false],
];

// TODO 1: Gesamtzahl der Module mit count() berechnen.
$totalModules = 0;

// TODO 2: Anzahl der abgeschlossenen Module mit countCompletedModules() berechnen.
$completedModules = 0;

// TODO 3: Fortschritt in Prozent mit calculateCompletionPercentage() berechnen.
$completionPercentage = 0.0;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kursübersicht Web Engineering</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <main>
      <h1>Kursübersicht Web Engineering</h1>

      <section class="summary">
        <h2>Fortschritt</h2>
        <!-- TODO 4: Gib "X von Y Modulen abgeschlossen (Z %)" mit den Variablen von oben aus. -->
        <p>? von ? Modulen abgeschlossen (? %)</p>

        <?php
        /*
         * TODO 5: Fortschrittsanzeige. Setze den Wert von $completionPercentage
         *         in das value-Attribut und in den Text ein.
         *         Tipp: Kurzform zum Ausgeben:  <?= $completionPercentage ?>
         */
        ?>
        <progress max="100" value="0">0 %</progress>
      </section>

      <section>
        <h2>Module</h2>
        <ul class="module-list">
          <?php
          /*
           * TODO 6: Ersetze die beiden Beispielzeilen durch eine foreach-Schleife über $modules.
           *         Jede Zeile soll ID, Titel und Status anzeigen.
           *         - Status-Text:   getStatusLabel($module['completed'])
           *         - CSS-Klasse:    getStatusClass($module['completed'])
           *         - Gib den Titel mit htmlspecialchars() aus.
           *
           * Tipp für HTML in Schleifen (alternative Syntax mit Doppelpunkt):
           *   <?php foreach ($modules as $module): ?>
           *     <li>...</li>
           *   <?php endforeach; ?>
           */
          ?>
          <li class="module completed">
            <span class="module-id">1</span>
            <span class="module-title">Web-Grundlagen</span>
            <span class="module-status">Abgeschlossen</span>
          </li>
          <li class="module open">
            <span class="module-id">4</span>
            <span class="module-title">HTTP Protocol</span>
            <span class="module-status">Offen</span>
          </li>
        </ul>
      </section>
    </main>
  </body>
</html>
