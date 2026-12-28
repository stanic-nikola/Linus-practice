// =====================================================
// Hausaufgabe 6 B, Übung 3: Vier Fehler finden (Parkhäuser)
// =====================================================
//
// Das Format von Aufgabe 3 (j) deiner Klausur (6 P): "Finden Sie die vier Fehler im Code.
// Geben Sie den zugehörigen Lösungsvorschlag inkl. Zeilennummer an."
// Dort ging es um Promises (kommt in Sitzung 7). Hier ist es die Programmieraufgabe zum Backend.
//
// Ein Kommilitone hat diese Schnittstellen umgesetzt:
//
//   Methode  Relative URL                       Request Body
//   POST     /parkhaeuser/{haus}                {"datum":"28.12.2026","frei":"34"}
//   GET      /parkhaeuser/{haus}?datum={datum}  –
//
//   POST fügt den neuen Datensatz zum Model hinzu und gibt den hinzugefügten DATENSATZ zurück:
//        {"datum":"28.12.2026","frei":"34"}
//   GET  gibt den Datensatz für das Parkhaus {haus} zurück, welcher das Datum {datum} hat.
//
//   Gegebene Funktionen des Models (dort steckt kein Fehler):
//        addData(haus, datum, frei)         gibt die ID des Datensatzes zurück
//        getDataById(id)                    gibt den Datensatz mit dieser ID zurück
//        getDataByHausAndDate(haus, datum)  gibt den Datensatz zurück
//
// In seinem Code stecken VIER Fehler. Keiner ist ein Tippfehler, und jeder steht in einer
// anderen Zeile.
//
// So gehst du vor:
//   1. NICHT starten. Timer auf 6 Minuten (6 Punkte). Lies den Code und trage ganz unten in
//      dieser Datei die vier Zeilennummern mit deinem Lösungsvorschlag ein.
//   2. Erst dann:  node tests/run-tests.js 3
//      Der letzte Test sagt dir, wie viele deiner vier Zeilennummern stimmen.
//   3. Korrigiere die vier Zeilen im Code, bis alle Tests bestehen. Füge dabei keine Zeilen
//      hinzu, sonst verschieben sich die Zeilennummern.

import express from "express";
const app = express();
import ParkDaten from "./modules/parkdaten-model.js";
let router = express.Router();
let parkdaten = new ParkDaten();

app.use(express.json());

router.post("/:haus", (req, res) => {
  const id = parkdaten.addData(req.params.haus, req.body.datum, req.body.frei);
  res.json(parkdaten.getDataById(id));
});

router.get("/:haus", (req, res) => {
  res.json(parkdaten.getDataByHausAndDate(req.params.haus, req.query.datum));
});

app.use("/parkhaeuser", router);

app.listen(3000);

// ---------------------------------------------------------------
// Deine Antwort, wie in der Klausur: Zeilennummer und Lösungsvorschlag.
// Die Zeilennummern zeigt dir der Editor am linken Rand.
// ---------------------------------------------------------------
// Fehler 1: Zeile 43   Korrektur: /:haus
// Fehler 2: Zeile 48   Korrektur: /:haus ohne querys
// Fehler 3: Zeile 45   Korrektur: parkdaten.getDataById(id)
// Fehler 4: Zeile 44   Korrektur: haus im params req.params.haus
