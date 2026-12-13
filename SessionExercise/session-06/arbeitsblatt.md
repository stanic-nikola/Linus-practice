# Arbeitsblatt: Node.js und Express im Klausurformat

**Auf Papier, mit Kugelschreiber, ohne Rechner und ohne Unterlagen.** 30 Punkte, 30 Minuten (1 Punkt ≈ 1 Minute).

Regeln wie in der Klausur: erst alles überfliegen, mit dem Leichtesten anfangen, **jede Teilfrage** beantworten, Fachbegriffe verwenden.

Die Aufgaben 1 und 6 sind **Originalaufgaben** aus deiner Klausur. Die anderen sind im gleichen Format gestellt.

---

## Aufgabe 1 [3 P] Chaining (Originalfrage aus der Klausur, Aufgabe 3 b)

JavaScript-Bibliotheken machen häufig Gebrauch von Chaining. Im Folgenden wird eine imaginäre Bibliothek verwendet, die Chaining nutzt. Der Entwickler, der den folgenden Code geschrieben hat, weiß allerdings nicht, wie man Chaining richtig nutzt. Schreiben Sie den Code unter Verwendung von Chaining um und halten Sie ihn so kurz wie möglich.

```js
// ...
document.getElementById('obj').set('color', 'red');
document.getElementById('obj').show();
document.getElementById('obj').doStuff();
let value = document.getElementById('obj').get('value');
```

---

## Aufgabe 2 [4 P] Threadbasiert und eventbasiert

Erläutern Sie den Unterschied zwischen einem threadbasierten und einem eventbasierten Webserver. Welches der beiden Modelle verwendet Node.js, und was darf man in diesem Modell nicht tun?

> Tipp: Drei Fragen, drei Absätze.

---

## Aufgabe 3 [4 P] Reihenfolge vorhersagen

```js
1  import fs from 'fs';
2
3  console.log('A');
4  const inhalt = fs.readFileSync('daten.txt', 'utf8');
5  console.log('B');
6  fs.readFile('daten.txt', 'utf8', function (err, daten) {
7      console.log('C');
8  });
9  console.log('D');
```

**(I) [2 P]** In welcher Reihenfolge erscheinen die Buchstaben?

**(II) [2 P]** Dieser Code läuft in einem Webserver. Erklären Sie, warum der Server während Zeile 4 keine andere Anfrage bearbeiten kann, während des Lesens in Zeile 6 aber schon.

---

## Aufgabe 4 [5 P] Welche Route antwortet?

```js
 1  import express from 'express';
 2  const app = express();
 3  const router = express.Router();
 4
 5  app.use(express.json());
 6
 7  app.get('/', (req, res) => res.send('Start'));
 8
 9  router.get('/', (req, res) => res.send('Alle Kurse'));
10  router.get('/anzahl', (req, res) => res.send('3 Kurse'));
11  router.get('/:id', (req, res) => res.send('Kurs ' + req.params.id));
12  router.post('/', (req, res) => res.send('Neu: ' + req.body.titel));
13
14  app.use('/kurse', router);
15  app.listen(3000);
```

Geben Sie für jede Anfrage an, **welche Zeile** antwortet und **was** der Server zurückschickt. Wenn keine Route passt, schreiben Sie den Statuscode (je 1 P).

| Nr. | Anfrage | Zeile | Antwort |
| --- | --- | --- | --- |
| (1) | `GET /kurse` | | |
| (2) | `GET /kurse/7?sprache=de` | | |
| (3) | `GET /kurse/anzahl` | | |
| (4) | `GET /anzahl` | | |
| (5) | `POST /kurse` mit dem Body `{"titel":"Web"}` | | |

---

## Aufgabe 5 [4 P] Fehler finden

Der folgende Server soll Notizen speichern: Ein `POST` auf `/notizen/{autor}` mit dem Body `{"text": "Milch kaufen"}` fügt eine Notiz hinzu und gibt **alle** Notizen als JSON zurück.

```js
 1  import { express } from 'express';
 2  const app = express();
 3  const router = express.Router();
 4
 5  const notizen = [];
 6
 7  router.post('/notizen/:autor', (req, res) => {
 8      notizen.push({ autor: req.query.autor, text: req.body.text });
 9      res.json(notizen);
10  });
11
12  app.use('/notizen', router);
13  app.use(express.json());
14  app.listen(3000);
```

Finden Sie die **vier Fehler** im Code. Geben Sie den zugehörigen Lösungsvorschlag inkl. Zeilennummer an.

| Zeile | Ursache | Korrektur (Code) |
| --- | --- | --- |
| | | |
| | | |
| | | |
| | | |

---

## Aufgabe 6 [10 P] Programmieraufgabe: Infektionszahlen-Verwaltung (Originalaufgabe aus der Klausur, Aufgabe 3 l, Teil I und II)

Realisiert werden soll eine vereinfachte Infektionszahlen-Verwaltung, mit der Sie sich die Daten eines jeden vergangenen Tages anschauen können. Gegeben sind folgende (unvollständige) REST-Schnittstellen:

| Methode | Relative URL mit führendem / | Request Body | Funktion | Beispiel-Rückgabewert |
| --- | --- | --- | --- | --- |
| | `/regionen/{region}` | `{"datum": "11.01.2021", "neuinfiziert": "305", "genesen": "99", "verstorben": "5"}` | Fügt den neuen Datensatz zum Modell hinzu. | `{"datum": "11.01.2021", "neuinfiziert": "305", "genesen": "99", "verstorben": "5"}` |
| | `/regionen/{region}?datum={datum}` | | Gibt den Datensatz für die Region `{region}` zurück, welcher das Datum `{datum}` hat. | `{"datum": "08.01.2021", "neuinfiziert": "411", "genesen": "103", "verstorben": "8"}` |

`{region}` ist ein Platzhalter für eine spezifische Region; Beispiel-REST-URL: `/regionen/juelich`
`{datum}` ist ein Platzhalter für ein spezifisches Datum; Beispiel-REST-URL: `/regionen/juelich?datum=08.01.2021`

**(I) [1 P] Schnittstellendefinition.** Ergänzen Sie in der oben stehenden Schnittstellendefinition die Methoden für die beiden REST-URLs.

**(II) [9 P] Backend.** Es existiert bereits ein Model, welches die Infizierten-Daten verwaltet. Folgende Funktionen des Models sind gegeben (müssen nicht implementiert werden):

- `addData(region, datum, neuinfiziert, genesen, verstorben)` // fügt einen Datensatz (Datum, Neuinfizierte, Genesene, Verstorbene) zu der Region `region` (String) hinzu. Es wird die ID des Datensatzes zurückgegeben
- `getDataById(id)` // `id` ist vom Typ int; Es wird der Datensatz (als JSON-Objekt) mit der übergebenen `id` zurückgegeben
- `getDataByRegionAndDate(region, datum)` // `region` und `datum` sind vom Typ String; Es wird der Datensatz (als JSON-Objekt) für diese Region und dieses Datum zurückgegeben

Vervollständigen Sie die Vorlage `app.js` und implementieren Sie die beiden REST-Schnittstellen aus der Tabelle in Node.js. Binden Sie Ihre Routen mit Hilfe eines `Routers` ein. Eine Fehlerbehandlung müssen Sie nicht durchführen.

```js
import express from 'express'
const app = express()
import InfektionsDaten from '/modules/infektionsdaten-model.js'
let router = express.Router()
let infektionsdaten = new InfektionsDaten()










app.listen(3000)
```

---

**Danach am Rechner:**

1. Aufgabe 3: Stimmt deine Reihenfolge? `node beispiele/01-blockierend-und-nicht-blockierend.js` (Teile 1.1 und 1.2 haben denselben Aufbau).
2. Aufgabe 6: Tippe deine Papierlösung **unverändert** in [uebungen/03-klausur-backend/app.js](uebungen/03-klausur-backend/app.js) ab und starte `node tests/run-tests.js 3`. Korrigiere erst danach, und notiere dir jede Stelle, die auf dem Papier falsch war.
