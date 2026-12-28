// =====================================================
// 2. Ein Promise erzeugen
// Folien: Modul 11, Folien 4–10, 13–15
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/02-promise-erzeugen.js
//
// Ein Promise ist ein Platzhalter für ein Ergebnis, das es erst später gibt.
// Die Theorie dazu steht in theorie/01-callbacks-und-promises.md.

// =====================================================
// 2.1 new Promise(executor)
// =====================================================
//
// Der Executor ist eine FUNKTION mit zwei Parametern: resolve und reject.
// Beide sind selbst Funktionen. Du rufst resolve(wert) auf, wenn die Arbeit fertig ist.
//
// ✏️ Erst vorhersagen: In welcher Reihenfolge erscheinen A, B, C und D?

function teil1() {
    console.log('--- 2.1 new Promise ---');
    console.log('A  vor new Promise');

    const versprechen = new Promise(function (resolve, reject) {
        console.log('B  im Executor (läuft sofort)');
        setTimeout(function () {
            resolve('Teig');                      // nach 300 ms: Erfolg, der Wert ist 'Teig'
        }, 300);
    });

    console.log('C  nach new Promise:', versprechen);

    versprechen.then(function (wert) {            // then: "Wenn du erfüllt bist, rufe das auf."
        console.log('D  then:', wert);
        console.log('E  das Promise jetzt:', versprechen);
    });
}
// Ausgabe:
//   A  vor new Promise
//   B  im Executor (läuft sofort)
//   C  nach new Promise: Promise { <pending> }     ← der Platzhalter, noch ohne Wert
//   D  then: Teig
//   E  das Promise jetzt: Promise { 'Teig' }       ← erfüllt (fulfilled)

// =====================================================
// 2.2 reject und catch: der Misserfolg
// =====================================================

function teil2() {
    console.log('--- 2.2 reject und catch ---');
    const versprechen = new Promise(function (resolve, reject) {
        setTimeout(function () {
            reject('Kein Mehl im Haus');          // Misserfolg mit Begründung
        }, 300);
    });

    versprechen
        .then(function (wert) {
            console.log('F  then:', wert);        // wird übersprungen
        })
        .catch(function (grund) {
            console.log('G  catch:', grund);
        });
}
// Ausgabe:
//   G  catch: Kein Mehl im Haus

// =====================================================
// 2.3 Der Zustand ändert sich nur EINMAL
// =====================================================
//
// pending → fulfilled ODER pending → rejected. Danach ist das Promise fertig.
// Jeder weitere Aufruf von resolve oder reject hat keine Wirkung.

function teil3() {
    console.log('--- 2.3 Nur der erste Aufruf zählt ---');
    const versprechen = new Promise(function (resolve, reject) {
        resolve('erster Wert');
        resolve('zweiter Wert');                  // wirkungslos
        reject('Fehler');                         // wirkungslos
    });
    versprechen.then((wert) => console.log('H  then:', wert));
}
// Ausgabe:
//   H  then: erster Wert

// =====================================================
// 2.4 Eine Funktion, die ein Promise zurückgibt (Folien 13–14)
// =====================================================
//
// So sehen asynchrone Funktionen heute aus: kein Callback-Parameter mehr.
// Die Funktion gibt SOFORT ein Promise zurück und erfüllt es später.
// Vergleiche mit kneteTeig(wennFertig) aus Beispiel 1.

function kneteTeig() {
    return new Promise(function (resolve) {
        setTimeout(function () {
            console.log('   Teig geknetet.');
            resolve('Teig');
        }, 300);
    });
}

function teil4() {
    console.log('--- 2.4 Funktion gibt ein Promise zurück ---');
    const versprechen = kneteTeig();
    console.log('I  Rückgabewert:', versprechen);
    versprechen.then((teig) => console.log('J  then:', teig));
}
// Ausgabe:
//   I  Rückgabewert: Promise { <pending> }
//      Teig geknetet.
//   J  then: Teig

// =====================================================
// 2.5 Kurzform: Promise.resolve(wert)
// =====================================================
//
// Wenn der Wert schon da ist, brauchst du keinen Executor.
// Promise.resolve(wert) liefert ein Promise, das bereits erfüllt ist.

function teil5() {
    console.log('--- 2.5 Promise.resolve ---');
    const fertig = Promise.resolve('Belag');
    console.log('K  sofort erfüllt:', fertig);
    fertig.then((wert) => console.log('L  then:', wert));
}
// Ausgabe:
//   K  sofort erfüllt: Promise { 'Belag' }
//   L  then: Belag

// =====================================================
// 2.6 ❌ Typischer Fehler: new Promise(wert)
// =====================================================
//
// new Promise erwartet eine FUNKTION (den Executor), keinen Wert.
// Dieser Fehler steckt auch in der Klausuraufgabe 3 (j).

function teil6() {
    console.log('--- 2.6 new Promise ohne Executor ---');
    try {
        const falsch = new Promise('Pizza');
        console.log(falsch);                      // wird nie erreicht
    } catch (fehler) {
        console.log('M ', fehler.name + ':', fehler.message);
    }
    console.log('N  richtig wäre: new Promise((resolve) => resolve(\'Pizza\'))');
    console.log('   oder kürzer:  Promise.resolve(\'Pizza\')');
}
// Ausgabe:
//   M  TypeError: Promise resolver Pizza is not a function

// Nacheinander ausführen, damit sich die Ausgaben nicht mischen
teil1();
setTimeout(teil2, 500);
setTimeout(teil3, 1000);
setTimeout(teil4, 1200);
setTimeout(teil5, 1700);
setTimeout(teil6, 1900);

// ✏️ Probiere aus
// 1. Lösche in 2.1 die Zeile mit resolve('Teig'). Erscheinen D und E noch? Warum nicht?
// 2. Ersetze in 2.1 resolve('Teig') durch return 'Teig'. Was passiert? (Ein return im Executor
//    erfüllt das Promise NICHT. Nur resolve tut das.)
// 3. Hänge in 2.4 ein zweites .then an dasselbe Promise. Wird 'Teig' zweimal geknetet?
