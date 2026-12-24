// =====================================================
// Übung 2: das Model (GEGEBEN, nicht ändern)
// =====================================================
//
// Wie in der Klausur: Die Funktionen sind gegeben, du musst sie nur AUFRUFEN.
//
// Ein Datensatz, wie ihn die Funktionen zurückgeben:
//   { datum: '28.12.2026', pkw: '840', lkw: '95', fahrraeder: '112' }
//
// Die Daten liegen nur im Arbeitsspeicher: Nach einem Neustart des Servers sind sie weg.

export default class VerkehrsDaten {
    #eintraege = [];

    /**
     * Fügt einen Datensatz (Datum, Pkw, Lkw, Fahrräder) zu der Straße strasse (String) hinzu.
     * Es wird die ID des Datensatzes zurückgegeben.
     */
    addData(strasse, datum, pkw, lkw, fahrraeder) {
        const id = this.#eintraege.length + 1;
        this.#eintraege.push({
            id: id,
            strasse: strasse,
            datensatz: { datum: datum, pkw: pkw, lkw: lkw, fahrraeder: fahrraeder },
        });
        return id;
    }

    /** id ist vom Typ int. Es wird der Datensatz mit der übergebenen id zurückgegeben. */
    getDataById(id) {
        const eintrag = this.#eintraege.find((e) => e.id === id);
        return eintrag ? eintrag.datensatz : null;
    }

    /** strasse und datum sind vom Typ String. Es wird der Datensatz für diese Straße und dieses Datum zurückgegeben. */
    getDataByStrasseAndDate(strasse, datum) {
        const eintrag = this.#eintraege.find((e) => e.strasse === strasse && e.datensatz.datum === datum);
        return eintrag ? eintrag.datensatz : null;
    }
}
