# 1. Vom Callback zum Promise

**Vorlesung:** `11-JavaScript-Teil2.pdf`, Folien 1–10, 13–15 · **Beispiele:** [01-callback-hell.js](../beispiele/01-callback-hell.js), [02-promise-erzeugen.js](../beispiele/02-promise-erzeugen.js)

**Klausur:** In Aufgabe 3 (j) (6 P) steckt einer der vier Fehler in der Zeile, die ein Promise erzeugt. Eine Theoriefrage („Was ist ein Promise?“) ist außerdem gut möglich.

## Das kennst du schon: Callbacks

Eine asynchrone Funktion wartet nicht. Du gibst ihr eine Funktion mit, die sie **später** aufruft: den Callback.

| Woher du es kennst | Aufruf | Wann läuft der Callback? |
| --- | --- | --- |
| Sitzung 4 | `setTimeout(callback, 1000)` | nach 1 Sekunde |
| Sitzung 6 | `fs.readFile(pfad, callback)` | wenn die Datei gelesen ist |
| Hausaufgabe 6 B | `sendeMeldung(gebiet, daten, function (antwort) { … })` | wenn der Server geantwortet hat |

Das Ergebnis gibt es **nur im Callback**. Darum stand in Hausaufgabe 6 B die Anzeige **im** Callback von `sendeMeldung` und nicht in der Zeile danach: Die Zeile danach läuft, bevor die Antwort da ist.

## Das Problem: die Callback Hell (Folien 2–3)

Sollen mehrere asynchrone Schritte **nacheinander** laufen, muss jeder Schritt im Callback des vorigen stehen:

```js
kneteTeig(function (teig) {
    belegePizza(teig, function (pizza) {
        backePizza(pizza, function (fertig) {
            console.log(fertig);
        });
    });
});
```

- Der Code wird mit jedem Schritt **tiefer verschachtelt** und rückt nach rechts.
- Der Ablauf ist **schwer zu lesen** und fehleranfällig.
- Die **Fehlerbehandlung** muss in jedem Callback einzeln stehen.

Das nennt man **Callback Hell**. Promises sind der Ausweg (Folie 3).

## Die Lösung: ein Promise (Folie 4)

> Ein Promise ist ein **Platzhalter** (Stellvertreter) für ein Ergebnis, das es erst **in der Zukunft** gibt.

Stell dir die Abholnummer in einer Pizzeria vor: Die Nummer bekommst du **sofort**, die Pizza **später**. Mit der Nummer in der Hand kannst du schon festlegen, was du tust, wenn die Pizza fertig ist. In Java heißt dasselbe Konzept `Future`.

Ein Promise ist immer in genau einem von **drei Zuständen** (Folie 5):

| Zustand | Bedeutung | Wie kommt es dorthin? |
| --- | --- | --- |
| **pending** | Startzustand: Es gibt noch kein Ergebnis. | direkt nach dem Erzeugen |
| **fulfilled** (erfüllt) | Erfolg: Der Platzhalter ist mit einem **Wert** gefüllt. | `resolve(wert)` |
| **rejected** (abgelehnt) | Misserfolg: Der Platzhalter ist mit einer **Fehlermeldung** gefüllt. | `reject(grund)` |

```text
                  resolve(wert)    ┌───────────┐
               ┌──────────────────▶│ fulfilled │ ──▶ then(…) wird aufgerufen
┌─────────┐    │                   └───────────┘
│ pending │ ───┤
└─────────┘    │  reject(grund)    ┌───────────┐
               └──────────────────▶│ rejected  │ ──▶ catch(…) wird aufgerufen
                                   └───────────┘
```

Der Zustand ändert sich **nur einmal**. Ein erfülltes Promise bleibt erfüllt, ein abgelehntes bleibt abgelehnt.

## Ein Promise erzeugen (Folien 5–6)

```js
const versprechen = new Promise(function (resolve, reject) {
    // Das ist der Executor. Er läuft SOFORT.
    setTimeout(function () {
        resolve('Teig');          // später: Erfolg, der Platzhalter bekommt den Wert 'Teig'
    }, 300);
});
```

- Ein Promise wird mit **`new Promise(executor)`** erzeugt.
- Der **Executor** ist eine **Funktion** mit zwei Parametern: `resolve` und `reject`. Beide sind selbst Funktionen, JavaScript übergibt sie dir.
- Der Executor wird **sofort und synchron** ausgeführt (Folie 6). Dort startest du die asynchrone Arbeit.
- Wenn die Arbeit fertig ist, rufst du **`resolve(wert)`** auf. Geht sie schief, rufst du **`reject(grund)`** auf.

Mit Arrow-Funktion ist es dasselbe, nur kürzer:

```js
const versprechen = new Promise((resolve) => resolve('Teig'));
```

Ist der Wert schon da, gibt es eine **Kurzform** ohne Executor (Folie 15):

```js
const erfuellt = Promise.resolve('Teig');             // ein Promise, das bereits erfüllt ist
const abgelehnt = Promise.reject('Kein Mehl');        // ein Promise, das bereits abgelehnt ist
```

## Das Ergebnis abholen (Folien 7–11)

Im Promise selbst steckt der Wert, aber du kommst nicht direkt heran. `console.log(versprechen)` zeigt nur `Promise { <pending> }`. Du **hängst eine Funktion an**, die mit dem Wert aufgerufen wird:

```js
versprechen.then(function (wert) {
    console.log(wert);            // Teig
});
```

Ohne `then` wird der Wert **nie verarbeitet** (Folie 10). Mehr dazu in [02-then-und-catch.md](02-then-und-catch.md).

## Vom Callback zum Promise (Folien 13–14)

Asynchrone Funktionen haben heute **keinen Callback-Parameter** mehr. Sie geben **sofort ein Promise zurück** und erfüllen es später.

| | Mit Callback | Mit Promise |
| --- | --- | --- |
| Die Funktion | `function kneteTeig(wennFertig) { … wennFertig('Teig') … }` | `function kneteTeig() { return new Promise(…) }` |
| Der Aufruf | `kneteTeig(function (teig) { … })` | `kneteTeig().then(function (teig) { … })` |
| Rückgabewert | nichts (`undefined`) | ein **Promise** |

Das Beispiel der Vorlesung: `fs.readFile` (Sitzung 6) in ein Promise verpackt.

```js
function readFilePromisified(filePath) {
    return new Promise((resolve, reject) => {
        fs.readFile(filePath, 'utf8', (err, data) => {
            if (err) {
                reject(err);      // Misserfolg: z. B. Datei nicht gefunden
            } else {
                resolve(data);    // Erfolg: der Inhalt der Datei
            }
        });
    });
}

readFilePromisified('bla.txt')
    .then((data) => console.log('CONTENT:', data))
    .catch((err) => console.log('ERROR:', err));
```

## Mögliche Klausurfrage mit Musterantwort

Diese Frage stammt **nicht** aus deiner Klausur, sie ist im gleichen Stil formuliert.

> **Was ist ein Promise? Welche Zustände kann es annehmen, und wie wird es erzeugt?**

Die Frage hat **drei Teile**. Jeder Teil braucht eine eigene Antwort.

**Teil 1: Was ist ein Promise?**

- Ein Promise ist ein **Platzhalter** (Stellvertreter) für das Ergebnis einer **asynchronen** Operation, das erst in der Zukunft vorliegt.
- Die Funktion gibt das Promise **sofort** zurück. Das Ergebnis holt man später mit `then` (Erfolg) und `catch` (Fehler) ab, oder mit `await`.

**Teil 2: Zustände**

- **pending:** Startzustand, es gibt noch kein Ergebnis.
- **fulfilled:** Die Operation war erfolgreich, der Platzhalter ist mit einem Wert gefüllt.
- **rejected:** Die Operation ist fehlgeschlagen, der Platzhalter ist mit einer Fehlermeldung gefüllt.
- Der Zustand wechselt nur **einmal**, von pending nach fulfilled oder rejected.

**Teil 3: Erzeugen**

- Mit `new Promise(executor)`. Der Executor ist eine Funktion mit den Parametern `resolve` und `reject`, sie wird sofort ausgeführt.
- `resolve(wert)` erfüllt das Promise, `reject(grund)` lehnt es ab.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| `new Promise('Pizza')` | `new Promise` erwartet eine **Funktion** (den Executor). Fehlermeldung: `Promise resolver Pizza is not a function` | `new Promise((resolve) => resolve('Pizza'))` oder `Promise.resolve('Pizza')` |
| `console.log(kneteTeig())` und den Teig erwarten | Die Funktion gibt den **Platzhalter** zurück: `Promise { <pending> }` | `kneteTeig().then((teig) => console.log(teig))` |
| `return 'Teig'` im Executor | Ein `return` im Executor erfüllt das Promise **nicht**, es bleibt für immer pending | `resolve('Teig')` |
| `resolve` wird nie aufgerufen | Das Promise bleibt pending, `then` läuft nie | In jedem Zweig `resolve` oder `reject` aufrufen |
| „Ein Promise führt den Code in einem eigenen Thread aus“ | JavaScript bleibt **single-threaded**. Gewartet wird im Hintergrund (Web APIs, in Node.js `libuv`), wie beim Callback | „Ein Promise ist ein Platzhalter für ein späteres Ergebnis“ |

## Bewusst kurz gehalten

„Thenables“ (Folie 6) und die genaue Reihenfolge, in der `then`-Funktionen ausgeführt werden (Folie 9). Die Reihenfolge kommt in [05-reihenfolge.md](05-reihenfolge.md).
