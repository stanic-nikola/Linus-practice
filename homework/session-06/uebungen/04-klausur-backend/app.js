// =====================================================
// Hausaufgabe 6, Übung 4: Klausur-Backend (Pegelstände)
// =====================================================
//
// Dieselbe Aufgabenart wie Aufgabe 3 (l), Teil I und II der Klausur (10 P), mit anderen Daten.
// Die vollständige Aufgabe steht in der README (Übung 4).
//
// (I)  Ersetze die beiden ? durch die HTTP-Methoden:
//
//   Methode  URL                               Request Body
//   ?        /fluesse/{fluss}                  {"datum":"20.12.2026","pegel":"412","trend":"steigend"}
//   ?        /fluesse/{fluss}?datum={datum}    –
//
// (II) Schreibe deine Lösung zwischen die beiden Blöcke der Vorlage.
//
// Tests (im Ordner homework/session-06):
//   node tests/run-tests.js 4
//
// Von Hand testen: Server starten (node uebungen/04-klausur-backend/app.js), dann im zweiten Terminal:
//   curl -X POST http://localhost:3000/fluesse/rur \
//        -H "Content-Type: application/json" \
//        -d '{"datum":"20.12.2026","pegel":"412","trend":"steigend"}'
//   curl "http://localhost:3000/fluesse/rur?datum=20.12.2026"
//
// Die Vorlage unten hat die Form der Klausur. Einziger Unterschied: Dort stand der Pfad
// '/modules/…' ohne Punkt. Damit Node die Datei findet, beginnt er hier mit './'.

import express from 'express'
const app = express()
import PegelDaten from './modules/pegeldaten-model.js'
let router = express.Router()
let pegeldaten = new PegelDaten()

// TODO: deine Lösung (zwei Routen)

// TODO (Zusatz, freiwillig): zwei weitere Routen für PUT und DELETE, siehe README
//   Tests:  node tests/run-tests.js zusatz

app.listen(3000)
