// =====================================================
// 4. Objekte und JSON
// Folien: Modul 8, Folien 46–47 und 64–75
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node beispiele/04-objekte-und-json.js
//
// Objekte sind in JavaScript das, was in PHP assoziative Arrays waren:
// Schlüssel → Wert.

// =====================================================
// 4.1 Objekt anlegen und lesen
// =====================================================

console.log('--- 4.1 Objekte ---');

// PHP:  $datensatz = ["datum" => "08.01.2021", "neuinfiziert" => "411"];
// JS:
const datensatz = {
    datum: '08.01.2021',
    neuinfiziert: '411',
    genesen: '103',
};

console.log(datensatz.datum);                 // 08.01.2021   Punkt-Schreibweise
console.log(datensatz['datum']);              // 08.01.2021   eckige Klammern (wie PHP)

// Eckige Klammern brauchst du, wenn der Schlüssel in einer VARIABLE steht:
const feld = 'genesen';
console.log(datensatz[feld]);                 // 103
console.log(datensatz.feld);                  // undefined ← sucht den Schlüssel "feld"!

// Neue Eigenschaft hinzufügen:
datensatz.verstorben = '8';
console.log(datensatz);

// Einen Schlüssel lesen, den es nicht gibt → undefined (kein Fehler, keine Warnung)
console.log(datensatz.region);                // undefined

// =====================================================
// 4.2 Verschachtelt: Array von Objekten
// =====================================================

console.log('\n--- 4.2 Array von Objekten ---');

const datensaetze = [
    { datum: '08.01.2021', neuinfiziert: '411' },
    { datum: '09.01.2021', neuinfiziert: '97' },
];

console.log(datensaetze[1].datum);            // 09.01.2021
for (const tag of datensaetze) {
    console.log(`${tag.datum}: ${tag.neuinfiziert}`);
}

// =====================================================
// 4.3 Methoden und this
// =====================================================
//
// Eine Methode ist eine Eigenschaft, deren Wert eine Funktion ist.
// this zeigt auf das Objekt, ÜBER DAS die Methode aufgerufen wurde.

console.log('\n--- 4.3 Methoden und this ---');

const auto = {
    maxSpeed: 140,
    distance: 0,
    go: function (stunden) {
        this.distance += this.maxSpeed * stunden;
    },
    getDistance() {                           // Kurzschreibweise, gleiche Bedeutung
        return this.distance;
    },
};

auto.go(2);
console.log(auto.getDistance());              // 280

// ⚠️ this hängt davon ab, WIE die Funktion aufgerufen wird, nicht wo sie steht.
const herausgezogen = auto.getDistance;       // nur die Funktion, ohne Objekt
try {
    console.log(herausgezogen());             // this ist jetzt NICHT auto
} catch (fehler) {
    console.log('Fehler:', fehler.message);   // Cannot read properties of undefined ...
}

// =====================================================
// 4.4 JSON: Objekte als Text verschicken
// =====================================================
//
// JSON = JavaScript Object Notation. So schicken Server und Browser Daten hin und her
// (REST-Schnittstellen in der Klausur!).
//
// Regeln: Schlüssel und Strings IMMER in "doppelten" Anführungszeichen,
// keine Funktionen, kein undefined.

console.log('\n--- 4.4 JSON ---');

const alsText = JSON.stringify(datensaetze[0]);       // Objekt → Text
console.log(alsText);                                  // {"datum":"08.01.2021","neuinfiziert":"411"}
console.log(typeof alsText);                           // string

const zurueck = JSON.parse('{"datum":"11.01.2021","neuinfiziert":"305"}');   // Text → Objekt
console.log(zurueck.neuinfiziert);                     // 305
console.log(typeof zurueck);                           // object

// =====================================================
// 4.5 Alle Schlüssel durchlaufen
// =====================================================

console.log('\n--- 4.5 Object.keys ---');

console.log(Object.keys(zurueck));                     // [ 'datum', 'neuinfiziert' ]
for (const schluessel of Object.keys(zurueck)) {
    console.log(`${schluessel} = ${zurueck[schluessel]}`);
}

// ✏️ Probiere aus
// 1. Lege ein Objekt fuer dich an (name, semester, module als Array) und gib es mit JSON.stringify aus.
// 2. Warum liefert datensatz.feld undefined, datensatz[feld] aber 103?
