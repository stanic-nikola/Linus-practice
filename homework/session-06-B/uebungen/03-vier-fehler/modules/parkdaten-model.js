// =====================================================
// Übung 3: das Model (GEGEBEN, nicht ändern). Hier steckt KEIN Fehler.
// =====================================================
//
// Ein Datensatz, wie ihn die Funktionen zurückgeben:
//   { datum: '28.12.2026', frei: '34' }

export default class ParkDaten {
    #eintraege = [];

    /**
     * Fügt einen Datensatz (Datum, freie Plätze) zu dem Parkhaus haus (String) hinzu.
     * Es wird die ID des Datensatzes zurückgegeben.
     */
    addData(haus, datum, frei) {
        const id = this.#eintraege.length + 1;
        this.#eintraege.push({ id: id, haus: haus, datensatz: { datum: datum, frei: frei } });
        return id;
    }

    /** id ist vom Typ int. Es wird der Datensatz mit der übergebenen id zurückgegeben. */
    getDataById(id) {
        const eintrag = this.#eintraege.find((e) => e.id === id);
        return eintrag ? eintrag.datensatz : null;
    }

    /** haus und datum sind vom Typ String. Es wird der Datensatz für dieses Parkhaus und dieses Datum zurückgegeben. */
    getDataByHausAndDate(haus, datum) {
        const eintrag = this.#eintraege.find((e) => e.haus === haus && e.datensatz.datum === datum);
        return eintrag ? eintrag.datensatz : null;
    }
}
