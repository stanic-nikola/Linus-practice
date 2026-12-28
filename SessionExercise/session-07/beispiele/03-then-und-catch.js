// =====================================================
// 3. then und catch
// Folien: Modul 11, Folien 11–19
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/03-then-und-catch.js
//
// then hängt eine Funktion an ein Promise, die mit dem Wert aufgerufen wird.
// then gibt selbst wieder ein Promise zurück. Darum kann man then an then hängen:
// Das ist Chaining, wie in Klausuraufgabe 3 (b).
// Die Theorie dazu steht in theorie/02-then-und-catch.md.

// Die drei Arbeitsschritte aus Beispiel 1, jetzt OHNE Callback-Parameter.
// Jede Funktion gibt ein Promise zurück (siehe Beispiel 2, Teil 2.4).

function kneteTeig() {
    return new Promise(function (resolve) {
        setTimeout(function () {
            console.log('   Teig geknetet.');
            resolve('Teig');
        }, 300);
    });
}

function belegePizza(teig) {
    return new Promise(function (resolve) {
        setTimeout(function () {
            console.log('   ' + teig + ' belegt.');
            resolve('rohe Pizza');
        }, 300);
    });
}

function backePizza(pizza) {
    return new Promise(function (resolve) {
        setTimeout(function () {
            console.log('   ' + pizza + ' gebacken.');
            resolve('fertige Pizza');
        }, 300);
    });
}

// =====================================================
// 3.1 Was die Funktion in then zurückgibt, bekommt das nächste then (Folien 17–18)
// =====================================================
//
// ✏️ Erst vorhersagen: Was gibt Zeile B aus, was Zeile D?

function teil1() {
    console.log('--- 3.1 return im then ---');

    kneteTeig()
        .then(function (teig) {
            console.log('A  1. then:', teig);
            // kein return!
        })
        .then(function (wert) {
            console.log('B  2. then:', wert);
        });
}
// Ausgabe:
//      Teig geknetet.
//   A  1. then: Teig
//   B  2. then: undefined           ← ohne return kommt nichts beim nächsten then an

function teil1b() {
    kneteTeig()
        .then(function (teig) {
            console.log('C  1. then:', teig);
            return teig;                           // der Wert für das nächste then
        })
        .then(function (wert) {
            console.log('D  2. then:', wert);
        });
}
// Ausgabe:
//      Teig geknetet.
//   C  1. then: Teig
//   D  2. then: Teig

// =====================================================
// 3.2 Drei Schritte nacheinander, ohne Verschachtelung
// =====================================================
//
// Gibt die Funktion in then ein PROMISE zurück, wartet die Kette darauf.
// Das nächste then bekommt den Wert, mit dem dieses Promise erfüllt wird.
// Vergleiche mit Beispiel 1, Teil 1.2: dieselben Schritte, aber untereinander statt ineinander.

function teil2() {
    console.log('--- 3.2 Kette statt Verschachtelung ---');

    kneteTeig()
        .then((teig) => belegePizza(teig))         // gibt ein Promise zurück: Die Kette wartet.
        .then((pizza) => backePizza(pizza))
        .then((fertig) => console.log('F  Ergebnis:', fertig));

    console.log('E  Diese Zeile läuft zuerst');
}
// Ausgabe:
//   E  Diese Zeile läuft zuerst
//      Teig geknetet.
//      Teig belegt.
//      rohe Pizza gebacken.
//   F  Ergebnis: fertige Pizza

// =====================================================
// 3.3 Ein catch für die ganze Kette (Folie 15)
// =====================================================
//
// Geht ein Schritt schief (reject oder throw), werden alle folgenden then ÜBERSPRUNGEN,
// bis zum nächsten catch.

function teil3() {
    console.log('--- 3.3 Ein catch für alle ---');

    kneteTeig()
        .then(function (teig) {
            throw new Error('Kein Käse im Haus');  // throw in einem then = das Promise wird abgelehnt
        })
        .then((pizza) => backePizza(pizza))        // übersprungen
        .then((fertig) => console.log('G  Ergebnis:', fertig))   // übersprungen
        .catch((fehler) => console.log('H  catch:', fehler.message));
}
// Ausgabe:
//      Teig geknetet.
//   H  catch: Kein Käse im Haus

// =====================================================
// 3.4 ❌ Typischer Fehler: then bekommt keine Funktion
// =====================================================
//
// then erwartet eine FUNKTION, die später aufgerufen wird.
// console.log('…') mit Klammern ist ein AUFRUF: Er läuft sofort, und then bekommt nur
// das Ergebnis des Aufrufs (undefined).

function teil4() {
    console.log('--- 3.4 Funktion übergeben, nicht aufrufen ---');

    Promise.resolve('Teig').then(console.log('I  läuft sofort, nicht erst im then'));
    Promise.resolve('Teig').then((wert) => console.log('K  richtig:', wert));
    Promise.resolve('Teig').then(console.log);     // geht auch: console.log IST eine Funktion (Folie 8)

    console.log('J  Ende von Teil 3.4');
}
// Ausgabe:
//   I  läuft sofort, nicht erst im then
//   J  Ende von Teil 3.4
//   K  richtig: Teig
//   Teig

// Nacheinander ausführen, damit sich die Ausgaben nicht mischen
teil1();
setTimeout(teil1b, 500);
setTimeout(teil2, 1000);
setTimeout(teil3, 2200);
setTimeout(teil4, 2700);

// ✏️ Probiere aus
// 1. Schreibe in 3.2 geschweifte Klammern um den ersten Schritt, ohne return:
//       .then((teig) => { belegePizza(teig); })
//    Was bekommt backePizza jetzt? (Eine Arrow-Funktion gibt nur OHNE geschweifte Klammern
//    automatisch zurück.)
// 2. Hänge in 3.3 hinter das catch noch ein .then(() => console.log('weiter')). Läuft es?
// 3. Verschiebe in 3.3 das catch an die zweite Stelle der Kette. Welche Schritte laufen jetzt?
