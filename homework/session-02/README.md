# Hausaufgabe 02: HTTP und PHP

**Zeit:** etwa 60–90 Minuten · **Hilfsmittel:** VS Code, Terminal, PHP 8, Browser mit Developer Tools, PHP-Dokumentation ([php.net](https://www.php.net/manual/de/)) · **Abgabe:** deine bearbeiteten Dateien aus diesem Ordner

Diese Hausaufgabe wiederholt die Inhalte aus Sitzung 2: das HTTP-Protokoll (Modul 4) und die PHP-Grundlagen (Modul 5). Bearbeite die drei Teile der Reihe nach. Schreibe Erklärungen in eigenen Worten. Wenn du etwas nachschlägst, notiere die Quelle in der Reflexion am Ende von [theory.md](theory.md).

> **Bitte keine KI-Werkzeuge** (ChatGPT, Copilot usw.) zum Lösen verwenden. Es geht darum, dass **du** die Grundlagen sicher beherrschst. Fehler sind in Ordnung, die besprechen wir gemeinsam.

| Teil | Inhalt                                   | Dateien                                            | Zeit        |
| ---- | ---------------------------------------- | -------------------------------------------------- | ----------- |
| A    | HTTP-Theorie (16 Fragen)                 | [theory.md](theory.md)                             | 20–25 Min.  |
| B    | PHP-Grundlagen (6 kleine Aufgabendateien) | [php-basics/](php-basics/)                         | 20–30 Min.  |
| C    | Studierendenverwaltung                   | [student-management/](student-management/)         | 25–35 Min.  |
| –    | Bonus (optional)                         | [student-management/](student-management/)         | beliebig    |

---

## Voraussetzungen

```bash
php -v
```

muss **PHP 8.0 oder neuer** anzeigen. Eine Installationsanleitung findest du in der [README von Sitzung 2](../../sessionExercise/session-02/README.md#php-installieren).

---

## Teil A: HTTP-Theorie (20–25 Minuten)

Öffne [theory.md](theory.md) und schreibe deine Antworten direkt unter die Fragen. Die Fragen 8 und 10 sind Praxisszenarien, in denen du die passende HTTP-Methode bzw. den passenden Statuscode wählst und **begründest**. Für Frage 16 brauchst du den Browser mit geöffnetem Network-Tab.

**Akzeptanzkriterien**

- [ ] Alle 16 Fragen sind beantwortet, jede Teilfrage einzeln.
- [ ] Fachbegriffe sind korrekt verwendet.
- [ ] Bei den Szenario-Tabellen steht zu jeder Zeile eine Begründung.
- [ ] Die Reflexion ist ausgefüllt.

---

## Teil B: PHP-Grundlagen (20–30 Minuten)

Im Ordner [php-basics/](php-basics/) liegen sechs Dateien. Jede Aufgabe beschreibt im `TODO`-Kommentar, was zu tun ist, und nennt die **erwartete Ausgabe**. Führe jede Datei im Terminal aus und vergleiche:

```bash
cd homework/session-02/php-basics
php 01-types-and-casting.php
```

| Datei                                                                   | Thema                                          |
| ----------------------------------------------------------------------- | ---------------------------------------------- |
| [01-types-and-casting.php](php-basics/01-types-and-casting.php)         | Variablen, Datentypen, Type Casting            |
| [02-comparisons.php](php-basics/02-comparisons.php)                     | `==` vs. `===`, `!=` vs. `!==`, Logik          |
| [03-strings.php](php-basics/03-strings.php)                             | Interpolation, `.` und `.=`, String-Funktionen |
| [04-arrays.php](php-basics/04-arrays.php)                               | indizierte, assoziative, mehrdimensionale Arrays |
| [05-conditions-and-loops.php](php-basics/05-conditions-and-loops.php)   | `if`/`elseif`/`else`, `for`, `while`, `foreach`, `break`, `continue` |
| [06-functions.php](php-basics/06-functions.php)                         | Funktionen, Standardwerte, Rückgabewerte       |

**Akzeptanzkriterien**

- [ ] Jede Datei läuft ohne Fehler und ohne Warnungen.
- [ ] Die Ausgabe entspricht jeweils der „Erwarteten Ausgabe“.
- [ ] Die Vorhersagen stehen als Kommentar **vor** dem Ausführen in der Datei, auch die falschen. Korrigiere sie nicht nachträglich, sondern schreibe die Erklärung dazu.
- [ ] Die Erklärungsfragen in den Dateien sind beantwortet.

---

## Teil C: Studierendenverwaltung (25–35 Minuten)

Eine kleine PHP-Anwendung, die alle Konzepte aus Sitzung 2 verbindet.

**Dateien:**

- [student-management/functions.php](student-management/functions.php): wiederverwendbare Logik (Funktionsrümpfe mit `TODO`)
- [student-management/index.php](student-management/index.php): Daten und HTML-Seite
- [student-management/styles.css](student-management/styles.css): Gestaltung

### Aufgaben

1. Setze die Funktionen in `functions.php` um: `hasPassed()`, `getStatusLabel()`, `countPassed()`, `countFailed()`, `calculateAverage()` und `calculatePassRate()`.
2. Zeige in `index.php` alle Studierenden **dynamisch** mit `foreach` in der HTML-Tabelle an: Name, Punkte, Status.
3. Bestanden ist, wer **mindestens 50 Punkte** hat. Verwende die Konstante `PASSING_THRESHOLD`.
4. Jede Tabellenzeile bekommt die CSS-Klasse `passed` oder `failed`.
5. Zeige unter der Tabelle die Statistik an: Anzahl Studierende, bestanden, nicht bestanden, Durchschnittspunkte und Bestehensquote.
6. Gestalte die Seite in `styles.css`. Bestandene und nicht bestandene Personen haben unterschiedliche Farben.

### Erwartete Ergebnisse

| Wert                  | Erwartet |
| --------------------- | -------- |
| Anzahl Studierende    | 4        |
| Bestanden             | 3        |
| Nicht bestanden       | 1        |
| Durchschnittspunkte   | 70.5     |
| Bestehensquote        | 75 %     |

### Akzeptanzkriterien

- [ ] Kein Name und keine Punktzahl steht fest im HTML, alles kommt aus dem Array `$students`.
- [ ] Die Logik steht in Funktionen in `functions.php`, nicht direkt im HTML.
- [ ] Funktionen geben Werte mit `return` zurück und verwenden **Typdeklarationen** (sind vorgegeben).
- [ ] Ein leeres Array führt nicht zu einem Fehler (keine Division durch 0).
- [ ] Namen werden mit `htmlspecialchars()` ausgegeben.
- [ ] Die Seite zeigt keine Warnungen oder Fehler an.
- [ ] Alle Pflicht-Tests sind bestanden (siehe unten).
- [ ] Wenn du in `$students` testweise eine fünfte Person hinzufügst, passt sich alles automatisch an. **Entferne sie danach wieder.**

### Anwendung starten

```bash
cd homework/session-02
php -S localhost:8000
```

Öffne <http://localhost:8000/student-management/> im Browser. Beenden mit `Strg` + `C`.

> Live Server reicht hier nicht aus, weil er kein PHP ausführt.

### Tests ausführen

Öffne ein **zweites** Terminal (der Server darf weiterlaufen):

```bash
cd homework/session-02
php tests/run-tests.php
```

Jeder Test zeigt `[OK]` oder `[FEHLER]` mit dem erwarteten und dem erhaltenen Wert. Am Anfang schlagen die meisten Tests fehl, das ist normal. Die Tests prüfen u. a. die Bestehensgrenze (49 und 50 Punkte), die Zählungen, Durchschnitt, Bestehensquote, leere Arrays und die fertige Seite.

> Ändere die Testdateien nicht. Wenn ein Test fehlschlägt, liegt der Fehler in deinem Code. Lies die Meldung genau: Was wurde erwartet, was kam heraus?

---

## Bonus (optional)

Bearbeite die Bonusaufgaben nur, wenn Teil A–C fertig sind. Die Tests prüfen Bonus-Funktionen automatisch, sobald es sie in `functions.php` gibt.

1. **Filtern per GET-Parameter:** Mit `?status=passed`, `?status=failed` oder ohne Parameter (alle) wird die Tabelle gefiltert. Ergänze dazu Links oder ein kleines GET-Formular über der Tabelle.
   - `readStatusFilter(array $query): string` liefert `'passed'`, `'failed'` oder `'all'`. Fehlender, leerer, unbekannter oder falsch typisierter Parameter (z. B. `?status[]=x`) ergibt `'all'`, ohne Warnung.
   - `filterStudentsByStatus(array $students, string $status): array`
2. **Sortieren:** `sortStudentsByPoints(array $students): array` liefert die Studierenden absteigend nach Punkten sortiert.
3. **Höchste und niedrigste Punktzahl:** `findHighestPoints(array $students): ?int` und `findLowestPoints(array $students): ?int`. Bei einem leeren Array: `null`.
4. **Daten auslagern:** Verschiebe das Array `$students` in eine neue Datei `student-management/data.php`, die das Array mit `return [...];` zurückgibt. Lade es in `index.php` mit `$students = require __DIR__ . '/data.php';`. Damit ist die Datenquelle von der Darstellung getrennt. Genau diese Stelle ersetzen wir in Sitzung 3 durch eine Datenbank.
5. **Leere Liste:** Wenn `$students` leer ist, zeigt die Seite statt der Tabelle den Hinweis „Keine Studierenden vorhanden“ und die Statistik ohne Fehler. Probiere es aus und stelle die Daten danach wieder her.

> Die Funktionen liegen bereits in einer eigenen Datei `functions.php`, die mit `require_once` geladen wird. Das ist für die Tests nötig und deshalb schon vorgegeben.

---

## Abgabe

1. Prüfe alle Akzeptanzkriterien und führe die Tests ein letztes Mal aus.
2. Committe deine Änderungen mit einer aussagekräftigen Nachricht und pushe sie auf den Branch **`homework`**:

   ```bash
   git switch homework
   git add homework/session-02
   git commit -m "Hausaufgabe 02: HTTP und PHP"
   git push
   ```

3. Gib Bescheid, wenn alles gepusht ist. Ich schaue mir deine Lösung vor der nächsten Sitzung an.
