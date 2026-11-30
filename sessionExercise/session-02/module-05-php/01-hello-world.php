<?php
/*
 * Übung 1: Hello World – PHP läuft auf dem Server
 *
 * Ausführen im Terminal:  php 01-hello-world.php
 * Ausführen im Browser:   http://localhost:8000/module-05-php/01-hello-world.php
 *                         (Server im Ordner sessionExercise/session-02 starten)
 *
 * Alles zwischen <?php und ?> wird auf dem Server ausgeführt.
 * Alles außerhalb wird unverändert ausgegeben.
 */

$studentName = 'Linus';
$serverTime = date('H:i:s');
$randomNumber = random_int(1, 100);
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <title>Hello World mit PHP</title>
  </head>
  <body>
    <h1>Hallo, <?= $studentName ?>!</h1>

    <?php /* Die Kurzform <?= $serverTime ?> bedeutet dasselbe wie <?php echo $serverTime; ?> */ ?>
    <p>Diese Seite wurde um <?= $serverTime ?> Uhr auf dem Server erzeugt.</p>
    <p>Zufallszahl vom Server: <?php echo $randomNumber; ?></p>

    <!-- TODO: Gib mit PHP die installierte PHP-Version aus. Tipp: Funktion phpversion() -->

    <!-- TODO: Gib das heutige Datum im Format 30.11.2026 aus. Tipp: date('d.m.Y') -->
  </body>
</html>
