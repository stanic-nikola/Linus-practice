// =====================================================
// Übung 1: Mit Datensätzen rechnen
// =====================================================
//
// Das gleiche Muster wie in der PHP-Übung, jetzt in JavaScript.
// Siehe beispiele/03-strings-arrays-schleifen.js (3.4, 3.5) und 04-objekte-und-json.js.
//
// Tests (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node tests/run-tests.js 1
//
// Ein Datensatz sieht so aus. Die Zahlen sind STRINGS (wie aus einer REST-Schnittstelle):
//
//   { datum: '08.01.2021', neuinfiziert: '411', genesen: '103', verstorben: '8' }

/**
 * Summe des Feldes `feld` über alle Datensätze, als Zahl.
 *
 *   summe(daten, 'neuinfiziert')  →  877
 *
 * Achtung: '411' + '97' ergibt in JavaScript '41197'. Erst umwandeln!
 */
export function summe(datensaetze, feld) {
  let ins = 0;
  for (const daten of datensaetze) {
    ins = ins + Number(daten[feld]);
  }
  return ins;
}

/**
 * Durchschnitt des Feldes `feld`. Bei einem leeren Array: 0.
 */
export function durchschnitt(datensaetze, feld) {
  if (datensaetze.length === 0) {
    return 0;
  }
  return summe(datensaetze, feld) / datensaetze.length;
}

/**
 * Liefert ein Array mit den DATEN (z. B. '08.01.2021') aller Datensätze,
 * bei denen `feld` GRÖSSER als `grenze` ist.
 *
 *   datenUeber(daten, 'neuinfiziert', 100)  →  ['08.01.2021', '11.01.2021']
 *
 * Tipp: Leeres Array anlegen, in der Schleife mit push() füllen.
 * Wer möchte: zweite Lösung mit filter() und map().
 */
export function datenUeber(datensaetze, feld, grenze) {
  const neu = [];
  for (const daten of datensaetze) {
    if (Number(daten["neuinfiziert"]) > grenze) {
      neu.push(daten);
    }
  }
  return neu;
}
