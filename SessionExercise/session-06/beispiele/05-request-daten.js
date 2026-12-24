// =====================================================
// 5. Daten aus der Anfrage lesen: params, query, body
// Folien: Modul 9, Folie 54 · Modul 10, Folien 20–22 · Modul 13, Folien 19–24, 29–30
// =====================================================
//
// Starten (im Ordner sessionExercise/session-06):
//   node beispiele/05-request-daten.js
//
// KLAUSUR: Genau diese drei Stellen brauchst du in der Programmieraufgabe (Backend, 9 P).
// Ein Client kann an DREI Stellen Daten mitschicken:
//
//   POST /stationen/juelich?datum=14.12.2026 HTTP/1.1
//                   ───┬─── ────────┬───────
//                      │            └── Query-Parameter  → req.query.datum
//                      └── Pfadparameter    → req.params.station
//   Content-Type: application/json
//
//   {"feinstaub":"62"}                  ← Body           → req.body.feinstaub

import express from 'express';

const app = express();

// Ohne diese Zeile ist req.body undefined!
// express.json() ist eine Middleware: Sie liest den Body und wandelt den JSON-Text
// in ein Objekt um. Sie muss VOR den Routen stehen.
app.use(express.json());

// -----------------------------------------------------
// 5.1 Pfadparameter: ein Platzhalter im Pfad, markiert mit ":"
// -----------------------------------------------------
// Browser: http://localhost:3000/stationen/juelich
app.get('/stationen/:station', (req, res) => {
    res.json({
        params: req.params,                         // { station: 'juelich' }
        query: req.query,                           // { } oder { datum: '14.12.2026' }
    });
});

// -----------------------------------------------------
// 5.2 Query-Parameter: alles hinter dem "?" in der URL
// -----------------------------------------------------
// Query-Parameter stehen NICHT in der Route. Die Route endet vor dem "?".
// Browser: http://localhost:3000/summe?a=3&b=5
app.get('/summe', (req, res) => {
    const falsch = req.query.a + req.query.b;                     // '35'  ← Strings werden verkettet!
    const richtig = Number(req.query.a) + Number(req.query.b);    // 8
    res.json({ falsch: falsch, richtig: richtig });
});

// -----------------------------------------------------
// 5.3 Body: Daten eines POST-Requests
// -----------------------------------------------------
// Der Browser kann über die Adresszeile nur GET. Für POST nimmst du curl (zweites Terminal):
//
//   curl -X POST http://localhost:3000/stationen/juelich \
//        -H "Content-Type: application/json" \
//        -d '{"datum":"14.12.2026","feinstaub":"62"}'
app.post('/stationen/:station', (req, res) => {
    console.log('Body:', req.body);                 // { datum: '14.12.2026', feinstaub: '62' }
    res.json({
        station: req.params.station,                // aus dem Pfad
        datum: req.body.datum,                      // aus dem Body
        feinstaub: req.body.feinstaub,              // aus dem Body
    });
});

app.listen(3000, () => console.log('Beispiel 5 läuft auf http://localhost:3000'));

// Merke: Gleicher Pfad, andere Methode = andere Route.
//   GET  /stationen/juelich  → 5.1
//   POST /stationen/juelich  → 5.3

// ✏️ Probiere aus
// 1. Rufe http://localhost:3000/stationen/koeln?datum=14.12.2026&quelle=lanuv auf. Was steht in params, was in query?
// 2. Kommentiere app.use(express.json()) aus, starte neu und schicke den curl-Befehl noch einmal.
//    Lies die Fehlermeldung im Terminal des Servers. Wo genau ist req.body undefined?
// 3. Schicke den curl-Befehl ohne die Zeile -H "Content-Type: application/json". Was steht jetzt in req.body?
