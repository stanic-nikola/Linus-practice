// =====================================================
// Gesamtübung "Schneebericht", Schritt 4a: der Server
// =====================================================
//
// Starten (im Ordner homework/session-06-B), beenden mit Strg + C:
//   node --watch gesamtuebung/app.js
// Danach im Browser:  http://localhost:3000/
//
// Die Seiten aus dem Ordner public liefert der Server schon aus (siehe unten). Es fehlt:
//
// TODO Schritt 4a:
//   1. Den JSON-Body lesbar machen (für die Anfragen von erfassung.html).
//   2. Den Body eines HTML-Formulars lesbar machen (für das Formular aus Schritt 1).
//      Das ist eine ANDERE Middleware: siehe die Tabelle "Der Body braucht eine Middleware"
//      in sessionExercise/session-06/theorie/04-request-und-response.md
//   3. Den Router aus routes/skigebiete.js importieren und unter /skigebiete einbinden.
//
// Achte auf die Reihenfolge. Die Routen selbst schreibst du in routes/skigebiete.js.
//
// Test (im Ordner homework/session-06-B):
//   node tests/run-tests.js backend

import express from "express";
import { fileURLToPath } from "node:url";
import { router } from "./routes/skigebiete.js";

const app = express();

// Gegeben (nicht ändern): liefert die Dateien aus dem Ordner public aus,
// z. B. public/index.html unter http://localhost:3000/index.html
app.use(express.static(fileURLToPath(new URL("./public", import.meta.url))));

// TODO Schritt 4a
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use("/skigebiete", router);

app.listen(3000);
