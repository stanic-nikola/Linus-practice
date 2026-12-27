// =====================================================
// Hausaufgabe 6 B, Übung 2: Klausur-Backend (Verkehrszählung)
// =====================================================
//
// Dieselbe Aufgabe wie 3 (l), Teil I und II deiner Klausur (10 P), mit anderen Daten.
//
// Realisiert werden soll eine vereinfachte Verkehrszählung. Gegeben sind folgende
// (unvollständige) REST-Schnittstellen:
//
//   Methode  Relative URL                         Request Body
//   post        /strassen/{strasse}                  {"datum":"28.12.2026","pkw":"840","lkw":"95","fahrraeder":"112"}
//   get        /strassen/{strasse}?datum={datum}    –
//
//   Zeile 1: Fügt den neuen Datensatz zum Model hinzu.
//            Beispiel-Rückgabewert: {"datum":"28.12.2026","pkw":"840","lkw":"95","fahrraeder":"112"}
//   Zeile 2: Gibt den Datensatz für die Straße {strasse} zurück, welcher das Datum {datum} hat.
//            Beispiel-Rückgabewert: {"datum":"27.12.2026","pkw":"615","lkw":"40","fahrraeder":"57"}
//
//   Beispiel-URLs: /strassen/ringstrasse und /strassen/ringstrasse?datum=27.12.2026
//
// (I)  [1 P] Ersetze oben die beiden ? durch die HTTP-Methoden.
//
// (II) [9 P] Es existiert bereits ein Model. Folgende Funktionen sind gegeben (nur aufrufen):
//        addData(strasse, datum, pkw, lkw, fahrraeder)   fügt einen Datensatz zu der Straße hinzu,
//                                                        gibt die ID des Datensatzes zurück
//        getDataById(id)                                 gibt den Datensatz mit dieser ID zurück
//        getDataByStrasseAndDate(strasse, datum)         gibt den Datensatz für diese Straße und
//                                                        dieses Datum zurück
//      Vervollständige die Vorlage und implementiere die beiden REST-Schnittstellen.
//      Binde deine Routen mit Hilfe eines Routers ein. Eine Fehlerbehandlung ist nicht nötig.
//
// So gehst du vor:
//   1. Timer auf 12 Minuten. Schreibe die ganze Lösung hin, OHNE nachzuschlagen und OHNE zu starten.
//   2. Erst dann:  node tests/run-tests.js 2
//      Notiere im Rückblick der README, wie viele Tests beim ERSTEN Start bestanden waren.
//   3. Korrigiere, bis alle Tests bestehen. Jetzt darfst du nachschlagen:
//      sessionExercise/session-06/klausur-backend.md
//
// Die Vorlage hat die Form der Klausur. Einziger Unterschied: Dort stand der Pfad '/modules/…'
// ohne Punkt. Damit Node die Datei findet, beginnt er hier mit './'.

import express from "express";
const app = express();
app.use(express.json());
import VerkehrsDaten from "./modules/verkehrsdaten-model.js";
let router = express.Router();
let verkehrsdaten = new VerkehrsDaten();

router.post("/:strasse", (req, res) => {
  res.send(
    verkehrsdaten.getDataById(
      verkehrsdaten.addData(
        req.params.strasse,
        req.body.datum,
        req.body.pkw,
        req.body.lkw,
        req.body.fahrraeder,
      ),
    ),
  );
});

router.get("/:strasse", (req, res) => {
  res.send(verkehrsdaten.getDataByStrasseAndDate(req.params.strasse, req.query.datum));
});
app.use("/strassen", router);
app.listen(3000);
