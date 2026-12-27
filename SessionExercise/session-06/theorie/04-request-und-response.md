# 4. Request und Response: Daten lesen, Antwort schicken

**Vorlesung:** `09-nodejs-Teil1.pdf`, Folien 54, 57–60 · `10-nodejs-Teil2.pdf`, Folien 20–25 · `13-JavaScript-Rest.pdf`, Folien 8–9, 13, 19–24, 29–30 · **Beispiel:** [05-request-daten.js](../beispiele/05-request-daten.js)

**Klausur:** Das ist der Kern der Programmieraufgabe (Backend, 9 P). Die Aufgabe gibt eine Tabelle mit URL und Request Body vor. Du musst wissen, **mit welchem Ausdruck** du jeden Wert im Code erreichst. Am Ende dieser Datei steht außerdem die Originalfrage zu **Chaining** (3 P).

## Die drei Stellen, an denen Daten ankommen

```http
POST /regionen/juelich?datum=11.01.2021 HTTP/1.1        ← Pfadparameter und Query-Parameter
Host: localhost:3000
Content-Type: application/json

{"neuinfiziert":"305","genesen":"99"}                   ← Body
```

|                         | Pfadparameter                                          | Query-Parameter               | Body                                       |
| ----------------------- | ------------------------------------------------------ | ----------------------------- | ------------------------------------------ |
| Wo steht der Wert?      | **im Pfad** der URL                                    | in der URL **hinter dem `?`** | im **Body** der Anfrage (nicht in der URL) |
| In der Aufgabenstellung | `/regionen/{region}`                                   | `?datum={datum}`              | Spalte „Request Body“                      |
| In der Route            | Platzhalter mit **Doppelpunkt**: `'/regionen/:region'` | steht **nicht** in der Route  | steht **nicht** in der Route               |
| Zugriff im Handler      | `req.params.region`                                    | `req.query.datum`             | `req.body.neuinfiziert`                    |
| Voraussetzung           | keine                                                  | keine                         | **`app.use(express.json())`**              |
| Typisch für             | **welche** Ressource (ID, Name)                        | Filtern, Suchen               | neue Daten bei POST und PUT                |

Wichtig:

- Der Name hinter dem Doppelpunkt ist der Name in `req.params`: `:region` → `req.params.region`.
- `req.params` und `req.query` liefern **immer Strings** (Folie 54: „Achtung, ist immer ein String“). `'3' + '5'` ergibt `'35'`. Zum Rechnen erst `Number(…)` oder `parseInt(…)`.
- Die geschweiften Klammern `{region}` aus der Aufgabenstellung schreibst du **nie** in den Code. Im Code steht `:region`.

## Der Body braucht eine Middleware (Modul 13, Folien 22–24)

Express liest den Body **nicht von allein**. Ohne passende Middleware ist `req.body` **`undefined`**.

| Format des Bodys               | `Content-Type` der Anfrage          | Middleware                                         | Wer schickt das?                   |
| ------------------------------ | ----------------------------------- | -------------------------------------------------- | ---------------------------------- |
| `{"name":"foo","color":"red"}` | `application/json`                  | `app.use(express.json());`                         | `fetch`, REST-Clients, `curl`      |
| `name=foo&color=red`           | `application/x-www-form-urlencoded` | `app.use(express.urlencoded({ extended: true }));` | HTML-Formulare mit `method="post"` |

- Die Zeile steht **vor** den Routen, weil Middleware in der Reihenfolge des Codes läuft.
- Danach ist `req.body` ein normales **Objekt**: `req.body.name`, `req.body.color`.
- Früher brauchte man dafür das Modul `body-parser` (`bodyParser.json()`). Seit Express 4.16 ist es eingebaut (Folie 22).
- Für GET mit Query-Parametern brauchst du **keine** Middleware (Folie 30).

## Die Antwort schicken (Folien 57–59)

| Methode                | Was sie schickt                                                | `Content-Type`     |
| ---------------------- | -------------------------------------------------------------- | ------------------ |
| `res.send('Text')`     | Text oder HTML                                                 | `text/html`        |
| `res.json(objekt)`     | das Objekt als **JSON-Text** (macht `JSON.stringify` für dich) | `application/json` |
| `res.status(201)`      | setzt nur den **Statuscode**, schickt noch nichts              |                    |
| `res.sendStatus(404)`  | nur den Statuscode mit Standardtext (`Not Found`)              |                    |
| `res.redirect('/neu')` | Weiterleitung auf eine andere URL                              |                    |
| `res.end()`            | beendet die Antwort ohne Inhalt, z. B. `res.status(404).end()` |                    |

Regeln:

- Pro Anfrage gibt es **genau eine** Antwort. `res.send` und `res.json` **schließen** die Antwort (Folie 57). Ein zweiter Aufruf führt zu `Cannot set headers after they are sent to the client`.
- Ohne `res.status(…)` ist der Statuscode **200**.
- Für JSON-Daten immer **`res.json`**. Vorsicht bei Zahlen: `res.send(42)` hält Express für einen Statuscode und meldet einen Fehler, `res.json(42)` funktioniert.

## REST in Kurzform: welche Methode wofür? (Modul 13, Folien 8–9)

In der Programmieraufgabe, Teil (I), ergänzt du die **Methoden** in der Schnittstellentabelle (1 P).

| Aktion              | HTTP-Methode       | Beispiel                        | Erkennst du in der Tabelle an                |
| ------------------- | ------------------ | ------------------------------- | -------------------------------------------- |
| **C**reate: anlegen | **POST**           | `POST /regionen/juelich`        | „fügt hinzu“, es gibt einen **Request Body** |
| **R**ead: lesen     | **GET**            | `GET /regionen/juelich?datum=…` | „gibt zurück“, **kein** Request Body         |
| **U**pdate: ändern  | **PUT** oder PATCH | `PUT /cars/42`                  | „ändert“, „aktualisiert“                     |
| **D**elete: löschen | **DELETE**         | `DELETE /cars/42`               | „löscht“                                     |

REST denkt in **Ressourcen**, die über eine URL adressiert werden. Darum stehen in den URLs **Nomen im Plural** (`/regionen`, `/stationen`), und die Methode sagt, was damit geschieht (Folie 13). Die Theorie zu REST (Zustandslosigkeit, Idempotenz) folgt mit Modul 13.

## Mit curl testen

Der Browser schickt über die Adresszeile nur GET. Für POST nimmst du `curl` (kennst du aus Sitzung 2):

```bash
curl -X POST http://localhost:3000/stationen/juelich \
     -H "Content-Type: application/json" \
     -d '{"datum":"14.12.2026","feinstaub":"62"}'
```

| Teil                                  | Bedeutung                                                                                                      |
| ------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `-X POST`                             | HTTP-Methode                                                                                                   |
| `-H "Content-Type: application/json"` | Header: „Der Body ist JSON.“ Ohne ihn erkennt `express.json()` den Body nicht, und `req.body` ist leer (`{}`). |
| `-d '…'`                              | der Body                                                                                                       |
| URL mit `?`                           | in Anführungszeichen setzen: `curl "http://localhost:3000/stationen/juelich?datum=14.12.2026"`                 |

## Chaining: die Originalfrage aus der Klausur, Aufgabe 3 (b), 3 Punkte

Du hast Chaining gerade gesehen, ohne es zu merken:

```js
res.status(201).json(datensatz);
```

`res.status(201)` gibt **wieder das Objekt `res`** zurück. Darum kannst du direkt `.json(…)` anhängen. Das nennt man **Chaining** (Methodenverkettung).

> **Chaining funktioniert, wenn eine Methode das Objekt selbst zurückgibt (`return this`). Dann kannst du die nächste Methode direkt mit einem Punkt anhängen, statt das Objekt jedes Mal neu zu holen.**

So baut man eine Klasse, die Chaining erlaubt:

```js
class Lampe {
  set(eigenschaft, wert) {
    this[eigenschaft] = wert;
    return this;
  } // return this!
  einschalten() {
    this.an = true;
    return this;
  } // return this!
  get(eigenschaft) {
    return this[eigenschaft];
  } // gibt einen WERT zurück
}

const helligkeit = new Lampe().set("helligkeit", 80).einschalten().get("helligkeit"); // 80
```

In der Klausur war Code einer imaginären Bibliothek gegeben, der Chaining **nicht** nutzt. Du solltest ihn mit Chaining umschreiben und **so kurz wie möglich** halten. Das gleiche Muster mit anderen Namen:

```js
// ohne Chaining: Das Objekt wird viermal neu geholt.
document.getElementById("lampe").set("farbe", "blau");
document.getElementById("lampe").einschalten();
document.getElementById("lampe").blinken();
let helligkeit = document.getElementById("lampe").get("helligkeit");
```

```js
// mit Chaining: Das Objekt wird EINMAL geholt, alle Aufrufe hängen aneinander.
let helligkeit = document
  .getElementById("lampe")
  .set("farbe", "blau")
  .einschalten()
  .blinken()
  .get("helligkeit");
```

So gehst du in der Klausur vor:

1. Suche den Teil, der sich **wiederholt** (`document.getElementById('lampe')`). Er steht am Ende nur noch **einmal**.
2. Hänge alle Methodenaufrufe in der **gleichen Reihenfolge** mit Punkten aneinander.
3. Die Methode, die einen **Wert** liefert (`get`), steht **am Ende**: Nach ihr hast du kein Objekt mehr, sondern den Wert.
4. Die Zuweisung (`let helligkeit =`) wandert **ganz nach vorn**.

Die Originalaufgabe löst du im [Arbeitsblatt](../arbeitsblatt.md), Aufgabe 1.

## ❌ Typische Fehler

| ❌ So nicht                                     | Was passiert                                                       | ✅ Richtig                                        |
| ----------------------------------------------- | ------------------------------------------------------------------ | ------------------------------------------------- |
| `router.get('/:region?datum=:datum', …)`        | Der Query-Teil gehört nicht in die Route                           | `router.get('/:region', …)` und `req.query.datum` |
| `req.query.region` für `/regionen/juelich`      | `undefined`: Der Wert steht im **Pfad**                            | `req.params.region`                               |
| `req.params.datum` für `?datum=…`               | `undefined`: Der Wert steht hinter dem `?`                         | `req.query.datum`                                 |
| `req.body.datum` ohne `app.use(express.json())` | `TypeError: Cannot read properties of undefined (reading 'datum')` | Middleware **vor** den Routen einbinden           |
| `router.post('/{region}', …)`                   | `{region}` ist nur die Schreibweise der Aufgabe                    | `router.post('/:region', …)`                      |
| `res.send(daten)` und danach `res.json(daten)`  | `Cannot set headers after they are sent to the client`             | **eine** Antwort pro Anfrage                      |
| `return datensatz;` im Handler                  | Der Rückgabewert wird ignoriert, der Client wartet endlos          | `res.json(datensatz);`                            |
