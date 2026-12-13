// =====================================================
// 2. Module (Teil 3 von 3): importieren
// Folien: Modul 9, Folien 13–29
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-06):
//   node beispiele/02-module/app.js
//
// Es gibt drei Arten von Modulen. Du erkennst sie am Text hinter "from":
//
//   from 'os'                  nur ein Name   → integriertes Modul (gehört zu Node.js)
//   from 'express'             nur ein Name   → Third-Party-Modul (mit npm installiert, liegt in node_modules)
//   from './grenzwerte.js'     Pfad mit ./    → lokales Modul (deine eigene Datei, MIT Endung .js)

import os from 'os';                                                // integriert
import express from 'express';                                      // Third Party (npm install express)
import { GRENZWERT_FEINSTAUB, istKritisch } from './grenzwerte.js'; // lokal, benannte Exporte → { }
import Station from './Station.js';                                 // lokal, Default-Export  → ohne { }

console.log('Betriebssystem:', os.platform());
console.log('express ist vom Typ:', typeof express);                // function

console.log('Grenzwert:', GRENZWERT_FEINSTAUB);                     // 50
console.log('62 kritisch?', istKritisch(62));                       // true
console.log(new Station('juelich').beschreibung());                 // Messstation juelich

// Merke:
//   export const x / export function f   →   import { x, f } from '…'     Name MUSS stimmen
//   export default …                     →   import IrgendeinName from '…' Name ist frei wählbar

// Die alte Schreibweise (Folien 19–26) musst du nur LESEN können:
//   const express = require('express');      statt   import express from 'express';
//   module.exports = Station;                statt   export default Station;

// ✏️ Probiere aus (nach jedem Versuch wieder zurückändern)
// 1. Schreibe  import { Station } from './Station.js';   Welche Fehlermeldung kommt?
// 2. Schreibe  from './grenzwerte'   (ohne .js).         Welche Fehlermeldung kommt?
// 3. Schreibe  from 'grenzwerte.js'  (ohne ./).          Welche Fehlermeldung kommt?
