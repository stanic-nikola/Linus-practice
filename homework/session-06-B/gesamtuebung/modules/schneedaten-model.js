// =====================================================
// Gesamtübung, Schritt 3: das Model
// =====================================================
//
// In der Klausur war das Model gegeben. Hier baust du es selbst, damit du weißt, was hinter
// addData und getDataById steckt. Die ersten beiden Methoden kennst du aus Hausaufgabe 5
// (Schritt 4), die dritte ist neu.
//
// Die Klasse SchneeDaten hält ihre Datensätze in einer PRIVATEN Eigenschaft (#).
//
//   Methode                                               Rückgabe
//   addData(gebiet, datum, schneehoehe, neuschnee, lifte) die ID des neuen Datensatzes (fortlaufend ab 1)
//   getDataById(id)                                       der Datensatz mit dieser ID, oder null
//   getDataByGebietAndDate(gebiet, datum)                 der Datensatz für dieses Gebiet und dieses Datum, oder null
//
// Ein gespeicherter Datensatz sieht so aus:
//   { id: 1, gebiet: 'winterberg', datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 }
//
// Tipp zur dritten Methode: Ein Array hat die Methode find. Sie bekommt eine Funktion und
// liefert das erste Element, für das diese Funktion true ergibt, sonst undefined.
//
// Test (im Ordner homework/session-06-B):
//   node tests/run-tests.js model

export default class SchneeDaten {
  #datensaetze = [];

  addData(gebiet, datum, schneehoehe, neuschnee, lifte) {
    const id = this.#datensaetze.length + 1;
    this.#datensaetze.push({ id, gebiet, datum, schneehoehe, neuschnee, lifte });
    return id;
  }

  getDataById(id) {
    for (const daten of this.#datensaetze) {
      if (daten.id === id) {
        return daten;
      }
    }
    return null;
  }
  getDataByGebietAndDate(gebiet, datum) {
    for (const daten of this.#datensaetze) {
      if (daten.gebiet === gebiet && daten.datum === datum) {
        return daten;
      }
    }
    return null;
  }
  // TODO Schritt 3: private Eigenschaft und die drei Methoden
}
