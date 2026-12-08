// =====================================================
// 3. Strings, Arrays, Schleifen
// Folien: Modul 8, Folien 32–39
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node beispiele/03-strings-arrays-schleifen.js

// =====================================================
// 3.1 Strings: '…', "…" und `…`
// =====================================================
//
// '…' und "…" sind in JavaScript GLEICH (anders als in PHP!).
// Variablen einsetzen geht nur mit Template Literals: Backticks ` und ${ }

console.log('--- 3.1 Strings ---');

const stadt = 'Köln';
console.log('Ich wohne in ' + stadt);         // Ich wohne in Köln  (verketten mit +)
console.log(`Ich wohne in ${stadt}`);         // Ich wohne in Köln  (Template Literal)
console.log('Ich wohne in ${stadt}');         // Ich wohne in ${stadt}  ← normale Anführungszeichen
console.log(`2 + 3 = ${2 + 3}`);              // 2 + 3 = 5   (in ${ } darf jeder Ausdruck stehen)

// Vergleich mit PHP:
//   PHP:  "Hallo $name"     'Hallo ' . $name
//   JS:   `Hallo ${name}`   'Hallo ' + name

console.log(stadt.length);                    // 4
console.log(stadt.toUpperCase());             // KÖLN

// =====================================================
// 3.2 Arrays
// =====================================================

console.log('\n--- 3.2 Arrays ---');

const zahlen = [10, 20, 30];
console.log(zahlen[0]);                       // 10   (Index beginnt bei 0, wie in PHP)
console.log(zahlen.length);                   // 3    (PHP: count($zahlen))
console.log(zahlen[zahlen.length - 1]);       // 30   (letztes Element)

zahlen.push(40);                              // hinten anfügen (PHP: $zahlen[] = 40;)
console.log(zahlen);                          // [ 10, 20, 30, 40 ]

// const und Arrays: Der INHALT darf sich ändern, nur die Variable
// darf nicht auf ein anderes Array zeigen.

// Assoziative Arrays wie in PHP gibt es NICHT. Dafür nimmt man Objekte
// → siehe 04-objekte-und-json.js

// =====================================================
// 3.3 Schleifen
// =====================================================

console.log('\n--- 3.3 Schleifen ---');

// Klassische for-Schleife (wie in Java und PHP)
for (let i = 0; i < zahlen.length; i++) {
    console.log(`Index ${i}: ${zahlen[i]}`);
}

// for ... of → die WERTE (entspricht PHP: foreach ($zahlen as $zahl))
for (const zahl of zahlen) {
    console.log(zahl);
}

// forEach mit Funktion
zahlen.forEach(function (zahl, index) {
    console.log(`${index} → ${zahl}`);
});

// ⚠️ for ... in → die SCHLÜSSEL (bei Arrays die Indizes als Strings).
//    Für Arrays nicht verwenden, nur für Objekte.
for (const schluessel in zahlen) {
    console.log(typeof schluessel, schluessel);   // string 0, string 1, ...
}

// =====================================================
// 3.4 Das Summier-Muster (wie in PHP)
// =====================================================

console.log('\n--- 3.4 Summieren ---');

let summe = 0;                                // let, weil sich der Wert ändert
for (const zahl of zahlen) {
    summe += zahl;
}
console.log(`Summe: ${summe}`);               // Summe: 100

// =====================================================
// 3.5 map und filter (kurz, kommt in der Klausur oft vor)
// =====================================================
//
// map    → macht aus jedem Element ein neues     [1,2,3] → [2,4,6]
// filter → behält nur Elemente, für die die Funktion true liefert

console.log('\n--- 3.5 map und filter ---');

const doppelt = zahlen.map((zahl) => zahl * 2);
console.log(doppelt);                         // [ 20, 40, 60, 80 ]

const gross = zahlen.filter((zahl) => zahl > 25);
console.log(gross);                           // [ 30, 40 ]

// ✏️ Probiere aus
// 1. Gib mit for ... of nur die Zahlen aus, die größer als 15 sind.
// 2. Schreibe die gleiche Ausgabe mit filter und forEach.
