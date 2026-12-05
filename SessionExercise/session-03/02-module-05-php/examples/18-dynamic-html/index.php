<?php

// =====================================================
// Thema: Dynamisches HTML mit PHP
// Folien: Modul 5, Folien 7–8 und 18; Brücke zu Modul 6 (Folien 6–9)
// =====================================================
//
// Im Browser (Server im Ordner sessionExercise/session-03):
//   http://localhost:8000/02-module-05-php/examples/18-dynamic-html/
//   http://localhost:8000/02-module-05-php/examples/18-dynamic-html/?name=Linus
//
// Dieses Beispiel verbindet alles aus Modul 5 mit HTML und CSS aus
// Modul 1–3 und HTTP aus Modul 4:
//
//   1. Der Browser sendet GET /02-module-05-php/examples/18-dynamic-html/
//   2. Der Server findet index.php und startet den PHP-Interpreter.
//   3. PHP führt den Code von oben nach unten aus: Berechnungen, Schleifen,
//      Bedingungen. Dabei entsteht Text – das HTML.
//   4. Der Server schickt dieses HTML als Response-Body zurück
//      (Content-Type: text/html; charset=UTF-8).
//   5. Der Browser kennt kein PHP. Er stellt das HTML dar, lädt styles.css
//      mit einem ZWEITEN Request nach und wendet die CSS-Regeln an.
//
// Probiere: Network-Tab öffnen und neu laden. Du siehst zwei Requests:
// einen für die Seite und einen für styles.css.

// =====================================================
// 1. Daten und Berechnungen (läuft auf dem Server)
// =====================================================

// Gute Praxis: Erst alle Daten vorbereiten und berechnen, DANN das HTML
// ausgeben. So bleibt der HTML-Teil übersichtlich.

$courseTitle = 'Web Engineering';
$passingThreshold = 50;

$students = [
    ['name' => 'Linus', 'points' => 85, 'note' => ''],
    ['name' => 'Anna', 'points' => 92, 'note' => 'Bonusaufgabe gelöst'],
    ['name' => 'Max', 'points' => 40, 'note' => '<b>Nachprüfung</b> & "Termin" offen'],
    ['name' => 'Sarah', 'points' => 65, 'note' => ''],
];

$topics = ['HTML', 'CSS', 'HTTP', 'PHP'];

$passedCount = 0;
foreach ($students as $student) {
    if ($student['points'] >= $passingThreshold) {
        $passedCount++;
    }
}
$studentCount = count($students);

// Optionaler Name aus der URL (?name=...). Das ist BENUTZEREINGABE:
// Jeder kann hier beliebigen Text, auch HTML oder JavaScript, eintragen.
// ?? '' liefert einen leeren String, wenn der Parameter fehlt.
// is_string() schützt vor ?name[]=x (dann wäre der Wert ein Array).
// Ausführlich in Modul 6 (Block 3: GET-Formulare).
$visitorName = $_GET['name'] ?? '';
if (!is_string($visitorName)) {
    $visitorName = '';
}
$visitorName = trim($visitorName);

// Hilfsfunktion: CSS-Klasse abhängig vom Ergebnis.
function statusClass(int $points, int $threshold): string
{
    return $points >= $threshold ? 'passed' : 'failed';
}

// Kurzschreibweise für htmlspecialchars(). Sie wandelt Zeichen mit
// besonderer Bedeutung in HTML um:  <  >  &  "  '
// → &lt;  &gt;  &amp;  &quot;  &#039;
// So zeigt der Browser den Text an, statt ihn als HTML auszuführen.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Das schließende Tag unten beendet den PHP-Modus. Ab hier ist alles HTML,
// in das wir mit kleinen PHP-Inseln Werte einsetzen.
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($courseTitle) ?> – Ergebnisse</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <main>
      <h1><?php echo e($courseTitle); ?></h1>

      <?php /* 2. Bedingtes HTML: Der Absatz entsteht nur, wenn ein Name übergeben wurde. */ ?>
      <?php if ($visitorName !== ''): ?>
        <p class="welcome">Willkommen, <?= e($visitorName) ?>!</p>
      <?php else: ?>
        <p class="welcome">Willkommen! Hänge <code>?name=DeinName</code> an die URL an.</p>
      <?php endif; ?>

      <?php /* 3. Liste mit foreach erzeugen */ ?>
      <h2>Themen</h2>
      <ul>
        <?php foreach ($topics as $topic): ?>
          <li><?= e($topic) ?></li>
        <?php endforeach; ?>
      </ul>

      <?php /* 4. Statistik: Variablen direkt im HTML */ ?>
      <p class="summary">
        <?= $passedCount ?> von <?= $studentCount ?> Studierenden haben bestanden.
      </p>

      <?php /* 5. Tabelle aus einem mehrdimensionalen Array, CSS-Klasse je Zeile */ ?>
      <h2>Ergebnisse</h2>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Punkte</th>
            <th>Status</th>
            <th>Notiz</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $student): ?>
            <tr class="<?= statusClass($student['points'], $passingThreshold) ?>">
              <td><?= e($student['name']) ?></td>
              <td><?= $student['points'] ?></td>
              <td><?= $student['points'] >= $passingThreshold ? 'Bestanden' : 'Nicht bestanden' ?></td>
              <td><?= $student['note'] === '' ? '–' : e($student['note']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <p class="hint">
        Die Notiz bei Max enthält HTML-Zeichen. Dank <code>htmlspecialchars()</code>
        erscheinen sie als Text und werden nicht als HTML ausgeführt.
      </p>
    </main>
  </body>
</html>
<?php

/*
 * -----------------------------------------------------
 * Was macht PHP, was macht der Browser?
 * -----------------------------------------------------
 * PHP (Server):   alle Variablen, Berechnungen, foreach, if, e(),
 *                 statusClass(). Ergebnis: ein langer HTML-Text.
 * Browser:        liest das fertige HTML, lädt styles.css, stellt die
 *                 Tabelle dar und färbt die Zeilen nach ihrer CSS-Klasse.
 *
 * Seitenquelltext (Ausschnitt):
 *   <tr class="failed">
 *     <td>Max</td>
 *     <td>40</td>
 *     <td>Nicht bestanden</td>
 *     <td>&lt;b&gt;Nachprüfung&lt;/b&gt; &amp; &quot;Termin&quot; offen</td>
 *   </tr>
 *
 * -----------------------------------------------------
 * Schreibweisen in HTML-Vorlagen
 * -----------------------------------------------------
 *   echo im PHP-Block:          <?php echo $x; ?>
 *   Short Echo Tag:             <?= $x ?>   (gleichbedeutend, kürzer)
 *   Alternative Syntax:         if (...): ... else: ... endif;
 *                               foreach (...): ... endforeach;
 * Die alternative Syntax ist in HTML besser lesbar als { und }, weil man
 * beim schließenden Teil sieht, WAS gerade endet.
 *
 * -----------------------------------------------------
 * Warum htmlspecialchars()?
 * -----------------------------------------------------
 * Ruf die Seite mit ?name=<i>Linus</i> auf. Ohne Escaping wäre der Name
 * kursiv – der Browser hätte deinen Text als HTML ausgeführt. Mit einem
 * <script>-Tag könnte jemand so fremdes JavaScript in die Seite schmuggeln
 * (Cross-Site-Scripting, XSS). Regel: Jeder Wert, der nicht fest im Code
 * steht, wird beim Ausgeben in HTML mit htmlspecialchars() geschützt.
 *
 * Fragen:
 * 1. Welche Zeilen hat der Browser bekommen, wenn kein ?name= in der URL steht?
 * 2. Ändere Max auf 50 Punkte. Was ändert sich im Quelltext, ohne dass du
 *    HTML anfasst?
 *
 * Probiere aus:
 * 1. Ergänze eine Spalte "Note" (Sehr gut / Gut / Bestanden / Nicht bestanden).
 * 2. Füge eine fünfte Person hinzu. Liste, Statistik und Tabelle passen
 *    sich automatisch an.
 */
