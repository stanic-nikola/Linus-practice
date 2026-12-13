// =====================================================
// 7. Event Loop
// Folien: Modul 8, Folien 93–107
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node beispiele/07-event-loop.js
//
// KLAUSUR: Diese Frage kam in der echten Klausur (7 P):
//   "Erläutern Sie das Ausführungsmodell von JavaScript im Browser. Welche Rolle
//    spielt dabei die Event Loop? Kann es beim Zugriff auf Variablen zu Problemen
//    kommen, weil zwei Threads gleichzeitig darauf zugreifen (z. B. Race Conditions)?"
// Die ausführliche Antwort steht in event-loop.md. Hier siehst du es im Code.

// =====================================================
// 7.1 Ohne Warten: einfach von oben nach unten
// =====================================================

function teil1() {
    console.log('--- 7.1 Synchron ---');
    console.log('i am first');
    console.log('i am second');
    console.log('i am third');
}

// =====================================================
// 7.2 setTimeout: Die Funktion kommt in die Queue
// =====================================================
//
// setTimeout(funktion, ms) führt die Funktion NICHT sofort aus.
// Der Browser (Web API) wartet ms Millisekunden und legt die Funktion dann
// in die Queue. Die Event Loop holt sie erst heraus, wenn der Call Stack LEER ist.
// → Selbst bei 0 ms kommt "second" ZULETZT.

function teil2() {
    console.log('--- 7.2 setTimeout 0 ---');
    console.log('i am first');
    setTimeout(function () {
        console.log('i am second');
    }, 0);
    console.log('i am third');
}
// Ausgabe:
//   i am first
//   i am third
//   i am second   ← erst, wenn der Stack leer ist

// =====================================================
// 7.3 Etwas schwieriger: Was kommt in welcher Reihenfolge?
// =====================================================
//
// Erst VORHERSAGEN, dann ausführen!

function teil3() {
    console.log('--- 7.3 Reihenfolge ---');
    setTimeout(() => {
        console.log('A');
        setTimeout(() => console.log('B'), 0);
        console.log('C');
    }, 0);
    console.log('D');
    setTimeout(() => console.log('E'), 0);
    console.log('F');
}
// Lösung (erst nach deiner Vorhersage lesen):
//   D, F     → synchron, sofort
//   A, C     → erster Timeout aus der Queue (A, dann C im selben Durchlauf)
//   E        → zweiter Timeout war schon VOR B in der Queue
//   B        → wurde erst während A in die Queue gelegt

// =====================================================
// 7.4 Never block the Event Loop
// =====================================================
//
// Solange Code auf dem Call Stack läuft, wird NICHTS aus der Queue geholt:
// kein Timeout, kein Klick. Eine lange Schleife friert die Seite ein.

function teil4() {
    console.log('--- 7.4 Blockieren ---');
    const start = Date.now();
    setTimeout(() => {
        console.log(`Timeout nach ${Date.now() - start} ms (geplant: 10 ms)`);
    }, 10);
    while (Date.now() - start < 300) {
        // blockiert den einzigen Thread 300 ms lang
    }
    console.log('Schleife fertig');
}
// Der Timeout kommt erst nach ca. 300 ms, nicht nach 10 ms.

// Nacheinander ausführen, damit sich die Ausgaben nicht mischen
teil1();
setTimeout(teil2, 50);
setTimeout(teil3, 100);
setTimeout(teil4, 150);

// ✏️ Probiere aus
// 1. Gib den Code aus 7.2 auf http://latentflip.com/loupe/ ein und schau zu,
//    wie Call Stack, Web APIs und Queue zusammenspielen.
// 2. Ändere in 7.3 die Zeit von E auf 10 ms. Wie ändert sich die Reihenfolge?
