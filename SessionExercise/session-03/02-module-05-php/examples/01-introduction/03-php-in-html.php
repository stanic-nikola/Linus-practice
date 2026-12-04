<?php

// =====================================================
// Thema: PHP und HTML kombinieren – statische vs. dynamische Seiten
// Folien: Modul 5, Folien 4 und 7–8 (Beispiel "beispiel2.php")
// =====================================================
//
// Im Browser (Server im Ordner sessionExercise/session-03):
//   http://localhost:8000/02-module-05-php/examples/01-introduction/03-php-in-html.php
//
// Im Terminal geht es auch. Dann siehst du das erzeugte HTML als Text:
//   php 02-module-05-php/examples/01-introduction/03-php-in-html.php
//
// -----------------------------------------------------
// Statisch vs. dynamisch
// -----------------------------------------------------
// Statische Seite: Eine .html-Datei liegt auf dem Server und wird bei jeder
// Anfrage unverändert ausgeliefert. Alle sehen denselben Inhalt.
//
// Dynamische Seite: Der Server ERZEUGT das HTML im Moment der Anfrage.
// Der Inhalt kann von Uhrzeit, Formulareingaben oder Daten abhängen.
//
// -----------------------------------------------------
// Server-Architektur (Folie 4)
// -----------------------------------------------------
// Typisch für PHP ist ein "LAMP"- bzw. "WAMP"-Stack:
//   Linux / Windows   – Betriebssystem
//   Apache            – Webserver, nimmt HTTP-Anfragen an
//   MySQL / MariaDB   – Datenbank (kommt in einer späteren Sitzung)
//   PHP               – Interpreter, führt .php-Dateien aus
//
// Der Webserver erkennt an der Endung ".php", dass er die Datei nicht
// einfach ausliefern darf, sondern zuerst den PHP-Interpreter starten muss.
//
// Bei uns übernimmt "php -S" die Rolle von Apache. Dieser eingebaute Server
// ist nur für die Entwicklung gedacht, nicht für den Betrieb im Internet.
//
// -----------------------------------------------------
// Warum reicht Live Server in VS Code nicht?
// -----------------------------------------------------
// Live Server ist ein reiner Dateiserver: Er schickt Dateien unverändert an
// den Browser. Eine .php-Datei käme als Quelltext oder Download an, der
// PHP-Code würde NIE ausgeführt. Für PHP brauchst du einen Server, der vor
// dem Ausliefern den PHP-Interpreter startet: php -S, Apache, nginx + PHP-FPM.

// Variablen vorbereiten (wie auf Folie 7).
$title = 'Web-Engineering';
$greeting = 'Willkommen im Kurs!';
$hour = (int) date('G'); // aktuelle Stunde 0–23 als Zahl

// Ein Wert, der von der Uhrzeit abhängt: Das kann eine statische Seite nicht.
if ($hour < 12) {
    $timeOfDay = 'Guten Morgen';
} elseif ($hour < 18) {
    $timeOfDay = 'Guten Tag';
} else {
    $timeOfDay = 'Guten Abend';
}
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <title><?php echo $title; ?></title>
  </head>
  <body>
    <h1><?= $title ?></h1>

    <p><?= $greeting ?></p>
    <p><?= $timeOfDay ?>! Diese Begrüßung hat der Server um <?= date('H:i') ?> Uhr gewählt.</p>

    <?php if ($hour >= 22 || $hour < 6): ?>
      <p>Schon so spät? Denk an eine Pause.</p>
    <?php endif; ?>
  </body>
</html>
<?php

// Erwartete Ausgabe (Seitenquelltext im Browser, Uhrzeit abweichend):
//
//   <title>Web-Engineering</title>
//   ...
//   <h1>Web-Engineering</h1>
//   <p>Willkommen im Kurs!</p>
//   <p>Guten Tag! Diese Begrüßung hat der Server um 14:05 Uhr gewählt.</p>
//
// Der Hinweis "Schon so spät?" erscheint nur zwischen 22 und 6 Uhr.
// Steht er nicht im Quelltext, wurde er auf dem Server gar nicht erst erzeugt.
// Das ist der Unterschied zu CSS "display: none": Dort wäre der Text im
// HTML vorhanden und nur unsichtbar.

// Hinweis zur Schreibweise:
// if (...): ... endif; ist die "alternative Syntax" für Kontrollstrukturen.
// Sie ist in HTML-Vorlagen besser lesbar als geschweifte Klammern.
// Mehr dazu in 18-dynamic-html/index.php.

// Frage:
// Welche Teile dieser Datei führt PHP aus, welche verarbeitet der Browser?
// Markiere gedanklich jede Zeile mit "Server" oder "Browser".

// Probiere aus:
// 1. Öffne die Datei einmal über Live Server (falls installiert) oder per
//    Doppelklick. Was siehst du? Vergleiche mit http://localhost:8000/...
// 2. Ändere die Bedingung so, dass der Hinweis "Schon so spät?" jetzt
//    erscheint. Prüfe im Seitenquelltext, dass er nun im HTML steht.
