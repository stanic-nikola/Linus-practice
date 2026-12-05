<?php
/*
 * Übung 6.5: Kursanmeldung mit serverseitiger Validierung
 *
 * Im Browser (Server im Ordner sessionExercise/session-03 mit router.php starten):
 *   http://localhost:8000/03-module-06-php/05-validation/exercise/
 *
 * Das Formular ist vorgegeben und hat absichtlich KEINE HTML-Prüfungen
 * (novalidate), damit du die serverseitige Validierung testen kannst.
 */

require_once __DIR__ . '/functions.php';

$courseLabels = [
    'web-engineering' => 'Web Engineering',
    'databases' => 'Datenbanken',
    'software-engineering' => 'Software Engineering',
];

$isSubmitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

// TODO 1: Wenn abgeschickt, validiere $_POST mit validateCourseRegistration()
//         und speichere das Ergebnis in $errors. Sonst bleibt $errors leer.
$errors = [];

// TODO 2: $isValid ist true, wenn abgeschickt UND keine Fehler vorhanden sind.
$isValid = false;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Übung 6.5: Kursanmeldung</title>
    <link rel="stylesheet" href="../../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Kursanmeldung</h1>

      <?php
      /*
       * TODO 3: Wenn $isValid:
       *           <p class="success">Anmeldung gültig: NAME, Kurs KURSNAME, SEMESTER. Semester</p>
       *           (Name geschützt, Kursname aus $courseLabels)
       *         Sonst, wenn $errors nicht leer ist:
       *           <div class="error"> mit einer <ul>, ein <li> pro Fehlermeldung (geschützt)
       */
      ?>

      <form action="index.php" method="post" novalidate>
        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="<?= htmlspecialchars(previousValue($_POST, 'name')) ?>" />

        <label for="course">Kurs</label>
        <select id="course" name="course">
          <option value="">– bitte wählen –</option>
          <?php foreach ($courseLabels as $value => $label): ?>
            <option value="<?= $value ?>" <?= previousValue($_POST, 'course') === $value ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>

        <label for="semester">Semester (1–14)</label>
        <input id="semester" type="text" name="semester" value="<?= htmlspecialchars(previousValue($_POST, 'semester')) ?>" />

        <label for="absences">Fehltermine bisher (0–10)</label>
        <input id="absences" type="text" name="absences" value="<?= htmlspecialchars(previousValue($_POST, 'absences')) ?>" />

        <button type="submit">Anmelden</button>
      </form>
    </main>
  </body>
</html>
<?php
/*
 * Testfälle zum Ausprobieren im Browser (vorher Ergebnis vorhersagen):
 *   Linus / Datenbanken / 3  / 0    → gültig (0 Fehltermine!)
 *   Linus / Datenbanken / 0  / 0    → Fehler beim Semester
 *   Linus / Datenbanken / 15 / 2    → Fehler beim Semester
 *   L     / Datenbanken / 3  / 2    → Fehler beim Namen
 *   Linus / (keiner)    / 3  / 11   → Fehler bei Kurs und Fehlterminen
 *
 * Mit curl (Kurs manipulieren, Array senden):
 *   curl -d "name=Linus&course=hacking&semester=3&absences[]=0" http://localhost:8000/03-module-06-php/05-validation/exercise/
 *
 * Bonus: Zeige jede Fehlermeldung zusätzlich direkt unter dem passenden Feld an
 *        (<p class="field-error">), wie in ../02-exam-form.php.
 */
