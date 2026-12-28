// =====================================================
// 8. Vorschau auf fetch (Teil 1 von 2): der Server (GEGEBEN)
// =====================================================
//
// Starten (im Ordner sessionExercise/session-07, Terminal 1):
//   node beispiele/08-fetch-vorschau/server.js
//
// Das Backend im Stil der Klausuraufgabe, wie in Sitzung 6: Express, ein Router, eine
// GET-Route. Neu ist nur: Der Server antwortet absichtlich erst nach 1 Sekunde, damit
// du im Client das Warten siehst.
//
//   Methode  URL                                  Funktion
//   GET      /stationen/{station}?datum={datum}   gibt den Datensatz zurück

import express from 'express';

const app = express();
const router = express.Router();

const messwerte = [
    { id: 1, station: 'juelich', datum: '14.12.2026', feinstaub: 62 },
    { id: 2, station: 'juelich', datum: '15.12.2026', feinstaub: 48 },
    { id: 3, station: 'aachen', datum: '14.12.2026', feinstaub: 57 },
];

router.get('/:station', (req, res) => {
    const datensatz = messwerte.find(
        (m) => m.station === req.params.station && m.datum === req.query.datum,
    );
    setTimeout(() => {
        res.json(datensatz ?? null);               // Antwort erst nach 1 Sekunde
    }, 1000);
});

app.use('/stationen', router);

app.listen(3000, () => {
    console.log('Server läuft: http://localhost:3000/stationen/juelich?datum=14.12.2026');
    console.log('Beenden mit Strg + C');
});
