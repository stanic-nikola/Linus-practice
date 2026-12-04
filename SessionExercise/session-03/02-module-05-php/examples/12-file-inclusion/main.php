<?php

// =====================================================
// Thema: Dateien einbinden – include, require, *_once, __DIR__
// Folien: Modul 5, Folien 25–26
// =====================================================
//
// Im Browser (Server im Ordner sessionExercise/session-03):
//   http://localhost:8000/02-module-05-php/examples/12-file-inclusion/main.php
// Im Terminal:
//   php 02-module-05-php/examples/12-file-inclusion/main.php
//
// Dateien in diesem Ordner:
//   main.php               – diese Seite
//   lib/grading.php        – Funktionen (nur PHP, keine Ausgabe)
//   partials/header.php    – HTML-Kopf
//   partials/footer.php    – HTML-Fuß
//   missing-file-demo.php  – zeigt, was bei fehlenden Dateien passiert
//
// -----------------------------------------------------
// Wozu Dateien einbinden?
// -----------------------------------------------------
// Größere Anwendungen teilt man auf: Funktionen in eine Datei, Kopf und
// Fuß der Seite in eigene Bausteine. Jede Seite bindet sie ein. Ändert man
// den Kopf, ändert er sich auf allen Seiten.
//
// include/require fügen den Code der anderen Datei an genau dieser Stelle
// ein – so, als stünde er hier.
//
//   require       Datei fehlt → fataler Fehler, Skript bricht sofort ab
//   include       Datei fehlt → nur Warnung, Skript läuft weiter
//   require_once  wie require, lädt jede Datei aber höchstens einmal
//   include_once  wie include, lädt jede Datei aber höchstens einmal
//
// Faustregeln:
// - Funktionen, Klassen, Konfiguration: require_once
//   (ohne sie funktioniert nichts, und doppelt laden wäre ein Fehler)
// - HTML-Bausteine, die mehrfach vorkommen dürfen: require
// - include nur für wirklich optionale Teile (Folie 26)
//
// Klammern sind erlaubt, aber unnötig: require('a.php') = require 'a.php'

// -----------------------------------------------------
// Pfade mit __DIR__
// -----------------------------------------------------
// __DIR__ ist der Ordner, in dem DIESE Datei liegt.
// Ein relativer Pfad wie 'lib/grading.php' hängt dagegen davon ab, aus
// welchem Ordner das Skript gestartet wurde (Arbeitsverzeichnis). Im
// Terminal ist das oft ein anderer Ordner als beim Server. Mit __DIR__
// funktioniert der Pfad immer.

require_once __DIR__ . '/lib/grading.php';
require_once __DIR__ . '/lib/grading.php'; // wird ignoriert: schon geladen

// Sicherheit (Folie 26): Der Pfad einer eingebundenen Datei darf NIE aus
// Benutzereingaben stammen, z. B. require $_GET['page'];
// Sonst könnte jemand beliebige Dateien des Servers laden oder ausführen.

$pageTitle = 'Prüfungsergebnisse';

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 50],
];

// Der Header verwendet $pageTitle. Er "sieht" die Variable, weil
// eingebundene Dateien den Scope der einbindenden Stelle teilen.
require __DIR__ . '/partials/header.php';
?>
      <p>Bestehensgrenze: <?= PASSING_THRESHOLD ?> Punkte (Konstante aus lib/grading.php)</p>
      <ul>
        <?php foreach ($students as $student): ?>
          <li><?= htmlspecialchars($student['name']) ?>: <?= $student['points'] ?> Punkte – <?= gradeLabel($student['points']) ?></li>
        <?php endforeach; ?>
      </ul>
<?php
require __DIR__ . '/partials/footer.php';

/*
 * Erwartete Ausgabe (Ausschnitt):
 *
 *   <title>Prüfungsergebnisse</title>
 *   ...
 *   <li>Linus: 85 Punkte – Bestanden</li>
 *   <li>Max: 40 Punkte – Nicht bestanden</li>
 *   <li>Sarah: 50 Punkte – Bestanden</li>
 *   ...
 *   <footer>
 *
 * Frage:
 * Was passiert, wenn du die zweite require_once-Zeile in require änderst?
 * (Tipp: "Cannot redeclare ...")
 *
 * Probiere aus:
 * 1. Lege eine zweite Seite about.php an, die denselben Header und Footer
 *    einbindet, aber einen anderen $pageTitle setzt.
 * 2. Starte das Skript aus einem anderen Ordner, z. B. im Ordner
 *    sessionExercise:  php session-03/02-module-05-php/examples/12-file-inclusion/main.php
 *    Es funktioniert dank __DIR__. Ersetze testweise __DIR__ . '/lib/grading.php'
 *    durch 'lib/grading.php' und wiederhole das. Was passiert?
 *    Stelle den Pfad danach wieder her.
 */
