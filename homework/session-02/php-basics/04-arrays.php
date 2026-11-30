<?php
/*
 * Hausaufgabe B4: Arrays
 *
 * Ausführen: php 04-arrays.php
 */

// ---------------------------------------------------------------------------
// Aufgabe 1: Indiziertes Array
// ---------------------------------------------------------------------------
$weekPlan = ['Vorlesung', 'Übung', 'Selbststudium'];

// TODO: Ändere das zweite Element in "Tutorium", hänge "Sport" an
//       und gib die Anzahl der Elemente und das erste Element aus.
//
// Erwartete Ausgabe:
// 4 Einträge, zuerst: Vorlesung


// ---------------------------------------------------------------------------
// Aufgabe 2: Assoziatives Array
// ---------------------------------------------------------------------------
// TODO: Lege ein assoziatives Array $book mit den Schlüsseln
//       title ("Clean Code"), author ("Robert C. Martin") und year (2008) an.
//       Füge danach den Schlüssel available mit dem Wert true hinzu.
//       Gib aus:
//
// Erwartete Ausgabe:
// Clean Code von Robert C. Martin (2008)


// TODO: Gib den Wert des Schlüssels 'isbn' aus. Der Schlüssel existiert nicht!
//       Sorge dafür, dass keine Warnung erscheint, sondern "ISBN unbekannt".
//
// Erwartete Ausgabe:
// ISBN unbekannt


// ---------------------------------------------------------------------------
// Aufgabe 3: Mehrdimensionales Array
// ---------------------------------------------------------------------------
$courses = [
    ['title' => 'Web Engineering', 'credits' => 5, 'semester' => 3],
    ['title' => 'Datenbanken', 'credits' => 6, 'semester' => 3],
    ['title' => 'Mathematik 1', 'credits' => 8, 'semester' => 1],
];

// TODO: Gib den Titel des zweiten Kurses aus.
//
// Erwartete Ausgabe:
// Datenbanken


// TODO: Füge den Kurs "Betriebssysteme" mit 5 Credits im 4. Semester hinzu.
//       Gib danach die Anzahl der Kurse aus.
//
// Erwartete Ausgabe:
// 4 Kurse
