<?php
/*
 * Übung 6.1: Lernplan in einer Datei
 *
 * Im Browser (Server im Ordner sessionExercise/session-03 mit router.php starten):
 *   http://localhost:8000/03-module-06-php/01-file-access/exercise/
 * Im Terminal:
 *   php 03-module-06-php/01-file-access/exercise/index.php
 *
 * Bei jedem Aufruf dieser Seite soll eine neue Zeile in den Lernplan
 * geschrieben und anschließend der komplette Lernplan angezeigt werden.
 *
 * Beobachte dabei: Variablen in PHP sind nach jedem Request weg. Was in einer
 * DATEI steht, bleibt erhalten. Lade die Seite mehrmals neu.
 */

require_once __DIR__ . '/functions.php';

// ---------------------------------------------------------------------------
// Vorgegeben: Arbeitskopie anlegen
// ---------------------------------------------------------------------------
// Die Originaldatei data/study-plan.txt wird nie verändert. Wir arbeiten mit
// einer Kopie in data/generated/ (in Git ignoriert).
$originalFile = __DIR__ . '/../data/study-plan.txt';
$generatedDir = __DIR__ . '/../data/generated';
$workingFile = $generatedDir . '/exercise-study-plan.txt';

if (!is_dir($generatedDir)) {
    mkdir($generatedDir, 0777, true);
}

if (!file_exists($workingFile)) {
    copy($originalFile, $workingFile);
}

// TODO 1: Hänge mit appendLine() eine Zeile wie "Seite aufgerufen am 04.12.2026 um 14:05:09"
//         an $workingFile an. Tipp: date('d.m.Y') und date('H:i:s').

// TODO 2: Lies alle Zeilen mit readLines() in eine Variable $lines.
$lines = [];

// TODO 3 (unten im HTML): Zeige die Anzahl der Einträge und die Liste mit renderList() an.

// Bonus 1: Wenn die Seite mit ?reset=1 aufgerufen wird, kopiere die
//          Originaldatei erneut über die Arbeitskopie (copy()), BEVOR die neue
//          Zeile angehängt wird. Ergänze unten einen Link "Lernplan zurücksetzen".
// Bonus 2: Zeige zusätzlich die Dateigröße mit filesize() an.
//          (Denke an clearstatcache(), nachdem du geschrieben hast.)
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Übung 6.1: Lernplan</title>
    <link rel="stylesheet" href="../../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Mein Lernplan</h1>

      <?php
      // TODO 3: Gib hier aus:
      //   - "Einträge: X" (X = Anzahl der Zeilen)
      //   - die Liste mit renderList($lines)
      ?>
    </main>
  </body>
</html>
