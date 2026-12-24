// =====================================================
// Übung 3: das Backend der Klausur-Programmieraufgabe (Aufgabe 3 l, Teil II, 9 P)
// =====================================================
//
// Die Aufgabe steht im Arbeitsblatt, Aufgabe 6. Löse sie ZUERST auf Papier.
// Tippe dann deine Papierlösung unverändert zwischen die beiden Blöcke der Vorlage.
//
//   Methode  URL                                Request Body
//   ?        /regionen/{region}                 {"datum":"11.01.2021","neuinfiziert":"305","genesen":"99","verstorben":"5"}
//   ?        /regionen/{region}?datum={datum}   –
//
// Tests (im Ordner sessionExercise/session-06):
//   node tests/run-tests.js 3
//
// Von Hand testen: Server starten (node uebungen/03-klausur-backend/app.js), dann im zweiten Terminal:
//   curl -X POST http://localhost:3000/regionen/juelich \
//        -H "Content-Type: application/json" \
//        -d '{"datum":"11.01.2021","neuinfiziert":"305","genesen":"99","verstorben":"5"}'
//   curl "http://localhost:3000/regionen/juelich?datum=11.01.2021"
//
// Die Vorlage unten ist die der Klausur. Einziger Unterschied: Dort stand der Pfad
// '/modules/…' ohne Punkt. Damit Node die Datei findet, beginnt er hier mit './'.

import express from "express";
const app = express();
app.use(express.json());
import InfektionsDaten from "./modules/infektionsdaten-model.js";
let router = express.Router();
let infektionsdaten = new InfektionsDaten();

router.post("/:region", (req, res) => {
  const { datum, neuinfiziert, genesen, verstorben } = req.body;
  const id = infektionsdaten.addData(req.params.region, datum, neuinfiziert, genesen, verstorben);
  res.json(infektionsdaten.getDataById(id));
});

router.get("/:region", (req, res) => {
  res.json(infektionsdaten.getDataByRegionAndDate(req.params.region, req.query.datum));
});
app.use("/regionen", router);
app.listen(3000);
