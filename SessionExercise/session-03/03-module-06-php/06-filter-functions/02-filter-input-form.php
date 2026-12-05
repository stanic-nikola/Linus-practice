<?php

// =====================================================
// Modul 6 · Block 6.6 · Beispiel 02
// Thema: Formulardaten mit filter_input() lesen und prüfen
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 14–16
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/06-filter-functions/02-filter-input-form.php
//
// Hinweis: Im Terminal (php datei.php) gibt es keinen HTTP-Request.
// filter_input() liefert dort immer null ("Parameter fehlt").
// =====================================================

// filter_input() erledigt drei Dinge in EINEM Aufruf:
//   1. Parameter aus dem Request holen (INPUT_GET = Query-String, INPUT_POST = Body)
//   2. fehlenden Parameter erkennen                      → null
//   3. Wert prüfen und umwandeln                         → false oder z. B. int
//
// Damit entfallen ?? und is_string() aus den Blöcken 6.3–6.5.
//
// Achtung: filter_input() liest den ORIGINAL-Request. Werte, die man im Code
// in $_POST hineinschreibt, sieht filter_input() nicht.

require_once __DIR__ . '/helpers.php';

// =====================================================
// 1. Punkte per POST (ganze Zahl von 0 bis 100)
// =====================================================

$points = filter_input(
    INPUT_POST,
    'points',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 0,
            'max_range' => 100,
        ],
    ]
);

// Drei Fälle, strikt geprüft. Die Reihenfolge null → false → gültig ist wichtig.
if ($points === null) {
    $pointsMessage = 'Parameter fehlt.';
} elseif ($points === false) {
    $pointsMessage = 'Ungültige Punktzahl.';
} else {
    $pointsMessage = 'Gültige Punktzahl: ' . $points;
}

// =====================================================
// 2. E-Mail per POST
// =====================================================

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

// =====================================================
// 3. Körpergröße per GET (Beispiel von Folie 16)
// =====================================================

$heightInCm = filter_input(INPUT_GET, 'height', FILTER_VALIDATE_FLOAT);

if ($heightInCm === null) {
    $heightMessage = 'Parameter "height" nicht gesetzt.';
} elseif ($heightInCm === false) {
    $heightMessage = 'Parameter "height" ist kein gültiger Float-Wert.';
} else {
    // $heightInCm ist jetzt wirklich ein float, man kann damit rechnen.
    $heightMessage = 'Gültig: ' . $heightInCm . ' cm = ' . ($heightInCm / 100) . ' m';
}

// =====================================================
// 4. Rohwert für die Anzeige: FILTER_UNSAFE_RAW
// =====================================================

// FILTER_UNSAFE_RAW liefert den Wert UNVERÄNDERT (oder null/false).
// "unsafe" heißt: Er ist ungeprüft – bei der Ausgabe also htmlspecialchars()!
$rawPoints = filter_input(INPUT_POST, 'points', FILTER_UNSAFE_RAW);
$rawEmail = filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW);

$isSubmitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>filter_input()</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Eingaben mit filter_input() prüfen</h1>

      <form action="02-filter-input-form.php" method="post" novalidate>
        <label for="points">Punkte (0–100)</label>
        <input id="points" type="text" name="points" value="<?= is_string($rawPoints) ? htmlspecialchars($rawPoints) : '' ?>" />

        <label for="email">E-Mail</label>
        <input id="email" type="text" name="email" value="<?= is_string($rawEmail) ? htmlspecialchars($rawEmail) : '' ?>" />

        <button type="submit">Prüfen</button>
      </form>

      <?php if ($isSubmitted): ?>
        <div class="card">
          <p><strong>points:</strong> <?= htmlspecialchars($pointsMessage) ?></p>
          <p><strong>email:</strong> <?= htmlspecialchars(describeFilterResult($email)) ?></p>
        </div>
      <?php endif; ?>

      <h2>GET-Parameter height (Folie 16)</h2>
      <p><?= htmlspecialchars($heightMessage) ?></p>
      <ul>
        <li><a href="02-filter-input-form.php">ohne height</a> → null</li>
        <li><a href="02-filter-input-form.php?height=185.5">?height=185.5</a> → gültig</li>
        <li><a href="02-filter-input-form.php?height=185,5">?height=185,5</a> → false</li>
        <li><a href="02-filter-input-form.php?height=gro%C3%9F">?height=groß</a> → false</li>
        <li><a href="02-filter-input-form.php?height[]=180">?height[]=180</a> → false (Array)</li>
      </ul>
    </main>
  </body>
</html>
<?php
/*
 * Ausprobieren (Vorhersage zuerst!):
 *
 *   points   Erwartung
 *   ------   ---------------------------
 *   0        Gültige Punktzahl: 0
 *   100      Gültige Punktzahl: 100
 *   101      Ungültige Punktzahl.
 *   4.5      Ungültige Punktzahl.
 *   (leer)   Ungültige Punktzahl.   ← leeres Feld ist DA, aber leer → false, nicht null
 *
 * "Parameter fehlt." siehst du nur, wenn das Feld gar nicht gesendet wird:
 *   curl -d "email=linus@example.org" http://localhost:8000/03-module-06-php/06-filter-functions/02-filter-input-form.php
 *
 * Fragen:
 * 1. Warum ergibt ein leeres Punkte-Feld false und nicht null?
 * 2. Was würde passieren, wenn man statt "$points === false" nur "!$points" schreibt?
 *    Teste es mit 0 Punkten.
 * 3. Die E-Mail "test@example.org" ist gültig. Heißt das, dass es das Postfach gibt?
 */
