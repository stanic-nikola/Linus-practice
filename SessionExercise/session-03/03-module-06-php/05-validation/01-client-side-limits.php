<?php

// =====================================================
// Modul 6 · Block 6.5 · Beispiel 01
// Thema: Clientseitige Einschränkungen lassen sich umgehen
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 13
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/05-validation/01-client-side-limits.php
// =====================================================

// HTML kann Eingaben schon im Browser einschränken:
//   maxlength="5", required, type="number", min="0", max="100", pattern="..."
//
// Das ist bequem für ehrliche Benutzer – aber KEIN Schutz, denn:
//   - man kann die Attribute in den Developer Tools einfach löschen
//   - man kann Requests mit curl ganz ohne Browser schicken
//   - ältere oder ungewöhnliche Clients kennen manche Attribute nicht
//
// "Never trust the user" (Folie 13): Der Server muss JEDEN Wert selbst prüfen.
//
// Diese Seite PRÜFT NICHTS. Sie zeigt nur, was beim Server angekommen ist.

require_once __DIR__ . '/validation.php'; // enthält describeRawValue()

$receivedPostalCode = $_POST['postalCode'] ?? null;
$receivedPoints = $_POST['points'] ?? null;
$isSubmitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Clientseitige Einschränkungen</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Kann man HTML-Einschränkungen umgehen?</h1>

      <form action="01-client-side-limits.php" method="post">
        <label for="postalCode">Postleitzahl (maxlength="5", required)</label>
        <input id="postalCode" type="text" name="postalCode" maxlength="5" required />

        <label for="points">Punkte (type="number", min="0", max="100", required)</label>
        <input id="points" type="number" name="points" min="0" max="100" required />

        <button type="submit">Absenden</button>
      </form>

      <?php if ($isSubmitted): ?>
        <h2>Beim Server angekommen</h2>
        <pre>postalCode: <?= htmlspecialchars(describeRawValue($receivedPostalCode)) ?>

points:     <?= htmlspecialchars(describeRawValue($receivedPoints)) ?></pre>
      <?php endif; ?>

      <h2>Aufgabe: Umgehe die Einschränkungen</h2>
      <ol>
        <li>Öffne die Developer Tools (Elements), lösche bei der Postleitzahl das Attribut
            <code>maxlength</code> und sende <code>123456789</code>.</li>
        <li>Ändere bei den Punkten <code>type="number"</code> in <code>type="text"</code>
            und sende <code>zwölf</code> oder <code>-5</code>.</li>
        <li>Sende den Request ganz ohne Browser mit curl (zweites Terminal):
          <pre>curl -d "postalCode=ABCDEFGHIJ&amp;points=999" http://localhost:8000/03-module-06-php/05-validation/01-client-side-limits.php</pre>
        </li>
        <li>Sende ein Array statt eines Strings:
          <pre>curl -d "points[]=50" http://localhost:8000/03-module-06-php/05-validation/01-client-side-limits.php</pre>
        </li>
      </ol>
      <p class="hint">Fazit: Clientseitige Prüfung verbessert die Bedienung.
         Sicherheit und korrekte Daten bringt nur die Prüfung auf dem Server.
         → weiter mit <a href="02-exam-form.php">02-exam-form.php</a></p>
    </main>
  </body>
</html>
