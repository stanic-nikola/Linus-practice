// =====================================================
// 7. Das Muster der Klausuraufgabe 3 (j): die RICHTIGE Fassung
// Folien: Modul 11, Folien 5–6, 20–25
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/07-klausur-muster.js
//
// In der Klausur (6 P) war ein Programm mit diesem Aufbau gegeben, in dem VIER Fehler
// steckten. Hier siehst du denselben Aufbau an einem anderen Beispiel, ohne Fehler.
// Die Fassung mit den vier Fehlern und der Weg, sie zu finden, stehen in klausur-vier-fehler.md.
//
// Die Geschichte: Du knetest den Teig, während dein Freund den Belag schneidet.
// Anschließend wird die Pizza belegt.
//
// Der Code ist wie in der Klausur geschrieben: doppelte Anführungszeichen, keine Semikolons.

function kneteTeig() {
    const teig = "Teig"
    console.log(teig + " geknetet.")
    return teig
}

function schneideBelag() {
    const belag = "Belag"
    console.log(belag + " geschnitten.")
    return belag
}

function belegePizza(teig, belag) {
    const pizza = "Pizza"
    console.log(belag + " auf " + teig + " verteilt.")
    return new Promise((resolve) => resolve(pizza))                              // Regel 1: Executor
}

async function pizzaBacken() {                                                   // Regel 2: async
    const [teig, belag] = await Promise.all([kneteTeig(), schneideBelag()])      // Regel 3: await, Regel 4: Reihenfolge
    const pizza = await belegePizza(teig, belag)
    console.log(pizza + " fertig.")
}

pizzaBacken()

// Ausgabe:
//   Teig geknetet.
//   Belag geschnitten.
//   Belag auf Teig verteilt.
//   Pizza fertig.

// Die vier Regeln, die hier eingehalten sind:
//   1. new Promise bekommt eine FUNKTION (den Executor), die resolve aufruft.
//   2. await steht nur in einer Funktion, vor der async steht.
//   3. Promise.all gibt ein Promise zurück. Die Werte bekommt man erst mit await.
//   4. Die Ergebnisse stehen in der Reihenfolge des Arrays: [teig, belag] passt zu
//      [kneteTeig(), schneideBelag()].

// ✏️ Probiere aus: Baue die Fehler EINZELN ein, starte und lies die Meldung.
//    Mach jeden Fehler wieder rückgängig, bevor du den nächsten einbaust.
// 1. Regel 1 brechen:  return new Promise(pizza)
// 2. Regel 2 brechen:  das async vor "function pizzaBacken" löschen
// 3. Regel 3 brechen:  das await vor Promise.all löschen
// 4. Regel 4 brechen:  const [belag, teig] = …   Gibt es hier eine Fehlermeldung?
