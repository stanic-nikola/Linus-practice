// =====================================================
// Übung 2: Objekte und JSON
// =====================================================
//
// Siehe beispiele/04-objekte-und-json.js.
//
// Tests (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node tests/run-tests.js 2
//
// Warum das wichtig ist: In der Klausur-Programmieraufgabe schickt das Frontend
// einen Datensatz als JSON an den Server und zeigt die Antwort an. Genau diese
// Bausteine übst du hier.

/**
 * Baut aus den einzelnen Werten ein Objekt mit den Schlüsseln
 * datum, neuinfiziert, genesen, verstorben.
 *
 *   datensatzErstellen('11.01.2021', 305, 99, 5)
 *   →  { datum: '11.01.2021', neuinfiziert: 305, genesen: 99, verstorben: 5 }
 */
export function datensatzErstellen(datum, neuinfiziert, genesen, verstorben) {
  const datensatz = {
    datum: datum,
    neuinfiziert: neuinfiziert,
    genesen: genesen,
    verstorben: verstorben,
  };
  return datensatz;
}

/**
 * Wandelt einen Datensatz in einen JSON-TEXT um (zum Verschicken).
 *
 *   alsJson({ datum: '11.01.2021', neuinfiziert: 305 })  →  '{"datum":"11.01.2021","neuinfiziert":305}'
 */
export function alsJson(datensatz) {
  return JSON.stringify(datensatz);
}

/**
 * Bekommt einen JSON-TEXT mit einem Array von Datensätzen (wie vom Server)
 * und liefert ein Array mit allen Werten des Feldes `feld`.
 *
 *   werteAusJson('[{"datum":"08.01.2021"},{"datum":"09.01.2021"}]', 'datum')
 *   →  ['08.01.2021', '09.01.2021']
 *
 * Achtung: Das Feld steht in einer Variable. Punkt oder eckige Klammern?
 */
export function werteAusJson(jsonText, feld) {
  const datensaetze = JSON.parse(jsonText);

  const werte = [];
  for (const datensatz of datensaetze) {
    werte.push(datensatz[feld]);
  }
  return werte;
}

/**
 * Baut aus einem Datensatz einen lesbaren Text mit einem Template Literal.
 *
 *   alsText({ datum: '11.01.2021', neuinfiziert: 305, genesen: 99, verstorben: 5 })
 *   →  '11.01.2021: 305 neu, 99 genesen, 5 verstorben'
 */
export function alsText(datensatz) {
  return `${datensatz.datum}: ${datensatz.neuinfiziert} neu, ${datensatz.genesen} genesen, ${datensatz.verstorben} verstorben`;
}
