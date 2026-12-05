<?php

// =====================================================
// Thema: Hello World – PHP läuft auf dem Server
// Folien: Modul 5, Folien 2–8
// =====================================================
//
// Ausführen im Terminal (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/01-introduction/01-hello-world.php
//
// Ausführen im Browser (Server im Ordner sessionExercise/session-03 starten):
//   php -S localhost:8000 router.php
//   http://localhost:8000/02-module-05-php/examples/01-introduction/01-hello-world.php
//
// -----------------------------------------------------
// Was ist PHP?
// -----------------------------------------------------
// PHP wurde 1995 von Rasmus Lerdorf als "Personal Home Page Tools"
// entwickelt. Heute steht die Abkürzung für "PHP: Hypertext Preprocessor".
// (Auf Folie 3 steht "Hypertext Processor". Die offizielle Bezeichnung auf
// php.net lautet "Preprocessor".)
//
// Der Name verrät die Idee: PHP verarbeitet eine Datei, BEVOR sie an den
// Browser geht ("pre" = vorher). Der Browser bekommt nur das Ergebnis.
//
// Ablauf bei einer Anfrage (Folie 5):
//
//   Browser ── GET /hello.php ──▶ Webserver ──▶ PHP-Interpreter
//                                                 führt den Code aus
//   Browser ◀── fertiges HTML ── Webserver ◀── Ausgabe (HTML)
//
// Wichtig: Der PHP-Code verlässt den Server nie. Rechtsklick im Browser →
// "Seitenquelltext anzeigen" zeigt nur das erzeugte HTML.

/*
 * Alles zwischen dem öffnenden Tag <?php und dem schließenden Tag ?> ist
 * PHP-Code und wird auf dem Server ausgeführt.
 * Jede Anweisung endet mit einem Semikolon (;).
 *
 * Achtung, Stolperfalle: In einem Kommentar mit // beendet ein ?> den
 * PHP-Modus trotzdem! Deshalb steht diese Erklärung in einem Block-Kommentar.
 */

$studentName = 'Linus';

// date() liefert die aktuelle Uhrzeit des SERVERS als Text.
// random_int() erzeugt eine Zufallszahl zwischen 1 und 100.
// Beide Werte ändern sich bei jedem Aufruf. Genau das unterscheidet eine
// dynamische Seite von einer statischen HTML-Datei.
$serverTime = date('H:i:s');
$randomNumber = random_int(1, 100);

/*
 * Das schließende Tag in der nächsten Zeile beendet den PHP-Modus.
 * Alles danach wird unverändert ausgegeben, bis wieder ein <?php kommt.
 */
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <title>Hello World mit PHP</title>
  </head>
  <body>
    <h1>Hallo, <?php echo $studentName; ?>!</h1>

    <?php
    /*
     * <?= $wert ?> ist die Kurzform für <?php echo $wert; ?>
     * Man nennt sie "Short Echo Tag". Sie funktioniert in jedem PHP 8.
     */
    ?>
    <p>Diese Seite wurde um <?= $serverTime ?> Uhr auf dem Server erzeugt.</p>
    <p>Zufallszahl vom Server: <?= $randomNumber ?></p>
    <p>PHP-Version auf dem Server: <?= PHP_VERSION ?></p>
  </body>
</html>
<?php

// Erwartete Ausgabe im Terminal (Uhrzeit und Zahl sind bei dir anders):
//
//   <!doctype html>
//   ...
//       <h1>Hallo, Linus!</h1>
//       <p>Diese Seite wurde um 14:03:12 Uhr auf dem Server erzeugt.</p>
//   ...
//
// Im Terminal siehst du HTML als Text, weil kein Browser es darstellt.
// Im Browser siehst du eine fertig gestaltete Seite.

// Frage:
// Lade die Seite im Browser mehrmals neu. Was ändert sich und warum?
// Was würde sich bei einer statischen HTML-Datei ändern?

// Frage:
// Öffne im Browser den Seitenquelltext. Findest du dort $studentName oder
// random_int? Warum nicht?

// Probiere aus:
// Ersetze 'Linus' durch deinen eigenen Namen, speichere und lade neu.
// Du musst den Server dafür nicht neu starten. Warum nicht?
