// =====================================================
// 8. REST-Backend (Teil 2 von 2): das Muster der Klausur-Programmieraufgabe
// Folien: Modul 9, Folien 41–47, 54 · Modul 13, Folien 8–9, 22–24, 29–30
// =====================================================
//
// Starten (im Ordner sessionExercise/session-06):
//   node beispiele/08-rest-backend/app.js
//
// Die Schritte sind in klausur-backend.md erklärt. Die Schnittstelle:
//
//   Methode  URL                                  Request Body                           Funktion
//   POST     /stationen/{station}                 {"datum":"…","feinstaub":"…"}          fügt den Datensatz hinzu
//   GET      /stationen/{station}?datum={datum}   –                                      gibt den Datensatz zurück

import express from 'express';
import MessDaten from './modules/messdaten-model.js';

const app = express();
const router = express.Router();
const messdaten = new MessDaten();

// Schritt 1: JSON im Request Body lesbar machen (sonst ist req.body undefined)
app.use(express.json());

// Schritt 2: POST /stationen/{station}
//   {station} aus der URL  → req.params.station
//   Werte aus dem Body     → req.body.datum, req.body.feinstaub
router.post('/:station', (req, res) => {
    const id = messdaten.addData(req.params.station, req.body.datum, req.body.feinstaub);
    res.json(messdaten.getDataById(id));            // den gespeicherten Datensatz zurückgeben
});

// Schritt 3: GET /stationen/{station}?datum={datum}
//   {station} aus der URL  → req.params.station
//   ?datum=… aus der URL   → req.query.datum
router.get('/:station', (req, res) => {
    res.json(messdaten.getDataByStationAndDate(req.params.station, req.query.datum));
});

// Schritt 4: Router einbinden. Der gemeinsame Anfang /stationen steht nur hier.
app.use('/stationen', router);

app.listen(3000);

// Testen (zweites Terminal):
//
//   curl -X POST http://localhost:3000/stationen/juelich \
//        -H "Content-Type: application/json" \
//        -d '{"datum":"14.12.2026","feinstaub":"62"}'
//   → {"id":1,"station":"juelich","datum":"14.12.2026","feinstaub":"62"}
//
//   curl "http://localhost:3000/stationen/juelich?datum=14.12.2026"
//   → {"id":1,"station":"juelich","datum":"14.12.2026","feinstaub":"62"}
//
// Die GET-Anfrage geht auch im Browser: http://localhost:3000/stationen/juelich?datum=14.12.2026

// ✏️ Probiere aus
// 1. Frage ein Datum ab, das es nicht gibt. Was antwortet der Server?
// 2. Beende den Server, starte ihn neu und wiederhole die GET-Anfrage. Wo sind die Daten?
// 3. Schicke zweimal denselben POST. Welche IDs bekommst du? (Darum ist POST nicht idempotent.)
