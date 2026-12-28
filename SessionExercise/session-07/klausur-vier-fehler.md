# Die Fehlersuche: vier Fehler in Code mit Promises

**Klausur:** Aufgabe 3 (j), **6 Punkte**. In deiner Klausur waren es 1 von 6.

> Finden Sie die **vier Fehler** im Code. Geben Sie den zugehörigen Lösungsvorschlag inkl. Zeilennummer an.

Gegeben waren eine kurze Geschichte (zwei Leute arbeiten gleichzeitig, danach wird alles zusammengesetzt), ein Programm mit Zeilennummern und die gewünschte Ausgabe.

Wir üben das Muster hier an einem **anderen Beispiel**. Die Originalaufgabe löst du in der Übungssitzung selbst, auf Papier.

## Das Übungsbeispiel: Pizza

> Sie wollen mit einem Freund Pizza backen. Dabei kneten Sie den Teig, während Ihr Freund den Belag schneidet. Anschließend wird die Pizza belegt. Gegeben ist folgender Code:

```text
 1  function kneteTeig() {
 2      const teig = "Teig"
 3      console.log(teig + " geknetet.")
 4      return teig
 5  }
 6
 7  function schneideBelag() {
 8      const belag = "Belag"
 9      console.log(belag + " geschnitten.")
10      return belag
11  }
12
13  function belegePizza(teig, belag) {
14      const pizza = "Pizza"
15      console.log(belag + " auf " + teig + " verteilt.")
16      return new Promise(pizza)
17  }
18
19  function pizzaBacken() {
20      const [belag, teig] = Promise.all([kneteTeig(), schneideBelag()])
21      const pizza = await belegePizza(teig, belag)
22      console.log(pizza + " fertig.")
23  }
24
25  pizzaBacken()
```

> Die Ausgabe soll wie folgt aussehen (Hinweis: Die ersten beiden Ausgaben könnten auch vertauscht sein):
>
> ```text
> Teig geknetet.
> Belag geschnitten.
> Belag auf Teig verteilt.
> Pizza fertig.
> ```
>
> Finden Sie die vier Fehler im Code. Geben Sie den zugehörigen Lösungsvorschlag inkl. Zeilennummer an.

## Schritt 0: Lies, was der Code tun soll

Bevor du Fehler suchst, musst du wissen, was richtig wäre. Das steht in der Aufgabe:

| In der Aufgabe steht | Das bedeutet für den Code |
| --- | --- |
| „… **während** Ihr Freund …“ | Zwei Aufgaben laufen **gleichzeitig**: `Promise.all` |
| „**Anschließend** wird …“ | Der nächste Schritt **wartet** auf das Ergebnis: `await` |
| „Die ersten beiden Ausgaben könnten auch vertauscht sein“ | Bestätigt: Die ersten beiden Aufgaben sind **unabhängig** voneinander |
| die gewünschte Ausgabe | Jede Zeile gehört zu einem `console.log`. Sie zeigt, **welcher Wert in welcher Variable** stecken muss |

Die dritte Ausgabezeile heißt `Belag auf Teig verteilt.` Sie kommt aus Zeile 15: `belag + " auf " + teig`. Also muss in `belag` der Text `Belag` stehen und in `teig` der Text `Teig`.

## Die fünf Prüfungen

Geh den Code mit diesen fünf Fragen durch. Jede findet einen typischen Fehler.

| Nr. | Markiere im Code … | Frage |
| --- | --- | --- |
| 1 | jedes `await` | Steht vor der **Funktion**, in der es steht, ein `async`? |
| 2 | jedes `new Promise(…)` | Steht in der Klammer eine **Funktion**, die `resolve` aufruft? |
| 3 | jeden Aufruf, der ein Promise liefert: `Promise.all(…)`, eine `async`-Funktion, eine Funktion mit `return new Promise(…)` | Steht ein `await` davor (oder ein `then` dahinter)? |
| 4 | jedes `Promise.all` | Stehen die Aufrufe in **eckigen Klammern**? Hat die linke Seite **dieselbe Reihenfolge** wie das Array? |
| 5 | die gewünschte Ausgabe | Passt jede Zeile zu ihrem `console.log`, mit den richtigen Werten in den Variablen? |

## Die vier Fehler im Beispiel

**Prüfung 1 → Zeile 19.** In Zeile 21 steht ein `await`. Es steht in der Funktion `pizzaBacken`, und vor der steht kein `async`.

**Prüfung 2 → Zeile 16.** `new Promise(pizza)`: `pizza` ist der Text `"Pizza"`, keine Funktion. `new Promise` braucht einen Executor, der `resolve` aufruft.

**Prüfung 3 → Zeile 20.** `Promise.all(…)` gibt ein Promise zurück. Davor fehlt das `await`. Ein Promise lässt sich nicht in zwei Variablen zerlegen. (Zeile 21 ist in Ordnung: `belegePizza` liefert ein Promise, und das `await` steht davor.)

**Prüfungen 4 und 5 → Zeile 20.** Links steht `[belag, teig]`, im Array steht `[kneteTeig(), schneideBelag()]`. Die erste Variable bekommt das erste Ergebnis: In `belag` landet `"Teig"`. Die Ausgabe wäre `Teig auf Belag verteilt.` statt `Belag auf Teig verteilt.`

Zeile 20 enthält **zwei** Fehler. Hör nicht auf zu suchen, nur weil du in einer Zeile schon einen gefunden hast.

## So schreibst du die Antwort

Für jeden Fehler: **Zeilennummer**, ein Satz zur **Ursache**, die **ganze korrigierte Zeile**.

| Zeile | Fehler | Lösungsvorschlag |
| --- | --- | --- |
| 16 | `new Promise` erwartet eine Funktion (Executor), nicht den Wert. | `return new Promise((resolve) => resolve(pizza))` |
| 19 | In der Funktion wird `await` verwendet, also muss sie `async` sein. | `async function pizzaBacken() {` |
| 20 | `Promise.all` gibt ein Promise zurück, das `await` fehlt. | `const [teig, belag] = await Promise.all([kneteTeig(), schneideBelag()])` |
| 20 | Die Reihenfolge der Variablen passt nicht zur Reihenfolge im Array, `teig` und `belag` sind vertauscht. | (siehe die Zeile darüber: `[teig, belag]`) |

Auch richtig wären: in Zeile 16 `return Promise.resolve(pizza)`, und für die Reihenfolge statt der linken Seite das Array zu tauschen (`[schneideBelag(), kneteTeig()]`).

Die Verteilung der 6 Punkte kennen wir nicht. Schreib darum zu jedem Fehler **beides** hin: wo er steht und wie es richtig heißt.

## Die richtige Fassung

```text
13  function belegePizza(teig, belag) {
14      const pizza = "Pizza"
15      console.log(belag + " auf " + teig + " verteilt.")
16      return new Promise((resolve) => resolve(pizza))
17  }
18
19  async function pizzaBacken() {
20      const [teig, belag] = await Promise.all([kneteTeig(), schneideBelag()])
21      const pizza = await belegePizza(teig, belag)
22      console.log(pizza + " fertig.")
23  }
```

Lauffähig in [beispiele/07-klausur-muster.js](beispiele/07-klausur-muster.js). Dort kannst du die Fehler einzeln wieder einbauen.

## Was Node.js zu den Fehlern sagt

In der Klausur hast du keinen Rechner. Zum Lernen hilft es trotzdem zu wissen, wie sich jeder Fehler zeigt:

| Fehler | Was beim Starten passiert |
| --- | --- |
| `async` fehlt (Zeile 19) | `SyntaxError: Unexpected reserved word`, die Meldung zeigt auf das `await`. Das Programm **startet gar nicht**, es gibt keine einzige Ausgabe. |
| `await` fehlt vor `Promise.all` (Zeile 20) | Die ersten beiden Ausgaben erscheinen, dann `TypeError: object is not iterable`. |
| Reihenfolge vertauscht (Zeile 20) | **Keine Fehlermeldung.** Die dritte Ausgabe lautet `Teig auf Belag verteilt.` |
| `new Promise(pizza)` (Zeile 16) | Die ersten drei Ausgaben erscheinen, dann `TypeError: Promise resolver Pizza is not a function`. |

Der dritte Fehler ist der gefährlichste: Ihn findest du nur, wenn du die gewünschte Ausgabe mit dem Code vergleichst (Prüfung 5).

## Weitere Fehler, die in so einer Aufgabe stecken können

Die nächste Klausur hat andere Fehler. Diese gehören zum selben Thema:

| ❌ Im Code steht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| `const pizza = belegePizza(teig, belag)` | `await` fehlt vor einer Funktion, die ein Promise liefert. Ausgabe: `[object Promise] fertig.` | `const pizza = await belegePizza(teig, belag)` |
| `Promise.all(kneteTeig(), schneideBelag())` | Die eckigen Klammern fehlen | `Promise.all([kneteTeig(), schneideBelag()])` |
| `Promise.all([kneteTeig, schneideBelag])` | Ohne `()` werden die Funktionen nicht aufgerufen | `Promise.all([kneteTeig(), schneideBelag()])` |
| `new Promise((resolve) => pizza)` | `resolve` wird nie aufgerufen, das Promise bleibt pending, die letzte Ausgabe erscheint nie | `new Promise((resolve) => resolve(pizza))` |
| `belegePizza(belag, teig)` | Parameter in falscher Reihenfolge, die Ausgabe ist verdreht | `belegePizza(teig, belag)` |
| `.then(console.log(pizza))` | Ein Aufruf statt einer Funktion | `.then((pizza) => console.log(pizza))` |
| `.then((teig) => { belegePizza(teig) })` | `return` fehlt, das nächste `then` bekommt `undefined` | `.then((teig) => belegePizza(teig))` |

**Keine** Fehler sind:

- fehlende Semikolons und doppelte Anführungszeichen. Die Klausur schreibt den Code so.
- dass `kneteTeig` und `schneideBelag` kein Promise zurückgeben. `Promise.all` nimmt auch normale Werte an.
- dass `pizzaBacken()` in Zeile 25 ohne `await` aufgerufen wird. Mit dem Ergebnis wird dort nichts mehr gemacht.

## Auf Papier: Tipps

- Lies **zuerst** die Geschichte und die gewünschte Ausgabe, dann den Code.
- Markiere jedes `await`, jedes `new Promise` und jedes `Promise.all`. Mehr Stellen musst du für die Prüfungen 1 bis 4 nicht ansehen.
- Zähle mit: Gesucht sind **vier**. Hast du erst drei, such weiter, auch in Zeilen, in denen du schon etwas gefunden hast.
- 6 Punkte sind etwa 6 Minuten.
