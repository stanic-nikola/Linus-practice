# Sitzung 7: Promises, async und await (Modul 11)

**Vorlesung:** `11-JavaScript-Teil2.pdf` · **Lernzeit:** ca. 3 Stunden, am besten in drei Etappen

Bisher hast du asynchrone Ergebnisse mit **Callbacks** abgeholt: bei `setTimeout`, bei `fs.readFile` und zuletzt bei `sendeMeldung` in Hausaufgabe 6 B. Ab jetzt geht das mit **Promises**. Damit sind `async`, `await` und `fetch` gebaut.

**Ziel:** Du kannst Aufgabe 3 (j) der Klausur lösen (6 P, bei dir 1 von 6), und du verstehst, was `fetch` zurückgibt. Das ist die Voraussetzung für das Frontend der Programmieraufgabe (10 P) in Sitzung 8.

Dies ist das **Lernmaterial**. Die Übungen machen wir in ein paar Tagen gemeinsam, die Hausaufgabe kommt danach.

## Was wir über Aufgabe 3 der Klausur wissen (63 von 120 Punkten)

| Teilaufgabe | Punkte | Thema | Wann |
| --- | ---: | --- | --- |
| 3 (a) | 7 | Ausführungsmodell, Event Loop | Sitzung 4, **heute erweitert** |
| 3 (b) | 3 | Chaining | Sitzung 6 |
| 3 (j) | 6 | **Promises, `async`/`await`: vier Fehler finden** | **heute** |
| 3 (l) Teil I und II | 10 | REST-Schnittstelle, Backend mit Express und Router | Sitzung 6 |
| 3 (l) Teil III | 10 | Frontend mit `fetch` | Sitzung 8, **heute die Vorschau** |
| 3 (c) bis (i), (k) | 27 | nicht fotografiert, vermutlich kurze Theoriefragen | mögliche Fragen zu Modul 11: **heute** |

## Start

```bash
cd sessionExercise/session-07
npm install                             # einmalig: lädt Express (nur für Beispiel 8 nötig)
node beispiele/01-callback-hell.js      # jedes Beispiel startest du so
```

## So lernst du mit dem Material

1. **Theorie-Datei lesen.** Jede Datei hat denselben Aufbau: Erklärung mit Folienbezug, mögliche Klausurfrage mit Musterantwort, typische Fehler.
2. **Beispiel dazu öffnen:** Kommentare lesen → Ausgabe **vorhersagen** → ausführen → vergleichen → „✏️ Probiere aus“.
3. **Mögliche Klausurfrage:** Deck die Musterantwort ab, beantworte die Frage erst selbst, dann vergleiche.

| Nr. | Theorie | Beispiel | Folien | Klausur | ca. |
| --- | --- | --- | --- | --- | ---: |
| 1 | [Vom Callback zum Promise](theorie/01-callbacks-und-promises.md) | [01](beispiele/01-callback-hell.js), [02](beispiele/02-promise-erzeugen.js) | 1–10, 13–15 | 3 (j): `new Promise` | 30 Min. |
| 2 | [then und catch](theorie/02-then-und-catch.md) | [03](beispiele/03-then-und-catch.js) | 11–19 | Chaining, Ausgabe vorhersagen | 25 Min. |
| 3 | [async und await](theorie/03-async-und-await.md) | [04](beispiele/04-async-await.js) | 20–22, 26–29 | 3 (j): `async`, `await` | 30 Min. |
| 4 | [Promise.all](theorie/04-promise-all.md) | [05](beispiele/05-promise-all.js) | 23–25 | 3 (j): `Promise.all` | 20 Min. |
| 5 | [Reihenfolge: Job Queue und Task Queue](theorie/05-reihenfolge.md) | [06](beispiele/06-reihenfolge.js) | 4, 9, 27, 30–31 | 3 (a), Ausgabe vorhersagen | 25 Min. |
| ★ | [**Die Fehlersuche: vier Fehler finden**](klausur-vier-fehler.md) | [07](beispiele/07-klausur-muster.js) | | **3 (j), 6 P** | 20 Min. |
| 6 | [Vorschau: fetch gibt ein Promise zurück](theorie/06-fetch-vorschau.md) | [08](beispiele/08-fetch-vorschau/client.js) | Modul 12: 16–20, 23–25 | 3 (l) Teil III | 15 Min. |
| 7 | [Modul 11 kompakt](theorie/07-modul-11-kompakt.md): Datenbank, SQL Injection, Exceptions, Prototypen | | 32–67 | mögliche Theoriefragen | 20 Min. |

Vorschlag für die Etappen: erst 1 bis 3, dann 4, 5 und ★, zum Schluss 6 und 7.

Beispiel 8 braucht **zwei Terminals**: im ersten `node beispiele/08-fetch-vorschau/server.js` (läuft weiter, Beenden mit `Strg` + `C`), im zweiten `node beispiele/08-fetch-vorschau/client.js`.

## Die vier Regeln für Aufgabe 3 (j)

Wenn du nach dieser Sitzung nur vier Sätze behältst, dann diese:

1. `new Promise(…)` bekommt eine **Funktion**, die `resolve` aufruft: `new Promise((resolve) => resolve(wert))`.
2. `await` steht nur in einer Funktion, vor der **`async`** steht.
3. Was ein Promise zurückgibt (`Promise.all`, `async`-Funktionen, `fetch`), braucht ein **`await`** davor. Sonst hast du das Promise, nicht den Wert.
4. `Promise.all([a(), b()])` liefert die Ergebnisse **in der Reihenfolge des Arrays**: `const [vonA, vonB] = await Promise.all([a(), b()])`.

Und der Satz, der in deiner Klausur gefehlt hat: **`await` blockiert nicht.** Es hält nur die eine Funktion an, der Rest des Programms läuft weiter.

## Bewusst kurz gehalten

`then` mit zwei Parametern, `finally`, `Promise.race` und ähnliche Varianten, die Schreibweise `(async () => { … })()`, Sequelize im Detail, Prototypen im Detail. Einmal gelesen haben reicht, wir vertiefen nur, was in der Klausur gebraucht wird.

## Was danach kommt

| Wann | Inhalt | Klausurbezug |
| --- | --- | --- |
| Übungssitzung | Übungen zu diesem Material, darunter die Originalaufgabe 3 (j) auf Papier | 3 (j), 6 P |
| Sitzung 8 | `12-JavaScript-Fetch.pdf`: `fetch` mit POST, AJAX · `13-JavaScript-Rest.pdf`: REST | 3 (l) Teil III: Frontend (10 P), REST-Theorie |
| danach | `14` bis `18`: Server, Java, HTTPS, Tokens, OWASP | vermutlich Aufgabe 4 (22 P) |

## Voraussetzungen

- Node.js 18 oder neuer (`node -v`) und npm (`npm -v`)
- VS Code, Terminal (für Beispiel 8 zwei Fenster)
- Sitzung 4: [Event Loop](../../SessionExercise/session-04/02-javascript-grundlagen/event-loop.md) · Sitzung 6: [Chaining](../../SessionExercise/session-06/theorie/04-request-und-response.md)

> Keine KI-Werkzeuge: In der Klausur hast du sie auch nicht.
