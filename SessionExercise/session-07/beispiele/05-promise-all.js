// =====================================================
// 5. Promise.all: mehrere Aufgaben gleichzeitig
// Folien: Modul 11, Folien 23–25
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/05-promise-all.js
//
// Teig kneten und Belag schneiden hängen nicht voneinander ab. Zwei Leute können das
// gleichzeitig tun. Erst zum Belegen braucht man beides.
// Die Theorie dazu steht in theorie/04-promise-all.md.

function kneteTeig() {
    return new Promise(function (resolve) {
        setTimeout(function () {
            console.log('   Teig geknetet.');
            resolve('Teig');
        }, 1000);                                  // dauert 1 Sekunde
    });
}

function schneideBelag() {
    return new Promise(function (resolve) {
        setTimeout(function () {
            console.log('   Belag geschnitten.');
            resolve('Belag');
        }, 600);                                   // dauert 0,6 Sekunden
    });
}

// Hilfsfunktion: Zeit seit start, auf 100 ms gerundet
function dauer(start) {
    return Math.round((Date.now() - start) / 100) * 100;
}

// =====================================================
// 5.1 Nacheinander: zwei await
// =====================================================
//
// Das zweite await beginnt erst, wenn das erste fertig ist. Die Zeiten addieren sich.

async function teil1() {
    console.log('--- 5.1 Nacheinander ---');
    const start = Date.now();
    const teig = await kneteTeig();
    const belag = await schneideBelag();
    console.log('A ', teig, 'und', belag, 'nach ca.', dauer(start), 'ms');
}
// Ausgabe:
//      Teig geknetet.
//      Belag geschnitten.
//   A  Teig und Belag nach ca. 1600 ms

// =====================================================
// 5.2 Gleichzeitig: Promise.all
// =====================================================
//
// Beide Funktionen werden SOFORT aufgerufen, beide Timer laufen gleichzeitig.
// Promise.all gibt EIN Promise zurück, das erfüllt ist, wenn ALLE fertig sind.
// Der Wert ist ein Array mit den Ergebnissen.
//
// ✏️ Erst vorhersagen: Der Belag ist zuerst fertig. Steht er darum auch zuerst im Array?

async function teil2() {
    console.log('--- 5.2 Gleichzeitig ---');
    const start = Date.now();
    const ergebnisse = await Promise.all([kneteTeig(), schneideBelag()]);
    console.log('B ', ergebnisse, 'nach ca.', dauer(start), 'ms');

    const [teig, belag] = ergebnisse;              // Destructuring: 1. Element, 2. Element
    console.log('C  teig =', teig, '| belag =', belag);
}
// Ausgabe:
//      Belag geschnitten.                         ← zuerst fertig (0,6 s)
//      Teig geknetet.
//   B  [ 'Teig', 'Belag' ] nach ca. 1000 ms       ← Reihenfolge wie im Array, nicht wie fertig geworden
//   C  teig = Teig | belag = Belag

// =====================================================
// 5.3 ❌ Typischer Fehler: await vor Promise.all vergessen
// =====================================================
//
// Promise.all gibt ein PROMISE zurück, kein Array. Ein Promise kann man nicht in
// [teig, belag] zerlegen. Dieser Fehler steckt auch in der Klausuraufgabe 3 (j).

async function teil3() {
    console.log('--- 5.3 await vergessen ---');
    const versprechen = Promise.all(['Teig', 'Belag']);
    console.log('D  ohne await:', versprechen);
    try {
        const [teig, belag] = versprechen;         // await fehlt
        console.log(teig, belag);                  // wird nie erreicht
    } catch (fehler) {
        console.log('E ', fehler.name + ':', fehler.message);
    }
    const [teig, belag] = await versprechen;
    console.log('F  mit await: teig =', teig, '| belag =', belag);
}
// Ausgabe:
//   D  ohne await: Promise { <pending> }
//   E  TypeError: versprechen is not iterable
//   F  mit await: teig = Teig | belag = Belag
//
// Nebenbei: Promise.all nimmt auch normale Werte an ('Teig' ist kein Promise).
// Sie werden unverändert ins Ergebnis übernommen.

// =====================================================
// 5.4 ❌ Typischer Fehler: Reihenfolge vertauscht
// =====================================================
//
// Beim Destructuring zählt die POSITION, nicht der Name der Variable.
// Es gibt keine Fehlermeldung, die Werte stecken nur in den falschen Variablen.

async function teil4() {
    console.log('--- 5.4 Reihenfolge vertauscht ---');
    const [belag, teig] = await Promise.all([kneteTeig(), schneideBelag()]);
    console.log('G  teig =', teig, '| belag =', belag);
    console.log('H  ' + belag + ' auf ' + teig + ' verteilt.');
}
// Ausgabe:
//      Belag geschnitten.
//      Teig geknetet.
//   G  teig = Belag | belag = Teig
//   H  Teig auf Belag verteilt.                   ← falsch herum

// =====================================================
// 5.5 Einer scheitert: Promise.all wird abgelehnt
// =====================================================

async function teil5() {
    console.log('--- 5.5 Einer scheitert ---');
    try {
        const ergebnisse = await Promise.all([
            schneideBelag(),
            Promise.reject(new Error('Kein Mehl im Haus')),
        ]);
        console.log('I ', ergebnisse);             // wird übersprungen
    } catch (fehler) {
        console.log('J  catch:', fehler.message);
    }
}
// Ausgabe:
//   J  catch: Kein Mehl im Haus
//      Belag geschnitten.                         ← die andere Aufgabe läuft trotzdem zu Ende

await teil1();
await teil2();
await teil3();
await teil4();
await teil5();

// ✏️ Probiere aus
// 1. Lass in 5.2 die eckigen Klammern weg: Promise.all(kneteTeig(), schneideBelag()).
//    Lies die Fehlermeldung. Promise.all erwartet EIN Array.
// 2. Tausche in 5.2 die beiden Aufrufe im Array. Was steht jetzt in teig, was in belag?
// 3. Stelle in schneideBelag 3000 statt 600 ein. Wie lange dauern 5.1 und 5.2 jetzt?
