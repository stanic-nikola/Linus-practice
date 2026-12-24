# 5. Middleware und Router

**Vorlesung:** `09-nodejs-Teil1.pdf`, Folien 42–58 · **Beispiele:** [06-middleware.js](../beispiele/06-middleware.js), [07-router/](../beispiele/07-router/app.js)

**Klausur:** „Binden Sie Ihre Routen mit Hilfe eines **Routers** ein“ steht wörtlich in der Programmieraufgabe. Und `app.use(express.json())` ist eine **Middleware**: Ohne sie funktioniert der POST-Teil nicht.

## Middleware (Folien 48–53)

> Eine **Middleware** ist eine Funktion, die **zwischen** dem Eingang einer Anfrage und ihrer Bearbeitung durch den Handler läuft. Sie hat Zugriff auf **Request**, **Response** und die **nächste** Funktion der Kette (`next`).

```js
function protokoll(req, res, next) {
    console.log(req.method, req.originalUrl);
    next();                               // weiter zur nächsten Funktion
}

app.use(protokoll);                       // für ALLE Anfragen einbinden
```

```text
Anfrage ──▶ Middleware 1 ──next()──▶ Middleware 2 ──next()──▶ Handler ──▶ Antwort
                                          │
                                          └── res.send(…) ──▶ Antwort (Kette endet hier)
```

Jede Middleware muss **eines von beiden** tun: weitergeben oder selbst antworten.

| Sie ruft auf | Folge |
| --- | --- |
| `next()` | Die **nächste** Funktion der Kette ist dran. |
| `res.send(…)`, `res.json(…)` | Sie **antwortet selbst**. Die Kette endet, der Handler läuft nicht mehr. |
| keins von beiden | Die Anfrage **hängt**: Der Client bekommt nie eine Antwort. (Folie 55: „Ohne Aufruf von `next()` bricht die Kette ab!“) |

Wofür man Middleware benutzt (Folie 48): **Parsing** (z. B. `express.json()`), **Autorisierung**, **Logging**, **Error Handling**.

**Die Reihenfolge im Quellcode bestimmt die Reihenfolge der Ausführung** (Folie 55). Eine Middleware wirkt nur auf Routen, die **nach** ihr stehen. Darum steht `app.use(express.json())` **vor** den Routen.

## `app.use` und `app.get` im Vergleich (Folien 54–55)

| | `app.use(pfad, funktion)` | `app.get(pfad, funktion)` (ebenso `post`, `put`, `delete`) |
| --- | --- | --- |
| Zweck | **Middleware** einbinden | **Route** für eine Anfrage festlegen |
| HTTP-Methode | **alle** Methoden | nur **eine** Methode |
| Pfad | gilt für den Pfad **und alle Unterpfade**: `app.use('/api', …)` gilt für `/api` und `/api/kurse` | gilt nur für **genau** diesen Pfad |
| Ohne Pfad | gilt für alle Anfragen (wie `'/'`) | Pfad ist Pflicht |
| Pfadparameter (`:id`) | nein | **ja**: `app.get('/products/:id', …)` → `req.params.id` |

## Router (Folien 42, 44–47)

**Problem:** Ohne Router wiederholt sich der Anfang der URL in jeder Route. Die Routen sind schwer wiederzuverwenden.

```js
app.get('/wichtigeURL/first', …);
app.get('/wichtigeURL/second', …);
app.get('/wichtigeURL/third', …);
```

**Lösung:** Ein **Router** ist eine **Sammlung von Routen**. Er kennt nur seine eigenen Pfade. Den gemeinsamen Anfang legst du **einmal** beim Einbinden fest.

```js
const router = express.Router();          // 1. Router anlegen

router.get('/first', …);                  // 2. Routen am ROUTER definieren (nicht an app)
router.get('/second', …);
router.get('/third', …);

app.use('/wichtigeURL', router);          // 3. Router einbinden: Pfad, unter dem er erreichbar ist
```

> **URL = Pfad aus `app.use` + Pfad im Router**

| `app.use(…)` | Route im Router | Erreichbar unter |
| --- | --- | --- |
| `app.use('/stationen', router)` | `router.get('/', …)` | `GET /stationen` |
| | `router.get('/anzahl', …)` | `GET /stationen/anzahl` |
| | `router.get('/:station', …)` | `GET /stationen/juelich` |
| | `router.post('/:station', …)` | `POST /stationen/juelich` |

Ein Router ist selbst eine **Middleware**. Darum wird er mit `app.use` eingebunden (Folie 45).

### Router in einer eigenen Datei (Folien 42, 47)

Bei größeren Projekten soll `app.js` keine Details der Routen enthalten. Die Routen wandern in eigene Dateien und werden als Modul eingebunden:

```js
// routes/stationen.js
import express from 'express';
const router = express.Router();

router.get('/', (req, res) => { … });

export { router };
```

```js
// app.js
import express from 'express';
import { router } from './routes/stationen.js';

const app = express();
app.use('/stationen', router);
app.listen(3000);
```

In der Klausurvorlage steht der Router in **derselben** Datei (`let router = express.Router()`). Die drei Schritte bleiben gleich.

## Mögliche Klausurfragen mit Musterantwort

> **Was ist eine Middleware in Express? Welche Rolle spielt die Funktion `next`?**

- Eine Middleware ist eine Funktion, die zwischen dem Eingang eines Requests und dessen Bearbeitung durch den Handler geschaltet wird. Mehrere Middlewares bilden eine **Kette** (Stack).
- Sie hat Zugriff auf das **Request**-Objekt, das **Response**-Objekt und über `next` auf die **nächste** Middleware.
- Mit `next()` gibt sie die Anfrage an die nächste Funktion weiter. Ruft sie `next()` nicht auf, **bricht die Kette ab**: Entweder hat sie selbst geantwortet (z. B. „Zugriff verweigert“), oder der Client erhält keine Antwort.
- Beispiele: Parsing des Bodys (`express.json()`), Autorisierung, Logging, Fehlerbehandlung.

> **Welches Problem löst ein Router in Express?**

- Ohne Router enthält jede Route die vollständige (absolute) URL. Der Code ist schlecht wiederverwendbar.
- Ein Router **sammelt zusammengehörige Routen**. Der gemeinsame Teil des Pfades wird nur einmal angegeben, nämlich beim Einbinden mit `app.use('/pfad', router)`.
- Vorteil: bessere **Organisation** (Routen in eigenen Dateien) und **Wiederverwendbarkeit** (derselbe Router kann unter einem anderen Pfad eingebunden werden).

## ❌ Typische Fehler

| ❌ So nicht | Was passiert | ✅ Richtig |
| --- | --- | --- |
| `app.use('/regionen', router)` **und** `router.get('/regionen/:region', …)` | Die Route ist nur unter `/regionen/regionen/juelich` erreichbar | im Router nur den **Rest**: `router.get('/:region', …)` |
| Router angelegt, aber `app.use(…, router)` vergessen | Alle Routen liefern 404 | Router **einbinden** |
| `app.use(router)` ohne Pfad | Die Routen liegen unter `/juelich` statt unter `/regionen/juelich` | `app.use('/regionen', router)` |
| Aufgabe verlangt einen Router, Routen stehen an `app` (`app.get('/regionen/:region', …)`) | funktioniert, erfüllt aber die Aufgabe nicht | `router.get(…)` und `app.use(…)` |
| `app.use(express.json())` **nach** den Routen | `req.body` ist im Handler `undefined` | Middleware **vor** die Routen |
| Middleware ohne `next()` und ohne Antwort | Der Browser lädt endlos | `next()` aufrufen |
| `router.get('/:station', …)` steht **vor** `router.get('/anzahl', …)` | `/stationen/anzahl` landet in der ersten Route (`station = 'anzahl'`) | feste Pfade **vor** Pfaden mit Platzhalter |

## Bewusst kurz gehalten

`app.all('/api/*', …)` und Pfadmuster (Folien 54–56), `res.write` und `res.set` für eigene Header (Folie 57), Template-Engines mit `res.render` (Folien 61–62, kurz in [06-modul-10-kompakt.md](06-modul-10-kompakt.md)).
