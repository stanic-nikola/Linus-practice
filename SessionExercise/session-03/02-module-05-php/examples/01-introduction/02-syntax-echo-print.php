<?php

// =====================================================
// Thema: Grundlegende Syntax – Tags, Semikolon, Kommentare, echo und print
// Folien: Modul 5, Folien 6 und 9
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/01-introduction/02-syntax-echo-print.php
//
// Dieses Beispiel ist für das Terminal gedacht. Im Browser wird die Ausgabe
// als reiner Text angezeigt (siehe die nächsten Zeilen).

// PHP_SAPI verrät, WIE PHP gestartet wurde: 'cli' im Terminal,
// 'cli-server' beim Entwicklungsserver. Für den Browser schicken wir einen
// Header mit, damit die Zeilenumbrüche sichtbar bleiben (mehr zu header()
// in Modul 6). Im Terminal passiert hier nichts.
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. PHP-Tags
// =====================================================

/*
 * Eine PHP-Datei beginnt mit <?php. Dieses Tag muss ganz am Anfang stehen.
 *
 * Enthält eine Datei NUR PHP-Code (wie diese hier), lässt man das
 * schließende ?> am Dateiende weg. Grund: Steht nach ?> versehentlich noch
 * ein Leerzeichen oder eine Leerzeile, wird diese ausgegeben. Das kann später
 * z. B. beim Senden von HTTP-Headern stören.
 *
 * Stolperfalle: Ein ?> in einem Kommentar mit // beendet den PHP-Modus!
 * Deshalb steht dieser Text in einem Block-Kommentar mit Sternchen.
 */

// =====================================================
// 2. Anweisungen und Semikolon
// =====================================================

// Jede Anweisung endet mit einem Semikolon, wie in Java.
$course = 'Web Engineering';
$semester = 3;

// Häufiger Anfängerfehler: Semikolon vergessen.
// $course = 'Web Engineering'    ← fehlt ;  → "Parse error: syntax error"
//
// Mit "php -l datei.php" (l = lint) prüfst du eine Datei auf Syntaxfehler,
// ohne sie auszuführen.

// =====================================================
// 3. Kommentare
// =====================================================

// Einzeiliger Kommentar mit zwei Schrägstrichen.
# Einzeiliger Kommentar mit Raute (seltener verwendet).

/*
 * Mehrzeiliger Kommentar.
 * Alles zwischen /* und dem Gegenstück wird ignoriert.
 */

/**
 * Ein Kommentar mit zwei Sternchen am Anfang heißt DocBlock.
 * Er beschreibt Funktionen oder Klassen. Editoren wie VS Code zeigen ihn
 * als Hilfe an, wenn du die Funktion später verwendest.
 */

// =====================================================
// 4. Ausgabe mit echo
// =====================================================

echo "--- 1. echo ---\n";

// echo gibt Text aus. "\n" ist ein Zeilenumbruch (nur in doppelten
// Anführungszeichen, mehr dazu im Beispiel 05-strings.php).
echo "Hallo aus PHP!\n";

// echo kann mehrere Werte durch Komma getrennt ausgeben.
echo 'Kurs: ', $course, ', Semester: ', $semester, "\n";

// Mit dem Punkt verbindest du Strings zu einem neuen String (Verkettung).
// PHP_EOL ist eine Konstante für den Zeilenumbruch des Betriebssystems.
echo 'Kurs: ' . $course . PHP_EOL;

// Erwartete Ausgabe:
// Hallo aus PHP!
// Kurs: Web Engineering, Semester: 3
// Kurs: Web Engineering

// =====================================================
// 5. Ausgabe mit print
// =====================================================

echo "\n--- 2. print ---\n";

// print funktioniert fast wie echo. Unterschiede:
// - print nimmt genau EINEN Wert (keine Kommaliste).
// - print liefert immer 1 zurück, kann also in Ausdrücken stehen.
// In der Praxis verwendet man fast immer echo.
print "Hallo mit print!\n";

$result = print "print gibt aus und liefert danach 1 zurück.\n";
echo 'Rückgabewert von print: ' . $result . "\n";

// Erwartete Ausgabe:
// Hallo mit print!
// print gibt aus und liefert danach 1 zurück.
// Rückgabewert von print: 1

// =====================================================
// 6. Wo läuft PHP?
// =====================================================

echo "\n--- 3. Ausführungsumgebung ---\n";

// PHP kann auf zwei Arten laufen:
// - im Terminal (CLI = Command Line Interface): php datei.php
// - über einen Webserver: Der Browser fragt per HTTP an, der Server lässt
//   PHP die Datei ausführen und schickt die Ausgabe als Response zurück.
echo 'PHP läuft gerade als: ' . PHP_SAPI . "\n";
echo 'PHP-Version: ' . PHP_VERSION . "\n";

// Erwartete Ausgabe im Terminal:
// PHP läuft gerade als: cli
// PHP-Version: 8.x.y

// Frage:
// Was zeigt "PHP läuft gerade als:", wenn du diese Datei über
// http://localhost:8000/02-module-05-php/examples/01-introduction/02-syntax-echo-print.php
// im Browser aufrufst?

// Probiere aus:
// 1. Entferne das Semikolon hinter $semester = 3 und führe
//    "php -l 02-module-05-php/examples/01-introduction/02-syntax-echo-print.php" aus.
//    In welcher Zeile meldet PHP den Fehler? Setze das Semikolon danach wieder ein.
// 2. Versuche: print 'a', 'b'; Was passiert? Warum geht es mit echo?
