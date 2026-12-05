<?php
/*
 * Übung 6.3: Produktfilter per GET
 *
 * Im Browser (Server im Ordner sessionExercise/session-03 mit router.php starten):
 *   http://localhost:8000/03-module-06-php/03-get-forms/exercise/
 *
 * Über ein GET-Formular wählt man eine Kategorie. Die Seite zeigt dann nur
 * die passenden Produkte. Die gefilterte URL (z. B. ?category=audio) kann man
 * als Lesezeichen speichern.
 */

require_once __DIR__ . '/functions.php';

// Vorgegebene, fiktive Daten
$products = [
    ['name' => 'Kopfhörer Studio', 'category' => 'audio', 'price' => 89.0],
    ['name' => 'Bluetooth-Lautsprecher', 'category' => 'audio', 'price' => 45.5],
    ['name' => 'Schreibtischlampe', 'category' => 'office', 'price' => 29.99],
    ['name' => 'Notizbuch A5', 'category' => 'office', 'price' => 4.5],
    ['name' => 'Webcam HD', 'category' => 'video', 'price' => 59.0],
];

$categoryLabels = [
    'audio' => 'Audio',
    'office' => 'Büro',
    'video' => 'Video',
];

// TODO 1: Lies die Kategorie mit readCategory($_GET, ...) aus.
//         Erlaubt sind die Schlüssel von $categoryLabels (Tipp: array_keys()).
$category = 'all';

// TODO 2: Filtere die Produkte mit filterProductsByCategory().
$visibleProducts = $products;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Übung 6.3: Produktfilter</title>
    <link rel="stylesheet" href="../../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Produkte</h1>

      <?php
      /*
       * TODO 3: Baue ein Formular mit method="get" und einem <select name="category">.
       *         - erste Option: value="all", Text "Alle Kategorien"
       *         - danach eine Option pro Eintrag in $categoryLabels (mit foreach)
       *         - die aktuell gewählte Kategorie bekommt das Attribut selected
       *         - ein Button "Filtern"
       *
       * TODO 4: Zeige "X Produkte" (Anzahl von $visibleProducts) und eine Liste
       *         <ul> mit einem <li> pro Produkt: "Name – 89,00 €"
       *         Gib den Namen mit htmlspecialchars() aus.
       *         Bei 0 Treffern: <p class="hint">Keine Produkte gefunden.</p>
       */
      ?>
    </main>
  </body>
</html>
<?php
/*
 * Ausprobieren, wenn du fertig bist:
 *   ?category=audio      → 2 Produkte
 *   ?category=office     → 2 Produkte
 *   ?category=Audio      → alle 5 Produkte (unbekannter Wert)
 *   ?category[]=audio    → alle 5 Produkte, keine Warnung
 *   (ohne Parameter)     → alle 5 Produkte
 *
 * Fragen:
 * 1. Wie sieht die URL nach dem Absenden aus? Woher kommt der Name "category"?
 * 2. Wie sieht die Request-Line im Network-Tab aus?
 *
 * Bonus: Ergänze ein Feld <input type="number" name="maxPrice" step="0.01" min="0">
 *        und die Bonus-Funktionen aus functions.php.
 */
