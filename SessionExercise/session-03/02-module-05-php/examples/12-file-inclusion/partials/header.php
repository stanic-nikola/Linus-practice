<?php

// Wiederverwendbarer Kopfbereich (HTML-Baustein).
// Erwartet die Variable $pageTitle von der Datei, die diesen Teil einbindet.
// Eingebundene Dateien teilen sich den Scope mit der Stelle, an der sie
// eingebunden werden (Folie 25: "Geltungsbereich von der Position des
// Befehlsaufrufs abhängig").
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($pageTitle ?? 'Ohne Titel') ?></title>
  </head>
  <body>
    <header>
      <h1><?= htmlspecialchars($pageTitle ?? 'Ohne Titel') ?></h1>
    </header>
    <main>
