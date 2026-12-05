<?php
/*
 * Optionale Übung 8c: include und require
 *
 * Im Browser: http://localhost:8000/module-05-php/08-extras/include-demo.php
 *
 * Mit include/require fügst du den Inhalt einer anderen PHP-Datei an dieser
 * Stelle ein. So kannst du Kopf- und Fußbereich, Konfiguration oder Funktionen
 * an EINER Stelle pflegen und auf vielen Seiten verwenden.
 *
 *   require      → Datei fehlt: fataler Fehler, Skript bricht ab
 *   include      → Datei fehlt: nur eine Warnung, Skript läuft weiter
 *   require_once → wie require, aber jede Datei höchstens einmal
 *   include_once → wie include, aber jede Datei höchstens einmal
 *
 * Faustregel: Für Funktionen und Konfiguration require_once,
 *             für wiederverwendbare HTML-Bausteine require oder include.
 */

// __DIR__ ist der Ordner dieser Datei. So funktioniert der Pfad unabhängig davon,
// aus welchem Ordner das Skript gestartet wird.
require_once __DIR__ . '/partials/config.php';
require_once __DIR__ . '/partials/config.php'; // wird ignoriert: bereits geladen

$pageTitle = 'Startseite';
require __DIR__ . '/partials/header.php';
?>
    <p>Dieser Absatz steht in include-demo.php. Kopf und Fuß kommen aus partials/.</p>
    <p>Version aus config.php: <?= APP_VERSION ?></p>

    <!--
      TODO 1: Ersetze require durch require_once beim Header und binde ihn zweimal ein.
              Was beobachtest du? Und was passiert mit require?
      TODO 2: Binde mit include eine Datei ein, die es nicht gibt (z. B. partials/sidebar.php).
              Was passiert? Wiederhole es mit require. Was ist der Unterschied?
    -->
<?php
require __DIR__ . '/partials/footer.php';
