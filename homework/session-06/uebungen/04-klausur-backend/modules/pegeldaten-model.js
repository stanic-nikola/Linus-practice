// =====================================================
// Übung 4: das Model (GEGEBEN, nicht ändern)
// =====================================================
//
// Wie in der Klausur: Die Funktionen sind gegeben, du musst sie nur AUFRUFEN.
//
// Ein Datensatz, wie ihn die Funktionen zurückgeben:
//   { datum: '20.12.2026', pegel: '412', trend: 'steigend' }
//
// Die Daten liegen nur im Arbeitsspeicher: Nach einem Neustart des Servers sind sie weg.

export default class PegelDaten {
    #eintraege = [];

    /**
     * Fügt einen Datensatz (Datum, Pegel, Trend) zu dem Fluss fluss (String) hinzu.
     * Es wird die ID des Datensatzes zurückgegeben.
     */
    addData(fluss, datum, pegel, trend) {
        const id = this.#eintraege.length + 1;
        this.#eintraege.push({ id: id, fluss: fluss, datensatz: { datum: datum, pegel: pegel, trend: trend } });
        return id;
    }

    /** id ist vom Typ int. Es wird der Datensatz mit der übergebenen id zurückgegeben. */
    getDataById(id) {
        const eintrag = this.#eintraege.find((e) => e.id === id);
        return eintrag ? eintrag.datensatz : null;
    }

    /** fluss und datum sind vom Typ String. Es wird der Datensatz für diesen Fluss und dieses Datum zurückgegeben. */
    getDataByFlussAndDate(fluss, datum) {
        const eintrag = this.#eintraege.find((e) => e.fluss === fluss && e.datensatz.datum === datum);
        return eintrag ? eintrag.datensatz : null;
    }

    // ---------------------------------------------------------------
    // Nur für den Zusatz (PUT und DELETE)
    // ---------------------------------------------------------------

    /**
     * Ändert Pegel und Trend des Datensatzes für diesen Fluss und dieses Datum.
     * Es wird der geänderte Datensatz zurückgegeben.
     */
    updateData(fluss, datum, pegel, trend) {
        const datensatz = this.getDataByFlussAndDate(fluss, datum);
        if (datensatz === null) return null;
        datensatz.pegel = pegel;
        datensatz.trend = trend;
        return datensatz;
    }

    /**
     * Löscht den Datensatz für diesen Fluss und dieses Datum.
     * Es wird der gelöschte Datensatz zurückgegeben.
     */
    deleteData(fluss, datum) {
        const index = this.#eintraege.findIndex((e) => e.fluss === fluss && e.datensatz.datum === datum);
        if (index === -1) return null;
        return this.#eintraege.splice(index, 1)[0].datensatz;
    }
}
