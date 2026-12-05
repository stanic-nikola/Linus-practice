<?php
/*
 * Übung 6.2: Produktübersicht eines fiktiven Shops
 *
 * Im Browser (Server im Ordner sessionExercise/session-03 mit router.php starten):
 *   http://localhost:8000/03-module-06-php/02-dynamic-html/exercise/
 *
 * Ziel: Die komplette Tabelle wird aus dem Array $products erzeugt.
 * Im HTML darf kein Produktname und kein Preis fest stehen.
 */

require_once __DIR__ . '/functions.php';

// Vorgegebene, fiktive Daten. Später könnten sie aus einer Datenbank kommen.
$products = [
    ['name' => 'Notebook Pro 14', 'price' => 1299.0, 'stock' => 8],
    ['name' => 'USB-C Kabel', 'price' => 9.5, 'stock' => 3],
    ['name' => 'Monitor 27"', 'price' => 279.99, 'stock' => 0],
    ['name' => 'Tastatur <Compact>', 'price' => 49.0, 'stock' => 5],
];

// TODO 1: Zähle mit einer foreach-Schleife, wie viele Produkte vorrätig sind
//         (stock > 0), und speichere das Ergebnis in $availableCount.
$availableCount = 0;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Übung 6.2: Produktübersicht</title>
    <link rel="stylesheet" href="../../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Produktübersicht</h1>

      <?php
      /*
       * TODO 2: Wenn $products leer ist, zeige nur den Absatz
       *         <p class="hint">Keine Produkte vorhanden.</p>
       *         Sonst zeige "X von Y Produkten sind vorrätig." und die Tabelle.
       *
       * TODO 3: Erzeuge mit foreach für jedes Produkt eine Tabellenzeile:
       *         <tr class="..."> mit getAvailabilityClass()
       *           <td>Name</td>         (mit htmlspecialchars()!)
       *           <td>Preis</td>        (mit formatPrice())
       *           <td>Verfügbarkeit</td> (mit getAvailabilityLabel())
       *         </tr>
       *
       * Tipp: Verwende die alternative Syntax (foreach ...: endforeach; if ...: else: endif;)
       *       wie in ../03-course-catalog.php.
       */
      ?>
      <table>
        <thead>
          <tr>
            <th>Produkt</th>
            <th>Preis</th>
            <th>Verfügbarkeit</th>
          </tr>
        </thead>
        <tbody>
          <!-- TODO 3: Zeilen hier erzeugen -->
        </tbody>
      </table>
    </main>
  </body>
</html>
<?php
/*
 * Bonus:
 * 1. Sortiere die Produkte vor der Ausgabe nach Preis (aufsteigend) mit usort().
 * 2. Zeige unter der Tabelle den Gesamtwert des Lagers an (Summe aus price * stock),
 *    formatiert mit formatPrice().
 */
