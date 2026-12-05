# Block 6.1: Dateizugriff

**Folien:** 1–5 · **Dauer:** 25–30 Minuten (Beispiele 15, Übung 15) · **Priorität:** Kern (Beispiel 04 ist Zusatz)

## Lernziele

Nach diesem Block kannst du …

- erklären, wofür eine Webanwendung Dateien liest oder schreibt, obwohl Daten meist in Datenbanken liegen.
- Dateien mit `fopen()`, `fread()`, `fwrite()` und `fclose()` verarbeiten und die Modi `r`, `w` und `a` unterscheiden.
- mit `file_exists()` und `filesize()` Informationen über eine Datei abfragen.
- die Kurzformen `file_get_contents()` und `file_put_contents()` (auch mit `FILE_APPEND`) einsetzen.
- Fehlerfälle (fehlende Datei) ohne Warnung abfangen.
- Dateiinhalte mit `htmlspecialchars()` sicher im Browser anzeigen.

## Voraussetzungen

- Strings, Arrays, `foreach`, Funktionen (Modul 5)
- **Kurz wiederholt:** `__DIR__` ist der Ordner der aktuellen PHP-Datei. Pfade wie `__DIR__ . '/data/notes.txt'` funktionieren deshalb unabhängig davon, aus welchem Ordner du das Skript startest. Vergleiche mit `=== false` prüfen Wert **und** Typ (Modul 5, Vergleiche).

## Dateien

| Datei | Thema | Ausführen |
| ----- | ----- | --------- |
| [01-fopen-fread-fwrite.php](01-fopen-fread-fwrite.php) | `fopen()`, Modi `r`/`w`/`a`, `fread()`, `fwrite()`, `fclose()`, `file_exists()`, `filesize()` | CLI |
| [02-file-get-put-contents.php](02-file-get-put-contents.php) | `file_get_contents()`, `file_put_contents()`, `FILE_APPEND`, Zeilen verarbeiten | CLI |
| [03-display-file-safely.php](03-display-file-safely.php) | Datei mit HTML anzeigen: roh vs. `htmlspecialchars()` (Folie 5) | Browser |
| [04-json-storage.php](04-json-storage.php) | **Zusatz, nicht Teil der Vorlesung:** Arrays als JSON speichern | CLI |
| [data/](data/) | Vorgegebene Beispieldateien (werden nur gelesen) | – |
| [exercise/](exercise/) | Übung: Lernplan in einer Datei | Browser oder CLI |

**Wichtig:** Alle Beispiele schreiben ausschließlich in `data/generated/`. Dieser Ordner wird automatisch angelegt und ist in Git ignoriert. Die Dateien direkt in `data/` werden nie verändert. Über den Entwicklungsserver ist `data/` gesperrt (`router.php`).

## Ausführen

Im Ordner `sessionExercise/session-03`:

```bash
php 03-module-06-php/01-file-access/01-fopen-fread-fwrite.php
php 03-module-06-php/01-file-access/02-file-get-put-contents.php
php 03-module-06-php/01-file-access/04-json-storage.php

php -S localhost:8000 router.php
```

Im Browser: <http://localhost:8000/03-module-06-php/01-file-access/03-display-file-safely.php>

## Erwartete Ergebnisse

Die erwartete Ausgabe steht in jeder Datei als Kommentar unter dem jeweiligen Abschnitt. Kernpunkte:

- `fwrite()` meldet **Bytes**, nicht Zeichen: `"Montag: HTML wiederholt\n"` → 24 Bytes (23 Zeichen + Zeilenumbruch).
- Nach dem Öffnen mit `'w'` ist der alte Inhalt sofort weg; `'a'` hängt an.
- Ohne `clearstatcache()` kann `filesize()` nach einer Änderung noch die alte Größe liefern.

## Häufige Fehler

- **Modus `w` statt `a`**: Jeder Aufruf löscht den bisherigen Inhalt.
- **Kein Zeilenumbruch** beim Anhängen: Alle Einträge landen in einer Zeile.
- **`'\n'` in einfachen Anführungszeichen**: Das ist ein Backslash und ein `n`, kein Zeilenumbruch. Verwende `"\n"` oder `PHP_EOL`.
- **Rückgabewert nicht geprüft** oder mit `!$result` statt `=== false` geprüft (0 geschriebene Bytes sind kein Fehler).
- **`fread($handle, 0)`** bei leerer Datei → `ValueError`.
- **Relative Pfade ohne `__DIR__`**: Das Skript findet die Datei nur, wenn es aus dem „richtigen“ Ordner gestartet wird.
- **Dateiinhalt ungeschützt ausgeben**: Steht in der Datei HTML oder JavaScript, führt der Browser es aus.

## Übung: Lernplan in einer Datei

**Dateien:** [exercise/functions.php](exercise/functions.php), [exercise/index.php](exercise/index.php)
**Im Browser:** <http://localhost:8000/03-module-06-php/01-file-access/exercise/>

Bei jedem Aufruf der Seite wird eine Zeile („Seite aufgerufen am …“) an eine Arbeitskopie von `data/study-plan.txt` angehängt. Danach zeigt die Seite alle Zeilen als Liste an.

1. Setze in `functions.php` die Funktionen `readLines()`, `appendLine()` und `renderList()` um.
2. Führe die Tests aus, bis alle grün sind.
3. Ergänze in `index.php` die TODOs 1–3 und lade die Seite mehrmals neu.

**Akzeptanzkriterien**

- [ ] Die Originaldatei `data/study-plan.txt` bleibt unverändert.
- [ ] Bei jedem Neuladen kommt genau eine Zeile dazu, die alten Zeilen bleiben erhalten.
- [ ] Eine fehlende Datei führt zu keiner Warnung, sondern zu einer leeren Liste.
- [ ] Jeder Eintrag wird mit `htmlspecialchars()` ausgegeben.
- [ ] Alle Tests sind bestanden.

**Hinweise (nur bei Bedarf lesen)**

1. `readLines()`: Erst `file_exists()`, dann `file_get_contents()`, dann `explode("\n", ...)`. Leere Zeilen erkennst du nach `trim()`.
2. `appendLine()`: `file_put_contents()` mit dem dritten Parameter `FILE_APPEND`. Das Ergebnis ist `false` oder die Anzahl Bytes.
3. `renderList()`: Einen String mit `'<ul>'` beginnen und in einer Schleife mit `.=` erweitern.

**Bonus:** Link „Lernplan zurücksetzen“ (`?reset=1`) und Anzeige der Dateigröße (siehe Kommentare in `index.php`).

## Tests

```bash
php 03-module-06-php/01-file-access/tests/run-tests.php
```

Die Tests arbeiten in einem temporären Ordner des Betriebssystems und räumen danach auf. Dieser Block hat nur Übungstests: Vor der Bearbeitung schlagen die meisten fehl.
