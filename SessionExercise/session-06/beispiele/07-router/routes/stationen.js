// =====================================================
// 7. Router (Teil 1 von 2): die Routen in einer eigenen Datei
// Folien: Modul 9, Folien 42, 44–47
// =====================================================
//
// Ein Router ist eine Sammlung von Routen. Er kennt nur seine EIGENEN Pfade.
// Unter welchem Anfang (/stationen) er erreichbar ist, legt erst app.js fest.

import express from 'express';

const router = express.Router();

const stationen = ['aachen', 'koeln', 'juelich'];

// Pfad im Router: '/'            → URL: /stationen
router.get('/', (req, res) => {
    res.json(stationen);
});

// Pfad im Router: '/anzahl'      → URL: /stationen/anzahl
router.get('/anzahl', (req, res) => {
    res.json({ anzahl: stationen.length });
});

// Pfad im Router: '/:station'    → URL: /stationen/juelich
// Diese Route steht absichtlich NACH '/anzahl'. Stünde sie davor, würde
// /stationen/anzahl hier landen (station = 'anzahl'): First Come, First Serve.
router.get('/:station', (req, res) => {
    res.json({ station: req.params.station, bekannt: stationen.includes(req.params.station) });
});

export { router };                       // benannter Export → import { router } from '…'
