// =====================================================
// Übung 2 (a): der Router für die Kurse
// =====================================================
//
// Die Aufgabe steht in ../app.js.

import express from "express";
const router = express.Router();

const kurse = [
  { id: 1, titel: "Web Engineering" },
  { id: 2, titel: "Datenbanken" },
  { id: 3, titel: "Mathematik" },
];
router.use(express().router);
router.get("/kurse", (req, res) => {
  res.json(kurse);
});

router.get("/kurse/anzahl", (req, res) => {
  res.json({ anzahl: kurse.length });
});

router.get("/kurse/:id", (req, res) => {
  // req.params.id ist ein String, die IDs sind Zahlen → umwandeln
  res.json(kurse.find((kurs) => kurs.id === Number(req.params.id)));
});

export { router };
// TODO: Router anlegen

// TODO: die Daten (kurse) und die drei Routen aus app.js hierher verschieben

// TODO: den Router exportieren:  export { router };
