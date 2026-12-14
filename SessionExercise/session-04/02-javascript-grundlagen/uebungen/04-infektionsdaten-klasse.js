// =====================================================
// Übung 4: Klasse InfektionsDaten
// =====================================================
//
// Siehe beispiele/06-klassen.js.
//
// Tests (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node tests/run-tests.js 4
//
// Warum genau diese Klasse? In der Klausur-Programmieraufgabe (20 P) gibt es im
// Node.js-Backend ein "Model" mit genau diesen Methoden. Dort war es vorgegeben.
// Wenn du es einmal selbst gebaut hast, verstehst du die Aufgabe viel leichter.
// (Die gleiche Klasse kennst du schon als PHP-Version aus der Probeklausur, Aufgabe 7.)
//
// Ein Datensatz ist ein Objekt:
//   { id: 1, region: 'juelich', datum: '11.01.2021', neuinfiziert: 305, genesen: 99, verstorben: 5 }

export default class InfektionsDaten {
  #arr = [];

  constructor(arr = []) {
    this.#arr = arr;
  }
  /**
   * Fügt einen Datensatz hinzu und gibt seine ID zurück.
   * IDs werden fortlaufend vergeben und beginnen bei 1.
   */
  addData(region, datum, neuinfiziert, genesen, verstorben) {
    const id = this.#arr.length + 1;
    this.#arr.push({ id, region, datum, neuinfiziert, genesen, verstorben });
    return id;
  }

  /**
   * Gibt den Datensatz mit dieser ID zurück, oder null, wenn es ihn nicht gibt.
   */
  getDataById(id) {
    for (const i of this.#arr) {
      if (i.id === id) {
        return i;
      }
    }
    return null;
  }

  /**
   * Gibt den ERSTEN Datensatz mit dieser Region und diesem Datum zurück, oder null.
   */
  getDataByRegionAndDate(region, datum) {
    for (const i of this.#arr) {
      if (i.region === region && i.datum === datum) {
        return i;
      }
    }
    return null;
  }
}
