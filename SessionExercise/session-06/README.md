# Sitzung 6: Node.js und Express (Modul 9, Modul 10)

**Dauer:** 90–120 Minuten · **Vorlesung:** `09-nodejs-Teil1.pdf`, `10-nodejs-Teil2.pdf`

Bisher lief dein JavaScript im Browser. Ab heute läuft es **auf dem Server**: Node.js führt es aus, Express macht daraus einen Webserver. Damit ersetzt JavaScript das, was du mit PHP und Apache kennengelernt hast.

**Ziel der Sitzung:** Du kannst Teil (I) und (II) der Klausur-Programmieraufgabe lösen. Das sind **10 der 20 Punkte** der größten Aufgabe der Klausur.

## Was wir über Aufgabe 3 der Klausur wissen (63 von 120 Punkten)

| Teilaufgabe | Punkte | Thema | Wann |
| --- | ---: | --- | --- |
| 3 (a) | 7 | Ausführungsmodell, Event Loop | Sitzung 4 |
| 3 (b) | 3 | **Chaining** | **heute** |
| 3 (j) | 6 | Promises, `async`/`await`: vier Fehler finden | Sitzung 7 |
| 3 (l) Teil I | 1 | REST-Schnittstelle: Methoden ergänzen | **heute** |
| 3 (l) Teil II | 9 | **Backend mit Express und Router** | **heute** |
| 3 (l) Teil III | 10 | Frontend mit `fetch` | Sitzung 8 |
| 3 (c) bis (i), (k) | 27 | nicht fotografiert, vermutlich kurze Theoriefragen | Theorie zu Modul 9 und 10: **heute** |

Nach dieser Sitzung sind 20 der 36 bekannten Punkte abgedeckt (7 + 3 + 1 + 9).

## Start

```bash
cd sessionExercise/session-06
npm install            # lädt Express in den Ordner node_modules (einmalig)
node -v                # Version 18 oder neuer
```

Das Projekt verwendet **Express 4**, wie die Vorlesung (Folie 17). So laufen alle Beispiele der Folien unverändert.

## Ablauf

| Min. | Block | Material |
| ---: | --- | --- |
| 0–15 | **Node.js:** Laufzeitumgebung, König und Diener, threadbasiert und eventbasiert, blockierend und nicht-blockierend | [theorie/01-nodejs.md](theorie/01-nodejs.md), Beispiel 1 |
| 15–25 | **Module und npm:** drei Arten von Modulen, `package.json`, `import`/`export` | [theorie/02-module-und-npm.md](theorie/02-module-und-npm.md), Beispiel 2 |
| 25–40 | **Express:** vom `http`-Modul zu Express, Route, `req`, `res`, starten und beenden | [theorie/03-express.md](theorie/03-express.md), Beispiele 3–4 |
| 40–55 | **Request und Response:** `req.params`, `req.query`, `req.body`, `res.json`, testen mit `curl` | [theorie/04-request-und-response.md](theorie/04-request-und-response.md), Beispiel 5 |
| 55–60 | **Chaining:** Originalfrage auf Papier | Arbeitsblatt A1 |
| 60–75 | **Middleware und Router:** `next()`, `app.use`, Reihenfolge, Router einbinden | [theorie/05-middleware-und-router.md](theorie/05-middleware-und-router.md), Beispiele 6–7 |
| 75–100 | **Klausuraufgabe Backend:** Muster am Luftmessnetz, dann die Originalaufgabe auf Papier (Timer 10 Minuten), dann am Rechner | [klausur-backend.md](klausur-backend.md), Beispiel 8, Arbeitsblatt A6, Übung 3 |
| 100–120 | Puffer: Übung 1, restliche Aufgaben des Arbeitsblatts | |

Bei 90 Minuten: Beispiele 3 und 6 nur zeigen, Übungen 1 und 2 sowie die Aufgaben 2 bis 5 des Arbeitsblatts nach der Sitzung.

## Theorie

Jede Datei hat denselben Aufbau: Erklärung mit Folienbezug, mögliche Klausurfrage mit **Musterantwort**, typische Fehler.

| Nr. | Datei | Thema | Folien | Klausur |
| --- | --- | --- | --- | --- |
| 1 | [theorie/01-nodejs.md](theorie/01-nodejs.md) | Was ist Node.js, König und Diener, threadbasiert/eventbasiert, „Never block the Event Loop“ | M9: 2–12 | Theoriefrage möglich, baut auf 3 (a) auf |
| 2 | [theorie/02-module-und-npm.md](theorie/02-module-und-npm.md) | Modularten, npm, `package.json`, `import`/`export`, schädliche Module | M9: 13–29 · M10: 33 | die `import`-Zeilen der Vorlage lesen |
| 3 | [theorie/03-express.md](theorie/03-express.md) | `http`-Modul, Express, Route, `req`/`res`, starten und testen | M9: 30–41 | Grundlage für 3 (l) |
| 4 | [theorie/04-request-und-response.md](theorie/04-request-und-response.md) | Pfadparameter, Query, Body, `express.json()`, Antworten, REST-Methoden, **Chaining** | M9: 54, 57–60 · M10: 20–25 · M13: 8–9, 19–30 | **3 (b)**, **3 (l) I und II** |
| 5 | [theorie/05-middleware-und-router.md](theorie/05-middleware-und-router.md) | Middleware, `next()`, `app.use` und `app.get`, Router | M9: 42–58 | **3 (l) II:** „mit Hilfe eines Routers“ |
| 6 | [theorie/06-modul-10-kompakt.md](theorie/06-modul-10-kompakt.md) | Cookies und Sessions, Validierung, Passwörter, WebSockets, Template-Engine | M10: 1–45 | mögliche Theoriefragen. **Zum Lesen nach der Sitzung.** |
| ★ | [klausur-backend.md](klausur-backend.md) | **Die Programmieraufgabe, Schritt für Schritt** | | **3 (l) I und II, 10 P** |

## Beispiele

So arbeitest du damit: Kommentare lesen → Ausgabe **vorhersagen** → ausführen → vergleichen → „✏️ Probiere aus“.

| Nr. | Datei | Thema | Start |
| --- | --- | --- | --- |
| 1 | [beispiele/01-blockierend-und-nicht-blockierend.js](beispiele/01-blockierend-und-nicht-blockierend.js) | `readFileSync` und `readFile`, Event Loop blockieren | `node beispiele/01-blockierend-und-nicht-blockierend.js` |
| 2 | [beispiele/02-module/](beispiele/02-module/app.js) | benannter Export, Default-Export, drei Modularten | `node beispiele/02-module/app.js` |
| 3 | [beispiele/03-http-server.js](beispiele/03-http-server.js) | Webserver ohne Express (Port 3001) | `node beispiele/03-http-server.js` |
| 4 | [beispiele/04-express-hallo.js](beispiele/04-express-hallo.js) | erster Express-Server, Routen, `send` und `json` | `node beispiele/04-express-hallo.js` |
| 5 | [beispiele/05-request-daten.js](beispiele/05-request-daten.js) | `req.params`, `req.query`, `req.body` | `node beispiele/05-request-daten.js` |
| 6 | [beispiele/06-middleware.js](beispiele/06-middleware.js) | Middleware-Kette, `next()`, Reihenfolge | `node beispiele/06-middleware.js` |
| 7 | [beispiele/07-router/](beispiele/07-router/app.js) | Router in eigener Datei, `app.use('/pfad', router)` | `node beispiele/07-router/app.js` |
| 8 | [beispiele/08-rest-backend/](beispiele/08-rest-backend/app.js) | **das Muster der Klausuraufgabe** am Luftmessnetz | `node beispiele/08-rest-backend/app.js` |

Die Beispiele 4 bis 8 benutzen alle Port 3000. Es kann immer nur **eines** laufen: mit `Strg` + `C` beenden, bevor du das nächste startest.

## Übungen

Erst das [Arbeitsblatt](arbeitsblatt.md) auf Papier (30 P, 30 Minuten, mit den Originalaufgaben 3 b und 3 l), dann:

| Übung | Datei | Was du übst |
| --- | --- | --- |
| 1 | [uebungen/01-erste-routen/app.js](uebungen/01-erste-routen/app.js) | vier Routen: Text, Pfadparameter, Query-Parameter (Strings → Zahlen), POST mit JSON-Body und Statuscode |
| 2 | [uebungen/02-router/](uebungen/02-router/app.js) | Routen in einen Router auslagern, Router einbinden, eigene Middleware |
| 3 | [uebungen/03-klausur-backend/app.js](uebungen/03-klausur-backend/app.js) | **die Originalaufgabe der Klausur:** Vorlage `app.js` vervollständigen |

```bash
node tests/run-tests.js       # alle Übungen
node tests/run-tests.js 3     # nur Übung 3
```

Die Tests starten deinen Server selbst und beenden ihn wieder. Läuft auf Port 3000 noch ein Server, beende ihn vorher.

> Ändere die Testdateien und das Model in Übung 3 nicht. Keine KI-Werkzeuge: In der Klausur hast du sie auch nicht.

## Bewusst kurz gehalten

Die alte Modul-Schreibweise mit `require`, Worker Threads, Template-Engines, `app.all` mit Pfadmustern, `express-validator` im Detail, der Servercode für WebSockets. Einmal gelesen haben reicht, wir vertiefen nur, was in der Klausur gebraucht wird.

## Was danach kommt

| Sitzung | Vorlesung | Klausurbezug |
| --- | --- | --- |
| 7 | `11-JavaScript-Teil2.pdf`: Promises, `async`/`await` | 3 (j): vier Fehler finden (6 P) |
| 8 | `12-JavaScript-Fetch.pdf`: DOM, `fetch` · `13-JavaScript-Rest.pdf`: REST | 3 (l) Teil III: Frontend (10 P), REST-Theorie |
| danach | `14` bis `18`: Server, Java, HTTPS, Tokens, OWASP | vermutlich Aufgabe 4 (22 P) |

## Voraussetzungen

- Node.js 18 oder neuer (`node -v`) und npm (`npm -v`)
- VS Code, Terminal (zwei Fenster: eines für den Server, eines für `curl` und die Tests), Browser mit Developer Tools
- `curl` (kennst du aus Sitzung 2)
