<?php
/*
 * Übung 6.4: Workshop-Anmeldung per POST
 *
 * Im Browser (Server im Ordner sessionExercise/session-03 mit router.php starten):
 *   http://localhost:8000/03-module-06-php/04-post-forms/exercise/
 *
 * Beim ersten Aufruf (GET) wird das Formular angezeigt.
 * Nach dem Absenden (POST) erscheint eine Bestätigung – oder ein Hinweis,
 * wenn Name oder Workshop fehlen. Es wird nichts gespeichert.
 */

require_once __DIR__ . '/functions.php';

// Vorgegebene Workshops (Schlüssel = Wert im Formular, Wert = Anzeigetext)
$workshops = [
    'php-basics' => 'PHP-Grundlagen',
    'http' => 'HTTP verstehen',
    'css-layout' => 'CSS-Layouts',
];

// TODO 1: Bestimme mit isPostMethod($_SERVER), ob das Formular abgeschickt wurde.
$isSubmitted = false;

// TODO 2: Lies mit readTextField() den Namen ("name") und den Workshop ("workshop")
//         und mit readCheckbox() die Checkbox "certificate" aus $_POST.
$name = '';
$workshopKey = '';
$needsCertificate = false;

// TODO 3: Ist $workshopKey kein Schlüssel von $workshops, setze ihn auf ''.
//         (Jemand könnte das Formular manipulieren.)

// TODO 4: Bestimme $isComplete: true, wenn Name UND Workshop nicht leer sind.
$isComplete = false;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Übung 6.4: Workshop-Anmeldung</title>
    <link rel="stylesheet" href="../../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Workshop-Anmeldung</h1>

      <?php
      /*
       * TODO 5: Wenn abgeschickt UND vollständig:
       *           <p class="success"> mit createRegistrationSummary(...),
       *           geschützt mit htmlspecialchars(). Verwende den ANZEIGETEXT des
       *           Workshops ($workshops[$workshopKey]), nicht den Schlüssel.
       *         Wenn abgeschickt, aber unvollständig:
       *           <p class="error">Bitte Name und Workshop angeben.</p>
       *           und das Formular erneut anzeigen (mit den bisherigen Werten).
       *         Sonst: nur das Formular.
       *
       * TODO 6: Das Formular:
       *   - method="post", action="index.php"
       *   - Textfeld name="name" (value vorbelegt, geschützt)
       *   - <select name="workshop"> mit einer leeren Option und einer Option pro Workshop
       *   - Checkbox name="certificate" value="yes" mit Label "Teilnahmebescheinigung gewünscht"
       *   - Button "Anmelden"
       */
      ?>
    </main>
  </body>
</html>
<?php
/*
 * Ausprobieren, wenn du fertig bist:
 * 1. Formular leer absenden → Fehlermeldung.
 * 2. Mit Name "<b>Linus</b>" absenden → Name erscheint als Text, nicht fett.
 * 3. Im Network-Tab: Methode, Content-Type und Form Data notieren.
 * 4. Mit curl ohne Browser testen:
 *      curl -d "name=Linus&workshop=http&certificate=yes" http://localhost:8000/03-module-06-php/04-post-forms/exercise/
 *
 * Bonus: Hänge an die action-URL einen Query-Parameter ?source=exercise an
 *        und zeige unter der Bestätigung "Quelle: exercise" an (aus $_GET,
 *        mit Whitelist und htmlspecialchars()).
 */
