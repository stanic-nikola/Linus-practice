<?php

// =====================================================
// Modul 6 · Block 6.5 · Beispiel 02
// Thema: Ein Formular serverseitig validieren und Fehler anzeigen
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 13
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/05-validation/02-exam-form.php
// =====================================================

// Ablauf einer typischen Formularverarbeitung:
//
//   1. GET-Request  → leeres Formular anzeigen
//   2. POST-Request → Eingaben prüfen (validieren)
//        a) Fehler   → Formular ERNEUT anzeigen, mit Fehlermeldungen und den
//                      bisherigen Eingaben (damit man nicht alles neu tippt)
//        b) gültig   → Erfolgsmeldung (später: speichern, weiterleiten …)
//
// Das Formular hat bewusst KEINE HTML-Prüfungen (kein required, kein
// type="number"). Mit novalidate am <form> würde der Browser sie ohnehin
// ignorieren. So kannst du die SERVERSEITIGE Prüfung direkt ausprobieren.
//
// Die Prüffunktionen stehen in validation.php – lies sie dir zuerst durch.

require_once __DIR__ . '/validation.php';

$isSubmitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = $isSubmitted ? validateExamForm($_POST) : [];
$isValid = $isSubmitted && $errors === [];

// Erst NACH der Validierung wandeln wir die Punkte in einen int um.
$points = $isValid ? (int) trim(oldValue($_POST, 'points')) : null;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Prüfungsergebnis eintragen</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Prüfungsergebnis eintragen</h1>

      <?php if ($isValid): ?>
        <p class="success">
          Gespeichert (nur Anzeige): <?= htmlspecialchars(trim(oldValue($_POST, 'name'))) ?>
          hat <?= $points ?> Punkte – <?= $points >= 50 ? 'bestanden' : 'nicht bestanden' ?>.
        </p>
        <p><a href="02-exam-form.php">Weiteres Ergebnis eintragen</a></p>
      <?php else: ?>
        <?php if ($errors !== []): ?>
          <div class="error">
            <p>Bitte korrigiere <?= count($errors) === 1 ? 'den folgenden Fehler' : 'die folgenden ' . count($errors) . ' Fehler' ?>:</p>
            <ul>
              <?php foreach ($errors as $message): ?>
                <li><?= htmlspecialchars($message) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="02-exam-form.php" method="post" novalidate>
          <label for="name">Name</label>
          <!-- Alter Wert zurück ins Feld – IMMER mit htmlspecialchars(), sonst
               bricht ein " im Namen das value-Attribut auf. -->
          <input id="name" type="text" name="name" value="<?= htmlspecialchars(oldValue($_POST, 'name')) ?>" />
          <?php if (isset($errors['name'])): ?>
            <p class="field-error"><?= htmlspecialchars($errors['name']) ?></p>
          <?php endif; ?>

          <label for="email">E-Mail</label>
          <input id="email" type="text" name="email" value="<?= htmlspecialchars(oldValue($_POST, 'email')) ?>" />
          <?php if (isset($errors['email'])): ?>
            <p class="field-error"><?= htmlspecialchars($errors['email']) ?></p>
          <?php endif; ?>

          <label for="points">Punkte (0–100)</label>
          <input id="points" type="text" name="points" value="<?= htmlspecialchars(oldValue($_POST, 'points')) ?>" />
          <?php if (isset($errors['points'])): ?>
            <p class="field-error"><?= htmlspecialchars($errors['points']) ?></p>
          <?php endif; ?>

          <button type="submit">Speichern</button>
        </form>
      <?php endif; ?>
    </main>
  </body>
</html>
<?php
/*
 * Ausprobieren (vorher Ergebnis vorhersagen!):
 *
 *   Name        E-Mail              Punkte   Erwartung
 *   ----------  ------------------  -------  -------------------------------
 *   Linus       linus@example.org   0        gültig, "nicht bestanden" (0 ist erlaubt!)
 *   Linus       linus@example.org   100      gültig, "bestanden"
 *   Linus       linus@example.org   101      Fehler: Bereich
 *   Linus       linus@example.org   -1       Fehler: keine ganze Zahl (Minus ist keine Ziffer)
 *   Linus       linus@example.org   4.5      Fehler: keine ganze Zahl
 *   L           linus@example.org   50       Fehler: Name zu kurz
 *   Linus       linus.example.org   50       Fehler: E-Mail
 *   (leer)      (leer)              (leer)   drei Fehler
 *   "><b>x</b>  a@b.de              50       Name zu ... nein: gültig, aber als TEXT angezeigt
 *
 * Mit curl (Array statt String):
 *   curl -d "name=Linus&email=a@b.de&points[]=50" http://localhost:8000/03-module-06-php/05-validation/02-exam-form.php
 *
 * Häufiger Fehler:
 *   if (empty($_POST['points'])) { Fehler }   → 0 Punkte wären ein "Fehler".
 *   Richtig: auf fehlend bzw. leeren String prüfen, siehe validatePoints().
 */
