// =====================================================
// 3. Ein Webserver nur mit Node.js (ohne Express)
// Folien: Modul 9, Folien 30–35
// =====================================================
//
// Starten (im Ordner sessionExercise/session-06):
//   node beispiele/03-http-server.js
// Das Terminal "hängt" danach. Das ist richtig: Der Server läuft und wartet auf Anfragen.
// Beenden: Strg + C
//
// Im Browser öffnen:  http://localhost:3001/Hallo
//
// Unterschied zu PHP: Dort nimmt Apache die Anfrage an und startet PHP.
// Hier IST dein Programm der Webserver. Es läuft so lange, bis du es beendest.

import http from 'http';                 // integriertes Modul

const port = 3001;

// Diese Funktion wird bei JEDER Anfrage aufgerufen (als Callback über die Event Loop).
//   request  = die HTTP-Anfrage  (Methode, URL, Header)
//   response = die HTTP-Antwort, die wir füllen
function handleRequest(request, response) {
    console.log('Anfrage:', request.method, request.url);
    response.end('request URL: http://localhost:' + port + request.url);
}

const server = http.createServer(handleRequest);    // Server anlegen

server.listen(port, function () {                   // Server starten
    console.log('Server listening on: http://localhost:' + port);
});

// Problem: EINE Funktion für ALLE Anfragen. Für /Hallo, /stationen und /messwerte
// müsstest du request.url und request.method selbst mit if prüfen.
// Genau das nimmt dir Express ab (Beispiel 4).

// ✏️ Probiere aus
// 1. Rufe http://localhost:3001/stationen?datum=14.12.2026 auf. Was steht im Terminal?
// 2. Ändere den Text in response.end(). Lade die Seite neu. Warum siehst du den alten Text?
//    (Antwort: Der laufende Server kennt die Änderung nicht. Strg + C und neu starten.)
