# Übung 01: Studierendenprofil

**Priorität:** Kern · **Dauer:** etwa 10 Minuten · **Datei:** [exercise.php](exercise.php)

## Aufgabe

Lege die Daten einer Person (Name, Alter, Studiengang, Prüfungsstatus) in Variablen ab und gib daraus ein gut lesbares Profil im Terminal aus. Verwende dabei einmal den Punktoperator und einmal die Interpolation in doppelten Anführungszeichen.

## Lernziel

- Variablen mit `$` anlegen, ohne einen Datentyp anzugeben
- die Datentypen `string`, `int` und `bool` erkennen und mit `var_dump()` prüfen
- Strings mit `.` verketten und Variablen in `"..."` einsetzen (Interpolation)
- verstehen, warum ein Boolean für die Ausgabe zuerst in Text übersetzt werden muss

## Passende Lernbeispiele

- [02-variables-and-types.php](../../examples/02-variables-and-types.php)
- [05-strings.php](../../examples/05-strings.php)

## Startcode

[exercise.php](exercise.php) enthält sechs `TODO`-Kommentare. Bearbeite sie der Reihe nach.

## Beispieldaten

| Variable         | Wert           |
| ---------------- | -------------- |
| `$name`          | `"Linus"`      |
| `$age`           | `21`           |
| `$course`        | `"Informatik"` |
| `$hasPassedExam` | `true`         |

Du darfst auch eigene Werte verwenden. Dann ändert sich die erwartete Ausgabe entsprechend.

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/01-student-profile/exercise.php
```

## Erwartete Ausgabe

Zuerst die vier Zeilen von `var_dump()` (TODO 2), danach:

```text
Name: Linus
Alter: 21 Jahre
Studiengang: Informatik
Prüfung bestanden: ja
Linus (21) studiert Informatik.
```

## Akzeptanzkriterien

- [ ] Die Datei läuft ohne Fehler und ohne Warnungen.
- [ ] `var_dump($age)` zeigt `int(21)`, nicht `string(2) "21"`.
- [ ] Teil 2 verwendet den Punktoperator, Teil 3 die Interpolation.
- [ ] Der Text „ja“/„nein“ wird aus `$hasPassedExam` berechnet und steht nicht fest im Code.
- [ ] Wenn du `$hasPassedExam` auf `false` setzt, erscheint `Prüfung bestanden: nein`.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Zeilenumbruch</summary>

`PHP_EOL` ist ein Zeilenumbruch. In doppelten Anführungszeichen funktioniert auch `\n`. In einfachen Anführungszeichen wird `\n` **nicht** umgewandelt.
</details>

<details>
<summary>Tipp 2: ja oder nein</summary>

Der ternäre Operator hat die Form `Bedingung ? WertWennTrue : WertWennFalse`.
</details>

## Bonus (optional)

1. Füge eine Variable `$points` (z. B. `85`) hinzu und gib `Punkte: 85 von 100` aus.
2. Gib den Namen zusätzlich in Großbuchstaben aus (`strtoupper()`).
3. Was gibt `echo "Alter: $age Jahre";` aus und was `echo 'Alter: $age Jahre';`? Erkläre den Unterschied.
