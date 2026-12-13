# 3. Express: Server und Routen

**Vorlesung:** `09-nodejs-Teil1.pdf`, Folien 30–41 · **Beispiele:** [03-http-server.js](../beispiele/03-http-server.js), [04-express-hallo.js](../beispiele/04-express-hallo.js)

**Klausur:** Die Programmieraufgabe (20 P) verlangt ein Backend mit Express. Die Zeilen `import express from 'express'`, `const app = express()` und `app.listen(3000)` sind in der Vorlage gegeben. Du schreibst die **Routen** dazwischen.

## Ohne Express: das Modul `http` (Folien 32–33)

Node.js bringt einen Webserver im integrierten Modul `http` mit. **Jede** HTTP-Anfrage löst ein Ereignis aus und ruft **eine** Funktion auf:

```js
import http from 'http';

function handleRequest(request, response) {            // läuft bei JEDER Anfrage
    response.end('request URL: http://localhost:3001' + request.url);
}

const server = http.createServer(handleRequest);       // Server anlegen
server.listen(3001);                                   // Server starten
```

Nachteil: Es gibt nur **eine** Funktion für **alle** URLs und Methoden. Die Unterscheidung müsstest du selbst mit `if (request.url === …)` schreiben.

## Mit Express (Folien 37–39)

Express ist das meistgenutzte **Web-Framework** für Node.js (ein Third-Party-Modul). Es läuft „hinter“ dem HTTP-Server von Node.js und übernimmt:

- **Routing:** Welche Funktion ist für welche URL zuständig?
- **Middleware:** Verarbeitungsschritte vor dem eigentlichen Handler (siehe [05-middleware-und-router.md](05-middleware-und-router.md))
- Ausliefern statischer Dateien, Cookies und Sessions

```js
import express from 'express';                // 1. Modul einbinden

const app = express();                        // 2. Anwendung anlegen

app.get('/', function (req, res) {            // 3. Route: GET / → Funktion
    res.send('Hello World');                  //    Antwort schicken
});

app.listen(3000);                             // 4. Server starten (Port 3000)
```

Diese vier Schritte hat **jede** Express-Anwendung. In der Klausurvorlage fehlt nur Schritt 3.

## Was ist eine Route? (Folie 41)

> Eine **Route** bildet eine **HTTP-Methode** und einen **Pfad** auf eine **Callback-Funktion** (Handler) ab.

```js
app.get('/myModule/subRoutine', (req, res) => { … });
//  ─┬─  ──────────┬──────────  ───────┬───────
//   │             │                   └── Handler: läuft, wenn eine passende Anfrage kommt
//   │             └── Pfad (ohne http://localhost:3000, mit führendem /)
//   └── HTTP-Methode: get, post, put, patch, delete
```

| Im Handler | Bedeutung |
| --- | --- |
| `req` (Request) | alles, was der **Client geschickt** hat: Methode, URL, Parameter, Header, Body |
| `res` (Response) | damit **schickst du die Antwort**: `res.send(…)`, `res.json(…)` |

Drei Regeln:

1. Eine Route gilt nur, wenn **Methode und Pfad** beide passen. `app.get('/stationen', …)` reagiert **nicht** auf `POST /stationen`.
2. Passt **keine** Route, antwortet Express mit **404** und dem Text `Cannot GET /pfad`.
3. Routen werden **von oben nach unten** geprüft, die **erste** passende gewinnt (**First Come, First Serve**, Folie 43).

Der Handler ist eine **Callback-Funktion**. Er läuft nicht beim Start des Programms, sondern später, **jedes Mal**, wenn eine passende Anfrage eintrifft: Die Anfrage ist ein Event, die Event Loop ruft den Handler auf.

## Du kennst PHP. So heißt es in Express

| Aufgabe | PHP | Express |
| --- | --- | --- |
| Welche Datei oder Funktion antwortet? | die Datei in der URL: `/messwerte.php` | die **Route**: `app.get('/messwerte', …)` |
| Text ausgeben | `echo "Hallo";` | `res.send('Hallo');` |
| Wert aus der URL (`?datum=…`) | `$_GET['datum']` | `req.query.datum` |
| Wert aus dem Body (POST) | `$_POST['datum']` | `req.body.datum` |
| Welche Methode? | `$_SERVER['REQUEST_METHOD']` | steht in der Route: `app.get`, `app.post` |
| Server starten | `php -S localhost:8000` | `node app.js` |

## Starten, testen, beenden

| Schritt | So geht es |
| --- | --- |
| Starten | `node app.js` Das Terminal „hängt“ danach. Das ist **richtig**: Der Server wartet auf Anfragen. |
| GET testen | Browser: `http://localhost:3000/pfad` |
| POST testen | zweites Terminal mit `curl` (siehe [04-request-und-response.md](04-request-und-response.md)). Die Adresszeile des Browsers kann nur GET. |
| Beenden | `Strg` + `C` |
| Nach **jeder** Änderung | Server beenden und **neu starten**. Bequemer: `node --watch app.js` startet bei jedem Speichern neu. |

| Meldung | Bedeutung |
| --- | --- |
| `Error: listen EADDRINUSE: address already in use :::3000` | Auf Port 3000 läuft schon ein Server (meist dein eigener in einem anderen Terminal). Dort `Strg` + `C`. |
| `Cannot GET /pfad` im Browser | Keine Route passt: Pfad falsch geschrieben, falsche Methode, oder der Server läuft noch mit dem alten Code. |
| Die Seite lädt endlos | Der Handler schickt **keine Antwort** (kein `res.send`, kein `res.json`). |

## Mögliche Klausurfrage mit Musterantwort

> **Was versteht man in Express unter einer Route? Erläutern Sie den Begriff an einem Beispiel.**

- Eine Route setzt sich aus der **HTTP-Methode** und dem **Pfad** (relative URL) zusammen und wird auf eine **Callback-Funktion** (Handler) abgebildet.
- Beispiel: `app.get('/stationen', (req, res) => { res.send('Liste'); });` Kommt eine **GET**-Anfrage auf den Pfad **`/stationen`**, führt Express die Funktion aus. Über `req` liest sie die Anfrage, über `res` schickt sie die Antwort.
- Routen werden in der Reihenfolge geprüft, in der sie im Code stehen. Die erste zutreffende Route bedient die Anfrage.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| `app.get('stationen', …)` | Der Pfad beginnt immer mit `/` | `app.get('/stationen', …)` |
| `app.get('http://localhost:3000/stationen', …)` | In die Route gehört nur der **Pfad** | `app.get('/stationen', …)` |
| `app.get('/stationen', (res, req) => …)` | Die **Reihenfolge** zählt, nicht der Name: Der erste Parameter ist immer der Request | `(req, res) => …` |
| Handler ohne `res.send` oder `res.json` | Der Client bekommt nie eine Antwort | jeder Handler endet mit **genau einer** Antwort |
| Code geändert, Browser zeigt das Alte | Der laufende Server kennt die Änderung nicht | Server neu starten |
