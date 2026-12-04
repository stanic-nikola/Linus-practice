# Block 6.5: Serverseitige Validierung

**Folie:** 13 · **Dauer:** etwa 30 Minuten (Beispiele 15, Übung 15) · **Priorität:** Kern

## Lernziele

Nach diesem Block kannst du …

- erklären, warum HTML-Einschränkungen (`required`, `maxlength`, `type="number"`, `min`/`max`) keine Sicherheit bieten.
- Pflichtfelder, Längen, Datentypen und Zahlenbereiche auf dem Server prüfen.
- fehlende, leere, ungültige und als Array gesendete Eingaben sicher behandeln.
- 0 als gültigen Wert erkennen (und die `empty()`-Falle vermeiden).
- Validierung, Casting, Bereinigung (Sanitizing) und Escaping unterscheiden.
- verständliche Fehlermeldungen anzeigen und das Formular mit den bisherigen Eingaben wieder befüllen.

## Voraussetzungen

- Block 6.4 (POST-Formulare)
- **Kurz wiederholt aus Modul 5:** `empty('0')` ist `true`, `(int) '12abc'` ist `12` ohne Fehlermeldung, `===` vergleicht Wert und Typ.

## Dateien

| Datei | Thema | Ausführen |
| ----- | ----- | --------- |
| [validation.php](validation.php) | Fertige Prüffunktionen: `validateName()`, `validateEmailManually()`, `validatePoints()`, `validateExamForm()` | wird eingebunden |
| [01-client-side-limits.php](01-client-side-limits.php) | HTML-Einschränkungen umgehen (DevTools, curl, Arrays) | Browser |
| [02-exam-form.php](02-exam-form.php) | Formular mit Name, E-Mail, Punkten; Fehlermeldungen; Wiederbefüllen | Browser |
| [03-validation-casting-escaping.php](03-validation-casting-escaping.php) | Vergleich: Validierung vs. Cast vs. Bereinigung vs. Escaping | CLI |
| [exercise/](exercise/) | Übung: Kursanmeldung validieren | Browser |

## Ausführen

```bash
cd sessionExercise/session-03
php 03-module-06-php/05-validation/03-validation-casting-escaping.php
php -S localhost:8000 router.php
```

- <http://localhost:8000/03-module-06-php/05-validation/01-client-side-limits.php>
- <http://localhost:8000/03-module-06-php/05-validation/02-exam-form.php>

## Erwartete Ergebnisse

| Name | E-Mail | Punkte | Ergebnis in `02-exam-form.php` |
| ---- | ------ | ------ | ------------------------------ |
| Linus | linus@example.org | 0 | gültig, „nicht bestanden“ – **0 ist erlaubt** |
| Linus | linus@example.org | 100 | gültig, „bestanden“ |
| Linus | linus@example.org | 101 / -1 / 4.5 | Fehler bei den Punkten |
| L | linus@example.org | 50 | Fehler: Name zu kurz |
| Linus | linus.example.org | 50 | Fehler: E-Mail |
| (leer) | (leer) | (leer) | drei Fehler |

Die vollständige Ausgabe von Beispiel 03 steht als Kommentar in der Datei.

## Begriffe auf einen Blick

| Begriff | Frage | Verändert den Wert? | Beispiel |
| ------- | ----- | ------------------- | -------- |
| Validierung | Ist der Wert so, wie erwartet? | nein | `ctype_digit()`, Bereich prüfen |
| Casting | Mach daraus Typ X! | ja, ohne Fehlermeldung | `(int) '12abc'` → `12` |
| Bereinigung | Entferne Unerwünschtes! | ja | `trim()` |
| Escaping | Mach den Wert für einen Ausgabe-Ort ungefährlich! | nur bei der Ausgabe | `htmlspecialchars()` |

Faustregel: **Eingaben validieren, Ausgaben escapen.**

## Häufige Fehler

- Nur im HTML prüfen (`required`, `maxlength`) und auf dem Server gar nicht.
- `if (empty($_POST['points']))` → 0 Punkte werden abgelehnt.
- Erst casten, dann prüfen → `'abc'` wird zu `0` und gilt als gültig.
- Bei Fehlern das Formular leer anzeigen → der Benutzer muss alles neu eingeben.
- Alte Werte ohne `htmlspecialchars()` zurück ins `value`-Attribut schreiben.
- `strlen()` für die Länge von Namen mit Umlauten: zählt Bytes (`ö` = 2). Für exakte Zeichen gibt es `mb_strlen()`.

## Übung: Kursanmeldung validieren

**Dateien:** [exercise/functions.php](exercise/functions.php), [exercise/index.php](exercise/index.php)
**Im Browser:** <http://localhost:8000/03-module-06-php/05-validation/exercise/>

Prüfe eine Kursanmeldung „von Hand“ (noch ohne filter-Funktionen):

| Feld | Regel |
| ---- | ----- |
| `name` | Pflicht, 2–50 Zeichen nach `trim()` |
| `course` | Pflicht, einer der Werte aus `ALLOWED_COURSES` |
| `semester` | Pflicht, ganze Zahl 1–14 |
| `absences` | Pflicht, ganze Zahl 0–10 (**0 ist gültig**) |

1. Setze zuerst die Hilfsfunktion `isWholeNumberInRange()` um, dann `validateCourseRegistration()`.
2. Ergänze in `index.php` TODO 1–3 (Validierung aufrufen, Erfolg oder Fehlerliste anzeigen).

**Akzeptanzkriterien**

- [ ] Gültige Eingaben (auch mit 0 Fehlterminen) ergeben keine Fehler.
- [ ] Jede Regelverletzung führt zu einer verständlichen Fehlermeldung beim richtigen Feld (Schlüssel im Fehler-Array).
- [ ] Fehlende Felder und Arrays statt Strings erzeugen Fehlermeldungen, aber keine PHP-Warnungen.
- [ ] Nach einem Fehler stehen die bisherigen Eingaben wieder im Formular.
- [ ] Alle Tests sind bestanden.

**Hinweise (nur bei Bedarf)**

1. Vorlage für fast alles: `validatePoints()` in `validation.php`.
2. `isWholeNumberInRange()`: `is_string()` → `trim()` → `ctype_digit()` → `(int)` → Bereich prüfen.
3. Fehler sammeln: `$errors = [];` und bei jedem Problem `$errors['feldname'] = 'Meldung';`.

**Bonus:** Fehlermeldungen zusätzlich direkt unter dem jeweiligen Feld anzeigen.

## Tests

```bash
php 03-module-06-php/05-validation/tests/run-tests.php
```
