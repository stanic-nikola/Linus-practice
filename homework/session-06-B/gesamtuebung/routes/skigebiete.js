// =====================================================
// Gesamtübung, Schritt 4b: die Routen (Klausur 3 l, Teil I und II)
// =====================================================
//
// Gegeben sind folgende (unvollständige) REST-Schnittstellen. Der Router wird in app.js unter
// /skigebiete eingebunden.
//
//   Nr.  Methode  Relative URL                         Request Body
//   1    ?        /skigebiete/{gebiet}                 JSON: {"datum":"27.12.2026","schneehoehe":45,"neuschnee":12,"lifte":9}
//   2    ?        /skigebiete/{gebiet}?datum={datum}   –
//   3    ?        /skigebiete                          Formulardaten: gebiet=winterberg&datum=28.12.2026&schneehoehe=52&neuschnee=25&lifte=11
//
//   1: Fügt den neuen Datensatz zum Model hinzu und gibt den hinzugefügten Datensatz zurück.
//      Beispiel: {"id":1,"gebiet":"winterberg","datum":"27.12.2026","schneehoehe":45,"neuschnee":12,"lifte":9}
//   2: Gibt den Datensatz für das Skigebiet {gebiet} zurück, welcher das Datum {datum} hat.
//   3: Dasselbe wie 1, aber für das HTML-Formular aus Schritt 1. Ein Formular kann seine Werte
//      nicht in den Pfad schreiben: Das Gebiet steht hier im BODY. Formulardaten sind immer
//      Strings: Wandle schneehoehe, neuschnee und lifte mit Number(…) in Zahlen um.
//      Beispiel: {"id":2,"gebiet":"winterberg","datum":"28.12.2026","schneehoehe":52,"neuschnee":25,"lifte":11}
//
// (I)  Ersetze oben die drei ? durch die HTTP-Methoden.
// (II) Schreibe die drei Routen an den Router. Das Model ist deins aus Schritt 3.
//
// Test (im Ordner homework/session-06-B):
//   node tests/run-tests.js backend

import express from 'express';
import SchneeDaten from '../modules/schneedaten-model.js';

const router = express.Router();
const schneedaten = new SchneeDaten();

// TODO Schritt 4b: die drei Routen

export { router };
