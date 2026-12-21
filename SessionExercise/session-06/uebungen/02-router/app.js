// =====================================================
// Übung 2: Router und Middleware
// =====================================================
//
// Siehe beispiele/06-middleware.js und beispiele/07-router/.
//
// Tests (im Ordner sessionExercise/session-06):
//   node tests/run-tests.js 2
//
// Die drei Routen unten funktionieren. Aber sie hängen direkt an app, und der
// Anfang /kurse wiederholt sich in jeder Route.
//
// (a) Verschiebe die Daten und die drei Routen in die Datei routes/kurse.js.
//     Lege dort einen Router an, hänge die Routen an den Router und exportiere ihn.
//     Der Anfang /kurse steht danach in KEINER Route mehr.
//
// (b) Importiere den Router hier und binde ihn unter /kurse ein.
//     In dieser Datei steht danach kein app.get mehr.
//
// (c) Schreibe eine Middleware zugangPruefen und binde sie für ALLE Anfragen ein:
//       Query-Parameter schluessel ist 'fh2026'  → weiter zur nächsten Funktion
//       sonst                                    → Statuscode 401 und der Text  Zugriff verweigert
//     An welcher Stelle der Datei muss sie stehen, damit sie vor den Routen läuft?
//
// Im Browser prüfen:
//   http://localhost:3000/kurse?schluessel=fh2026           → alle Kurse
//   http://localhost:3000/kurse/anzahl?schluessel=fh2026    → {"anzahl":3}
//   http://localhost:3000/kurse/2?schluessel=fh2026         → {"id":2,"titel":"Datenbanken"}
//   http://localhost:3000/kurse                             → Zugriff verweigert

import express from "express";
import { router } from "./routes/kurse.js";

const app = express();

function zugangPruefen(req, res, next) {
  if (req.query.schluessel === "fh2026") {
    next();
  } else {
    res.status(401).send("Zugriff verweigert");
  }
}
app.use(zugangPruefen);

app.use("/kurse", router);

app.listen(3000);
