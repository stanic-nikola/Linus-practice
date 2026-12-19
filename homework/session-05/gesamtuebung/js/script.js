// =====================================================
// Gesamtübung, Schritt 5: Klick, Eingaben lesen, Model verwenden, Ergebnis anzeigen
// =====================================================
//
// Das ist das Frontend aus der Klausur-Programmieraufgabe (dort 10 P), noch ohne Server.
// In der Klausur schickst du den Datensatz mit fetch an das Backend und zeigst die
// Antwort an. Hier übernimmt dein Model aus Schritt 4 die Rolle des Backends:
//
//   Klausur:  Eingaben lesen → fetch (POST) an das Backend → Antwort anzeigen
//   Hier:     Eingaben lesen → addData() + getDataById()   → Datensatz anzeigen
//
// Für diese Datei gibt es keine Tests: Prüfe die Checkliste in der README im Browser.

// Gegeben (nicht ändern): dein Model aus Schritt 4.
import MessDaten from './messdaten-model.js';

const messdaten = new MessDaten();
const grenzwert = 50;

// Die Vorlage in der Klausur sah so aus. Bleib bei diesem Gerüst:
document.addEventListener('DOMContentLoaded', function () {
    const datenKnoten = document.getElementById('datensatz');

    // TODO 5a: Den Button holen und einen click-Listener anhängen.
    //          Alles Weitere passiert IM Listener.

    // TODO 5b: Die drei Werte lesen und im Model speichern (feinstaub als ZAHL).
    //          Mit der zurückgegebenen ID den Datensatz wieder aus dem Model holen.

    // TODO 5c: Den Datensatz als JSON-Text in datenKnoten anzeigen.

    // TODO 5d: Farbe abhängig vom Grenzwert setzen.
});
