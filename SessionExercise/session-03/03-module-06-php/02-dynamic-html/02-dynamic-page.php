<?php

// =====================================================
// Modul 6 · Block 6.2 · Beispiel 02
// Thema: Dieselbe Seite DYNAMISCH erzeugt
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folien 7–9
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/02-dynamic-html/02-dynamic-page.php
// =====================================================

// Statisch (01-static-page.html):
//   Browser fragt an → Server liest Datei → Datei geht unverändert zurück.
//
// Dynamisch (diese Datei):
//   Browser fragt an → Server erkennt ".php" → PHP-Interpreter führt den Code
//   aus → nur die AUSGABE (fertiges HTML) geht an den Browser.
//
// Die Seite wird also im Moment der Anfrage neu erzeugt. Dadurch kann sie
// aktuelle Daten zeigen (Uhrzeit, Datenbankinhalte) oder auf den Benutzer
// reagieren (Suchbegriff, Formulareingaben).
//
// Wichtig: Der Browser bekommt NIE den PHP-Code zu sehen. Er weiß nicht
// einmal, dass PHP beteiligt war. Für ihn ist es ganz normales HTML.

// ---------------------------------------------------------------------
// 1. Daten vorbereiten (PHP-Teil oben, HTML-Teil unten)
// ---------------------------------------------------------------------
// Es hat sich bewährt, zuerst alle Werte zu berechnen und danach das HTML
// auszugeben. So bleibt das HTML übersichtlich.

$courseName = 'Web Engineering';

// date() liefert die aktuelle Uhrzeit des SERVERS (nicht des Browsers).
$currentTime = date('H:i:s');
$hour = (int) date('G'); // Stunde ohne führende Null, 0–23

// Bedingung: Die Begrüßung hängt von der Uhrzeit ab.
if ($hour < 12) {
    $greeting = 'Guten Morgen';
} elseif ($hour < 18) {
    $greeting = 'Guten Tag';
} else {
    $greeting = 'Guten Abend';
}

$studyTips = [
    'Wiederhole regelmäßig, statt alles am Ende zu lernen.',
    'Erkläre ein Thema laut in eigenen Worten.',
    'Schreibe kleine Programme, statt nur Code zu lesen.',
    'Mach nach 45 Minuten eine kurze Pause.',
];

// array_rand() liefert einen zufälligen SCHLÜSSEL (Index) des Arrays.
$todaysTip = $studyTips[array_rand($studyTips)];
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($courseName) ?> – dynamisch</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1><?= htmlspecialchars($greeting) ?>! Willkommen im Kurs <?= htmlspecialchars($courseName) ?></h1>

      <!-- Die Kurzform mit Gleichheitszeichen bedeutet: "gib diesen Wert aus".
           Sie ist gleichwertig zur Langform mit echo und Semikolon. -->
      <p>Diese Seite wurde um <strong><?= $currentTime ?></strong> Uhr auf dem Server erzeugt.</p>
      <p>Heutiger Lerntipp: <?php echo htmlspecialchars($todaysTip); ?></p>

      <p><a href="01-static-page.html">Zur statischen Version</a></p>

      <h2>Fragen</h2>
      <ol>
        <li>Lade die Seite mehrmals neu. Was ändert sich – und was ändert sich bei der statischen Seite?</li>
        <li>Öffne den Seitenquelltext. Wo ist der PHP-Code geblieben?</li>
        <li>Öffne die Developer Tools → Network. Welchen <code>Content-Type</code> hat die Response?</li>
      </ol>
    </main>
  </body>
</html>
<?php
/*
 * Ausblick (Folie 9): Bei echten Anwendungen kommen die Daten oft aus einer
 * Datenbank. Der Ablauf ist dann:
 *   Browser → Server → PHP-Interpreter → Datenbankabfrage → Daten → HTML → Browser
 * Hier stehen die Daten noch direkt im Code. Datenbanken behandeln wir in einer
 * späteren Sitzung.
 *
 * Probiere aus:
 * 1. Ergänze einen fünften Lerntipp und lade die Seite mehrmals neu.
 * 2. Gib zusätzlich das heutige Datum im Format 04.12.2026 aus (date('d.m.Y')).
 * 3. Ändere die Grenze 12 in eine kleinere Zahl und beobachte die Begrüßung.
 */
