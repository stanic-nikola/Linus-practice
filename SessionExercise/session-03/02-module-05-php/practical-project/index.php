<?php

// =====================================================
// Praxisprojekt: Studierendenverwaltung
// =====================================================
//
// Starten (im Ordner sessionExercise/session-03):
//   php -S localhost:8000 router.php
//
// Öffnen:
//   http://localhost:8000/02-module-05-php/practical-project/
//
// Bearbeite die Schritte in der Reihenfolge der README.md.

require_once __DIR__ . '/functions.php';

// -----------------------------------------------------
// Schritt 1: Datenmodell
// -----------------------------------------------------
// Vorgegebene Daten. Die erwarteten Ergebnisse in der README beziehen
// sich auf genau diese vier Personen.
//
// $students ist ein indiziertes Array (Schlüssel 0, 1, 2, 3).
// Jedes Element ist ein assoziatives Array mit den Schlüsseln
// "name" und "points".
$students = [
    ["name" => "Linus", "points" => 85],
    ["name" => "Anna", "points" => 92],
    ["name" => "Max", "points" => 40],
    ["name" => "Sarah", "points" => 65]
];

// TODO Schritt 1: Beantworte als Kommentar:
//   a) Wie lautet der Ausdruck für die Punkte von Max?
//   b) Wie viele Elemente hat $students, wie viele hat $students[0]?
//   c) Füge testweise eine fünfte Person hinzu. Was müsste sich später auf
//      der Seite ändern? (Entferne die Person danach wieder.)

// -----------------------------------------------------
// Schritt 5: Statistik berechnen
// -----------------------------------------------------
// TODO Schritt 5: Berechne mit den Funktionen aus functions.php und speichere
//                 jeweils in einer Variable:
//                 Gesamtzahl, bestanden, nicht bestanden, Durchschnitt, Bestehensquote.

?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Studierendenverwaltung</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <main>
      <h1>Studierendenverwaltung</h1>

      <section class="statistics">
        <h2>Statistik</h2>
        <?php
        /*
         * TODO Schritt 6a: Zeige hier, ÜBER der Tabelle, die Werte aus Schritt 5 an,
         *                  z. B. in einer Liste <ul> oder <dl>:
         *                  Anzahl Studierende, bestanden, nicht bestanden,
         *                  Durchschnittspunkte (eine Nachkommastelle) und
         *                  Bestehensquote in Prozent.
         *
         *                  Kurzform zur Ausgabe: <?= $variable ?> statt <?php echo $variable; ?>
         */
        ?>
      </section>

      <section>
        <h2>Ergebnisse</h2>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Punkte</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            /*
             * TODO Schritt 2: Erzeuge mit foreach für jede Person eine Tabellenzeile
             *                 <tr> mit Name und Punkten. Gib den Namen mit
             *                 htmlspecialchars() aus.
             *
             * TODO Schritt 3: Ergänze die Spalte "Status": "Bestanden" ab 50 Punkten,
             *                 sonst "Nicht bestanden". Zuerst direkt mit if/else.
             *
             * TODO Schritt 4: Ersetze die if/else-Logik aus Schritt 3 durch
             *                 getStatusLabel() aus functions.php.
             *
             * TODO Schritt 7: Die Zeile bekommt die CSS-Klasse "passed" oder "failed":
             *                 <tr class="passed"> bzw. <tr class="failed">
             */
            ?>
          </tbody>
        </table>
      </section>
    </main>
  </body>
</html>
