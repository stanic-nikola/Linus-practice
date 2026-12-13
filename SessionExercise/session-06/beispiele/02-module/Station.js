// =====================================================
// 2. Module (Teil 2 von 3): DEFAULT-Export
// Folien: Modul 9, Folie 28
// =====================================================
//
// "export default": Diese Datei exportiert genau EIN Hauptelement, hier die Klasse.
// So ist auch das Model in der Klausur-Programmieraufgabe gebaut:
//   import InfektionsDaten from './modules/infektionsdaten-model.js'

export default class Station {
    constructor(name) {
        this.name = name;
    }

    beschreibung() {
        return `Messstation ${this.name}`;
    }
}
