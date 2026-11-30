<?php
/*
 * Hausaufgabe B3: Strings
 *
 * Ausführen: php 03-strings.php
 */

$firstName = 'Linus';
$room = 'H 101';
$time = '14:00';

// ---------------------------------------------------------------------------
// Aufgabe 1: Interpolation und Verkettung
// ---------------------------------------------------------------------------
// TODO: Gib den Satz zweimal aus:
//       einmal mit doppelten Anführungszeichen und Interpolation,
//       einmal mit einfachen Anführungszeichen und Verkettung (.).
//
// Erwartete Ausgabe:
// Linus, deine Sprechstunde ist um 14:00 Uhr in Raum H 101.
// Linus, deine Sprechstunde ist um 14:00 Uhr in Raum H 101.


// ---------------------------------------------------------------------------
// Aufgabe 2: Einen String schrittweise aufbauen
// ---------------------------------------------------------------------------
$topics = ['HTTP', 'PHP', 'Formulare'];

// TODO: Baue mit .= und einer foreach-Schleife den String $list auf, sodass
//       jede Zeile mit "- " beginnt. Gib $list danach aus.
//
// Erwartete Ausgabe:
// - HTTP
// - PHP
// - Formulare


// ---------------------------------------------------------------------------
// Aufgabe 3: Benutzereingaben bereinigen
// ---------------------------------------------------------------------------
$rawEmail = '   Linus.Fritz@Example.ORG  ';

// TODO: Entferne die Leerzeichen und wandle die Adresse in Kleinbuchstaben um.
//       Gib das Ergebnis mit var_dump() aus.
//
// Erwartete Ausgabe:
// string(23) "linus.fritz@example.org"


// TODO: Prüfe mit str_contains(), ob die bereinigte Adresse ein "@" enthält,
//       und gib "gültig" oder "ungültig" aus.
//
// Erwartete Ausgabe:
// gültig


// TODO: Ermittle mit explode() den Teil hinter dem "@" (die Domain) und gib ihn aus.
//
// Erwartete Ausgabe:
// example.org
