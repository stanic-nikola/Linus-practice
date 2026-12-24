// =====================================================
// Hausaufgabe 6, Übung 2 (a): der Router für die Bücher
// =====================================================
//
// Die Aufgabe steht in ../app.js.

import express from "express";

// TODO: Router anlegen

const router = express.Router();

router.get("/oeffnungszeiten", (req, res) => {
  res.send("Montag bis Freitag, 9 bis 18 Uhr");
});

router.get("/buecher", (req, res) => {
  res.json(buecher);
});

router.get("/buecher/verfuegbar", (req, res) => {
  res.json(buecher.filter((buch) => !buch.ausgeliehen));
});

router.get("/buecher/:id", (req, res) => {
  // req.params.id ist ein String, die IDs sind Zahlen → umwandeln
  res.json(buecher.find((buch) => buch.id === Number(req.params.id)));
});

router.post("/buecher", (req, res) => {
  const buch = { id: buecher.length + 1, titel: req.body.titel, ausgeliehen: false };
  buecher.push(buch);
  res.status(201).json(buch);
});

app.use("/buecher", router);

// TODO: die Daten (buecher) und die vier Bücher-Routen aus app.js hierher verschieben

// TODO: den Router exportieren:  export { router };

export { router };
