// =====================================================
// Gesamtübung, Schritt 4: das Model als Klasse
// =====================================================
//
// Test (im Ordner homework/session-05/gesamtuebung):
//   node tests/run-tests.js model
//
// In der Klausur-Programmieraufgabe (20 P) war ein solches Model GEGEBEN
// (addData, getDataById, getDataByRegionAndDate). Hier baust du eine kleine
// Version davon selbst. In Schritt 5 verwendest du sie im Browser.
//
// Ein gespeicherter Datensatz ist ein Objekt:
//   { id: 1, station: 'juelich', datum: '14.12.2026', feinstaub: 62 }

export default class MessDaten {
  // TODO: private Eigenschaft für die Datensätze deklarieren (leeres Array)
  #eig = [];

  /**
   * Fügt einen Datensatz hinzu und gibt seine ID zurück.
   * IDs werden fortlaufend vergeben und beginnen bei 1.
   */
  addData(station, datum, feinstaub) {
    const id = this.#eig.length + 1;
    this.#eig.push({ id, station, datum, feinstaub });
    return id;
  }

  /**
   * Gibt den Datensatz mit dieser ID zurück, oder null, wenn es ihn nicht gibt.
   */
  getDataById(id) {
    for (const data of this.#eig) {
      if (data.id === id) {
        return data;
      }
    }
    return null;
  }
}
