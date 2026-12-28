# 3. async und await

**Vorlesung:** `11-JavaScript-Teil2.pdf`, Folien 20–22, 26–29 · **Beispiel:** [04-async-await.js](../beispiele/04-async-await.js)

**Klausur:** In Aufgabe 3 (j) (6 P) hängen **zwei** der vier Fehler an `async` und `await`. In deiner Klausur stand als Antwort sinngemäß: „await und Promise würde ich nicht verwenden, da man ja das Blockieren haben will.“ Genau das klärt diese Datei: **`await` blockiert nicht.**

## Dieselbe Kette, anders geschrieben

`async` und `await` sind eine andere **Schreibweise** für Promises und `then`. Es kommt nichts Neues hinzu, der Code wird nur lesbarer (Folie 20).

```js
// mit then (Datei 2)                               // mit async und await
function pizzaBacken() {                            async function pizzaBacken() {
    return kneteTeig()                                  const teig = await kneteTeig();
        .then((teig) => belegePizza(teig))              const pizza = await belegePizza(teig);
        .then((pizza) => backePizza(pizza))             const fertig = await backePizza(pizza);
        .then((fertig) => console.log(fertig));         console.log(fertig);
}                                                   }
```

Rechts liest sich der Code wie normaler Code von oben nach unten. Er bleibt aber **asynchron**.

## Was die beiden Wörter bedeuten (Folien 21–22)

| Schlüsselwort | Wo steht es? | Was bewirkt es? |
| --- | --- | --- |
| **`async`** | vor `function` (oder vor einer Arrow-Funktion) | Die Funktion gibt **immer ein Promise** zurück. In ihr ist `await` erlaubt. |
| **`await`** | vor einem Promise | Die Funktion macht an dieser Stelle **Pause**, bis das Promise erfüllt ist, und liefert dann den **Wert**. |

## Regel 1: await steht nur in einer async-Funktion

```js
function pizzaBacken() {
    const teig = await kneteTeig();       // ❌ SyntaxError: Das Programm startet gar nicht.
}
```

Richtig ist `async function pizzaBacken() { … }`. Steht in einer Funktion ein `await`, **muss** vor ihr `async` stehen (Folie 21).

Die einzige Ausnahme: ganz oben in einem **ES-Modul**, außerhalb jeder Funktion („Top-Level await“). Das geht in Node.js ab Version 14.8 und in modernen Browsern (Folien 21, 26). Unsere Beispiele nutzen das in den letzten Zeilen.

## Regel 2: Eine async-Funktion gibt immer ein Promise zurück

```js
async function gibZahl() {
    return 42;                    // entspricht: return Promise.resolve(42)
}

const a = gibZahl();              // a ist ein Promise: Promise { 42 }
const b = await gibZahl();        // b ist 42
```

| In der `async`-Funktion | Entspricht (Folie 22) | Das Promise ist dann |
| --- | --- | --- |
| `return x` | `return Promise.resolve(x)` | erfüllt mit `x` |
| `throw e` | `return Promise.reject(e)` | abgelehnt mit `e` |

Wer eine `async`-Funktion aufruft, bekommt also **nie direkt den Wert**. Er braucht selbst wieder `await` (oder `then`).

## Regel 3: Ohne await bekommst du das Promise, nicht den Wert

```js
const teig = kneteTeig();                 // await vergessen
console.log(teig + ' ist fertig');        // [object Promise] ist fertig
```

Es gibt **keine Fehlermeldung**. In der Variable steckt nur der Platzhalter. Das gilt für jede Funktion, die ein Promise zurückgibt: eigene `async`-Funktionen, `Promise.all` (Datei 4), `fetch` und `response.json()` (Datei 6).

## await blockiert nicht (Folien 22, 26–28)

`await` hält nur **die eine Funktion** an, in der es steht. Der Call Stack wird frei, und der Rest des Programms läuft weiter. Die Vorlesung sagt es so (Folie 26):

> `await` ist faktisch eine Schreibweise für ein `then()`. Alles, was hinter `await` steht, kommt in den `then`-Block. Damit wird der Thread **nicht blockiert**.

```js
async function bar() {                    // bedeutet dasselbe wie:
    const result = await foo();           function bar() {
    console.log(result);                      return foo().then((result) => {
}                                                 console.log(result);
                                              });
                                          }
```

Das Beispiel der Vorlesung (Folie 27):

```js
async function foo() {
    console.log('Hi,');
    return 1;
}

async function bar() {
    const result = await foo();
    console.log(result);
}

bar();
console.log('Volker,');
```

```text
Hi,
Volker,
1
```

1. `bar()` ruft `foo()` auf: `Hi,` wird ausgegeben. `foo` gibt ein erfülltes Promise zurück.
2. `await` in `bar`: Die Funktion `bar` macht Pause. Ihr Rest kommt in die Warteschlange.
3. Der Code hinter `bar()` läuft **sofort** weiter: `Volker,`.
4. Der Call Stack ist leer. Der Rest von `bar` läuft: `1`.

Würde `await` blockieren, käme `1` vor `Volker,`.

| | Blockieren (z. B. `readFileSync`, lange Schleife) | `await` |
| --- | --- | --- |
| Wer wartet? | der **einzige Thread**, also das ganze Programm | nur **diese eine Funktion** |
| Was passiert in der Zeit? | nichts: keine Klicks, keine Timer, keine anderen Anfragen | Der übrige Code und die Event Loop laufen weiter |
| Erlaubt? | **Nein** („Never block the Event Loop“) | **Ja** |

## Fehler behandeln: try und catch (Folie 21)

Wird das Promise **abgelehnt**, wirft `await` an dieser Stelle einen Fehler. Was bei der Kette das `.catch` ist, ist hier der `catch`-Block:

```js
async function pizzaBacken() {
    try {
        const teig = await kneteTeig();
        const pizza = await belegePizza(teig);
        console.log(pizza);
    } catch (fehler) {
        console.log('Fehler:', fehler);
    }
}
```

## Mögliche Klausurfrage mit Musterantwort

Diese Frage stammt **nicht** aus deiner Klausur, sie ist im gleichen Stil formuliert.

> **Was bewirken die Schlüsselwörter `async` und `await`? Wird der Thread durch `await` blockiert? Begründen Sie.**

**Teil 1: `async`**

- `async` steht vor einer Funktion. Die Funktion gibt dann **immer ein Promise** zurück: `return x` erfüllt es mit `x`, ein geworfener Fehler lehnt es ab.
- Nur in einer `async`-Funktion darf `await` verwendet werden (Ausnahme: Top-Level `await` in ES-Modulen).

**Teil 2: `await`**

- `await` steht vor einem Promise. Die Funktion wird an dieser Stelle **angehalten**, bis das Promise erfüllt ist, und `await` liefert dessen **Wert**.
- Wird das Promise abgelehnt, wirft `await` einen Fehler, den man mit `try`/`catch` behandelt.

**Teil 3: Blockiert `await`?**

- **Nein.** `await` ist eine andere Schreibweise für `then`: Der Code hinter dem `await` wird als Callback in die Warteschlange (Job Queue) gelegt.
- Angehalten wird nur die `async`-Funktion selbst. Der Call Stack wird frei, der aufrufende Code und die Event Loop laufen weiter.
- Der Rest der Funktion läuft erst, wenn das Promise erfüllt und der Call Stack leer ist.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| „Mit `await` blockiert man, bis das Ergebnis da ist“ (deine Klausur) | Nur die Funktion macht Pause, der Thread arbeitet weiter | „`await` ist eine Schreibweise für `then` und blockiert nicht“ |
| `function f() { … await g() … }` | `await` ohne `async`: SyntaxError | `async function f() { … }` |
| `const teig = kneteTeig();` | `await` fehlt: In `teig` steht das Promise | `const teig = await kneteTeig();` |
| `const pizza = pizzaBacken();` bei einer `async`-Funktion | Auch das ist ein Promise, selbst wenn die Funktion `return 'Pizza'` schreibt | `const pizza = await pizzaBacken();` |
| „`async` startet die Funktion in einem eigenen Thread“ | JavaScript bleibt single-threaded | „`async` heißt: gibt ein Promise zurück, `await` ist erlaubt“ |
| `.catch` vergessen und kein `try`/`catch` | Ein abgelehntes Promise bleibt unbehandelt, Node.js bricht mit einer Fehlermeldung ab | `try { await … } catch (fehler) { … }` |

## Bewusst kurz gehalten

Die Schreibweise `(async () => { … })()` aus Folie 26: eine `async`-Funktion ohne Namen, die sofort aufgerufen wird. So konnte man `await` benutzen, bevor es Top-Level `await` gab. Erkennen reicht.
