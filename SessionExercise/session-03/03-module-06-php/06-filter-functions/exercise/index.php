<?php
/*
 * Übung 6.6: Feedback-Formular mit Filter-Funktionen
 *
 * Im Browser (Server im Ordner sessionExercise/session-03 mit router.php starten):
 *   http://localhost:8000/03-module-06-php/06-filter-functions/exercise/
 *
 * Das Formular ist vorgegeben. Du ergänzt die Auswertung:
 *   - die E-Mail direkt mit filter_input()
 *   - die Bewertung mit deiner Funktion readIntInRange() (nutzt filter_var())
 */

require_once __DIR__ . '/functions.php';

$isSubmitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

// TODO 1: Lies die E-Mail mit filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL).
$email = null;

// TODO 2: Erzeuge $emailMessage:
//         null  → 'Bitte gib deine E-Mail-Adresse ein.'
//         false → 'Die E-Mail-Adresse ist ungültig.'
//         sonst → 'Wir antworten an: ' . $email
$emailMessage = '';

// TODO 3: Lies die Bewertung mit readIntInRange($_POST, 'rating', 1, 5)
//         und erzeuge die Meldung mit createRatingMessage().
$ratingMessage = '';
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Übung 6.6: Feedback</title>
    <link rel="stylesheet" href="../../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Feedback zur Sitzung</h1>

      <form action="index.php" method="post" novalidate>
        <label for="email">E-Mail</label>
        <input id="email" type="text" name="email" />

        <label for="rating">Bewertung (1–5 Sterne)</label>
        <input id="rating" type="text" name="rating" />

        <button type="submit">Absenden</button>
      </form>

      <?php if ($isSubmitted): ?>
        <div class="card">
          <!-- TODO 4: Gib $emailMessage und $ratingMessage in je einem <p> aus.
                       Denke an htmlspecialchars() – die E-Mail stammt vom Benutzer. -->
        </div>
      <?php endif; ?>
    </main>
  </body>
</html>
<?php
/*
 * Testfälle (vorher Ergebnis vorhersagen):
 *   E-Mail                 Bewertung   Erwartung
 *   linus@example.org      5           beides gültig
 *   linus@example.org      0           Bewertung ungültig (Bereich 1–5)
 *   linus.example.org      3           E-Mail ungültig
 *   (leer)                 (leer)      beides "ungültig" (Felder sind da, aber leer)
 *
 * "Fehlt"-Meldungen siehst du nur, wenn Felder gar nicht gesendet werden:
 *   curl -d "rating=4" http://localhost:8000/03-module-06-php/06-filter-functions/exercise/
 *
 * Bonus: Ergänze ein optionales Feld "comment" und lies es mit
 *        filter_input(INPUT_POST, 'comment', FILTER_UNSAFE_RAW).
 *        Gib den Kommentar (falls vorhanden) mit htmlspecialchars() aus.
 */
