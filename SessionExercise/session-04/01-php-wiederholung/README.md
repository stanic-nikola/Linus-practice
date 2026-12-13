# PHP-Wiederholung: Grundlagen für die Klausur

In der Klausur gibt es für PHP **12 von 120 Punkten**. Ziel: mindestens die Hälfte davon sicher holen. Dafür brauchst du keine fortgeschrittenen Themen, sondern die **Grundlagen fehlerfrei auf Papier**.

Die beiden Fragen aus der echten Klausur, **Verarbeitungskette** (4 P) und **Closure-Aufruf** (4 P), kommen hier ausführlich vor. Zusammen sind das schon 8 von 12 Punkten.

## Was wir wiederholen und warum

| Nr. | Datei | Thema | Dein Fehler in der Probeklausur |
| --- | --- | --- | --- |
| 1 | [01-verarbeitungskette.md](01-verarbeitungskette.md) | Browser → Apache → PHP-Interpreter → Browser | Apache und HTTP-Request nicht genannt, „interpretiert in HTML“, Rendern fehlt |
| 2 | [02-variablen-und-strings.php](02-variablen-und-strings.php) | `$`-Regel, `'…'` vs. `"…"`, Verketten mit `.` | „ohne Dollar = Wert der Variable“, `+` statt `.`, `'Hallo $name'` |
| 3 | [03-arrays.php](03-arrays.php) | Index 0, Schlüssel in Anführungszeichen, verschachtelte Arrays, `foreach`, Summieren | `$liste[1]` als erstes Element, `$grenzen[master][gut]`, Aufgabe 5 nicht begonnen |
| 4 | [04-vergleiche-und-pruefungen.php](04-vergleiche-und-pruefungen.php) | `==`/`===`, `(int)`, `isset`/`empty` | `empty("0")`, Erklärung zu `===` fehlte |
| 5 | [05-funktionen-und-scope.php](05-funktionen-und-scope.php) | Funktionen, Scope, `global`, `include`/`require` | `$grenze` in der Funktion nicht erkannt, Aufgabe 6 (II) leer |
| 6 | [06-closures-aufrufen.php](06-closures-aufrufen.php) | Das Klausur-Muster `$f()("a", "b")` | `$grenzen[master][gut]`, später `global $grenzen[...]` |

## So arbeitest du mit den Beispielen

1. Einen Abschnitt lesen.
2. **Vorher** sagen, was ausgegeben wird.
3. Ausführen und vergleichen. Bei Abweichungen: Warum?
4. Die Aufgabe „✏️ Probiere aus“ am Ende der Datei machen.

```bash
# im Ordner sessionExercise/session-04
php 01-php-wiederholung/02-variablen-und-strings.php
```

## In der Sitzung (30 Minuten)

| Min. | Was |
| ---: | --- |
| 0–8 | Verarbeitungskette frei erklären, dann mit [01-verarbeitungskette.md](01-verarbeitungskette.md) vergleichen |
| 8–16 | `$`-Regel, Anführungszeichen, `.` statt `+` (Datei 02), Index 0 (Datei 03, Abschnitt 3.1) |
| 16–23 | Scope: Warum sieht die Funktion `$grenze` nicht? (Datei 05, Abschnitte 5.2–5.3) |
| 23–30 | Closure-Aufruf `$f()("a", "b")` (Datei 06, Abschnitte 6.3–6.4) |

Alles Weitere ist **Hausaufgabe**, siehe [homework/session-04](../../../homework/session-04/README.md).

## Übungen (Hausaufgabe)

Erst das [Arbeitsblatt](arbeitsblatt.md) **auf Papier** (30 Minuten, Timer stellen), dann am Rechner:

| Übung | Datei | Was du übst |
| --- | --- | --- |
| 1 | [uebungen/01-wetter-funktionen.php](uebungen/01-wetter-funktionen.php) | `foreach`, Summe, Durchschnitt, Zählen, `(int)` |
| 2 | [uebungen/02-wetter-tabelle.php](uebungen/02-wetter-tabelle.php) | HTML-Tabelle mit Schleife und CSS-Klasse |
| 3 | [uebungen/03-fehler-finden.php](uebungen/03-fehler-finden.php) | Arbeitsblatt Aufgabe 4 am Rechner korrigieren |
| 4 | [uebungen/04-closures.php](uebungen/04-closures.php) | Closure-Aufrufe in einer und in zwei Zeilen |

```bash
# im Ordner sessionExercise/session-04
php 01-php-wiederholung/tests/run-tests.php      # alle Übungen
php 01-php-wiederholung/tests/run-tests.php 1    # nur Übung 1
```

> Ändere die Testdatei nicht. Am Anfang schlagen alle Tests fehl, das ist normal. Keine KI-Werkzeuge: In der Klausur hast du sie auch nicht.

## Bewusst weggelassen

Klassen und Vererbung, Exceptions, Error-Handler, `static`-Closures, Dependency Injection, Callbacks mit `usort`. Diese Themen bringen in der Klausur wenig Punkte im Verhältnis zum Aufwand.
