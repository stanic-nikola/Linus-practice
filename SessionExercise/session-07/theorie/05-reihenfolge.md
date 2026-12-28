# 5. Reihenfolge: Job Queue und Task Queue

**Vorlesung:** `11-JavaScript-Teil2.pdf`, Folien 4, 9, 22, 27, 30–31 · **Beispiel:** [06-reihenfolge.js](../beispiele/06-reihenfolge.js)

**Klausur:** Das baut auf Aufgabe 3 (a) auf (Ausführungsmodell und Event Loop, 7 P, [event-loop.md](../../../SessionExercise/session-04/02-javascript-grundlagen/event-loop.md) aus Sitzung 4). Aufgaben vom Typ „Welche Ausgabe erzeugt der Code?“ mischen gern `setTimeout`, `then` und `await`.

## Aus einer Queue werden zwei

In Sitzung 4 gab es **eine** Queue. Genau genommen gibt es zwei (Folien 4 und 9):

| | **Task Queue** (Event Queue, „Macrotasks“) | **Job Queue** (Microtask Queue) |
| --- | --- | --- |
| Was kommt hinein? | Callbacks von `setTimeout`, Klicks, Netzwerk-Ereignisse | Funktionen aus `then` und `catch`, der **Rest einer Funktion hinter `await`** |
| Wann wird sie abgearbeitet? | **ein** Task, dann wieder die Job Queue | **vollständig**, sobald der Call Stack leer ist |

```text
            ┌───────────────┐        ┌──────────────────────────┐
  Code ───▶ │  Call Stack   │ ─────▶ │ Web APIs / libuv         │
            │  (1 Thread)   │        │ Timer, Klick, Netzwerk   │
            └───────▲───────┘        └────────────┬─────────────┘
                    │                             │ wenn fertig
            ┌───────┴───────┐   2.   ┌────────────▼─────────────┐
            │  Event Loop   │ ◀───── │ Task Queue: setTimeout … │
            │               │        └──────────────────────────┘
            │               │   1.   ┌──────────────────────────┐
            │               │ ◀───── │ Job Queue: then, await   │
            └───────────────┘        └──────────────────────────┘
```

## Die Regel in drei Schritten

1. **Erst der ganze synchrone Code**, bis der Call Stack leer ist.
2. **Dann alle Jobs** aus der Job Queue, auch solche, die dabei neu hinzukommen.
3. **Dann ein Task** aus der Task Queue. Danach wieder Schritt 2.

Daraus folgt der Merksatz der Vorlesung (Folie 30): **Promises sind schneller als Timeouts.**

```js
console.log('A');
setTimeout(() => console.log('B'), 0);
Promise.resolve().then(() => console.log('C'));
console.log('D');
```

```text
A
D
C      ← Job Queue: vor dem Timeout, obwohl der Timeout zuerst angelegt wurde
B      ← Task Queue
```

## Was läuft synchron, was später?

| Code | Wann läuft er? |
| --- | --- |
| normaler Code, `console.log` | **sofort** (synchron) |
| der **Executor** in `new Promise(executor)` | **sofort** (synchron) |
| eine `async`-Funktion **bis zum ersten `await`** | **sofort** (synchron), wie eine normale Funktion |
| die Funktion in `then` oder `catch` | **später**, über die Job Queue. Auch dann, wenn das Promise schon erfüllt ist. |
| der Code **hinter** einem `await` | **später**, über die Job Queue |
| der Callback von `setTimeout`, auch mit 0 ms | **später**, über die Task Queue, also nach allen Jobs |

## Das Beispiel der Vorlesung (Folie 31)

```js
async function foo() {
    setTimeout(() => console.log('Timed out'), 0);
    await Promise.resolve().then(() => console.log('Resolved'));
    console.log('Wird ausgeführt');
}

foo();
console.log('Hello');
```

| Schritt | Was passiert | Ausgabe | Job Queue | Task Queue |
| --- | --- | --- | --- | --- |
| 1 | `foo()` startet synchron. `setTimeout` gibt den Callback an den Timer ab. | | | `Timed out` |
| 2 | `Promise.resolve().then(…)`: Das Promise ist schon erfüllt, die `then`-Funktion kommt in die Job Queue. | | `Resolved` | `Timed out` |
| 3 | `await`: `foo` macht Pause. Zurück zum Aufrufer. | | `Resolved` | `Timed out` |
| 4 | `console.log('Hello')` läuft synchron. Der Call Stack ist leer. | `Hello` | `Resolved` | `Timed out` |
| 5 | Job: die `then`-Funktion. Danach ist das Promise erfüllt, auf das `foo` wartet: Der Rest von `foo` kommt in die Job Queue. | `Resolved` | Rest von `foo` | `Timed out` |
| 6 | Job: der Rest von `foo`. | `Wird ausgeführt` | | `Timed out` |
| 7 | Die Job Queue ist leer. Jetzt ein Task. | `Timed out` | | |

## So gehst du bei „Ausgabe vorhersagen“ vor

Lege auf dem Papier drei Spalten an: **Ausgabe**, **Job Queue**, **Task Queue**.

1. Geh den Code **von oben nach unten** durch. Jedes synchrone `console.log` schreibst du in die Spalte Ausgabe.
2. Bei `setTimeout`: Schreib den Callback in die Spalte **Task Queue**.
3. Bei `then`: Schreib die Funktion in die Spalte **Job Queue** (wenn das Promise schon erfüllt ist).
4. Bei `await`: Die Funktion macht Pause. Mach beim **Aufrufer** weiter. Der Rest der Funktion kommt in die Job Queue, sobald das Promise erfüllt ist.
5. Ist der synchrone Code zu Ende: Arbeite die **Job Queue** von oben nach unten ab, dann **einen** Eintrag der Task Queue, dann wieder die Job Queue.

## Ergänzung für Aufgabe 3 (a)

Deine Musterantwort aus Sitzung 4 bleibt richtig. Wenn nach Promises gefragt ist oder Platz bleibt, ergänze einen Satz:

- Es gibt zwei Warteschlangen. Callbacks von Promises (`then`, `await`) kommen in die **Job Queue** (Microtasks). Sie wird vollständig abgearbeitet, sobald der Call Stack leer ist, also **vor** dem nächsten Task aus der Task Queue (Timer, Events).

Am dritten Teil der Antwort ändert sich nichts: Es bleibt bei **einem Thread**, also gibt es keine Race Conditions durch gleichzeitigen Zugriff.

## Mögliche Klausurfrage mit Musterantwort

Diese Frage stammt **nicht** aus deiner Klausur, sie ist im gleichen Stil formuliert.

> **Welche Ausgabe erzeugt der folgende Code? Begründen Sie die Reihenfolge.**
>
> ```js
> async function zeige() {
>     console.log('2');
>     await null;
>     console.log('3');
> }
>
> setTimeout(() => console.log('1'), 0);
> zeige();
> Promise.resolve().then(() => console.log('4'));
> console.log('5');
> ```

- Ausgabe: `2`, `5`, `3`, `4`, `1`.
- `2` und `5` sind **synchron**: Eine `async`-Funktion läuft bis zum ersten `await` wie eine normale Funktion, danach geht es beim Aufrufer weiter.
- `3` und `4` kommen aus der **Job Queue**, in der Reihenfolge, in der sie eingereiht wurden: erst der Rest von `zeige`, dann die `then`-Funktion.
- `1` kommt aus der **Task Queue**. Sie ist erst dran, wenn die Job Queue leer ist, obwohl der Timeout als Erstes angelegt wurde.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Stattdessen |
| --- | --- | --- |
| „`setTimeout(f, 0)` läuft sofort“ | Der Callback kommt in die Task Queue und läuft nach dem synchronen Code **und** nach allen Jobs | „frühestens nach dem aktuellen Code und allen Promise-Callbacks“ |
| „Das Promise ist schon erfüllt, also läuft `then` sofort“ | `then`-Funktionen laufen **immer** über die Job Queue | erst der restliche synchrone Code, dann das `then` |
| „Eine `async`-Funktion läuft komplett später“ | Bis zum ersten `await` läuft sie **synchron** | nur der Teil **hinter** dem `await` läuft später |
| „Nach `await` geht es erst weiter, wenn alle Timer fertig sind“ | Umgekehrt: Jobs kommen **vor** Tasks | „Promises sind schneller als Timeouts“ |

## Bewusst kurz gehalten

Die Begriffe Macrotask und Microtask im Detail und die Phasen der Event Loop in Node.js. Für die Klausur reichen die zwei Queues und die Regel in drei Schritten.
