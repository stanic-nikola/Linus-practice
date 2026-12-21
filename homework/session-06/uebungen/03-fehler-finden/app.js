// =====================================================
// Hausaufgabe 6, Übung 3: Fehler finden (Fahrradverleih)
// =====================================================
//
// Dieser Server soll die Räder eines Fahrradverleihs verwalten. Die Schnittstelle:
//
//   Methode  URL                               Request Body                            Antwort (JSON)
//   GET      /raeder                           –                                       alle Räder
//   GET      /raeder/anzahl                    –                                       { "anzahl": 3 }
//   GET      /raeder/{id}                      –                                       das Rad mit dieser ID
//   GET      /raeder/{id}/preis?tage={tage}    –                                       { "id": 2, "tage": 3, "preis": 75 }
//   POST     /raeder                           { "typ": "Tandem", "preisProTag": 18 }  Statuscode 201 und das neue Rad mit seiner ID
//
// Im Code stecken SECHS Fehler. Keiner davon ist ein Tippfehler. Jeder ist eine der Stellen
// aus den Tabellen "Typische Fehler" in theorie/04-request-und-response.md und
// theorie/05-middleware-und-router.md (sessionExercise/session-06).
//
// So gehst du vor:
//   1. NICHT starten. Lies den Code Zeile für Zeile (Timer 5 Minuten) und setze hinter jede
//      Stelle, die dir falsch vorkommt, ein  // ?
//   2. Erst dann:  node tests/run-tests.js 3
//      Am Anfang dauert das etwa 20 Sekunden, weil der Server auf keine Anfrage antwortet. Warum?
//   3. Korrigiere EINEN Fehler nach dem anderen und starte die Tests nach jeder Korrektur neu.
//   4. Schreibe über jede korrigierte Stelle einen Kommentar mit der Ursache. Er beginnt mit
//      dem Wort FEHLER, zum Beispiel so:
//        // FEHLER: Query-Parameter sind Strings, '2' + '3' ergibt '23'. Korrektur: Number(…)

import express from 'express';

const app = express();
const router = express.Router();

const raeder = [
    { id: 1, typ: 'Citybike', preisProTag: 12 },
    { id: 2, typ: 'E-Bike', preisProTag: 25 },
    { id: 3, typ: 'Lastenrad', preisProTag: 30 },
];

function protokoll(req, res, next) {
    console.log(req.method, req.originalUrl);
}
app.use(protokoll);

router.get('/', (req, res) => {
    res.json(raeder);
});

router.get('/:id', (req, res) => {
    res.json(raeder.find((rad) => rad.id === req.params.id));
});

router.get('/anzahl', (req, res) => {
    res.json({ anzahl: raeder.length });
});

router.get('/:id/preis', (req, res) => {
    const rad = raeder.find((rad) => rad.id === Number(req.params.id));
    const tage = Number(req.params.tage);
    res.json({ id: rad.id, tage: tage, preis: rad.preisProTag * tage });
});

router.post('/', (req, res) => {
    const rad = { id: raeder.length + 1, typ: req.body.typ, preisProTag: req.body.preisProTag };
    raeder.push(rad);
    res.status(201);
    return rad;
});

app.use('/raeder', router);
app.use(express.json());

app.listen(3000);
