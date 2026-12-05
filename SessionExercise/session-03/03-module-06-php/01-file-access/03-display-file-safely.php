<?php

// =====================================================
// Modul 6 · Block 6.1 · Beispiel 03
// Thema: Dateiinhalt sicher im Browser anzeigen (htmlspecialchars)
// Vorlesung: 06-PHP-File-und-DynHTML.pdf, Folie 5
//
// Ausführen (Browser): Server im Ordner sessionExercise/session-03 starten
//   php -S localhost:8000 router.php
// und öffnen:
//   http://localhost:8000/03-module-06-php/01-file-access/03-display-file-safely.php
// =====================================================

// Die Datei data/title-form.html enthält HTML-Code (ein kleines Formular).
//
// Wenn wir den Inhalt einfach mit echo ausgeben, behandelt der Browser ihn
// als HTML: Er zeigt ein echtes Formular an.
//
// Wenn wir den Inhalt vorher mit htmlspecialchars() "entschärfen", werden
// < > " ' & in sogenannte HTML-Entities umgewandelt, z. B. < zu &lt;.
// Der Browser zeigt dann den Quelltext als TEXT an.
//
// Warum ist das wichtig? Stell dir vor, die Datei stammt nicht von dir,
// sondern enthält Text von Besuchern (z. B. ein Gästebuch). Steht darin
// <script>...</script>, würde der Browser dieses JavaScript ausführen.
// Das nennt man Cross-Site-Scripting (XSS).

$file = __DIR__ . '/data/title-form.html';

// Bei fehlender Datei geben wir eine verständliche Meldung statt einer
// PHP-Warnung aus.
$fileContent = file_exists($file) ? file_get_contents($file) : false;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dateiinhalt sicher anzeigen</title>
    <link rel="stylesheet" href="../assets/styles.css" />
  </head>
  <body>
    <main>
      <h1>Dateiinhalt sicher anzeigen</h1>

      <?php if ($fileContent === false): ?>
        <p class="error">Die Datei title-form.html wurde nicht gefunden.</p>
      <?php else: ?>
        <h2>1. Ausgabe ohne htmlspecialchars()</h2>
        <p>Der Browser interpretiert den Dateiinhalt als HTML und zeigt ein Formular:</p>
        <div class="card">
          <?php
          // ACHTUNG: Nur machen, wenn du dem Inhalt vollständig vertraust!
          // Hier ist es eine Datei, die wir selbst geschrieben haben.
          echo $fileContent;
          ?>
        </div>

        <h2>2. Ausgabe mit htmlspecialchars()</h2>
        <p>Die spitzen Klammern werden zu <code>&amp;lt;</code> und <code>&amp;gt;</code>.
           Der Browser zeigt den Quelltext als Text an:</p>
        <pre><?= htmlspecialchars($fileContent) ?></pre>

        <p>Dateigröße: <?= filesize($file) ?> Bytes</p>
      <?php endif; ?>

      <h2>Fragen</h2>
      <ol>
        <li>Öffne den Seitenquelltext (Rechtsklick → „Seitenquelltext anzeigen“).
            Wie sieht Abschnitt 2 dort aus?</li>
        <li>Welche Variante ist richtig, wenn die Datei Texte von Besuchern enthält?</li>
        <li>Was würde passieren, wenn in der Datei <code>&lt;script&gt;alert('Hallo')&lt;/script&gt;</code>
            stünde und wir Variante 1 verwenden?</li>
      </ol>
    </main>
  </body>
</html>
<?php
/*
 * Hinweis zur Syntax oben:
 *   if (...):  ...  else:  ...  endif;
 * ist die "alternative Syntax" für if/else. Sie liest sich in HTML-Vorlagen
 * besser als geschweifte Klammern. Mehr dazu in Block 6.2.
 *
 * Probiere aus:
 * Füge in data/title-form.html testweise eine Zeile
 *   <p onclick="alert('Hallo')">Klick mich</p>
 * hinzu, lade die Seite neu und klicke in beiden Abschnitten auf den Text.
 * Entferne die Zeile danach wieder.
 */
