// =====================================================
// 8. REST-Backend (Teil 1 von 2): das Model
// =====================================================
//
// Das Model verwaltet die Daten. In der Klausur ist es GEGEBEN, du musst es nur benutzen.
// Du kennst es aus Hausaufgabe 5 (Luftmessnetz), hier mit einer dritten Methode.
//
// Die Daten liegen nur im Arbeitsspeicher: Nach einem Neustart des Servers sind sie weg.

export default class MessDaten {
    #datensaetze = [];

    /** Fügt einen Datensatz hinzu und gibt seine ID zurück (fortlaufend ab 1). */
    addData(station, datum, feinstaub) {
        const id = this.#datensaetze.length + 1;
        this.#datensaetze.push({ id: id, station: station, datum: datum, feinstaub: feinstaub });
        return id;
    }

    /** Gibt den Datensatz mit dieser ID zurück, oder null. */
    getDataById(id) {
        return this.#datensaetze.find((datensatz) => datensatz.id === id) ?? null;
    }

    /** Gibt den ersten Datensatz mit dieser Station und diesem Datum zurück, oder null. */
    getDataByStationAndDate(station, datum) {
        return this.#datensaetze.find((d) => d.station === station && d.datum === datum) ?? null;
    }
}
