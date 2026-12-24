// =====================================================
// 4. Der erste Express-Server
// Folien: Modul 9, Folien 37–41
// =====================================================
//
// Starten (im Ordner sessionExercise/session-06):
//   node beispiele/04-express-hallo.js
// Beenden: Strg + C
//
// Tipp: Mit  node --watch beispiele/04-express-hallo.js  startet Node den Server
// bei jeder gespeicherten Änderung automatisch neu.

import express from 'express';           // Third-Party-Modul (npm install express)

const app = express();                    // app = unsere Express-Anwendung

// Eine ROUTE = HTTP-Methode + Pfad → Funktion (Handler).
//   app.get  → gilt nur für GET-Anfragen
//   '/'      → gilt nur für genau diesen Pfad
//   req      → Request:  alles, was der Client geschickt hat
//   res      → Response: damit schicken wir die Antwort
app.get('/', function (req, res) {
    res.send('Hello World');
});

// Dieselbe Schreibweise mit Arrow-Funktion (so schreiben wir es ab jetzt):
app.get('/hallo', (req, res) => {
    res.send('<h1>Hallo Linus</h1>');     // send: Text oder HTML
});

app.get('/zeit', (req, res) => {
    res.json({ uhrzeit: new Date().toLocaleTimeString('de-DE') });   // json: Objekt → JSON
});

// Server starten. Erst ab hier nimmt er Anfragen an.
app.listen(3000, function () {
    console.log('Example app listening on port 3000!');
});

// Im Browser:
//   http://localhost:3000/           → Hello World
//   http://localhost:3000/hallo      → Hallo Linus (als Überschrift)
//   http://localhost:3000/zeit       → {"uhrzeit":"14:03:27"}
//   http://localhost:3000/gibtsnicht → Cannot GET /gibtsnicht  (Statuscode 404: keine Route passt)

// ✏️ Probiere aus
// 1. Öffne die Developer Tools (F12) → Network und lade /zeit. Welcher Content-Type steht in der Response?
// 2. Ergänze eine Route GET /stationen, die das Array ['aachen', 'koeln', 'juelich'] als JSON schickt.
// 3. Starte in einem zweiten Terminal denselben Server noch einmal. Was bedeutet EADDRINUSE?
