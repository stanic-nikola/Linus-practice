// =====================================================
// Übung 1: Erste Routen
// =====================================================
//
// Siehe beispiele/04-express-hallo.js und beispiele/05-request-daten.js.
//
// Ausprobieren (im Ordner sessionExercise/session-06):
//   node --watch uebungen/01-erste-routen/app.js      → Browser: http://localhost:3000/hallo
//
// Tests (vorher den Server mit Strg + C beenden, die Tests starten ihn selbst):
//   node tests/run-tests.js 1

import express from 'express';

const app = express();

const speiseplan = {
    montag: 'Nudeln mit Tomatensoße',
    dienstag: 'Gemüsecurry',
    mittwoch: 'Kartoffelsuppe',
};

// TODO (a) GET /hallo
//   Antwort: der Text  Hallo Mensa

// TODO (b) GET /gerichte/{tag}                        Beispiel: /gerichte/dienstag
//   Antwort als JSON:  { "tag": "dienstag", "gericht": "Gemüsecurry" }

// TODO (c) GET /preis?essen={essen}&getraenk={getraenk}   Beispiel: /preis?essen=4&getraenk=2
//   Antwort als JSON:  { "summe": 6 }
//   Achtung: Query-Parameter sind immer Strings.

// TODO (d) POST /bestellungen                         Request Body: { "gericht": "Gemüsecurry", "anzahl": 2 }
//   Antwort: Statuscode 201 und als JSON:  { "gericht": "Gemüsecurry", "anzahl": 2, "status": "angenommen" }
//   Der Body kommt als JSON. Was muss VOR den Routen stehen, damit req.body nicht undefined ist?
//
//   Von Hand testen (zweites Terminal):
//     curl -i -X POST http://localhost:3000/bestellungen \
//          -H "Content-Type: application/json" \
//          -d '{"gericht":"Gemüsecurry","anzahl":2}'

app.listen(3000);
