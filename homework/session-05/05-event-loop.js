// =====================================================
// Übung 5: Event Loop – Reihenfolge vorhersagen
// =====================================================
//
// Siehe event-loop.md und beispiele/07-event-loop.js
// (beide im Ordner sessionExercise/session-04/02-javascript-grundlagen).
//
// So gehst du vor:
//   1. Lies den Code einer Funktion. NICHT ausführen!
//   2. Trage deine Vorhersage in das passende Array ein, z. B. ['1', '3', '2'].
//   3. Erst dann testen. Bei einem Fehler: Schreibe als Kommentar darunter, WARUM
//      die Reihenfolge anders ist.
//
// Tests (im Ordner homework/session-05):
//   node tests/run-tests.js 5

// ---------------------------------------------------------------
// (a)
// ---------------------------------------------------------------
export function codeA() {
  console.log("1");
  setTimeout(() => console.log("2"), 0);
  console.log("3");
}

export const vorhersageA = ["1", "3", "2"]; // TODO

// ---------------------------------------------------------------
// (b)
// ---------------------------------------------------------------
export function codeB() {
  setTimeout(() => console.log("langsam"), 50);
  setTimeout(() => console.log("schnell"), 0);
  console.log("sofort");
}

console.log("sofort");
export const vorhersageB = ["sofort", "schnell", "langsam"]; // TODO

// ---------------------------------------------------------------
// (c)
// ---------------------------------------------------------------
export function codeC() {
  function sagHallo() {
    console.log("hallo");
    setTimeout(() => console.log("timeout in sagHallo"), 0);
    console.log("tschüss");
  }

  setTimeout(() => console.log("timeout oben"), 0);
  sagHallo();
  console.log("ende");
}

export const vorhersageC = ["hallo", "tschüss", "ende", "timeout oben", "timeout in sagHallo"]; // TODO

// ---------------------------------------------------------------
// (d)
// ---------------------------------------------------------------
export function codeD() {
  let zaehler = 0;
  setTimeout(() => {
    zaehler++;
    console.log(`im Timeout: ${zaehler}`);
  }, 0);
  zaehler = 10;
  console.log(`nach setTimeout: ${zaehler}`);
}

export const vorhersageD = ["nach setTimeout: 10", "im Timeout: 11"]; // TODO
