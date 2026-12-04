<?php
/*
 * Übung 6.5: Kursanmeldung serverseitig validieren – Funktionen
 *
 * Setze die Funktionen um. index.php verwendet sie, die Tests in
 * ../tests/run-tests.php prüfen sie.
 *
 * Verwende KEINE filter-Funktionen (die kommen in Block 6.6), sondern prüfe
 * "von Hand" wie in ../validation.php.
 *
 * Regeln:
 *   - Keine Warnungen bei fehlenden Feldern oder Arrays statt Strings.
 *   - 0 ist bei den Fehlterminen ein GÜLTIGER Wert.
 */

/**
 * VORGEGEBEN (nicht ändern): alter Wert eines Feldes zum Wiederbefüllen des
 * Formulars. Fehlt das Feld oder ist es ein Array, kommt '' zurück.
 * Bei der Ausgabe im HTML trotzdem htmlspecialchars() verwenden!
 */
function previousValue(array $input, string $field): string
{
    $value = $input[$field] ?? '';
    return is_string($value) ? $value : '';
}

const ALLOWED_COURSES = ['web-engineering', 'databases', 'software-engineering'];

/**
 * Ist $value ein String, der (nach trim) eine ganze Zahl von $min bis $max darstellt?
 *
 *   isWholeNumberInRange('3', 1, 14)    → true
 *   isWholeNumberInRange(' 0 ', 0, 10)  → true
 *   isWholeNumberInRange('15', 1, 14)   → false
 *   isWholeNumberInRange('2.5', 1, 14)  → false
 *   isWholeNumberInRange('-1', 0, 10)   → false
 *   isWholeNumberInRange('', 0, 10)     → false
 *   isWholeNumberInRange(null, 0, 10)   → false
 *   isWholeNumberInRange(['3'], 1, 14)  → false
 *
 * Tipp: is_string(), trim(), ctype_digit(), (int)
 */
function isWholeNumberInRange(mixed $value, int $min, int $max): bool
{
    // TODO
    return false;
}

/**
 * Prüft die Kursanmeldung und liefert ein Array mit Fehlermeldungen
 * (Schlüssel = Feldname). Ein leeres Array bedeutet: alles gültig.
 *
 * Felder und Regeln:
 *   name      Pflicht, nach trim 2 bis 50 Zeichen
 *   course    Pflicht, muss einer der Werte aus ALLOWED_COURSES sein
 *   semester  Pflicht, ganze Zahl von 1 bis 14
 *   absences  Pflicht, ganze Zahl von 0 bis 10 (Anzahl Fehltermine, 0 ist gültig!)
 *
 * Die Fehlertexte formulierst du selbst. Sie sollen dem Benutzer sagen, was
 * er ändern muss (z. B. "Das Semester muss zwischen 1 und 14 liegen.").
 *
 * Beispiel: validateCourseRegistration(['name' => 'Linus', 'course' => 'databases',
 *           'semester' => '3', 'absences' => '0']) → []
 */
function validateCourseRegistration(array $input): array
{
    // TODO
    return ['todo' => 'Noch nicht umgesetzt'];
}
