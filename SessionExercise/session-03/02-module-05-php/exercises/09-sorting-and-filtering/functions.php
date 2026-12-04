<?php

// =====================================================
// Übung 09: Sortieren und Filtern mit Callbacks – Funktionen
// =====================================================
//
// Ein Callback ist eine Funktion, die du einer ANDEREN Funktion als
// Argument übergibst. Die andere Funktion ruft sie dann bei Bedarf auf.
//
// Beispiel: usort() weiß, WIE man sortiert, aber nicht, WONACH.
// Das "Wonach" übergibst du als Callback.
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 09

/**
 * Sortiert absteigend nach Punkten (beste Person zuerst).
 * Das übergebene Array bleibt unverändert, es wird eine sortierte Kopie zurückgegeben.
 */
function sortByPointsDescending(array $students): array
{
    // TODO: usort($students, function (array $a, array $b): int { ... });
    //       Der Callback liefert eine negative Zahl, 0 oder eine positive Zahl.
    //       Der "Raumschiff-Operator" <=> liefert genau das: -1, 0 oder 1.
    //       Überlege: $a <=> $b sortiert aufsteigend. Wie sortierst du absteigend?
    //
    //       Warum bleibt das Original unverändert, obwohl usort() das Array
    //       direkt verändert? (Stichwort: Call-by-Value bei Parametern)
    return [];
}

/**
 * Sortiert alphabetisch nach Namen (A bis Z).
 */
function sortByName(array $students): array
{
    // TODO: usort() mit einem Callback, der strcmp() oder <=> auf die Namen anwendet.
    return [];
}

/**
 * Behält nur die Datensätze, für die $condition true zurückgibt.
 * Die Schlüssel werden neu durchnummeriert (0, 1, 2, ...).
 *
 *   filterStudents($students, function (array $student): bool {
 *       return $student['points'] >= 50;
 *   });
 */
function filterStudents(array $students, callable $condition): array
{
    // TODO: Schreibe die Funktion ZUERST selbst mit foreach:
    //       Für jeden Datensatz $condition($student) aufrufen und bei true
    //       den Datensatz in ein Ergebnis-Array übernehmen.
    //
    //       (Bonus: Später kannst du array_values(array_filter(...)) vergleichen.)
    return [];
}

/**
 * Liefert nur die Namen als einfaches Array, z. B. ['Linus', 'Anna'].
 */
function getNames(array $students): array
{
    // TODO: foreach oder array_map() mit einem Callback.
    return [];
}
