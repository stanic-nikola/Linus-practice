// =====================================================
// 1. Blockierend und nicht-blockierend
// Folien: Modul 9, Folien 5–12
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-06):
//   node beispiele/01-blockierend-und-nicht-blockierend.js
//
// Node.js arbeitet wie der Browser: EIN Thread führt deinen Code aus, dazu kommt
// die Event Loop. Was im Browser die Web APIs sind (Timer, Klick, Netzwerk), sind
// in Node.js die "Diener" aus dem Gedankenmodell der Vorlesung: versteckte Threads,
// die Dateien lesen, auf Netzwerk-Anfragen warten usw.
// Die Theorie dazu steht in theorie/01-nodejs.md.

import fs from 'fs';                     // integriertes Modul, muss nicht installiert werden

// Die Datei liegt neben diesem Skript. So findet Node sie, egal in welchem Ordner du startest.
const pfad = new URL('./daten/stationen.txt', import.meta.url);

// =====================================================
// 1.1 Blockierend: readFileSync
// =====================================================
//
// Der Code WARTET in dieser Zeile, bis die Datei gelesen ist.
// So lange kann Node.js nichts anderes tun (auch keine Anfrage beantworten).

console.log('A  vor readFileSync');
const inhalt = fs.readFileSync(pfad, 'utf8');
console.log('B  Datei gelesen:', inhalt.trim());
console.log('C  nach readFileSync');

// =====================================================
// 1.2 Nicht-blockierend: readFile mit Callback
// =====================================================
//
// readFile gibt den Auftrag an einen "Diener" ab und läuft SOFORT weiter.
// Wenn die Datei gelesen ist, kommt die Callback-Funktion in die Queue.
// Die Event Loop führt sie aus, sobald der Call Stack leer ist.
//
// ✏️ Erst vorhersagen: In welcher Reihenfolge erscheinen D, E und F?

console.log('D  vor readFile');
fs.readFile(pfad, 'utf8', function (err, daten) {
    if (err) {                                    // Der erste Parameter ist immer der Fehler (oder null).
        console.log('E  Fehler:', err.message);
        return;
    }
    console.log('E  Datei gelesen:', daten.trim());
});
console.log('F  nach readFile');

// Ausgabe bis hierher:
//   A  vor readFileSync
//   B  Datei gelesen: aachen;koeln;juelich
//   C  nach readFileSync
//   D  vor readFile
//   F  nach readFile                          ← der Code läuft weiter
//   E  Datei gelesen: aachen;koeln;juelich    ← erst, wenn der Stack leer ist

// =====================================================
// 1.3 "Never block the Event Loop" (Folie 11)
// =====================================================
//
// Der Timer soll nach 0 ms laufen. Er kommt aber erst dran, wenn die Schleife
// fertig ist: Solange dein Code rechnet, ist der einzige Thread besetzt.
// In einem Server hieße das: Alle anderen Benutzer warten so lange.

function teil3() {
    setTimeout(function () {
        console.log('H  Timer (0 ms) läuft erst jetzt');
    }, 0);

    const start = Date.now();
    while (Date.now() - start < 1000) {
        // 1 Sekunde rechnen = 1 Sekunde blockieren
    }
    console.log('G  Schleife fertig nach 1 Sekunde');
}

setTimeout(teil3, 100);      // startet etwas später, damit sich die Ausgaben nicht mischen

// Ausgabe:
//   G  Schleife fertig nach 1 Sekunde
//   H  Timer (0 ms) läuft erst jetzt

// ✏️ Probiere aus
// 1. Ersetze in 1.2 die Variable pfad durch 'gibtsnicht.txt'. Welche Zeile gibt E jetzt aus?
// 2. Ersetze in 1.3 die 1000 durch 5000. Wie lange dauert es jetzt, bis H erscheint?
