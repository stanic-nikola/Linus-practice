// =====================================================
// Hausaufgabe 6, Übung 2: Router und Middleware (Bibliothek)
// =====================================================
//
// Wiederholt Übung 2 der Sitzung (Kurse). Zum Nachschlagen:
//   sessionExercise/session-06/beispiele/06-middleware.js und 07-router/
//   sessionExercise/session-06/theorie/05-middleware-und-router.md
//
// Tests (im Ordner homework/session-06):
//   node tests/run-tests.js 2
//
// Der Server unten funktioniert. Aber die vier Bücher-Routen hängen direkt an app,
// und der Anfang /buecher wiederholt sich in jeder Route.
//
// (a) Verschiebe die Daten (buecher) und die VIER Bücher-Routen in die Datei routes/buecher.js.
//     Lege dort einen Router an, hänge die Routen an den Router und exportiere ihn.
//     Der Anfang /buecher steht danach in KEINER Route mehr.
//
// (b) Importiere den Router hier und binde ihn unter /buecher ein.
//     Die Route /oeffnungszeiten bleibt in dieser Datei, direkt an app.
//
// (c) Schreibe eine Middleware protokoll und binde sie für ALLE Anfragen ein:
//       Sie gibt mit console.log die Methode und die URL der Anfrage aus (req.method, req.originalUrl),
//       zum Beispiel   GET /buecher/2?ausweis=bib-2026
//       und gibt die Anfrage danach weiter.
//
// (d) Schreibe eine Middleware ausweisPruefen:
//       Query-Parameter ausweis ist 'bib-2026'  → weiter zur nächsten Funktion
//       sonst                                   → Statuscode 401 und als JSON  { "fehler": "Ausweis fehlt oder ist ungültig" }
//     Sie gilt für alle Bücher-Routen, aber NICHT für /oeffnungszeiten:
//     Die Öffnungszeiten darf jeder ohne Ausweis lesen.
//     An welcher Stelle der Datei muss sie dafür stehen? Und wo steht protokoll, damit
//     auch die abgelehnten Anfragen im Terminal erscheinen?
//
// Im Browser prüfen (und dabei das Terminal des Servers beobachten: Jede Anfrage erscheint dort):
//   http://localhost:3000/oeffnungszeiten                         → Montag bis Freitag, 9 bis 18 Uhr
//   http://localhost:3000/buecher?ausweis=bib-2026                → alle Bücher
//   http://localhost:3000/buecher/verfuegbar?ausweis=bib-2026     → nur die Bücher, die nicht ausgeliehen sind
//   http://localhost:3000/buecher/2?ausweis=bib-2026              → {"id":2,"titel":"Momo","ausgeliehen":true}
//   http://localhost:3000/buecher                                 → {"fehler":"Ausweis fehlt oder ist ungültig"}
//
// POST von Hand testen (zweites Terminal):
//   curl -i -X POST "http://localhost:3000/buecher?ausweis=bib-2026" \
//        -H "Content-Type: application/json" \
//        -d '{"titel":"Der Vorleser"}'

import express from 'express';

const app = express();

app.use(express.json());

const buecher = [
    { id: 1, titel: 'Der Prozess', ausgeliehen: false },
    { id: 2, titel: 'Momo', ausgeliehen: true },
    { id: 3, titel: 'Die Physiker', ausgeliehen: false },
    { id: 4, titel: 'Tschick', ausgeliehen: true },
];

app.get('/oeffnungszeiten', (req, res) => {
    res.send('Montag bis Freitag, 9 bis 18 Uhr');
});

app.get('/buecher', (req, res) => {
    res.json(buecher);
});

app.get('/buecher/verfuegbar', (req, res) => {
    res.json(buecher.filter((buch) => !buch.ausgeliehen));
});

app.get('/buecher/:id', (req, res) => {
    // req.params.id ist ein String, die IDs sind Zahlen → umwandeln
    res.json(buecher.find((buch) => buch.id === Number(req.params.id)));
});

app.post('/buecher', (req, res) => {
    const buch = { id: buecher.length + 1, titel: req.body.titel, ausgeliehen: false };
    buecher.push(buch);
    res.status(201).json(buch);
});

app.listen(3000);
