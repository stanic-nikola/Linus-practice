<?php

// =====================================================
// Modul 6 · Block 6.2 · Beispiel 03
// Thema: Listen, Tabellen und CSS-Klassen aus Daten erzeugen
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 7–9
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/02-dynamic-html/03-course-catalog.php
// =====================================================

// Wiederholung aus Modul 5 (siehe ../../02-module-05-php/examples/18-dynamic-html/):
//   - echo und die Kurzform <?= ... ?/>  geben Werte aus
//   - foreach durchläuft ein Array
//   - htmlspecialchars() schützt Ausgaben vor ungewolltem HTML
//
// (Im Kommentar oben steht "?/>" statt des echten Endzeichens, weil das
//  echte Endzeichen sogar in einem //-Kommentar den PHP-Modus beenden würde.)
//
// Neu in diesem Beispiel: die "alternative Syntax" für Kontrollstrukturen.
// Statt geschweifter Klammern schreibt man in HTML-Vorlagen gern:
//
//   foreach ($items as $item):   ...   endforeach;
//   if ($condition):             ...   else: ... endif;
//
// Das ist gleichwertig, aber im HTML viel leichter zu lesen, weil man sieht,
// WELCHE Struktur an einer Stelle endet.

// ---------------------------------------------------------------------
// 1. Daten
// ---------------------------------------------------------------------
// Ein mehrdimensionales assoziatives Array: eine Liste von Modulen, jedes
// Modul ist selbst ein assoziatives Array.
//
// Später im Kurs kommen solche Daten aus einer Datenbank. Am HTML-Teil
// unten müsste man dann NICHTS ändern – nur diese Stelle.

$modules = [
    ['number' => 1, 'title' => 'Web-Grundlagen', 'hours' => 4, 'completed' => true],
    ['number' => 2, 'title' => 'HTML', 'hours' => 6, 'completed' => true],
    ['number' => 3, 'title' => 'CSS', 'hours' => 6, 'completed' => true],
    ['number' => 4, 'title' => 'HTTP-Protokoll', 'hours' => 4, 'completed' => true],
    ['number' => 5, 'title' => 'PHP-Einführung', 'hours' => 8, 'completed' => false],
    ['number' => 6, 'title' => 'PHP: Dateien & <Formulare>', 'hours' => 6, 'completed' => false],
];

// ---------------------------------------------------------------------
// 2. Berechnungen VOR dem HTML
// ---------------------------------------------------------------------
$totalHours = 0;
$completedCount = 0;

foreach ($modules as $module) {
    $totalHours += $module['hours'];
    if ($module['completed']) {
        $completedCount++;
    }
}

$moduleCount = count($modules);
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kurskatalog</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Kurskatalog Web Engineering</h1>

      <?php if ($moduleCount === 0): ?>
        <!-- Bedingte Ausgabe: Dieser Absatz erscheint nur bei leerem Array. -->
        <p class="hint">Es sind noch keine Module eingetragen.</p>
      <?php else: ?>
        <p><?= $completedCount ?> von <?= $moduleCount ?> Modulen abgeschlossen, insgesamt <?= $totalHours ?> Stunden.</p>

        <h2>1. Als Liste</h2>
        <ul>
          <?php foreach ($modules as $module): ?>
            <li><?= htmlspecialchars($module['title']) ?></li>
          <?php endforeach; ?>
        </ul>

        <h2>2. Als Tabelle mit dynamischen CSS-Klassen</h2>
        <table>
          <thead>
            <tr>
              <th>Nr.</th>
              <th>Modul</th>
              <th>Stunden</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($modules as $module): ?>
              <?php
              // Ternärer Operator: Bedingung ? Wert wenn true : Wert wenn false
              // Die CSS-Klasse ist also je nach Status "completed" oder "open".
              $statusClass = $module['completed'] ? 'completed' : 'open';
              $statusLabel = $module['completed'] ? 'abgeschlossen' : 'offen';
              ?>
              <tr class="<?= $statusClass ?>">
                <td><?= $module['number'] ?></td>
                <td><?= htmlspecialchars($module['title']) ?></td>
                <td><?= $module['hours'] ?></td>
                <td><?= $statusLabel ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <h2>Fragen</h2>
      <ol>
        <li>Modul 6 enthält im Titel <code>&lt;Formulare&gt;</code>. Wie sieht das im Seitenquelltext aus? Was würde ohne <code>htmlspecialchars()</code> passieren?</li>
        <li>Setze bei Modul 5 <code>completed</code> auf <code>true</code>. Welche Stellen der Seite ändern sich automatisch?</li>
        <li>Ersetze <code>$modules</code> testweise durch ein leeres Array <code>[]</code>. Was wird angezeigt?</li>
      </ol>
    </main>
  </body>
</html>
<?php
/*
 * Häufige Fehler:
 * - endforeach oder endif vergessen → "Parse error: syntax error, unexpected end of file"
 * - Semikolon nach endforeach/endif vergessen
 * - Doppelpunkt nach foreach (...) vergessen
 * - Zahlen (int) mit htmlspecialchars() ausgeben ist unnötig, schadet aber nicht.
 *   Texte (vor allem von Benutzern) müssen IMMER geschützt werden.
 *
 * Probiere aus:
 * Füge ein Modul 7 "Datenbanken" hinzu. Die Tabelle, die Liste und die
 * Statistik passen sich an, ohne dass du das HTML änderst.
 */
