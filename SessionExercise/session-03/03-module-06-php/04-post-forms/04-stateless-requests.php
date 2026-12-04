<?php

// =====================================================
// Modul 6 · Block 6.4 · Beispiel 04
// Thema: PHP-Variablen überleben keinen Request (HTTP ist zustandslos)
//
// Im Browser (Server im Ordner sessionExercise/session-03 mit router.php):
//   http://localhost:8000/03-module-06-php/04-post-forms/04-stateless-requests.php
// =====================================================

// Bei JEDEM Request startet PHP dieses Skript von vorne:
//   - alle Variablen werden neu angelegt
//   - am Ende der Antwort werden sie wieder gelöscht
//
// PHP "merkt" sich also nichts zwischen zwei Requests. Das passt zur
// Zustandslosigkeit von HTTP aus Modul 4: Jeder Request steht für sich.
//
// Dieses Beispiel zeigt das mit einem Zähler, der beim Klick erhöht wird.

require_once __DIR__ . '/helpers.php';

// ---------------------------------------------------------------------
// Versuch 1: ein normaler Zähler
// ---------------------------------------------------------------------
// Bei jedem Request beginnt $clicks wieder bei 0. Nach $clicks++ ist er 1.
// Egal wie oft du klickst: Er wird nie größer als 1.
$clicks = 0;
if (isPostRequest()) {
    $clicks++;
}

// ---------------------------------------------------------------------
// Versuch 2: Der Browser schickt den bisherigen Stand mit
// ---------------------------------------------------------------------
// Ein verstecktes Feld (<input type="hidden">) enthält den bisherigen Stand.
// Der Browser schickt ihn bei jedem Absenden mit zurück. So "wandert" der
// Wert zwischen Browser und Server hin und her.
//
// ACHTUNG: Der Wert kommt vom Client und kann beliebig verändert werden
// (Developer Tools, curl). Für einen harmlosen Zähler ist das egal – für
// Preise, Rechte oder Punkte niemals!
$previousCount = readTextInput($_POST, 'count');

// ctype_digit() prüft, ob der String nur aus Ziffern besteht ("0", "12").
// Alles andere ("abc", "", "-1") werten wir als 0.
$hiddenCounter = ctype_digit($previousCount) ? (int) $previousCount : 0;
if (isPostRequest()) {
    $hiddenCounter++;
}
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Zustandslose Requests</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Merkt sich PHP etwas?</h1>

      <div class="card">
        <p>Versuch 1 – normale Variable <code>$clicks</code>: <strong><?= $clicks ?></strong></p>
        <p>Versuch 2 – Wert im versteckten Feld: <strong><?= $hiddenCounter ?></strong></p>
      </div>

      <form action="04-stateless-requests.php" method="post">
        <input type="hidden" name="count" value="<?= $hiddenCounter ?>" />
        <button type="submit">Klick zählen</button>
      </form>

      <p><a href="04-stateless-requests.php">Neu starten (GET)</a></p>

      <h2>Fragen</h2>
      <ol>
        <li>Klicke fünfmal. Warum bleibt Versuch 1 bei 1, während Versuch 2 weiterzählt?</li>
        <li>Ändere in den Developer Tools (Elements) den Wert des versteckten Feldes auf 100 und klicke. Was zeigt das?</li>
        <li>Öffne die Seite in einem zweiten Tab. Welchen Stand siehst du dort?</li>
        <li>Wie könnte ein Server Daten dauerhaft und sicher speichern? (Block 6.1: Dateien; später: Datenbanken und Sessions)</li>
      </ol>
    </main>
  </body>
</html>
