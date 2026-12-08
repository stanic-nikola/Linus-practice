// Minimale Test-Hilfsfunktionen ohne externe Abhängigkeiten.
// Du musst diese Datei nicht verändern.

const ergebnisse = { bestanden: 0, fehler: 0 };

function gleich(a, b) {
  if (typeof a === 'number' && typeof b === 'number') {
    return Math.abs(a - b) < 0.001;
  }
  return JSON.stringify(a) === JSON.stringify(b);
}

function zeige(wert) {
  if (wert === undefined) return 'undefined';
  if (typeof wert === 'function') return 'eine Funktion';
  return JSON.stringify(wert);
}

/**
 * Führt einen Test aus und vergleicht das Ergebnis mit dem erwarteten Wert.
 * Arrays und Objekte werden nach Inhalt verglichen, Zahlen mit kleiner Toleranz.
 */
export async function check(beschreibung, test, erwartet) {
  let erhalten;
  let ok;
  let fehlerText = null;
  try {
    erhalten = await test();
    ok = gleich(erhalten, erwartet);
  } catch (fehler) {
    fehlerText = `${fehler.name}: ${fehler.message}`;
    ok = false;
  }
  if (ok) {
    ergebnisse.bestanden++;
    console.log(`  [OK]     ${beschreibung}`);
  } else {
    ergebnisse.fehler++;
    console.log(`  [FEHLER] ${beschreibung}`);
    console.log(`           erwartet: ${zeige(erwartet)}`);
    console.log(`           erhalten: ${fehlerText ?? zeige(erhalten)}`);
  }
}

/** Soll diese Gruppe laufen? node tests/run-tests.js 3 → nur Gruppe "3". */
export function soll(gruppe) {
  const auswahl = process.argv[2];
  return auswahl === undefined || auswahl === gruppe;
}

export function abschnitt(titel) {
  console.log(`\n${titel}`);
}

export function zusammenfassung() {
  const gesamt = ergebnisse.bestanden + ergebnisse.fehler;
  console.log(`\n${ergebnisse.bestanden} von ${gesamt} Tests bestanden.`);
  process.exitCode = ergebnisse.fehler === 0 ? 0 : 1;
}

/**
 * Ruft eine Funktion auf und sammelt alles, was sie mit console.log ausgibt,
 * auch Ausgaben aus setTimeout (bis zu 100 ms später).
 */
export async function ausgabenVon(funktion) {
  const ausgaben = [];
  const original = console.log;
  console.log = (...werte) => ausgaben.push(werte.join(' '));
  try {
    await funktion();
    await new Promise((fertig) => setTimeout(fertig, 100));
  } finally {
    console.log = original;
  }
  return ausgaben;
}
