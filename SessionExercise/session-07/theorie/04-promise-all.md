# 4. Promise.all: mehrere Aufgaben gleichzeitig

**Vorlesung:** `11-JavaScript-Teil2.pdf`, Folien 23–25 · **Beispiel:** [05-promise-all.js](../beispiele/05-promise-all.js)

**Klausur:** In Aufgabe 3 (j) (6 P) steht `Promise.all` in der Zeile, in der **zwei** der vier Fehler stecken.

## Das Problem: await nacheinander kostet Zeit (Folien 23–24)

Teig kneten dauert 1 Sekunde, Belag schneiden 0,6 Sekunden. Die beiden Aufgaben hängen **nicht voneinander ab**.

```js
const teig = await kneteTeig();           // 1,0 s warten
const belag = await schneideBelag();      // erst DANACH starten: noch einmal 0,6 s
                                          // zusammen 1,6 s
```

Das zweite `await` beginnt erst, wenn das erste fertig ist. Die Zeiten **addieren** sich. Die Vorlesung warnt (Folie 23): Asynchrone Funktionen sollten trotzdem schnell sein.

## Die Lösung: beide starten, dann auf beide warten (Folie 25)

```js
const [teig, belag] = await Promise.all([kneteTeig(), schneideBelag()]);     // 1,0 s
```

So liest du die Zeile, von innen nach außen:

| Teil der Zeile | Was passiert |
| --- | --- |
| `kneteTeig()`, `schneideBelag()` | Beide Funktionen werden **sofort** aufgerufen. Jede gibt ein Promise zurück, beide Aufgaben laufen gleichzeitig. |
| `[ … , … ]` | Die beiden Promises stehen in **einem Array**. |
| `Promise.all( … )` | Macht aus dem Array **ein** neues Promise. Es ist erfüllt, wenn **alle** erfüllt sind. |
| `await` | Wartet auf dieses eine Promise und liefert seinen Wert: ein **Array mit den Ergebnissen**. |
| `const [teig, belag] =` | Zerlegt das Array: erstes Element in `teig`, zweites in `belag` (Destructuring). |

Die Gesamtzeit ist die Zeit der **längsten** Aufgabe, nicht die Summe.

## Vier Eigenschaften von Promise.all

1. **Es erwartet ein Array.** `Promise.all(a, b)` ohne eckige Klammern ist falsch.
2. **Es gibt ein Promise zurück**, kein Array. Die Ergebnisse bekommst du erst mit `await` (oder `then`).
3. **Die Ergebnisse stehen in der Reihenfolge des Arrays**, nicht in der Reihenfolge, in der die Aufgaben fertig werden. Im Beispiel ist der Belag zuerst fertig, trotzdem steht `'Teig'` an erster Stelle.
4. **Scheitert eine Aufgabe, wird das ganze Promise abgelehnt.** Dann springt der Code in den `catch`-Block.

Außerdem: Im Array dürfen auch **normale Werte** stehen, die keine Promises sind. Sie werden unverändert ins Ergebnis übernommen. `await Promise.all([1, 'zwei'])` liefert `[1, 'zwei']`.

## Destructuring: Die Position zählt, nicht der Name

```js
const [a, b] = ['Teig', 'Belag'];         // a = 'Teig', b = 'Belag'
```

Die erste Variable bekommt das erste Element, die zweite das zweite. Wie die Variablen **heißen**, spielt keine Rolle:

```js
const [belag, teig] = await Promise.all([kneteTeig(), schneideBelag()]);
// belag = 'Teig', teig = 'Belag'   ← vertauscht, ohne jede Fehlermeldung
```

Prüfe darum bei jeder solchen Zeile: Steht links dieselbe Reihenfolge wie rechts im Array?

## „Gleichzeitig“ heißt nicht „mehrere Threads“

Dein JavaScript-Code läuft weiter in **einem** Thread. Gleichzeitig läuft nur das **Warten**: Timer, Netzwerk und Dateien erledigen die Web APIs (im Browser) oder `libuv` (in Node.js) im Hintergrund. Das ist das Bild der Vorlesung aus Sitzung 6: Der König gibt zwei Dienern je einen Auftrag und wartet, bis beide berichtet haben.

## Mögliche Klausurfrage mit Musterantwort

Diese Frage stammt **nicht** aus deiner Klausur, sie ist im gleichen Stil formuliert.

> **Zwei voneinander unabhängige asynchrone Funktionen `a()` und `b()` brauchen jeweils 2 Sekunden. Wie lange dauert Variante 1, wie lange Variante 2? Begründen Sie.**
>
> ```js
> // Variante 1                         // Variante 2
> const x = await a();                  const [x, y] = await Promise.all([a(), b()]);
> const y = await b();
> ```

- **Variante 1: ca. 4 Sekunden.** `b()` wird erst aufgerufen, wenn das Promise von `a()` erfüllt ist. Die Aufgaben laufen **nacheinander**, die Zeiten addieren sich.
- **Variante 2: ca. 2 Sekunden.** Beide Funktionen werden sofort aufgerufen, beide Aufgaben laufen **gleichzeitig**. `Promise.all` liefert ein Promise, das erfüllt ist, sobald beide fertig sind.
- Das Ergebnis ist ein Array in der **Reihenfolge der Aufrufe**: `x` gehört zu `a()`, `y` zu `b()`.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| `const [teig, belag] = Promise.all([…])` | `await` fehlt. Ein Promise lässt sich nicht zerlegen: `TypeError: … is not iterable` | `const [teig, belag] = await Promise.all([…])` |
| `const [belag, teig] = await Promise.all([kneteTeig(), schneideBelag()])` | Reihenfolge vertauscht. **Keine** Fehlermeldung, aber falsche Werte | links dieselbe Reihenfolge wie im Array |
| `Promise.all(kneteTeig(), schneideBelag())` | Die eckigen Klammern fehlen | `Promise.all([kneteTeig(), schneideBelag()])` |
| `Promise.all([kneteTeig, schneideBelag])` | Ohne `()` werden die Funktionen **nicht aufgerufen**. Im Ergebnis stehen die Funktionen selbst | `Promise.all([kneteTeig(), schneideBelag()])` |
| „`Promise.all` führt die Funktionen in mehreren Threads aus“ | Es gibt nur einen Thread | „Die Aufgaben **warten** gleichzeitig“ |

## Bewusst kurz gehalten

`Promise.race`, `Promise.allSettled` und `Promise.any`: weitere Varianten, die in der Vorlesung nicht vorkommen.
