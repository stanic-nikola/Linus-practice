// =====================================================
// 1. Callbacks und die Callback Hell
// Folien: Modul 11, Folien 1–3
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/01-callback-hell.js
//
// Callbacks kennst du schon: setTimeout(callback, ms), fs.readFile(pfad, callback) und
// sendeMeldung(gebiet, daten, function (antwort) { … }) aus Hausaufgabe 6 B.
// Das Muster ist immer gleich: "Mach das, und wenn du fertig bist, rufe diese Funktion auf."
// Die Theorie dazu steht in theorie/01-callbacks-und-promises.md.

// Drei Arbeitsschritte, die Zeit brauchen. Jeder bekommt einen Callback (wennFertig)
// und ruft ihn mit seinem Ergebnis auf, sobald er fertig ist.

function kneteTeig(wennFertig) {
    setTimeout(function () {
        console.log('   Teig geknetet.');
        wennFertig('Teig');
    }, 300);
}

function belegePizza(teig, wennFertig) {
    setTimeout(function () {
        console.log('   ' + teig + ' belegt.');
        wennFertig('rohe Pizza');
    }, 300);
}

function backePizza(pizza, wennFertig) {
    setTimeout(function () {
        console.log('   ' + pizza + ' gebacken.');
        wennFertig('fertige Pizza');
    }, 300);
}

// =====================================================
// 1.1 Das Ergebnis gibt es nur IM Callback
// =====================================================
//
// kneteTeig läuft sofort weiter und gibt nichts zurück. Der Teig ist erst 300 ms
// später fertig. Wer ihn braucht, muss im Callback stehen.
//
// ✏️ Erst vorhersagen: Was gibt Zeile A aus?

function teil1() {
    console.log('--- 1.1 Das Ergebnis gibt es nur im Callback ---');
    const ergebnis = kneteTeig(function (teig) {
        console.log('B  im Callback:', teig);
    });
    console.log('A  direkt danach:', ergebnis);
}
// Ausgabe:
//   A  direkt danach: undefined       ← der Teig ist noch nicht fertig
//      Teig geknetet.
//   B  im Callback: Teig

// =====================================================
// 1.2 Drei Schritte nacheinander: die Callback Hell
// =====================================================
//
// Belegen geht erst, wenn der Teig da ist. Backen geht erst, wenn die Pizza belegt ist.
// Also steht jeder Schritt IM Callback des vorigen. Mit jedem Schritt rückt der Code
// weiter nach rechts.

function teil2() {
    console.log('--- 1.2 Drei Schritte nacheinander ---');
    kneteTeig(function (teig) {
        belegePizza(teig, function (pizza) {
            backePizza(pizza, function (fertig) {
                console.log('D  Ergebnis:', fertig);
            });
        });
    });
    console.log('C  Diese Zeile läuft zuerst');
}
// Ausgabe:
//   C  Diese Zeile läuft zuerst
//      Teig geknetet.
//      Teig belegt.
//      rohe Pizza gebacken.
//   D  Ergebnis: fertige Pizza

// =====================================================
// 1.3 So geht es NICHT: die Schritte untereinander schreiben
// =====================================================
//
// Ohne Verschachtelung wartet der zweite Schritt nicht auf den ersten.
// Beide starten sofort, und teig ist beim Aufruf von belegePizza noch undefined.

function teil3() {
    console.log('--- 1.3 So geht es nicht ---');
    let teig;
    kneteTeig(function (ergebnis) {
        teig = ergebnis;
    });
    belegePizza(teig, function () {});
}
// Ausgabe:
//      Teig geknetet.
//      undefined belegt.               ← der zweite Schritt hat nicht gewartet

// Nacheinander ausführen, damit sich die Ausgaben nicht mischen
teil1();
setTimeout(teil2, 600);
setTimeout(teil3, 1800);

// ✏️ Probiere aus
// 1. Ergänze einen vierten Schritt schneidePizza(pizza, wennFertig) und rufe ihn in 1.2 auf.
//    In welchem Callback muss der Aufruf stehen, und wie weit ist er eingerückt?
// 2. Lies danach beispiele/03-then-und-catch.js, Teil 3.2: dieselben Schritte ohne Verschachtelung.
