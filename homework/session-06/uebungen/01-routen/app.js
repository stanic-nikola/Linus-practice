// =====================================================
// Hausaufgabe 6, Übung 1: Routen (Kino)
// =====================================================
//
// Wiederholt Übung 1 der Sitzung (Mensa). Zum Nachschlagen:
//   sessionExercise/session-06/beispiele/04-express-hallo.js und 05-request-daten.js
//   sessionExercise/session-06/theorie/04-request-und-response.md
//
// Ausprobieren (im Ordner homework/session-06):
//   node --watch uebungen/01-routen/app.js      → Browser: http://localhost:3000/willkommen
//
// Tests (vorher den Server mit Strg + C beenden, die Tests starten ihn selbst):
//   node tests/run-tests.js 1

import express from 'express';

const app = express();

const programm = {
    freitag: 'Das Boot',
    samstag: 'Lola rennt',
    sonntag: 'Good Bye, Lenin!',
};

const preise = { erwachsene: 9, kinder: 6 };            // Euro pro Karte

// TODO (a) GET /willkommen
//   Antwort: der Text  Willkommen im Kino

// TODO (b) GET /programm
//   Antwort als JSON: das ganze Objekt programm

// TODO (c) GET /programm/{tag}                          Beispiel: /programm/samstag
//   Antwort als JSON:  { "tag": "samstag", "film": "Lola rennt" }

// TODO (d) GET /karten?erwachsene={erwachsene}&kinder={kinder}      Beispiel: /karten?erwachsene=2&kinder=3
//   Antwort als JSON:  { "personen": 5, "summe": 36 }
//   personen = Erwachsene + Kinder
//   summe    = Erwachsene * 9 + Kinder * 6   (nimm die Preise aus dem Objekt preise, nicht die Zahlen 9 und 6)
//   Achtung: Query-Parameter sind immer Strings.

// TODO (e) GET /saele/{saal}/reihen/{reihe}             Beispiel: /saele/2/reihen/7
//   Antwort als JSON:  { "saal": 2, "reihe": 7 }        (Zahlen, nicht "2" und "7")
//   Eine Route darf mehrere Platzhalter haben. Auch Pfadparameter sind immer Strings.

// TODO (f) POST /reservierungen                         Request Body: { "film": "Lola rennt", "plaetze": 2 }
//   Antwort: Statuscode 201 und als JSON:  { "film": "Lola rennt", "plaetze": 2, "status": "reserviert" }
//   Der Body kommt als JSON. Was muss VOR den Routen stehen, damit req.body nicht undefined ist?
//
//   Von Hand testen (zweites Terminal):
//     curl -i -X POST http://localhost:3000/reservierungen \
//          -H "Content-Type: application/json" \
//          -d '{"film":"Lola rennt","plaetze":2}'

app.listen(3000);
