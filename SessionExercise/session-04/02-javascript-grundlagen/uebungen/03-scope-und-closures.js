// =====================================================
// Übung 3: Scope und Closures
// =====================================================
//
// Siehe beispiele/05-funktionen-scope-closures.js (5.3 und 5.5).
//
// Tests (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node tests/run-tests.js 3

/**
 * (a) Liefert eine Zähler-FUNKTION. Jeder Aufruf der Zähler-Funktion erhöht den
 * Stand um 1 und gibt ihn zurück. Der Zähler beginnt bei `start`.
 *
 *   const zaehler = zaehlerErstellen(10);
 *   zaehler();   // 11
 *   zaehler();   // 12
 *
 * Zwei Zähler aus zwei Aufrufen von zaehlerErstellen() sind unabhängig voneinander.
 */
export function zaehlerErstellen(start) {
    // TODO: Variable für den Stand anlegen und eine Funktion zurückgeben
    return null;
}

/**
 * (b) Fehler finden: Diese Funktion soll ein Array mit drei Funktionen liefern.
 * Die erste soll 0 zurückgeben, die zweite 1, die dritte 2.
 * Sie liefert aber dreimal 3. Korrigiere sie mit EINEM Wort und erkläre in
 * einem Kommentar, warum es vorher falsch war.
 */
export function funktionenListe() {
    const liste = [];
    for (var i = 0; i < 3; i++) {
        liste.push(function () {
            return i;
        });
    }
    return liste;
}

/**
 * (c) Das Klausur-Muster aus PHP, jetzt in JavaScript.
 * Schreibe in `ergebnis` den Aufruf, der die Sekundärfarbe von 'rot' und 'gelb' ermittelt.
 * (Nicht den Wert direkt hinschreiben, sondern farbmischung aufrufen.)
 */
export const farbmischung = function () {
    const sekundaerfarben = {
        rot: { blau: 'violett', gelb: 'orange' },
        blau: { rot: 'violett', gelb: 'grün' },
        gelb: { blau: 'grün', rot: 'orange' },
    };
    return function (farbe1, farbe2) {
        return sekundaerfarben[farbe1][farbe2];
    };
};

// TODO (c):
export const ergebnis = null;
