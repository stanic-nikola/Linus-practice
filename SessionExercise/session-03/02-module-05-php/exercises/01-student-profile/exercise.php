<?php

// =====================================================
// Übung 01: Studierendenprofil
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/exercises/01-student-profile/exercise.php
//
// Lies zuerst die Aufgabe in der README.md in diesem Ordner.

// -----------------------------------------------------
// Teil 1: Variablen anlegen
// -----------------------------------------------------

// TODO 1: Lege vier Variablen an:
//   - $name           → ein String mit dem Namen, z. B. "Linus"
//   - $age            → ein Integer, z. B. 21
//   - $course         → ein String mit dem Studiengang, z. B. "Informatik"
//   - $hasPassedExam  → ein Boolean (true oder false)


// TODO 2: Gib den Datentyp jeder Variable mit var_dump() aus.
//         Kontrolliere: Ist $age wirklich ein int und kein string?


// -----------------------------------------------------
// Teil 2: Ausgabe mit Verkettung (Punktoperator)
// -----------------------------------------------------

// TODO 3: Gib diese drei Zeilen mit echo aus. Verbinde Text und Variablen
//         dabei mit dem Punktoperator "." und beende jede Zeile mit PHP_EOL.
//
//   Name: Linus
//   Alter: 21 Jahre
//   Studiengang: Informatik


// -----------------------------------------------------
// Teil 3: Ausgabe mit Interpolation (doppelte Anführungszeichen)
// -----------------------------------------------------

// TODO 4: Ein Boolean lässt sich nicht sinnvoll direkt ausgeben
//         (echo true gibt "1" aus, echo false gibt gar nichts aus).
//         Lege deshalb eine Variable $examStatus an, die "ja" enthält,
//         wenn $hasPassedExam true ist, und sonst "nein".
//         Tipp: if/else oder der ternäre Operator ? :


// TODO 5: Gib mit EINEM echo und doppelten Anführungszeichen aus
//         (Variablen direkt im String, keine Verkettung):
//
//   Prüfung bestanden: ja


// TODO 6: Gib zum Schluss diesen Satz aus. Verwende die Schreibweise
//         mit geschweiften Klammern {$variable} mindestens einmal:
//
//   Linus (21) studiert Informatik.
