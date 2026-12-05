<?php

// =====================================================
// Modul 6 · Block 6.3 · Beispiel 02
// Thema: Eine Suche mit mehreren GET-Parametern
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 10–11
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/03-get-forms/02-course-search.php
// =====================================================

// Suchformulare sind DAS klassische Beispiel für GET:
//   - Die Anfrage liest nur Daten, sie verändert nichts auf dem Server.
//   - Die Ergebnis-URL kann man als Lesezeichen speichern oder teilen.
//
// Dieses Formular hat ZWEI Felder: q (Suchbegriff) und level (Niveau).
// Daraus erzeugt der Browser z. B. die URL:
//   02-course-search.php?q=css&level=beginner
// Mehrere Parameter werden mit & verbunden.

require_once __DIR__ . '/helpers.php';

// ---------------------------------------------------------------------
// 1. Daten (fiktiv)
// ---------------------------------------------------------------------
$courses = [
    ['title' => 'HTML-Grundlagen', 'level' => 'beginner'],
    ['title' => 'CSS Flexbox und Grid', 'level' => 'beginner'],
    ['title' => 'HTTP im Detail', 'level' => 'advanced'],
    ['title' => 'PHP-Einstieg', 'level' => 'beginner'],
    ['title' => 'PHP-Formulare und Validierung', 'level' => 'advanced'],
];

// Erlaubte Werte für level. Alles andere behandeln wir wie "alle".
$levelLabels = [
    'all' => 'Alle Niveaus',
    'beginner' => 'Einsteiger',
    'advanced' => 'Fortgeschrittene',
];

// ---------------------------------------------------------------------
// 2. Parameter lesen
// ---------------------------------------------------------------------
$searchTerm = readQueryString($_GET, 'q');
$level = readQueryString($_GET, 'level', 'all');

// "Whitelist": Nur bekannte Werte akzeptieren. ?level=admin oder ?level=xyz
// werden zu "all". So kann ein manipulierter Parameter nichts kaputt machen.
// array_key_exists() prüft, ob $level ein Schlüssel von $levelLabels ist.
if (!array_key_exists($level, $levelLabels)) {
    $level = 'all';
}

// ---------------------------------------------------------------------
// 3. Filtern
// ---------------------------------------------------------------------
$results = [];

foreach ($courses as $course) {
    // stripos() sucht OHNE Groß-/Kleinschreibung und liefert die Position
    // oder false. Position 0 ("am Anfang gefunden") ist ein Treffer!
    // Deshalb vergleichen wir strikt mit !== false.
    //
    // Leerer Suchbegriff bedeutet: Titel passt immer.
    $matchesTerm = $searchTerm === '' || stripos($course['title'], $searchTerm) !== false;
    $matchesLevel = $level === 'all' || $course['level'] === $level;

    if ($matchesTerm && $matchesLevel) {
        $results[] = $course;
    }
}
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kurssuche</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Kurssuche</h1>

      <form action="02-course-search.php" method="get">
        <label for="q">Suchbegriff</label>
        <!-- value füllt das Feld mit der letzten Suche vor – natürlich geschützt. -->
        <input id="q" type="search" name="q" value="<?= htmlspecialchars($searchTerm) ?>" />

        <label for="level">Niveau</label>
        <select id="level" name="level">
          <?php foreach ($levelLabels as $value => $label): ?>
            <option value="<?= $value ?>" <?= $value === $level ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>

        <button type="submit">Suchen</button>
      </form>

      <p>
        <?= count($results) ?> Treffer
        <?php if ($searchTerm !== ''): ?>
          für „<?= htmlspecialchars($searchTerm) ?>“
        <?php endif; ?>
        (<?= $levelLabels[$level] ?>)
        – <a href="02-course-search.php">Suche zurücksetzen</a>
      </p>

      <?php if ($results === []): ?>
        <p class="hint">Keine Kurse gefunden.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($results as $course): ?>
            <li><?= htmlspecialchars($course['title']) ?> (<?= $levelLabels[$course['level']] ?>)</li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </main>
  </body>
</html>
<?php
/*
 * Ausprobieren:
 * - ?q=php                 → 2 Treffer
 * - ?q=PHP&level=advanced  → 1 Treffer (Groß-/Kleinschreibung egal)
 * - ?q=html                → 1 Treffer, obwohl "HTML" an Position 0 steht. Warum
 *                            ist !== false hier so wichtig?
 * - ?level=admin           → wird zu "Alle Niveaus"
 * - ?q[]=php               → kein Fehler, verhält sich wie eine leere Suche
 *
 * Hinweis: stripos() arbeitet byteweise. Bei Umlauten (Ä/ä) klappt das
 * Ignorieren der Groß-/Kleinschreibung nicht zuverlässig. Dafür gibt es
 * mb_stripos() aus der Erweiterung mbstring.
 *
 * Probiere aus:
 * Ergänze einen weiteren Kurs und ein drittes Niveau "expert".
 */
