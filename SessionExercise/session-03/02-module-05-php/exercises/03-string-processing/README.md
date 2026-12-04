# Übung 03: Strings verarbeiten

**Priorität:** Kern · **Dauer:** etwa 15 Minuten · **Dateien:** [functions.php](functions.php), [exercise.php](exercise.php)

## Aufgabe

Eingaben aus Formularen sind oft unordentlich: Leerzeichen am Rand, wilde Groß- und Kleinschreibung. Schreibe sechs kleine Funktionen, die solche Texte säubern und weiterverarbeiten. Die Funktionen stehen schon als Gerüst in [functions.php](functions.php), du füllst die `TODO`s.

| Funktion           | Beispiel                                                    |
| ------------------ | ----------------------------------------------------------- |
| `cleanInput()`     | `"   Linus  "` → `"Linus"`                                  |
| `formatName()`     | `"  lINUS "` → `"Linus"`                                    |
| `createEmail()`    | `" Linus ", "MEYER"` → `"linus.meyer@example.org"`          |
| `containsWord()`   | `"PHP ist toll", "PHP"` → `true`                            |
| `createSlug()`     | `"  Web Engineering Kurs "` → `"web-engineering-kurs"`      |
| `describeLength()` | `"  Linus "` → `"Linus hat 5 Zeichen."`, `""` → `"Der Text ist leer."` |

## Lernziel

- String-Funktionen kennen: `trim()`, `strtolower()`, `strtoupper()`, `ucfirst()`, `strlen()`, `str_replace()`, `strpos()`
- Strings mit `.` verketten
- das Ergebnis von `strpos()` **strikt** mit `false` vergleichen
- eigene Funktionen in anderen Funktionen wiederverwenden

## Passende Lernbeispiele

- [05-strings.php](../../examples/05-strings.php)
- [09-functions.php](../../examples/09-functions.php)

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/03-string-processing/exercise.php
```

## Erwartete Ausgabe

```text
[lINUS]
[Linus]
[Meyer]
[linus.meyer@example.org]
[web-engineering-kurs]
[lINUS hat 5 Zeichen.]
[Der Text ist leer.]
Enthält "PHP": ja
Enthält "Java": nein
```

Beachte die erste Zeile: `cleanInput()` entfernt nur die Leerzeichen, die Schreibweise bleibt unverändert. Erst `formatName()` (zweite Zeile) vereinheitlicht sie.

## Tests

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/tests/run-tests.php 03
```

## Akzeptanzkriterien

- [ ] Die Ausgabe von `exercise.php` stimmt mit der erwarteten Ausgabe überein.
- [ ] Alle Tests der Gruppe `03` sind bestanden.
- [ ] `formatName()`, `createEmail()`, `createSlug()` und `describeLength()` verwenden `cleanInput()` wieder.
- [ ] `containsWord("PHP ist toll", "PHP")` liefert `true`, obwohl „PHP“ an Position 0 steht.
- [ ] Keine Funktion verwendet `echo`.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: strpos() und die Position 0</summary>

`strpos("PHP ist toll", "PHP")` liefert `0`. Mit `==` ist `0 == false` wahr, das Wort würde also als „nicht gefunden“ gelten. Welcher Vergleichsoperator unterscheidet `0` und `false`?
</details>

<details>
<summary>Tipp 2: Reihenfolge bei createSlug()</summary>

Erst die äußeren Leerzeichen entfernen, **dann** die inneren Leerzeichen ersetzen. Was passiert, wenn du es andersherum machst?
</details>

## Bonus (optional)

1. Ergänze `formatFullName(string $firstName, string $lastName): string`, die `"Linus Meyer"` liefert.
2. Ergänze `maskEmail(string $email): string`, die z. B. `"linus.meyer@example.org"` zu `"l***@example.org"` macht. Tipp: `strpos()` und `substr()`.
3. Probiere `strlen("Müller")` aus. Warum ist das Ergebnis 7 und nicht 6?
