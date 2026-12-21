# Die Programmieraufgabe, Teil 1: das REST-Backend

**Klausur:** Aufgabe 3 (l), **20 Punkte**, die größte Aufgabe der ganzen Klausur. Sie hat drei Teile:

| Teil                         | Punkte | Was                                                   | Wann                                                           |
| ---------------------------- | -----: | ----------------------------------------------------- | -------------------------------------------------------------- |
| (I) Schnittstellendefinition |      1 | die HTTP-Methoden in die Tabelle eintragen            | **heute**                                                      |
| (II) Backend                 |      9 | zwei REST-Schnittstellen mit Express und einem Router | **heute**                                                      |
| (III) Frontend               |     10 | Klick, `fetch`, Antwort anzeigen, rot ab 100          | Sitzung 8 (den Teil ohne `fetch` kannst du seit Hausaufgabe 5) |

Mit dem Muster aus dieser Datei holst du **10 von 20 Punkten**. Der Code ist kurz: **neun Zeilen**.

## So sieht die Aufgabe aus

Gegeben sind eine Tabelle mit REST-Schnittstellen (die Spalte „Methode“ ist leer), ein fertiges **Model** mit drei Methoden und eine Vorlage `app.js`:

```js
import express from "express";
const app = express();
import InfektionsDaten from "/modules/infektionsdaten-model.js";
let router = express.Router();
let infektionsdaten = new InfektionsDaten();

// ← hier schreibst du

app.listen(3000);
```

Der Auftrag: „Vervollständigen Sie die Vorlage `app.js` und implementieren Sie die beiden REST-Schnittstellen aus der Tabelle in Node.js. Binden Sie Ihre Routen mit Hilfe eines **Routers** ein. Eine Fehlerbehandlung müssen Sie nicht durchführen.“

Wir üben das Muster hier am **Luftmessnetz** aus Hausaufgabe 5. Die Originalaufgabe löst du danach selbst.

## Das Übungsbeispiel: Luftmessnetz

| Methode | Relative URL                         | Request Body                                 | Funktion                                                                                | Beispiel-Rückgabewert                                                       |
| ------- | ------------------------------------ | -------------------------------------------- | --------------------------------------------------------------------------------------- | --------------------------------------------------------------------------- |
|         | `/stationen/{station}`               | `{"datum": "14.12.2026", "feinstaub": "62"}` | Fügt den neuen Datensatz zum Model hinzu.                                               | `{"id": 1, "station": "juelich", "datum": "14.12.2026", "feinstaub": "62"}` |
|         | `/stationen/{station}?datum={datum}` |                                              | Gibt den Datensatz für die Station `{station}` zurück, welcher das Datum `{datum}` hat. | `{"id": 1, "station": "juelich", "datum": "14.12.2026", "feinstaub": "62"}` |

Gegebene Funktionen des Models `messdaten`:

- `addData(station, datum, feinstaub)` fügt einen Datensatz hinzu und gibt seine **ID** zurück.
- `getDataById(id)` gibt den Datensatz mit dieser ID zurück.
- `getDataByStationAndDate(station, datum)` gibt den Datensatz für diese Station und dieses Datum zurück.

## Schritt 0: die Methoden eintragen (Teil I, 1 P)

| Zeile der Tabelle | Hinweis                                      | Methode  |
| ----------------- | -------------------------------------------- | -------- |
| 1                 | hat einen **Request Body**, „**fügt hinzu**“ | **POST** |
| 2                 | kein Body, „**gibt zurück**“                 | **GET**  |

## Die Übersetzungstabelle: Aufgabentext → Code

Das ist der wichtigste Teil dieser Datei. Jede Angabe der Aufgabe hat **genau eine** Entsprechung im Code.

| In der Aufgabe steht                     | Im Code schreibst du                                                         |
| ---------------------------------------- | ---------------------------------------------------------------------------- |
| Methode **POST**                         | `router.post(…)`                                                             |
| Methode **GET**                          | `router.get(…)`                                                              |
| gemeinsamer Anfang der URL: `/stationen` | `app.use('/stationen', router)`                                              |
| `{station}` im Pfad                      | in der Route `'/:station'`, im Handler `req.params.station`                  |
| `?datum={datum}`                         | **nichts** in der Route, im Handler `req.query.datum`                        |
| Spalte „Request Body“ mit JSON           | `app.use(express.json())`, im Handler `req.body.datum`, `req.body.feinstaub` |
| „Beispiel-Rückgabewert“ (JSON)           | `res.json(…)`                                                                |
| „mit Hilfe eines Routers“                | Routen an `router`, nicht an `app`                                           |
| gegebene Model-Funktionen                | aufrufen: `messdaten.addData(…)`                                             |

## Das Muster in vier Schritten

### Schritt 1: JSON-Body lesbar machen

```js
app.use(express.json());
```

Ohne diese Zeile ist `req.body` in der POST-Route `undefined`.

### Schritt 2: die POST-Route

```js
router.post("/:station", (req, res) => {
  const id = messdaten.addData(req.params.station, req.body.datum, req.body.feinstaub);
  res.json(messdaten.getDataById(id));
});
```

Lies die Zeilen als Kette:

1. `addData` speichert den Datensatz und liefert die **ID**.
2. Mit der ID holt `getDataById` den gespeicherten **Datensatz**.
3. `res.json` schickt ihn als Antwort.

Genau diese Kette (`addData` → ID → `getDataById`) hast du in Hausaufgabe 5, Schritt 5b, im Browser geschrieben. **Darum** gibt die Klausur drei Model-Funktionen vor: zwei brauchst du für POST, eine für GET.

### Schritt 3: die GET-Route

```js
router.get("/:station", (req, res) => {
  res.json(messdaten.getDataByStationAndDate(req.params.station, req.query.datum));
});
```

### Schritt 4: den Router einbinden

```js
app.use("/stationen", router);
```

### Alles zusammen

```js
import express from "express";
const app = express();
import MessDaten from "./modules/messdaten-model.js";
let router = express.Router();
let messdaten = new MessDaten();

app.use(express.json());

router.post("/:station", (req, res) => {
  const id = messdaten.addData(req.params.station, req.body.datum, req.body.feinstaub);
  res.json(messdaten.getDataById(id));
});

router.get("/:station", (req, res) => {
  res.json(messdaten.getDataByStationAndDate(req.params.station, req.query.datum));
});

app.use("/stationen", router);

app.listen(3000);
```

Lauffähig in [beispiele/08-rest-backend/](beispiele/08-rest-backend/app.js). Dort stehen auch die `curl`-Befehle zum Testen.

## Checkliste für die Klausur

Bevor du die Aufgabe abgibst, hake ab. Die Verteilung der Punkte kennen wir nicht, aber jeder dieser Punkte ist ein eigener Bestandteil der Lösung:

- [ ] `app.use(express.json())` steht **vor** den Routen.
- [ ] Zwei Routen: eine mit `router.post`, eine mit `router.get`.
- [ ] Beide Routen haben den Pfad `'/:…'` **mit Doppelpunkt** und **ohne** den Anfang `/stationen`.
- [ ] Der Wert aus dem Pfad kommt aus `req.params`.
- [ ] Die Werte aus dem Body kommen aus `req.body` (nur bei POST).
- [ ] Das Datum der GET-Route kommt aus `req.query`.
- [ ] Die Model-Funktionen werden mit den Parametern in der **richtigen Reihenfolge** aufgerufen.
- [ ] Jede Route endet mit `res.json(…)`.
- [ ] `app.use('/stationen', router)` bindet den Router ein.

## ❌ Typische Fehler

| ❌ So nicht                                                                 | Warum falsch                                                 | ✅ Richtig                                                        |
| --------------------------------------------------------------------------- | ------------------------------------------------------------ | ----------------------------------------------------------------- |
| `router.post('/stationen/:station', …)` und `app.use('/stationen', router)` | Der Anfang steht doppelt: `/stationen/stationen/juelich`     | im Router nur `'/:station'`                                       |
| `router.get('/:station?datum=:datum', …)`                                   | Query-Parameter gehören nicht in die Route                   | `'/:station'` und `req.query.datum`                               |
| `req.body.station`                                                          | Die Station steht im **Pfad**, nicht im Body                 | `req.params.station`                                              |
| `res.json(messdaten.addData(…))`                                            | `addData` liefert nur die **ID**, verlangt ist der Datensatz | erst die ID merken, dann `getDataById(id)`                        |
| `messdaten.addData(req.body)`                                               | Die Funktion erwartet **einzelne** Parameter                 | `addData(req.params.station, req.body.datum, req.body.feinstaub)` |
| `app.post(…)`, `app.get(…)`                                                 | Die Aufgabe verlangt einen **Router**                        | `router.post(…)`, `router.get(…)`                                 |
| `app.use(router)` vergessen                                                 | Die Routen sind nicht erreichbar (404)                       | `app.use('/stationen', router)`                                   |
| `function addData(…) { … }` selbst schreiben                                | Das Model ist **gegeben**, das kostet nur Zeit               | nur aufrufen                                                      |

## Auf Papier schreiben: Tipps

- Schreibe zuerst die **Methoden** in die Tabelle (1 P in zehn Sekunden).
- Schreibe dann das **Gerüst** beider Routen (`router.post('/:…', (req, res) => { })`), danach erst den Inhalt.
- Zähle am Ende die Klammern: Jede Route endet mit `})`.
- Die Vorlage der Klausur schreibt ohne Semikolons am Zeilenende. Das darfst du auch.
- Wenn dir eine Zeile nicht einfällt: Schreibe den Rest trotzdem hin. In deiner Klausur gab es auch für unvollständige Antworten Teilpunkte.

## Jetzt du

1. [Arbeitsblatt](arbeitsblatt.md), Aufgabe 6: die **Originalaufgabe** auf Papier, **ohne** diese Datei.
2. [Übung 3](uebungen/03-klausur-backend/app.js): Tippe deine Papierlösung **unverändert** ab und lass die Tests laufen.
