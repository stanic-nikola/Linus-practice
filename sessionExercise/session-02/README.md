# Sitzung 2: HTTP-Protokoll und PHP-Einführung

**Dauer:** etwa 90–120 Minuten · **Module:** 4 (HTTP-Protokoll) und 5 (PHP-Einführung)

In Sitzung 1 hast du gelernt, wie man Webseiten mit HTML und CSS **statisch** baut. Heute schauen wir uns an, wie Browser und Server überhaupt miteinander sprechen (HTTP) und wie ein Server Seiten **dynamisch** erzeugt (PHP).

## Lernziele

Nach dieser Sitzung kannst du …

- den Ablauf von Request und Response erklären, von der DNS-Auflösung bis zur Darstellung im Browser.
- HTTP-Nachrichten lesen und Methode, Request-Target, Version, Header, Body, Statuscode und `Content-Type` benennen.
- die wichtigsten HTTP-Methoden und Statuscodes einer Situation richtig zuordnen.
- den Unterschied zwischen `GET` und `POST` erklären und im Network-Tab und mit `curl` nachweisen.
- PHP-Dateien im Terminal und über den PHP-Entwicklungsserver ausführen.
- mit Variablen, Datentypen, Operatoren, Strings, Arrays, Bedingungen, Schleifen und Funktionen in PHP arbeiten.
- HTML mit PHP dynamisch aus Daten erzeugen.
- Formulardaten mit `$_GET` und `$_POST` sicher lesen und mit `htmlspecialchars()` ausgeben.

## Voraussetzungen

- Hausaufgabe 1 (HTML und CSS) ist abgeschlossen und besprochen.
- Ein aktueller Browser (Chrome, Edge oder Firefox) mit Developer Tools.
- VS Code und ein Terminal (macOS: Terminal, Windows: PowerShell oder Git Bash).
- **PHP 8.0 oder neuer** (siehe nächster Abschnitt). Bitte **vor** der Sitzung installieren und testen.
- `curl` (unter macOS, Linux sowie Windows 10/11 vorinstalliert).

## PHP installieren

Prüfe zuerst, ob PHP schon vorhanden ist:

```bash
php -v
```

Falls nicht:

| System              | Installation                                                                                                                                         |
| ------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| **macOS**           | [Homebrew](https://brew.sh/) installieren, dann `brew install php`                                                                                   |
| **Windows**         | Auf <https://windows.php.net/download/> das **VS17 x64 Non Thread Safe**-ZIP laden, nach `C:\php` entpacken und `C:\php` zur Umgebungsvariable **Path** hinzufügen. Danach ein **neues** Terminal öffnen. Alternative: [XAMPP](https://www.apachefriends.org/) (PHP liegt dann unter `C:\xampp\php`). |
| **Linux (Debian/Ubuntu)** | `sudo apt install php-cli php-mbstring`                                                                                                        |

Empfohlen für VS Code: die Erweiterung **PHP Intelephense** (Syntaxhervorhebung, Autovervollständigung, Fehlerhinweise).

## PHP-Entwicklungsserver starten

Alle Browser-Übungen dieser Sitzung laufen über den eingebauten Server von PHP. Starte ihn **in diesem Ordner**:

```bash
cd sessionExercise/session-02
php -S localhost:8000
```

Lass das Terminal geöffnet. Jede Anfrage erscheint dort als Log-Zeile. Beenden mit `Strg` + `C`.

### Alternative: PHP über Docker (ohne lokale Installation)

Wenn PHP nicht installiert ist, aber Docker verfügbar ist, kannst du den Server auch in einem Container starten. Docker muss vorher laufen:

- **Docker Desktop:** Programm starten (Wal-Symbol in der Menüleiste).
- **[Colima](https://github.com/abiosoft/colima) (macOS):** `colima status` prüft, ob es läuft, und `colima start` startet es. Colima gibt standardmäßig nur deinen Benutzerordner (`~`) für Container frei. Das Repository muss also darin liegen.

Danach:

```bash
cd sessionExercise/session-02
docker run --rm -it -p 8000:8000 -v "$PWD":/app -w /app php:8.3-cli php -S 0.0.0.0:8000
```

- `-p 8000:8000` macht Port 8000 des Containers auf deinem Rechner erreichbar.
- `-v "$PWD":/app` stellt den aktuellen Ordner im Container unter `/app` bereit. Änderungen an den Dateien sind sofort sichtbar.
- `0.0.0.0` statt `localhost` ist nötig, damit der Server von außerhalb des Containers erreichbar ist.
- Im Browser öffnest du trotzdem ganz normal `http://localhost:8000/…`. Beenden mit `Strg` + `C`.
- Windows (PowerShell): `${PWD}` statt `"$PWD"` schreiben.

Auch die PHP-Dateien und Tests lassen sich so im Terminal ausführen, z. B.:

```bash
docker run --rm -v "$PWD":/app -w /app php:8.3-cli php live-coding/tests/run-tests.php
```

> **Warum nicht Live Server?** Live Server liefert Dateien nur unverändert aus. PHP-Code muss aber **auf dem Server ausgeführt** werden, bevor die Antwort an den Browser geht. Mehr dazu in [Übung 1 von Modul 5](module-05-php/README.md#5-warum-reicht-live-server-nicht).

## Übersicht und Adressen

Bei laufendem Server erreichst du die Übungen unter `http://localhost:8000/` + Pfad:

| Teil                      | Datei / Ordner                                                                             | Im Browser                                                                                     | Pflicht? |
| ------------------------- | ------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------- | -------- |
| HTTP-Theorie              | [module-04-http/theory.md](module-04-http/theory.md)                                       | –                                                                                              | ja       |
| HTTP-Übung 1: Analyse     | [module-04-http/exercise-01-request-analysis.md](module-04-http/exercise-01-request-analysis.md) | –                                                                                         | ja       |
| HTTP-Übung 2: DevTools    | [module-04-http/exercise-02-devtools.md](module-04-http/exercise-02-devtools.md)            | beliebige Webseite                                                                             | ja       |
| HTTP-Übung 3: curl        | [module-04-http/exercise-03-curl.md](module-04-http/exercise-03-curl.md)                    | –                                                                                              | ja       |
| HTTP-Übung 4: GET vs. POST | [module-04-http/exercise-04-get-vs-post.md](module-04-http/exercise-04-get-vs-post.md)    | <http://localhost:8000/module-04-http/exercise-04-get-vs-post.html>                            | ja       |
| PHP-Übungen 1–7           | [module-05-php/](module-05-php/README.md)                                                  | z. B. <http://localhost:8000/module-05-php/01-hello-world.php>                                 | ja       |
| PHP-Übung 8: Extras       | [module-05-php/08-extras/](module-05-php/08-extras/)                                       | <http://localhost:8000/module-05-php/08-extras/include-demo.php>                               | optional |
| PHP-Übung 9: Ausblick     | [module-05-php/09-advanced/](module-05-php/09-advanced/)                                   | –                                                                                              | optional |
| Live Coding: Kursübersicht | [live-coding/course-overview/](live-coding/README.md#1-kursübersicht)                     | <http://localhost:8000/live-coding/course-overview/>                                           | ja       |
| Live Coding: Begrüßung    | [live-coding/greeting/](live-coding/README.md#2-begrüßung-http-und-php)                     | <http://localhost:8000/live-coding/greeting/>                                                  | ja       |

Die PHP-Übungen 2–7 und 9 geben reinen Text aus und laufen am besten im Terminal:

```bash
cd sessionExercise/session-02/module-05-php
php 02-variables-and-types.php
```

## Empfohlener Ablauf (ca. 120 Minuten)

| Zeit      | Block                                                                          |
| --------- | ------------------------------------------------------------------------------ |
| 10 Min.   | Rückblick Hausaufgabe 1, Setup-Check (`php -v`, `curl --version`)               |
| 20 Min.   | **HTTP-Theorie:** Abschnitte 1–11 aus [theory.md](module-04-http/theory.md), danach 12–15 im Überblick |
| 10 Min.   | HTTP-Übung 1: Requests und Responses analysieren                               |
| 10 Min.   | HTTP-Übung 2: Network-Tab                                                       |
| 10 Min.   | HTTP-Übung 3: curl (Aufgaben 1–3 und 5–6, Rest optional)                         |
| 5 Min.    | HTTP-Übung 4: GET vs. POST                                                      |
| 5 Min.    | Pause                                                                           |
| 20 Min.   | **PHP-Grundlagen:** Übungen 1–7 im Schnelldurchlauf, Vorhersagen gemeinsam      |
| 15 Min.   | **Live Coding:** Kursübersicht                                                  |
| 10 Min.   | **Live Coding:** Begrüßung (GET, dann POST, Vergleich im Network-Tab)            |
| 5 Min.    | Hausaufgabe 2 vorstellen                                                        |

Wenn die Zeit knapp wird: TODO-Aufgaben aus den PHP-Übungen 2–7 können zu Hause nachgeholt werden. Die Übungen 8 und 9 sind ausschließlich optional.

## Pflicht und optional

- **Pflicht** sind die vier HTTP-Übungen, die PHP-Übungen 1–7 und die beiden Live-Coding-Projekte. Diese Inhalte brauchst du für Hausaufgabe 2.
- **Optional, aber empfohlen** ist Übung 8 (`isset()`, `empty()`, `??`, Konstanten, `include`/`require`). Diese Werkzeuge verwenden wir in Sitzung 3 ständig.
- **Optionaler Ausblick** ist Übung 9 (Klassen, Closures, Exceptions). Sie wird weder für die Pflichtübungen noch für die Hausaufgabe benötigt.

Datenbanken, Sessions, Authentifizierung und Composer sind **bewusst nicht** Teil dieser Sitzung. Sie folgen in Sitzung 3.

## Tests für das Live Coding

```bash
cd sessionExercise/session-02
php live-coding/tests/run-tests.php
```

Details siehe [live-coding/README.md](live-coding/README.md#tests-ausführen).

## Hausaufgabe

Die Hausaufgabe zu dieser Sitzung liegt in [homework/session-02/](../../homework/session-02/README.md).
