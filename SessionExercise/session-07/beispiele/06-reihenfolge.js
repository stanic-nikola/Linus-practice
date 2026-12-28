// =====================================================
// 6. Reihenfolge: Job Queue und Task Queue
// Folien: Modul 11, Folien 9, 22, 27, 30–31
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   node beispiele/06-reihenfolge.js
//
// Aus Sitzung 4 kennst du EINE Queue. Genau genommen gibt es zwei:
//
//   Task Queue (Event Queue):   Callbacks von setTimeout, Klicks, Netzwerk
//   Job Queue (Microtask Queue): Funktionen aus then/catch und der Rest hinter einem await
//
// Die Regel:
//   1. Erst der ganze synchrone Code, bis der Call Stack leer ist.
//   2. Dann ALLE Jobs aus der Job Queue.
//   3. Dann EIN Task aus der Task Queue. Danach wieder Schritt 2.
//
// Die Theorie dazu steht in theorie/05-reihenfolge.md.
//
// Bei jedem Teil gilt: ✏️ Erst vorhersagen, dann ausführen!

// =====================================================
// 6.1 "Promises sind schneller als Timeouts" (Folie 30)
// =====================================================

function teil1() {
    console.log('--- 6.1 then und setTimeout ---');
    console.log('A  synchron');
    setTimeout(() => console.log('B  setTimeout 0 ms'), 0);
    Promise.resolve().then(() => console.log('C  then'));
    console.log('D  synchron');
}
// Ausgabe:
//   A  synchron
//   D  synchron
//   C  then                ← Job Queue: vor dem Timeout, obwohl der Timeout zuerst angelegt wurde
//   B  setTimeout 0 ms     ← Task Queue

// =====================================================
// 6.2 Eine async-Funktion läuft bis zum ersten await SYNCHRON
// =====================================================

async function arbeite() {
    console.log('F  in der Funktion, vor await');
    await null;                                    // Pause: Der Rest kommt in die Job Queue.
    console.log('H  in der Funktion, nach await');
}

function teil2() {
    console.log('--- 6.2 async bis zum ersten await ---');
    console.log('E  vor dem Aufruf');
    arbeite();
    console.log('G  nach dem Aufruf');
}
// Ausgabe:
//   E  vor dem Aufruf
//   F  in der Funktion, vor await     ← läuft sofort, wie eine normale Funktion
//   G  nach dem Aufruf                ← await hat nur die FUNKTION angehalten, nicht das Programm
//   H  in der Funktion, nach await

// =====================================================
// 6.3 Das Beispiel der Vorlesung (Folie 31)
// =====================================================

async function foo() {
    setTimeout(() => console.log('Timed out'), 0);
    await Promise.resolve().then(() => console.log('Resolved'));
    console.log('Wird ausgeführt');
}

function teil3() {
    console.log('--- 6.3 Folie 31 ---');
    foo();
    console.log('Hello');
}
// Ausgabe:
//   Hello              ← synchron: foo() hat beim await Pause gemacht
//   Resolved           ← Job Queue
//   Wird ausgeführt    ← Job Queue: der Rest von foo hinter dem await
//   Timed out          ← Task Queue, ganz zum Schluss

// =====================================================
// 6.4 Alles zusammen
// =====================================================

async function zeige() {
    console.log('2');
    await null;
    console.log('3');
}

function teil4() {
    console.log('--- 6.4 Alles zusammen ---');
    setTimeout(() => console.log('1'), 0);
    zeige();
    Promise.resolve().then(() => console.log('4'));
    console.log('5');
}
// Lösung (erst nach deiner Vorhersage lesen):
//   2      → synchron: zeige() läuft bis zum await
//   5      → synchron: Rest von teil4
//   3      → Job Queue: Rest von zeige (wurde zuerst eingereiht)
//   4      → Job Queue: das then
//   1      → Task Queue: der Timeout, obwohl er als Erstes angelegt wurde

// Nacheinander ausführen, damit sich die Ausgaben nicht mischen
teil1();
setTimeout(teil2, 100);
setTimeout(teil3, 200);
setTimeout(teil4, 300);

// ✏️ Probiere aus
// 1. Lösche in 6.2 die Zeile "await null;". Wie ändert sich die Reihenfolge von G und H?
// 2. Schreibe in 6.3 ein await vor foo() und mache teil3 zu einer async-Funktion.
//    An welche Stelle rückt "Hello"?
// 3. Hänge in 6.1 an das then ein zweites: .then(() => console.log('C2')).
//    Kommt C2 vor oder nach B? (Regel 2: ALLE Jobs, auch neu hinzugekommene.)
