<?php
/*
 * Probeklausur Modul 6, Aufgabe 6: Dateizugriff
 *
 * Schritt 2: Übertrage zuerst deine Papierlösung UNVERÄNDERT, committe sie
 * (siehe README) und teste erst dann.
 *
 * Ausführen (im Ordner homework/session-03):
 *   php module-06/check/task-6-courses.php
 * Test (arbeitet mit einer Kopie, data/courses.txt bleibt unverändert):
 *   php module-06/tests/run-tests.php 6
 *
 * Rufe kursHinzufuegen() hier NICHT auf, sonst wächst data/courses.txt bei
 * jedem Ausführen. Falls es doch passiert: Stelle die drei Zeilen aus exam.md
 * wieder her.
 */

function kursListe(string $datei): string
{
    // (II)

}

function kursHinzufuegen(string $datei, string $kurs): void
{
    // (III)

}

echo kursListe(__DIR__ . "/data/courses.txt");
