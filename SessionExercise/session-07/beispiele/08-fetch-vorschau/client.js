// =====================================================
// 8. Vorschau auf fetch (Teil 2 von 2): der Client
// Folien: Modul 12, Folien 16–20, 23–25
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-07):
//   Terminal 1:  node beispiele/08-fetch-vorschau/server.js      (läuft weiter)
//   Terminal 2:  node beispiele/08-fetch-vorschau/client.js
//
// fetch(url) schickt eine HTTP-Anfrage (ohne weitere Angaben: GET) und gibt SOFORT ein
// Promise zurück. Alles, was du in dieser Sitzung über Promises gelernt hast, gilt hier.
// fetch gibt es im Browser und, seit Version 18, auch in Node.js. In der Klausur schreibst
// du es im Browser. Das üben wir in Sitzung 8.
// Die Theorie dazu steht in theorie/06-fetch-vorschau.md.

const url = 'http://localhost:3000/stationen/juelich?datum=14.12.2026';

try {
    // =====================================================
    // 8.1 Zwei Promises, zwei await
    // =====================================================
    console.log('--- 8.1 fetch mit await ---');

    const versprechen = fetch(url);
    console.log('A  fetch gibt sofort zurück:', versprechen);

    const response = await versprechen;            // 1. await: wartet auf die Antwort des Servers
    console.log('B  Antwort da, Status:', response.status);

    const datensatz = await response.json();       // 2. await: liest den Body und macht aus JSON ein Objekt
    console.log('C  Datensatz:', datensatz);
    console.log('D  Feinstaub:', datensatz.feinstaub);

    // Ausgabe:
    //   A  fetch gibt sofort zurück: Promise { <pending> }
    //   B  Antwort da, Status: 200                                      ← nach ca. 1 Sekunde
    //   C  Datensatz: { id: 1, station: 'juelich', datum: '14.12.2026', feinstaub: 62 }
    //   D  Feinstaub: 62

    // =====================================================
    // 8.2 Dasselbe als then-Kette (Folie 18)
    // =====================================================
    //
    // So stand es in backend.js aus Hausaufgabe 6 B (dort mit POST).
    console.log('--- 8.2 fetch mit then ---');

    await fetch(url)
        .then((response) => response.json())       // gibt ein Promise zurück: Die Kette wartet.
        .then((datensatz) => console.log('E  Feinstaub:', datensatz.feinstaub));

    // Ausgabe:
    //   E  Feinstaub: 62

    // =====================================================
    // 8.3 ❌ Typischer Fehler: das zweite await vergessen
    // =====================================================
    //
    // response.json() gibt ein PROMISE zurück (Folie 19), nicht das Objekt.
    console.log('--- 8.3 await vor response.json() vergessen ---');

    const antwort = await fetch(url);
    const ohneAwait = antwort.json();              // await fehlt
    console.log('F  ohne await:', ohneAwait);
    console.log('G  Feinstaub:', ohneAwait.feinstaub);

    // Ausgabe:
    //   F  ohne await: Promise { <pending> }
    //   G  Feinstaub: undefined                   ← keine Fehlermeldung, nur kein Wert
} catch (fehler) {
    // Schlägt fetch fehl (Server nicht erreichbar), wird das Promise abgelehnt, und await wirft.
    console.log('Fehler:', fehler.message);
    console.log('Bei "fetch failed" läuft der Server nicht. Terminal 1: node beispiele/08-fetch-vorschau/server.js');
}

// ✏️ Probiere aus
// 1. Ändere in der URL das Datum auf 01.01.2000. Was steht jetzt in datensatz, und was
//    passiert in Zeile D?
// 2. Beende den Server (Strg + C) und starte den Client noch einmal. Welcher Block läuft jetzt?
// 3. Öffne die URL im Browser. Du siehst denselben JSON-Text, den response.json() einliest.
