<?php
// Wiederverwendbarer Kopfbereich. Erwartet die Variable $pageTitle.
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($pageTitle ?? 'Ohne Titel') ?> – <?= APP_NAME ?></title>
  </head>
  <body>
    <header>
      <h1><?= APP_NAME ?>: <?= htmlspecialchars($pageTitle ?? 'Ohne Titel') ?></h1>
    </header>
    <main>
