# 2. then und catch: das Ergebnis abholen

**Vorlesung:** `11-JavaScript-Teil2.pdf`, Folien 11–19 · **Beispiel:** [03-then-und-catch.js](../beispiele/03-then-und-catch.js)

**Klausur:** Eine `then`-Kette ist **Chaining**, wie in Aufgabe 3 (b) (3 P). In Sitzung 8 liest du mit so einer Kette die Antwort von `fetch`. Aufgaben vom Typ „Welche Ausgabe erzeugt der Code?“ sind hier gut möglich.

## then: „Wenn du erfüllt bist, rufe das auf“

```js
kneteTeig().then(function (teig) {
    console.log(teig);            // Teig
});
```

- `then` bekommt eine **Funktion**. Sie wird mit dem **Wert** aufgerufen, sobald das Promise erfüllt ist.
- Die Funktion läuft **nie sofort**, sondern immer später, auch wenn das Promise schon erfüllt ist. Der Code hinter dem `then` läuft zuerst.
- Meist schreibt man sie als Arrow-Funktion: `kneteTeig().then((teig) => console.log(teig))`.

## then gibt ein neues Promise zurück (Folie 16)

Darum kann man an ein `then` das nächste hängen. Das ist dasselbe Prinzip wie in Aufgabe 3 (b): Chaining funktioniert, weil jeder Aufruf wieder ein Objekt zurückgibt, an dem man die nächste Methode aufrufen kann. Bei Promises ist dieses Objekt ein neues Promise.

Was das **nächste** `then` bekommt, hängt davon ab, was die Funktion im `then` davor tut:

| Die Funktion im `then` … | Das nächste `then` bekommt … |
| --- | --- |
| gibt einen Wert zurück: `return wert` | `wert` |
| hat **kein** `return` | `undefined` |
| gibt ein **Promise** zurück | den Wert, mit dem dieses Promise erfüllt wird. Die Kette **wartet** darauf. |
| wirft einen Fehler: `throw fehler` | nichts. Die Kette springt zum nächsten `catch`. |

Das Beispiel der Vorlesung (Folien 17–18):

```js
readFilePromisified('bla.txt')
    .then((data) => {
        console.log('CONTENT:', data);
    })
    .then((data) => {
        console.log('2nd then', data);
    });
```

```text
CONTENT: This is the file contents!
2nd then undefined
```

Das erste `then` gibt nichts zurück, also kommt beim zweiten `undefined` an. Mit `return data` im ersten `then` bekommt das zweite den Inhalt der Datei. Merksatz der Vorlesung (Folie 18): **Ein `return` in einem `then` führt zu einem `resolve` auf den Rückgabewert.**

## Schritte nacheinander: Kette statt Verschachtelung (Folie 19)

Die dritte Zeile der Tabelle löst die Callback Hell. Gibt die Funktion im `then` ein Promise zurück, wartet die Kette, bis es erfüllt ist:

```js
// Callback Hell (Datei 1)                          // Promise-Kette
kneteTeig(function (teig) {                         kneteTeig()
    belegePizza(teig, function (pizza) {                .then((teig) => belegePizza(teig))
        backePizza(pizza, function (fertig) {           .then((pizza) => backePizza(pizza))
            console.log(fertig);                        .then((fertig) => console.log(fertig));
        });
    });
});
```

Beide Fassungen tun dasselbe. Die Kette steht **untereinander** statt ineinander, in der Reihenfolge, in der die Schritte ablaufen.

Achtung bei Arrow-Funktionen: `(teig) => belegePizza(teig)` gibt das Ergebnis **automatisch** zurück. Mit geschweiften Klammern brauchst du ein `return`: `(teig) => { return belegePizza(teig); }`.

## catch: ein Fehlerbehandler für die ganze Kette (Folie 15)

```js
kneteTeig()
    .then((teig) => belegePizza(teig))
    .then((pizza) => backePizza(pizza))
    .then((fertig) => console.log(fertig))
    .catch((fehler) => console.log('Fehler:', fehler));
```

- `catch` bekommt eine Funktion, die mit der **Begründung** aufgerufen wird, wenn ein Promise der Kette **abgelehnt** wird (`reject`) oder eine Funktion einen Fehler **wirft** (`throw`).
- Alle `then` zwischen der Fehlerstelle und dem `catch` werden **übersprungen**.
- **Ein `catch` reicht für alle Schritte** der Kette (Folie 15). Bei Callbacks müsstest du den Fehler in jedem Callback einzeln prüfen.

## Mögliche Klausurfragen mit Musterantwort

Diese Fragen stammen **nicht** aus deiner Klausur, sie sind im gleichen Stil formuliert.

> **Was versteht man unter der „Callback Hell“? Wie lösen Promises dieses Problem?**

**Teil 1: Callback Hell**

- Asynchrone Funktionen liefern ihr Ergebnis über eine **Callback-Funktion**. Sollen mehrere asynchrone Schritte nacheinander laufen, steht jeder Schritt im Callback des vorigen.
- Die Aufrufe sind dadurch **tief ineinander verschachtelt**. Der Code ist unübersichtlich und fehleranfällig, die Fehlerbehandlung steht in jedem Callback einzeln.

**Teil 2: Promises**

- Eine asynchrone Funktion gibt ein **Promise** zurück, einen Platzhalter für das spätere Ergebnis. Mit `then` hängt man die Funktion an, die das Ergebnis verarbeitet.
- `then` gibt wieder ein Promise zurück. Die Schritte lassen sich deshalb als **Kette** untereinander schreiben (Chaining) statt ineinander.
- Ein einziges `catch` am Ende behandelt die Fehler **aller** Schritte.
- Mit `async` und `await` wird der Code noch lesbarer (Datei 3).

> **Welche Ausgabe erzeugt der folgende Code? Begründen Sie.**
>
> ```js
> Promise.resolve(5)
>     .then((x) => x * 2)
>     .then((x) => { console.log(x); })
>     .then((x) => console.log(x));
> ```

- Ausgabe: `10`, danach `undefined`.
- Das erste `then` gibt `5 * 2 = 10` zurück, das zweite bekommt `10` und gibt es aus.
- Das zweite `then` hat **kein `return`**. Deshalb bekommt das dritte `undefined`.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| `.then((teig) => { belegePizza(teig); })` | Mit geschweiften Klammern gibt die Arrow-Funktion **nichts** zurück. Das nächste `then` bekommt `undefined` und wartet nicht. | `.then((teig) => belegePizza(teig))` oder `{ return belegePizza(teig); }` |
| `.then(console.log('fertig'))` | Das ist ein **Aufruf**: Er läuft sofort, `then` bekommt nur `undefined`. | `.then(() => console.log('fertig'))` |
| `const teig = kneteTeig().then((t) => t);` und in `teig` den Wert erwarten | `then` gibt ein **Promise** zurück, nicht den Wert. | Mit dem Wert **im** `then` weiterarbeiten, oder `await` (Datei 3) |
| `then` in `then` verschachteln | Das ist wieder die Callback Hell. | Das Promise zurückgeben und das nächste `then` **anhängen** |
| „`catch` fängt nur Fehler des letzten Schritts“ | Es fängt Fehler **aller** Schritte davor. | „Ein `catch` reicht für die ganze Kette“ |

## Bewusst kurz gehalten

`then` mit zwei Parametern (`then(beiErfolg, beiFehler)`) und `finally`. `then` und `catch` am Ende der Kette reichen.
