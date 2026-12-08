# Hausaufgabe 03: PHP im Klausurformat

**Hilfsmittel in Schritt 1:** keine · **in Schritt 3:** VS Code, Terminal, PHP 8, Browser, Vorlesungsfolien, Material aus [Sitzung 3](../../sessionExercise/session-03/README.md), [php.net](https://www.php.net/manual/de/) · **Abgabe:** Branch `homework-session-03`

In der Klausur schreibst du PHP-Code **mit dem Stift auf Papier**. Es gibt keinen Rechner, der dir Fehler anzeigt, und keine Autovervollständigung. Genau das üben wir hier. Die Aufgaben haben dieselben Typen und dieselbe Formulierung wie in der Klausur:

- Abläufe erläutern (z. B. was zwischen Browser und Server passiert)
- einen Funktionsaufruf zu gegebenem Code schreiben
- eine Vorlage mit Lücken vervollständigen
- Fehler mit Zeilennummer finden und korrigieren
- die Ausgabe von Code vorhersagen
- Kurzfragen für 1 bis 2 Punkte

> **Bitte keine KI-Werkzeuge** (ChatGPT, Copilot usw.). In der Klausur hast du sie auch nicht. Fehler sind ausdrücklich erwünscht: Sie zeigen uns, was wir noch üben müssen.

## Die zwei Probeklausuren

| Teil | Thema | Datei | Wann? |
| --- | --- | --- | --- |
| Modul 5 | PHP-Grundlagen: Verarbeitungskette, Typen, Arrays, Funktionen, Closures, Klassen | [module-05/exam.md](module-05/exam.md) | **jetzt** |
| Modul 6 | Formulare, GET/POST, Dateizugriff, Validierung, Filter | [module-06/exam.md](module-06/exam.md) | **erst nach Sitzung 4**, wenn wir Modul 6 durchgenommen haben |

Beide haben 40 Punkte und 40 Minuten (wie in der Klausur: **1 Punkt ≈ 1 Minute**).

---

## Ablauf für jede Probeklausur

**Vorher:** Wechsle auf deinen Branch, damit beide Commits dort landen:

```bash
git switch homework-session-03
git pull
```

### Schritt 1: Klausurmodus (40 Minuten, auf Papier)

1. Lege Papier und einen **Kugelschreiber** bereit (kein Bleistift, wie in der Klausur). Öffne `exam.md` nur zum Lesen oder drucke die Datei aus.
2. Stelle einen Timer auf **40 Minuten**. Schließe alles andere: kein Terminal, keine Folien, kein Internet.
3. Mach es wie in der Klausur:
   - Verschaffe dir zuerst einen Überblick über alle Aufgaben.
   - Beginne mit den Aufgaben, die dir am leichtesten fallen.
   - Schreibe zu jeder Antwort die Aufgabennummer, z. B. „2 (I)“.
   - Schreibe leserlich und rücke Code ein. Was der Korrektor nicht lesen kann, gibt keine Punkte.
   - Beantworte **jede Teilfrage**, auch wenn du nur einen Teil weißt. Eine halbe Antwort gibt Teilpunkte, eine leere gibt 0.
4. Wenn der Timer klingelt: Stift weg. Unfertiges bleibt unfertig.
5. Fotografiere deine Blätter und lege die Fotos in den Ordner `paper/` der Probeklausur (z. B. `module-05/paper/seite-1.jpg`). Den Ordner legst du selbst an.

### Schritt 2: Klausurversion übertragen (10–15 Minuten)

Übertrage deine Papierantworten **unverändert** in den Computer, auch die falschen:

- Theorie und Tabellen in die Felder **✍️ Antwort** in `exam.md`
- Code in die Dateien im Ordner `check/` (in `exam.md` steht bei jeder Aufgabe, welche Datei es ist)

Führe noch nichts aus. Committe den Stand dann sofort:

```bash
git add homework/session-03/module-05
git commit -m "Modul 5: Klausurversion"
```

Dieser Commit ist deine „abgegebene Klausur“. So sehen wir später genau, was du unter Klausurbedingungen konntest und was du erst am Rechner gefunden hast.

### Schritt 3: Kontrolle und Korrektur (30–45 Minuten)

Jetzt darfst du ausprobieren und nachschlagen (aber weiterhin keine KI):

1. Führe die Dateien in `check/` aus und starte die Tests (Befehle unten).
2. Korrigiere deinen Code, bis alle Tests bestanden sind. Lies jede Fehlermeldung genau: Welche Zeile? Was wurde erwartet?
3. Vergleiche die Ausgabe-Aufgabe mit `check/task-3-output.php`. Schreibe bei jeder falschen Vorhersage unter die Tabelle, **warum** PHP diese Ausgabe erzeugt.
4. Verbessere deine Theorie-Antworten direkt in `exam.md`. Überschreiben ist erlaubt, die Papierversion steht ja im ersten Commit.
5. Trage in der Bewertungstabelle oben in `exam.md` die **Selbsteinschätzung** ein: Wie viele Punkte hätte deine **Papierversion** bekommen?
6. Notiere unter der Bewertungstabelle in 2 bis 3 Sätzen, welche Fehler du in der echten Klausur vermeiden willst.

```bash
git add homework/session-03/module-05
git commit -m "Modul 5: korrigiert"
```

Für Modul 6 gilt derselbe Ablauf, nur mit `module-06` statt `module-05`.

---

## Befehle

Alle Befehle im Ordner `homework/session-03`:

```bash
php -v                                         # muss PHP 8.0 oder neuer zeigen

php module-05/check/task-3-output.php          # eine Datei ausführen
php module-05/tests/run-tests.php              # alle Tests für Modul 5
php module-05/tests/run-tests.php 5            # nur Aufgabe 5

php -S localhost:8000                          # Server für Seiten im Browser
```

Seiten im Browser (Server läuft, Beenden mit `Strg` + `C`):

- Modul 5, Aufgabe 5: <http://localhost:8000/module-05/check/task-5-infection-table.php>
- Modul 6, Aufgaben 4, 5 und 7: <http://localhost:8000/module-06/check/form.html>, <http://localhost:8000/module-06/check/course-registration.php>, <http://localhost:8000/module-06/check/task-7-category-select.php>

> Ändere die Testdateien nicht. Am Anfang schlagen alle Tests fehl, das ist normal. Für Theorie und Ausgabe-Aufgaben gibt es keine Tests, die korrigieren wir gemeinsam.

## Akzeptanzkriterien (pro Probeklausur)

- [ ] Fotos der Papierversion liegen in `paper/`.
- [ ] Es gibt zwei Commits: „Klausurversion“ (unverändert vom Papier) und „korrigiert“.
- [ ] Jede Aufgabe und jede Teilfrage hat eine Antwort.
- [ ] Alle Tests sind bestanden, und die Dateien laufen ohne Warnungen.
- [ ] Zu jeder falschen Vorhersage in Aufgabe 3 steht eine Erklärung.
- [ ] Die Selbsteinschätzung und deine 2–3 Sätze stehen in `exam.md`.

## Abgabe

Deine beiden Commits liegen bereits auf `homework-session-03`. Jetzt nur noch hochladen:

```bash
git push
```

Gib Bescheid, wenn alles gepusht ist. Ich korrigiere zuerst deine **Papierversion** mit Punkten wie in der Klausur, danach besprechen wir die Korrekturen gemeinsam.
