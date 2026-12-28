// =====================================================
// Gesamtübung, Schritt 5: die Verbindung zum Backend (GEGEBEN, nicht ändern)
// =====================================================
//
// In der Klausur schickst du den Datensatz mit fetch an das Backend. fetch schreiben wir in
// Sitzung 8 selbst. Bis dahin benutzt du diese fertige Funktion:
//
//   sendeMeldung('winterberg', { datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 }, function (antwort) {
//       // Dieser Callback läuft SPÄTER, wenn die Antwort des Servers da ist.
//       // antwort ist der Datensatz, den dein Backend zurückschickt, als Objekt.
//   });
//
// Sie schickt  POST /skigebiete/winterberg  mit den Daten als JSON im Body, also genau die
// erste Schnittstelle aus Schritt 4.

export function sendeMeldung(gebiet, daten, wennFertig) {
    fetch('/skigebiete/' + encodeURIComponent(gebiet), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(daten),
    })
        .then((antwort) => antwort.json())
        .then(wennFertig);
}
