// =====================================================
// 2. Variablen, Typen, Vergleiche
// Folien: Modul 8, Folien 22–31
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node beispiele/02-variablen-und-typen.js
//
// Vor jedem Abschnitt: erst vorhersagen, dann ausführen.

// =====================================================
// 2.1 Variablen: let, const, (var)
// =====================================================
//
// KEIN $ wie in PHP. Stattdessen ein Schlüsselwort bei der ERSTEN Verwendung:
//
//   const  → Wert wird nicht neu zugewiesen   (Standard, wenn möglich)
//   let    → Wert darf sich ändern            (Zähler, Summen)
//   var    → alte Schreibweise, NICHT mehr verwenden (Gründe in 05-funktionen)

console.log('--- 2.1 let und const ---');

const name = 'Linus';
let punkte = 10;
punkte = punkte + 5;              // erlaubt, weil let
console.log(name, punkte);        // Linus 15

try {
    // eslint-disable-next-line no-const-assign
    name = 'Anna';                // const neu zuweisen → Fehler
} catch (fehler) {
    console.log('Fehler:', fehler.message);   // Fehler: Assignment to constant variable.
}

// =====================================================
// 2.2 Datentypen und typeof
// =====================================================

console.log('\n--- 2.2 typeof ---');

console.log(typeof 42);           // number    (es gibt KEIN int/float, nur number)
console.log(typeof 'Hallo');      // string
console.log(typeof true);         // boolean
console.log(typeof undefined);    // undefined (Variable ohne Wert)
console.log(typeof null);         // object    (historischer Fehler in JS, auswendig lernen)
console.log(typeof [1, 2]);       // object    (Arrays sind Objekte)
console.log(typeof { a: 1 });     // object

let ohneWert;
console.log(ohneWert);            // undefined

// =====================================================
// 2.3 Typumwandlung: + ist gefährlich!
// =====================================================
//
// In JavaScript ist + SOWOHL Addition ALS AUCH Verkettung.
// Sobald EIN String dabei ist, wird verkettet.
//
//   PHP:  "3" + 5  = 8      (+ rechnet immer)     "3" . 5 = "35"
//   JS:   '3' + 5  = '35'   (+ verkettet!)

console.log('\n--- 2.3 Typumwandlung ---');

console.log('3' + 5);             // 35   (String!)
console.log(3 + 5);               // 8
console.log('3' * 5);             // 15   (* rechnet immer)
console.log('10' - 2);            // 8    (- rechnet immer)

// Explizit umwandeln:
console.log(Number('305'));       // 305
console.log(parseInt('5.3'));     // 5    (ganze Zahl, liest von links)
console.log(parseFloat('5.3'));   // 5.3
console.log(Number('abc'));       // NaN  ("Not a Number")
console.log((5.3).toString());    // 5.3  (als String)

// Typischer Fehler mit Eingabefeldern (input.value ist IMMER ein String):
const ausEingabe = '97';
console.log(ausEingabe + 3);          // 973  ❌
console.log(Number(ausEingabe) + 3);  // 100  ✅

// =====================================================
// 2.4 == und ===
// =====================================================
//
// Wie in PHP:
//   ==   vergleicht nach Typumwandlung
//   ===  vergleicht Wert UND Typ  → in JavaScript IMMER === verwenden

console.log('\n--- 2.4 == und === ---');

console.log('5' == 5);            // true
console.log('5' === 5);           // false
console.log(0 == '');             // true   (!)
console.log(null == undefined);   // true
console.log(null === undefined);  // false
console.log(NaN == NaN);          // false  (NaN ist mit nichts gleich, nicht mal mit sich selbst)

// =====================================================
// 2.5 "falsy" Werte
// =====================================================
//
// Diese Werte gelten in einem if als false (auswendig lernen!):
//   false   0   ''   null   undefined   NaN
// ALLES andere ist "truthy", auch '0', [] und {}.
//
// Unterschied zu PHP: Dort ist "0" leer (empty("0") ist true).
// In JavaScript ist '0' truthy!

console.log('\n--- 2.5 falsy ---');

console.log(Boolean(0));          // false
console.log(Boolean(''));         // false
console.log(Boolean('0'));        // true   ← anders als in PHP!
console.log(Boolean([]));         // true   ← leeres Array ist truthy
console.log(Boolean(null));       // false

// ✏️ Probiere aus
// 1. Was ergibt '5' + 5 + 5? Und 5 + 5 + '5'? (Tipp: von links nach rechts)
// 2. Schreibe ein if, das prüft, ob ein String leer ist. Funktioniert es auch für '0'?
