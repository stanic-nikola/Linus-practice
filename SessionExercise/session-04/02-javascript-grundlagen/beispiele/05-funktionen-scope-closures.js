// =====================================================
// 5. Funktionen, Scope, Hoisting, Closures, Arrow-Funktionen
// Folien: Modul 8, Folien 42–63 und 86–91 (Arrow-Funktionen)
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node beispiele/05-funktionen-scope-closures.js

// =====================================================
// 5.1 Drei Schreibweisen für Funktionen
// =====================================================

console.log('--- 5.1 Funktionen ---');

// a) Funktionsdeklaration
function verdoppeln(zahl) {
    return zahl * 2;
}

// b) Anonyme Funktion in einer Variable (wie $f = function () {...}; in PHP)
const verdreifachen = function (zahl) {
    return zahl * 3;
};

// c) Arrow-Funktion (Kurzschreibweise, SEHR häufig in der Klausur)
const vervierfachen = (zahl) => zahl * 4;          // ohne { } wird automatisch zurückgegeben
const mitBlock = (zahl) => {                        // mit { } braucht es return
    const ergebnis = zahl * 5;
    return ergebnis;
};

console.log(verdoppeln(10), verdreifachen(10), vervierfachen(10), mitBlock(10));   // 20 30 40 50

// Kein Typ bei Parametern und Rückgabe (anders als PHP: int $zahl): string).

// =====================================================
// 5.2 Scope: GROSSER Unterschied zu PHP!
// =====================================================
//
// PHP:  Eine Funktion sieht äußere Variablen NICHT (dafür brauchte man global oder use).
// JS:   Eine Funktion sieht ALLE Variablen der Umgebung, in der sie definiert wurde.
//       Kein global, kein use nötig.

console.log('\n--- 5.2 Scope ---');

const grenze = 50;

function hatBestanden(punkte) {
    return punkte >= grenze;            // grenze von außen: in JS kein Problem
}
console.log(hatBestanden(45));          // false
console.log(hatBestanden(82));          // true

// Umgekehrt gilt wie überall: Was IN der Funktion angelegt wird, ist außen unbekannt.
function innen() {
    const nurHier = 'lokal';
    return nurHier;
}
innen();
console.log(typeof nurHier);            // undefined

// =====================================================
// 5.3 Block-Scope: let/const vs. var
// =====================================================
//
// let und const gelten nur im Block { ... }, in dem sie stehen.
// var ignoriert Blöcke und gilt in der ganzen Funktion.

console.log('\n--- 5.3 let vs. var ---');

if (true) {
    var mitVar = 'sichtbar';
    let mitLet = 'unsichtbar';
}
console.log(mitVar);                    // sichtbar   ← var "leckt" aus dem Block
console.log(typeof mitLet);             // undefined

// Der klassische var-Fehler (Folie 57): Alle Funktionen sehen DASSELBE i.
// Wenn sie später laufen, ist die Schleife schon fertig und i ist 3.
const mitVarFunktionen = [];
for (var i = 0; i < 3; i++) {
    mitVarFunktionen.push(() => i);
}
console.log(mitVarFunktionen.map((f) => f()));   // [ 3, 3, 3 ]  ❌

// Mit let bekommt JEDER Schleifendurchlauf sein eigenes j:
const mitLetFunktionen = [];
for (let j = 0; j < 3; j++) {
    mitLetFunktionen.push(() => j);
}
console.log(mitLetFunktionen.map((f) => f()));   // [ 0, 1, 2 ]  ✅

// =====================================================
// 5.4 Hoisting
// =====================================================
//
// Funktionsdeklarationen werden "nach oben gezogen": Man kann sie aufrufen,
// BEVOR sie im Code stehen. let/const-Variablen darf man vor ihrer Zeile
// NICHT benutzen (ReferenceError, "Temporal Dead Zone").

console.log('\n--- 5.4 Hoisting ---');

console.log(frueh());                   // geht: Deklaration wurde nach oben gezogen
function frueh() {
    return 'ich wurde vor meiner Definition aufgerufen';
}

try {
    console.log(spaet);                 // let-Variable vor ihrer Zeile
} catch (fehler) {
    console.log(fehler.name + ':', fehler.message);   // ReferenceError: Cannot access 'spaet' before initialization
}
let spaet = 'zu spät';

// =====================================================
// 5.5 Closures: eine Funktion "merkt" sich ihre Umgebung
// =====================================================
//
// Folien 61–63: Ein Zähler, der sich seinen Stand merkt, ohne globale Variable.
// Die innere Funktion behält Zugriff auf counter, auch wenn idGetter()
// schon fertig ist. Von außen kommt niemand an counter heran.

console.log('\n--- 5.5 Closures ---');

function idGetter() {
    let counter = 0;
    return function () {
        counter++;
        return counter;
    };
}

const getId = idGetter();               // gleiches Muster wie in PHP: erst äußere Funktion aufrufen ...
console.log(getId());                   // 1   ... dann die innere
console.log(getId());                   // 2
console.log(getId());                   // 3

const andererZaehler = idGetter();      // neuer Aufruf → eigener, unabhängiger counter
console.log(andererZaehler());          // 1

// Auch das aus PHP bekannte Muster geht, nur ohne use:
const notenrechner = () => {
    const grenzen = { master: { gut: 80 }, bachelor: { gut: 75 } };
    return (studiengang, stufe) => grenzen[studiengang][stufe];
};
console.log(notenrechner()('master', 'gut'));    // 80

// ✏️ Probiere aus
// 1. Schreibe vervierfachen als normale function-Deklaration.
// 2. Ändere in 5.3 "var i" in "let i". Was gibt die erste Liste jetzt aus?
