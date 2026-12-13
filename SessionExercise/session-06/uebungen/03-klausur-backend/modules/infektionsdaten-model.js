// =====================================================
// Übung 3: das Model (GEGEBEN, nicht ändern)
// =====================================================
//
// In der Klausur waren diese drei Funktionen gegeben ("müssen nicht implementiert werden").
// Du hast eine solche Klasse in Sitzung 4 (Übung 4) selbst geschrieben.
//
// Ein Datensatz, wie ihn getDataById und getDataByRegionAndDate zurückgeben:
//   { datum: '11.01.2021', neuinfiziert: '305', genesen: '99', verstorben: '5' }

export default class InfektionsDaten {
    #eintraege = [];

    /**
     * Fügt einen Datensatz (Datum, Neuinfizierte, Genesene, Verstorbene) zu der Region
     * region (String) hinzu. Es wird die ID des Datensatzes zurückgegeben.
     */
    addData(region, datum, neuinfiziert, genesen, verstorben) {
        const id = this.#eintraege.length + 1;
        this.#eintraege.push({
            id: id,
            region: region,
            datensatz: { datum: datum, neuinfiziert: neuinfiziert, genesen: genesen, verstorben: verstorben },
        });
        return id;
    }

    /** id ist vom Typ int. Es wird der Datensatz mit der übergebenen id zurückgegeben. */
    getDataById(id) {
        const eintrag = this.#eintraege.find((e) => e.id === id);
        return eintrag ? eintrag.datensatz : null;
    }

    /** region und datum sind vom Typ String. Es wird der Datensatz für diese Region und dieses Datum zurückgegeben. */
    getDataByRegionAndDate(region, datum) {
        const eintrag = this.#eintraege.find((e) => e.region === region && e.datensatz.datum === datum);
        return eintrag ? eintrag.datensatz : null;
    }
}
