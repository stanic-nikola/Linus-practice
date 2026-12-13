// =====================================================
// 6. Middleware und next()
// Folien: Modul 9, Folien 43, 48–58
// =====================================================
//
// Starten (im Ordner sessionExercise/session-06):
//   node beispiele/06-middleware.js
//
// Eine Middleware ist eine Funktion mit DREI Parametern: (req, res, next).
// Sie läuft ZWISCHEN dem Eingang der Anfrage und dem eigentlichen Handler.
// Sie hat genau zwei Möglichkeiten:
//   next()          → "Ich bin fertig, der Nächste in der Kette ist dran."
//   res.send(...)   → "Ich antworte selbst." Die Kette endet hier.
// Macht sie keins von beiden, bekommt der Browser nie eine Antwort (er lädt endlos).
//
//   Anfrage ──▶ protokoll ──next()──▶ zugangPruefen ──next()──▶ Handler ──▶ Antwort
//                                           │
//                                           └── res.send('Zugriff verweigert') ──▶ Antwort

import express from 'express';

const app = express();

const user = 'Volker';
const password = '1234';

// -----------------------------------------------------
// 6.1 Middleware für ALLE Anfragen: app.use ohne Pfad
// -----------------------------------------------------
function protokoll(req, res, next) {
    console.log('1. protokoll:', req.method, req.originalUrl);
    next();                                         // weitergeben, sonst hängt die Anfrage
}
app.use(protokoll);

// -----------------------------------------------------
// 6.2 Diese Route steht VOR der Zugangsprüfung → sie ist frei erreichbar
// -----------------------------------------------------
// Die Reihenfolge im Code ist die Reihenfolge der Ausführung (First Come, First Serve).
app.get('/frei', (req, res) => {
    res.send('Diese Seite ist frei');
});

// -----------------------------------------------------
// 6.3 Zugangsprüfung (Beispiel der Vorlesung, Folie 51)
// -----------------------------------------------------
// app.use('/', …) gilt für '/' UND alle Unterpfade, und für ALLE Methoden.
app.use('/', function zugangPruefen(req, res, next) {
    console.log('2. zugangPruefen');
    if (req.query.user === user && req.query.pw === password) {
        next();                                     // richtig → weiter zum Handler
    } else {
        res.send('Zugriff verweigert');             // falsch → Kette endet hier
    }
});

// -----------------------------------------------------
// 6.4 Die eigentlichen Handler
// -----------------------------------------------------
app.get('/', (req, res) => {
    console.log('3. Handler GET /');
    res.send('Zugriff gestattet');
});

app.get('/geheim', (req, res) => {
    console.log('3. Handler GET /geheim');
    res.send('Geheime Messwerte');
});

app.listen(3000, () => console.log('Beispiel 6 läuft auf http://localhost:3000'));

// Im Browser (Terminal des Servers beobachten):
//   http://localhost:3000/frei                          → Diese Seite ist frei     (1.)
//   http://localhost:3000/                              → Zugriff verweigert       (1. 2.)
//   http://localhost:3000/?user=Volker&pw=1234          → Zugriff gestattet        (1. 2. 3.)
//   http://localhost:3000/geheim?user=Volker&pw=1234    → Geheime Messwerte        (1. 2. 3.)
//
// Zugangsdaten in der URL sind nur ein Beispiel der Vorlesung. In echten Anwendungen
// macht man das nie: Die URL steht im Verlauf und in Logdateien.

// ✏️ Probiere aus
// 1. Entferne next() in protokoll. Was passiert im Browser bei /frei? Warum?
// 2. Verschiebe die Route /frei HINTER die Zugangsprüfung. Ist sie noch frei erreichbar?
// 3. Schicke im zweiten Terminal:  curl -X POST "http://localhost:3000/?user=Volker&pw=1234"
//    Welche Middleware läuft, und warum kommt am Ende "Cannot POST /"? (Folie 53)
