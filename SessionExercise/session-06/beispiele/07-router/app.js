// =====================================================
// 7. Router (Teil 2 von 2): den Router einbinden
// Folien: Modul 9, Folien 42, 44–47
// =====================================================
//
// Starten (im Ordner sessionExercise/session-06):
//   node beispiele/07-router/app.js
//
// KLAUSUR: "Binden Sie Ihre Routen mit Hilfe eines Routers ein." (Programmieraufgabe, Backend)
//
// Ohne Router steht der gleiche Anfang in jeder Route:
//   app.get('/stationen', …)
//   app.get('/stationen/anzahl', …)
//   app.get('/stationen/:station', …)
//
// Mit Router steht der Anfang nur EINMAL, nämlich hier in app.use:
//   URL = Pfad aus app.use  +  Pfad im Router
//         /stationen        +  /anzahl          =  /stationen/anzahl

import express from 'express';
import { router } from './routes/stationen.js';

const app = express();

app.use('/stationen', router);           // Router unter /stationen einhängen

app.listen(3000, () => console.log('Beispiel 7 läuft auf http://localhost:3000'));

// Im Browser:
//   http://localhost:3000/stationen            → ["aachen","koeln","juelich"]
//   http://localhost:3000/stationen/anzahl     → {"anzahl":3}
//   http://localhost:3000/stationen/juelich    → {"station":"juelich","bekannt":true}
//   http://localhost:3000/anzahl               → Cannot GET /anzahl  (der Anfang /stationen fehlt)

// ✏️ Probiere aus
// 1. Ändere app.use('/stationen', router) in app.use('/api/messnetz', router). Unter welcher URL
//    erreichst du jetzt die Anzahl? Musstest du dafür routes/stationen.js ändern?
// 2. Kommentiere die Zeile app.use(…) aus. Was antwortet der Server auf /stationen?
// 3. Verschiebe in routes/stationen.js die Route '/:station' VOR '/anzahl'. Was liefert /stationen/anzahl jetzt?
