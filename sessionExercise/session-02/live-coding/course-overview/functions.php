<?php
/*
 * Live Coding: Kursübersicht – wiederverwendbare Funktionen
 *
 * Diese Funktionen schreiben wir gemeinsam in der Sitzung.
 * Sie liegen in einer eigenen Datei, damit index.php sie verwenden kann
 * UND die Tests in ../tests/run-tests.php sie prüfen können.
 *
 * Ein Modul sieht so aus: ['id' => 1, 'title' => 'Web-Grundlagen', 'completed' => true]
 */

/**
 * Liefert den angezeigten Status eines Moduls.
 */
function getStatusLabel(bool $isCompleted): string
{
    // TODO: "Abgeschlossen" zurückgeben, wenn das Modul abgeschlossen ist, sonst "Offen".
    return '';
}

/**
 * Liefert die CSS-Klasse für ein Modul, passend zu styles.css.
 */
function getStatusClass(bool $isCompleted): string
{
    // TODO: "completed" oder "open" zurückgeben.
    return '';
}

/**
 * Zählt, wie viele Module abgeschlossen sind.
 */
function countCompletedModules(array $modules): int
{
    // TODO: Mit foreach über alle Module laufen und die abgeschlossenen zählen.
    return 0;
}

/**
 * Berechnet den Fortschritt in Prozent, gerundet auf eine Nachkommastelle.
 * Beispiel: 3 von 7 Modulen → 42.9
 * Bei einem leeren Array soll 0.0 zurückgegeben werden (keine Division durch 0!).
 */
function calculateCompletionPercentage(array $modules): float
{
    // TODO: Anzahl abgeschlossener Module / Gesamtzahl * 100, dann round(..., 1).
    //       Verwende countCompletedModules() wieder.
    return 0.0;
}
