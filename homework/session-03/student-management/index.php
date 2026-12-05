<?php
/*
 * Hausaufgabe C: Studierendenverwaltung
 *
 * Starten (im Ordner homework/session-02):  php -S localhost:8000
 * Öffnen:  http://localhost:8000/student-management/
 */

require_once __DIR__ . '/functions.php';

// Vorgegebene Daten. Ändere sie nicht, die erwarteten Ergebnisse beziehen sich darauf.
// In Sitzung 3 kommen diese Daten aus einer Datenbank.
$students = [
    ["name" => "Linus", "points" => 85],
    ["name" => "Anna", "points" => 92],
    ["name" => "Max", "points" => 40],
    ["name" => "Sarah", "points" => 65]
];

// TODO 1: Berechne mit deinen Funktionen aus functions.php:
//         Gesamtzahl, Anzahl bestanden, Anzahl nicht bestanden,
//         Durchschnitt und Bestehensquote. Speichere jedes Ergebnis in einer Variable.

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
             * TODO 2: Erzeuge mit foreach für jede Person eine Tabellenzeile mit
             *         Name, Punkten und Status (getStatusLabel()).
             *         - Gib den Namen mit htmlspecialchars() aus.
             *         - Die Zeile bekommt die CSS-Klasse "passed" oder "failed",
             *           damit bestandene und nicht bestandene Personen
             *           unterschiedliche Farben haben.
             */
            ?>
          </tbody>
        </table>
      </section>

      <section>
        <h2>Statistik</h2>
        <?php
        /*
         * TODO 3: Zeige diese Werte an (z. B. in einer Liste <ul> oder <dl>):
         *         Anzahl Studierende, bestanden, nicht bestanden,
         *         Durchschnittspunkte (eine Nachkommastelle) und Bestehensquote in %.
         */
        ?>
      </section>
    </main>
  </body>
</html>
