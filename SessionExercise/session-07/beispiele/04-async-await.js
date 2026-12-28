// =====================================================
// 4. async und await
// Folien: Modul 11, Folien 20–22, 26–29
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/04-async-await.js
//
// async und await sind eine andere SCHREIBWEISE für Promises und then.
// Der Code liest sich wie normaler Code von oben nach unten, bleibt aber asynchron.
// Die Theorie dazu steht in theorie/03-async-und-await.md.

// Dieselben Funktionen wie in Beispiel 3. Jede gibt ein Promise zurück.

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
// 4.1 Drei Schritte nacheinander mit await
// =====================================================
//
// await vor einem Promise: Diese Funktion macht hier Pause, bis das Promise erfüllt ist,
// und bekommt dann den WERT. Vergleiche mit Beispiel 3, Teil 3.2.
//
// await ist nur in einer Funktion erlaubt, vor der async steht.

async function pizzaBacken() {
    const teig = await kneteTeig();
    const pizza = await belegePizza(teig);
    const fertig = await backePizza(pizza);
    console.log('B  Ergebnis:', fertig);
    return fertig;
}

async function teil1() {
    console.log('--- 4.1 Drei Schritte mit await ---');
    const versprechen = pizzaBacken();
    console.log('A  Diese Zeile läuft zuerst. pizzaBacken() gibt zurück:', versprechen);
    await versprechen;
}
// Ausgabe:
//   A  Diese Zeile läuft zuerst. pizzaBacken() gibt zurück: Promise { <pending> }
//      Teig geknetet.
//      Teig belegt.
//      rohe Pizza gebacken.
//   B  Ergebnis: fertige Pizza

// =====================================================
// 4.2 Eine async-Funktion gibt IMMER ein Promise zurück (Folie 22)
// =====================================================
//
// return 42 in einer async-Funktion heißt: Das Promise wird mit 42 erfüllt.
// Wer die Funktion aufruft, bekommt das Promise. Den Wert gibt es erst mit await (oder then).

async function gibZahl() {
    return 42;
}

async function teil2() {
    console.log('--- 4.2 async gibt ein Promise zurück ---');
    const ohneAwait = gibZahl();
    console.log('C  ohne await:', ohneAwait);
    const mitAwait = await gibZahl();
    console.log('D  mit await: ', mitAwait);
}
// Ausgabe:
//   C  ohne await: Promise { 42 }
//   D  mit await:  42

// =====================================================
// 4.3 ❌ Typischer Fehler: await vergessen
// =====================================================
//
// Ohne await steht in der Variable das Promise, nicht der Wert.
// Es gibt KEINE Fehlermeldung. Der Fehler zeigt sich erst später.

async function teil3() {
    console.log('--- 4.3 await vergessen ---');
    const teig = kneteTeig();                      // await fehlt
    console.log('E  ' + teig + ' ist fertig?');
    await teig;                                    // nur, damit sich die Ausgaben nicht mischen
}
// Ausgabe:
//   E  [object Promise] ist fertig?
//      Teig geknetet.

// =====================================================
// 4.4 await blockiert NICHT (Folien 26–28)
// =====================================================
//
// Das Beispiel der Vorlesung. await macht nur in der Funktion bar Pause.
// Der Code hinter dem Aufruf bar() läuft sofort weiter.
// "Alles, was hinter await steht, kommt in den then-Block."
//
// ✏️ Erst vorhersagen: In welcher Reihenfolge erscheinen F, G und H?

async function foo() {
    console.log('F  Hi,');
    return 1;
}

async function bar() {
    const result = await foo();
    console.log('H ', result);
}

async function teil4() {
    console.log('--- 4.4 await blockiert nicht ---');
    const versprechen = bar();
    console.log('G  Volker,');
    await versprechen;
}
// Ausgabe:
//   F  Hi,
//   G  Volker,
//   H  1

// =====================================================
// 4.5 Fehler behandeln: try und catch (Folie 21)
// =====================================================
//
// Wird ein Promise abgelehnt (rejected), wirft await an dieser Stelle einen Fehler.
// Was bei then-Ketten das .catch ist, ist hier der catch-Block.

function kneteTeigOhneMehl() {
    return Promise.reject(new Error('Kein Mehl im Haus'));
}

async function teil5() {
    console.log('--- 4.5 try und catch ---');
    try {
        const teig = await kneteTeigOhneMehl();
        console.log('I  Teig:', teig);             // wird übersprungen
    } catch (fehler) {
        console.log('J  catch:', fehler.message);
    }
    console.log('K  Danach geht es normal weiter');
}
// Ausgabe:
//   J  catch: Kein Mehl im Haus
//   K  Danach geht es normal weiter

// Nacheinander ausführen. Das await hier oben in der Datei ("Top-Level await") ist erlaubt,
// weil die Datei ein ES-Modul ist ("type": "module" in package.json), siehe Folie 21.
await teil1();
await teil2();
await teil3();
await teil4();
await teil5();

// ✏️ Probiere aus
// 1. Lösche das async vor "function pizzaBacken" und starte neu. Node meldet
//    "SyntaxError: Unexpected reserved word" und zeigt auf await: Ohne async darf das Wort
//    dort nicht stehen. Das Programm startet gar nicht erst. (Danach wieder einfügen.)
// 2. Lösche in pizzaBacken das await vor belegePizza(teig). Was bekommt backePizza jetzt?
// 3. Schreibe pizzaBacken als then-Kette (wie Beispiel 3, Teil 3.2). Beide Fassungen tun dasselbe.
