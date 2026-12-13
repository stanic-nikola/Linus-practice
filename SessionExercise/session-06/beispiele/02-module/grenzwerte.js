// =====================================================
// 2. Module (Teil 1 von 3): BENANNTE Exporte
// Folien: Modul 9, Folie 27
// =====================================================
//
// Diese Datei ist ein lokales Modul. Alles, was andere Dateien benutzen sollen,
// bekommt das Wort "export". Alles andere bleibt in dieser Datei unsichtbar.

export const GRENZWERT_FEINSTAUB = 50;

export function istKritisch(wert) {
    return wert > GRENZWERT_FEINSTAUB;
}

// Ohne export: nur in dieser Datei sichtbar.
function intern() {
    return 'geheim';
}
