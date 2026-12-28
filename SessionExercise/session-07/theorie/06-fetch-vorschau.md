# 6. Vorschau: fetch gibt ein Promise zurück

**Vorlesung:** `12-JavaScript-Fetch.pdf`, Folien 16–20, 23–25 · **Beispiel:** [08-fetch-vorschau/](../beispiele/08-fetch-vorschau/client.js)

**Klausur:** Aufgabe 3 (l), Teil III (Frontend, 10 P): Der Datensatz soll „an die entsprechende REST-Schnittstelle des Backends gesendet werden“, mit `fetch` oder `ajax`. Das ganze Frontend schreiben wir in **Sitzung 8**. Heute siehst du nur, dass `fetch` nichts Neues ist: Es ist eine Funktion, die ein **Promise** zurückgibt.

## Das hast du schon benutzt

In Hausaufgabe 6 B war die Funktion `sendeMeldung` gegeben. So sah sie innen aus:

```js
export function sendeMeldung(gebiet, daten, wennFertig) {
    fetch('/skigebiete/' + encodeURIComponent(gebiet), { … })
        .then((antwort) => antwort.json())
        .then(wennFertig);
}
```

Mit Datei 2 kannst du das jetzt lesen: `fetch` gibt ein Promise zurück, daran hängt eine `then`-Kette. Das erste `then` gibt wieder ein Promise zurück (`antwort.json()`), also wartet die Kette. Das zweite `then` ruft deinen Callback mit dem fertigen Objekt auf.

## Was fetch tut (Folie 16)

```js
const versprechen = fetch('http://localhost:3000/stationen/juelich?datum=14.12.2026');
```

- `fetch(url)` schickt eine **HTTP-Anfrage** an die URL. Ohne weitere Angaben ist es ein **GET**.
- Es gibt **sofort** ein Promise zurück und wartet nicht auf den Server.
- Das Promise wird mit einem **Response-Objekt** erfüllt, sobald die Antwort des Servers da ist.
- `fetch` ist die moderne Schnittstelle für AJAX, auf Basis von Promises (Folie 16). Es gibt sie im Browser und, seit Version 18, in Node.js.

## Zwei Promises, zwei await

```js
const response = await fetch(url);        // 1. await: auf die Antwort des Servers warten
const datensatz = await response.json();  // 2. await: den Body lesen und aus JSON ein Objekt machen
console.log(datensatz.feinstaub);         // 62
```

| Ausdruck | Gibt zurück | Nach `await` hast du |
| --- | --- | --- |
| `fetch(url)` | ein Promise | das **Response-Objekt**: `response.status` (z. B. `200`), `response.ok` (`true` bei 200 bis 299) |
| `response.json()` | **wieder ein Promise** (Folie 19) | die Daten als **JavaScript-Objekt** |
| `response.text()` | wieder ein Promise | den Body als **Text** |

Merke (Folie 19): **`response.json()` und `response.text()` liefern ein Promise!** Der Body kann noch unterwegs sein, wenn die Antwort beginnt. Darum brauchst du das zweite `await`.

Das Gegenstück kennst du vom Server: Dort macht `res.json(objekt)` aus dem Objekt einen JSON-Text. Im Client macht `response.json()` aus dem JSON-Text wieder ein Objekt.

## Dasselbe als then-Kette (Folie 18)

```js
fetch(url)
    .then((response) => response.json())          // gibt ein Promise zurück: Die Kette wartet.
    .then((datensatz) => console.log(datensatz.feinstaub))
    .catch((fehler) => console.log('Fehler:', fehler));
```

Beide Schreibweisen sind in der Klausur richtig. Die Vorlesung empfiehlt `async`/`await` (Folie 25): Es macht `fetch` deutlich übersichtlicher.

## Wo das await stehen darf

In der Vorlage der Klausur steht schon das passende Wort:

```js
document.addEventListener('DOMContentLoaded', async function() {
    let datenKnoten = document.getElementById('datensatz')
    …
})
```

Die Funktion ist **`async`**. Darin darfst du `await fetch(…)` schreiben. Schreibst du den Code in einen eigenen Klick-Listener, braucht **dieser** ein `async`: Regel 1 aus Datei 3 gilt für die Funktion, in der das `await` direkt steht.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Richtig |
| --- | --- | --- |
| `const response = fetch(url);` | `await` fehlt: `response` ist ein Promise, `response.json` gibt es nicht | `const response = await fetch(url);` |
| `const datensatz = response.json();` | Auch `json()` gibt ein Promise zurück: `datensatz.feinstaub` ist `undefined` | `const datensatz = await response.json();` |
| `response.feinstaub` | Die Daten stehen im **Body**, nicht direkt im Response-Objekt | erst `await response.json()` |
| `await fetch(…)` in einer Funktion ohne `async` | SyntaxError | `async function …` |

## Was in Sitzung 8 dazukommt

- `fetch` mit **POST**: `method`, `headers` mit `Content-Type` und `body` mit `JSON.stringify(…)` (Folie 21).
- Das ganze Frontend der Klausuraufgabe: Klick, Eingaben lesen, senden, Antwort anzeigen, rot ab 100.
- AJAX und `XMLHttpRequest` als Theorie (Folien 8–15) und REST (`13-JavaScript-Rest.pdf`).
