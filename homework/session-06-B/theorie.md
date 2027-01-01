# Theoriefragen im Klausurformat

18 Fragen, 79 Punkte, sortiert wie deine Klausur: Teil 1 „HTML | CSS | HTTP“, Teil 2 „PHP“, Teil 3 „JavaScript | node.js“. Mach die drei Teile ruhig an drei verschiedenen Tagen.

- **Originalfrage** heißt: Diese Frage stand so in deiner Klausur. Die anderen sind im gleichen Format gestellt.
- **1 Punkt ≈ 1 Minute ≈ 1 Aussage.** Eine Frage mit 4 Punkten braucht vier Aussagen, kein einzelner Satz.
- Beantworte **jede Teilfrage** und benutze die **Fachbegriffe**.
- Schreibe zuerst hin, was du **ohne Unterlagen** weißt. Schlage erst danach nach und ergänze in einer neuen Zeile, die mit `Nachtrag:` beginnt. So sehen wir, was schon sitzt.

Antworte direkt unter jeder Frage.

---

# Teil 1: HTML | CSS | HTTP (24 P)

Nachschlagen: [Theorie zu HTTP aus Sitzung 2](../../sessionExercise/session-02/module-04-http/theory.md), Folien `04-Einfuehrung-HTTP.pdf` (Seiten 28–29 und 33–42).

## Frage 1 [6 P] CSS-Selektoren (Format der Klausur, Aufgabe 1 a)

Gegeben ist folgendes HTML-Beispiel:

```text
 1  <!DOCTYPE html>
 2  <html>
 3  <head>
 4      <link rel="stylesheet" type="text/css" href="./getraenke.css">
 5  </head>
 6  <body>
 7      <h1>Getränkekarte</h1>
 8      <ul id="heiss">
 9          <li class="kaffee">Espresso</li>
10          <li class="kaffee">Cappuccino</li>
11          <li class="tee">Darjeeling</li>
12      </ul>
13      <ul id="kalt">
14          <li class="saft">Apfelschorle</li>
15          <li class="saft">Orangensaft</li>
16          <li class="limo">Zitronenlimonade</li>
17          <li class="tee">Eistee</li>
18          <li class="wasser">Mineralwasser</li>
19      </ul>
20  </body>
21  </html>
```

Implementieren Sie das zugehörige CSS-File, sodass folgende Eigenschaften erfüllt sind:

- Die Hintergrundfarbe (`background-color`) der Unordered List (`ul`) mit den kalten Getränken soll gelb (`yellow`) sein.
- Alle Kaffee- und Saftsorten sollen die Schriftfarbe (`color`) rot (`red`) haben.
- Der Innenabstand aller Listenelemente (`padding`) der heißen Getränke soll 5 Pixel betragen.

**✍️ Deine Antwort:**

```css
#kalt {
  background-color: "yellow";
}

.saft,
.kaffee {
  color: "red";
}

#heiss li {
  padding: 5p;
}
```

## Frage 2 [5 P] HTML-Formulare (Originalfrage, Aufgabe 1 c)

Beantworten Sie folgende Fragen:

**(I) [1 P]** Wofür wird das `action`-Attribut eines Formulars benötigt?

**(II) [3 P]** Wo befinden sich die Parameter eines Formulars, die per POST-Request abgesendet wurden, innerhalb des erzeugten HTTP-Requests? Zeigen Sie anhand eines Beispiels mit den Parametern `username` und `password`, wie die Daten bei einem POST-Request übertragen werden.

**(III) [1 P]** Mit welchem Attribut innerhalb eines `<input>`-Tags legen Sie die Art des Formularfeldes (z. B. checkbox, email, …) fest?

**✍️ Deine Antwort:**

> (I) nach dem action attribut gibt man die route an, zu der man nach dem absenden des formulars gelangt.
>
> (II) die parameter eines Formulars befinden sich im HTTP Body. Die Daten werden mit einem Post per req.body.username und req.body.password übertragen.
>
> (III) Innerhalb eines Input-Tags wird das Type-Attribut bestimmen, welche Art des Formularfeldes es ist.

## Frage 3 [3 P] Keep-Alive (Originalfrage, Aufgabe 1 d)

Mit welcher HTTP-Version wurde das HTTP Header Feld „Connection: keep-alive“ offiziell eingeführt und warum? Erläutern Sie kurz den Grund für die Einführung.

**✍️ Deine Antwort:**

> Das HTTP-Headerfeld Connection: keep-alive wurde mit HTTP 1.1 eingeführt, weil davor der TCP-Handshake bei jeder Anfrage des Clients neu gemacht wurde. Dabei wollte man die Geschwindigkeit reduzieren, dadurch, dass nicht jedes Mal eine neue Verbindung aufgebaut wurde, konnte man die Geschwindigkeit drastisch senken.

## Frage 4 [6 P] Server-Push (Originalfrage, Aufgabe 1 e)

**(I) [4 P]** Mit der Einführung von HTTP 2.0 ergaben sich vielfältige neue Möglichkeiten. Eine davon ist das Server-Push von HTTP. Was genau ist die Idee des Server-Pushs? Verdeutlichen Sie dies an einem Beispiel einer GET-Anfrage auf `index.html`. Gehen Sie davon aus, dass in `index.html` eine `style.css` und `jquery.js` eingebunden sind.

In der Klausur waren dafür drei Diagramme mit je einer Linie für Client und Server vorgegeben. Schreibe hier für jede Variante die Nachrichten in der Reihenfolge auf, in der sie fließen, eine pro Zeile. Beispiel für eine Zeile: `Client → Server: GET /index.html`

**(II) [2 P]** Wieso kann das Server-Push auch kontraproduktiv für den Durchsatz sein?

**✍️ Deine Antwort:**

> (I) Idee: Server Push ist zum Beispiel, wenn der Client den Server fragt, kann ich Index HTML haben? und der Server antwortet gleich mit. Index, CSS und JavaScript, aber nur wenn das in dem Header-Tag des HTMLs drinnen steht. Damit der Client nicht mehrere Anfragen hintereinander schickt, vorher überlegt, der Server kann doch sich vorher schon überlegen, was der Client als nächstes braucht und das gleich mitschicken.
>
> HTTP/1.1: Keep Alive
>
> HTTP/2 (no Push): Pipelining
>
> HTTP/2 (with Push): Mit dem Push habe ich oben schon erklärt. In Http3 kommt Multiplexing.
>
> (II) Wenn der Server Push zu viele Images mitschickt, dann kommt die erste Seite beim Client erst an, wenn alles da ist. Man will ja am Anfang Die grobe Form laden, dann Bilder, CSS und alles nacheinander. Wenn alles gleichzeitig passiert, dann wartet der Client lange, aber es ist alles schon da.

## Frage 5 [4 P] Statuscodes

Ein Express-Server hat genau diese Routen:

```js
app.use(express.json());

app.get("/pisten", (req, res) => {
  res.json(pisten);
});

app.post("/pisten", (req, res) => {
  pisten.push(req.body);
  res.status(201).json(req.body);
});
```

Welchen Statuscode erhält der Client jeweils, und was bedeutet er (je 1 P)?

**✍️ Deine Antwort:**

| Anfrage                                                                                                       | Statuscode | Bedeutung                                                                                                        |
| ------------------------------------------------------------------------------------------------------------- | ---------- | ---------------------------------------------------------------------------------------------------------------- |
| `GET /pisten`                                                                                                 | x          | json objekt pisten geht an den client                                                                            |
| `POST /pisten` mit einem JSON-Body                                                                            | 201        | Den Body in das Objekt Pisten pushen. Statuscode senden an den Client und das JSON-Objekt vom Buddy auch senden. |
| `DELETE /pisten`                                                                                              | 200        | Das Objekt wurde gelöscht.                                                                                       |
| `GET /pisten`, aber im Handler steht versehentlich `res.json(piste)`, und eine Variable `piste` gibt es nicht | 404        | Client Error                                                                                                     |

---

# Teil 2: PHP (8 P)

Nachschlagen: [Verarbeitungskette](../../SessionExercise/session-04/01-php-wiederholung/01-verarbeitungskette.md), [Arbeitsblatt PHP](../../SessionExercise/session-04/01-php-wiederholung/arbeitsblatt.md).

## Frage 6 [4 P] Verarbeitungskette (Originalfrage, Aufgabe 2 a)

Sie haben eine Website in PHP geschrieben und diese mit dem Apache Webserver gehostet. Erläutern Sie kurz die Verarbeitungskette, die abläuft, wenn ein Benutzer Ihre Webseite durch Angabe der URL im Browser aufruft.

**✍️ Deine Antwort:**

> 1. DNS-Prüfung 2. Anfrage an Server 3. Der Server schickt weiter an den PHP-Interpreter 4. Der PHP-Interpreter führt das PHP-Skript aus und wandelt es in HTML um und schickt es weiter an den Server 5. Der Server leitet das HTML-Formular an den Client weiter

## Frage 7 [4 P] Closure aufrufen (Format der Klausur, Aufgabe 2 b)

Gegeben sei folgende Funktion, die den Preis eines Skipasses ermittelt. Hierzu wird ein verschachteltes Array verwendet:

```php
$tarif = function(){
    $preise = array(
                "erwachsene" => array( "tag" => 42, "halbtag" => 29),
                "kinder"     => array( "tag" => 21, "halbtag" => 15)
              );

    return function($gruppe, $dauer) use ($preise){
        return $preise[$gruppe][$dauer];
    };
};
```

Geben Sie den zugehörigen Funktionsaufruf zum Ermitteln des Preises an, den Kinder für einen Halbtag zahlen, und speichern Sie das Ergebnis in eine Variable `$ergebnis`.

**✍️ Deine Antwort:**

```php
$ergebnis = $tarif () (kinder, halbtags);
```

---

# Teil 3: JavaScript | node.js (47 P)

Nachschlagen: [Event Loop](../../SessionExercise/session-04/02-javascript-grundlagen/event-loop.md), [Theorie aus Sitzung 6](../../SessionExercise/session-06/README.md#theorie).

## Frage 8 [7 P] Ausführungsmodell (Originalfrage, Aufgabe 3 a)

Erläutern Sie das Ausführungsmodell von JavaScript im Browser. Welche Rolle spielt dabei die Event Loop? Kann es beim Zugriff auf Variablen zu Problemen kommen, weil zwei Threads gleichzeitig darauf zugreifen (z. B. Race Conditions)? Erläutern Sie Ihre Antwort.

**✍️ Deine Antwort:**

> Das Ausführungsmodell. Es gibt drei Aufgaben, die nacheinander ausgeführt werden. Erstmal wird das normale Java-Skript ausgeführt, von oben nach unten. Dann wird geguckt, wo ist Z-Timeout? Das wird auf die Event Loop gepackt und Async Await auf eine andere Event Loop, wenn das JavaScript mit den Console Logs durch ist. Wird das zweite mit den Async Await Funktionen ausgeführt und als drittes SetTimeout von oben nach unten.

## Frage 9 [5 P] Chaining (Format der Klausur, Aufgabe 3 b)

**(I) [3 P]** Im Folgenden wird eine imaginäre Bibliothek verwendet, die Chaining nutzt. Schreiben Sie den Code unter Verwendung von Chaining um und halten Sie ihn so kurz wie möglich.

```js
// ...
document.getElementById("karte").set("zoom", 12);
document.getElementById("karte").marker("Dom");
document.getElementById("karte").zeichnen();
let breite = document.getElementById("karte").get("breite");
```

**(II) [2 P]** Was muss eine Methode zurückgeben, damit man die nächste Methode direkt anhängen kann? Warum muss `get('breite')` am Ende der Kette stehen?

**✍️ Deine Antwort:**

```js
document.getElementById("karte").set("zoom", 12).marker("Dom").zeichnen().get("breite");
```

> (II) eine methde muss ein objekt zurückgegeben, um chaining zu benutzen. die. methode get muss ab ende kommen, weil sie kein objekt zuruck bekommt.

## Frage 10 [4 P] Reihenfolge vorhersagen

```js
console.log("A");
setTimeout(function () {
  console.log("B");
}, 100);
setTimeout(function () {
  console.log("C");
}, 0);
function d() {
  console.log("D");
}
d();
console.log("E");
```

**(I) [2 P]** In welcher Reihenfolge erscheinen die Buchstaben?

**(II) [2 P]** Die Wartezeit für `C` beträgt 0 Millisekunden. Erklären Sie, warum `C` trotzdem nicht direkt nach `A` erscheint. Benutzen Sie die Begriffe Call Stack, Queue und Event Loop.

**✍️ Deine Antwort:**

> (I) A D E C B
>
> (II) das Skript wird abgearbeitet und dabei sind A und E und die Funktion D in der Event Loop und Timeout ist in der Queue und Await im Call Stack.

## Frage 11 [4 P] Threadbasiert und eventbasiert

Erläutern Sie den Unterschied zwischen einem threadbasierten und einem eventbasierten Webserver. Welches der beiden Modelle verwendet Node.js, und was darf man in diesem Modell nicht tun?

**✍️ Deine Antwort:**

> threadbasiert ist wenn es einen hauptthread gibt und er nebenthreads öffnet. eventbasiert wenn es einen eventlistener gibt wie ein knopf wenn er geklickt wird passiert ein event.

**Ist der wie ki threats**

## Frage 12 [4 P] Module und npm

```js
1  import fs from 'fs'
2  import express from 'express'
3  import SchneeDaten from './modules/schneedaten-model.js'
4  import { router } from './routes/skigebiete.js'
```

**(I) [2 P]** Welche Art von Modul wird in den Zeilen 1, 2 und 3 jeweils eingebunden? Welches davon müssen Sie vorher installieren, und mit welchem Befehl?

**(II) [1 P]** Warum stehen in Zeile 4 geschweifte Klammern, in Zeile 3 aber nicht?

**(III) [1 P]** Welche Aufgabe hat die Datei `package.json`?

**✍️ Deine Antwort:**

> (I) in Zeile 2 wird die Bibliothek Express eingebunden, in Zeile 3 die Klasse Schneedaten und in Zeile 3 den Router, der in der anderen Klasse Skigebiet.json exportiert wurde.
>
> (II) das ist der Unterschied zwischen Modul aus „Klasse einbinden“ und „Klasse direkt“.
>
> (III) importiert das JSON-Modul.

## Frage 13 [3 P] REST-Schnittstellen (Format der Klausur, Aufgabe 3 l, Teil I)

**(I) [2 P]** Ergänzen Sie die Methoden.

**✍️ Deine Antwort:**

| Methode | Relative URL      | Request Body                         | Funktion                              |
| ------- | ----------------- | ------------------------------------ | ------------------------------------- |
| post    | `/pisten/{piste}` | `{"laenge": "1200", "farbe": "rot"}` | Fügt die neue Piste zum Modell hinzu. |
| get     | `/pisten/{piste}` |                                      | Gibt die Piste `{piste}` zurück.      |
| patch   | `/pisten/{piste}` | `{"farbe": "schwarz"}`               | Ändert die Farbe der Piste `{piste}`. |
| deleate | `/pisten/{piste}` |                                      | Löscht die Piste `{piste}`.           |

> man muss wegen Idempotenz aufpassen. Patch und Put ist ähnlich, nur idempotet anders

**(II) [1 P]** In der Klausur waren nur zwei Zeilen gegeben. An welchen zwei Angaben einer Zeile erkennen Sie, ob die Methode POST oder GET ist?

> (II) ob es einen Request-Header gibt oder nicht, und ob etwas hinzugefügt wird oder nur zurückgeben.

## Frage 14 [5 P] Von der Aufgabe zum Code

Gegeben ist diese REST-Schnittstelle. Der Router ist mit `app.use('/haltestellen', router)` eingebunden.

| Methode | Relative URL                                          | Request Body                             | Funktion                 |
| ------- | ----------------------------------------------------- | ---------------------------------------- | ------------------------ |
| POST    | `/haltestellen/{haltestelle}/abfahrten?linie={linie}` | `{"ziel": "Hauptbahnhof", "minuten": 4}` | Fügt eine Abfahrt hinzu. |

**(a) [2 P]** Schreiben Sie die erste Zeile der Route, bis zur öffnenden geschweiften Klammer des Handlers.

**(b) [2 P]** Mit welchen drei Ausdrücken lesen Sie im Handler die Haltestelle, die Linie und das Ziel?

**(c) [1 P]** Welche Zeile muss zusätzlich im Programm stehen, damit der Ausdruck für das Ziel funktioniert, und an welcher Stelle?

**✍️ Deine Antwort:**

> (a) router.post("/haltestellen/haltestellen/:haltestelle/abfahrten", (req, res)=>{....})
>
> (b) req.params.haltestelle und req.query.linie und req.body.ziel
>
> (c) ganz oben unter const app = express;// app.use(express.json);

## Frage 15 [5 P] Welche Route antwortet?

```js
 1  import express from 'express';
 2  const app = express();
 3  const router = express.Router();
 4
 5  app.get('/lifte', (req, res) => res.send('Alle Lifte'));
 6
 7  router.get('/', (req, res) => res.send('Alle Pisten'));
 8  router.get('/:nr', (req, res) => res.send('Piste ' + req.params.nr));
 9  router.get('/offen', (req, res) => res.send('2 Pisten offen'));
10  router.post('/', (req, res) => res.send('Neu: ' + req.body.name));
11
12  app.use('/pisten', router);
13  app.use(express.json());
14  app.listen(3000);
```

Geben Sie für jede Anfrage an, **welche Zeile** antwortet und **was** der Client erhält. Wenn keine Route passt oder ein Fehler auftritt, schreiben Sie den Statuscode und den Grund (je 1 P).

**✍️ Deine Antwort:**

| Nr. | Anfrage                                             | Zeile | Antwort         |
| --- | --------------------------------------------------- | ----- | --------------- |
| (1) | `GET /pisten`                                       | 7     | Alle Pisten     |
| (2) | `GET /pisten/4?farbe=rot`                           | 8     | Piste 4         |
| (3) | `GET /pisten/offen`                                 | 9     | 2 Pisten offen  |
| (4) | `POST /lifte`                                       | 404   |                 |
| (5) | `POST /pisten` mit dem Body `{"name":"Talabfahrt"}` | 10    | Neu: Talabfahrt |

## Frage 16 [4 P] Middleware

```js
 1  function protokoll(req, res, next) {
 2      console.log(req.method, req.originalUrl);
 3      next();
 4  }
 5
 6  function zugangPruefen(req, res, next) {
 7      if (req.query.schluessel === 'schnee2026') {
 8          next();
 9      }
10  }
11
12  app.get('/wetter', (req, res) => res.send('sonnig'));
13  app.use(protokoll);
14  app.use(zugangPruefen);
15  app.use('/pisten', router);
```

**(I) [1 P]** `GET /wetter` (ohne Schlüssel): Was erhält der Client, und erscheint die Anfrage im Terminal des Servers? Begründen Sie.

**(II) [1 P]** `GET /pisten?schluessel=schnee2026`: Welche Funktionen laufen in welcher Reihenfolge?

**(III) [2 P]** `GET /pisten` (ohne Schlüssel): Was passiert, und warum? Schreiben Sie die Zeilen, die in `zugangPruefen` fehlen.

**✍️ Deine Antwort:**

> (I) der cliet bekommt "sonnig". Jede Route wird im Serverlock gespeichert außer "#"
>
> (II) es gibt keine direkte Route. Deshalb wird in Zeile 15 der Route eingebunden. Vorher laufen die zwei Funktionen: Protokoll und Zugang prüfen.
>
> (III) es gibt wieder keine direkte Route, deshalb wird der Router in Zeile 15 ausgerufen. Aber es gibt kein Query Objekt für dann den Schlüssel und deshalb gibt es einen Fehler vom sever.

## Frage 17 [3 P] Die Antwort schicken

```js
app.get("/schnee", (req, res) => {
  res.send("45 cm");
  res.json({ schneehoehe: 45 });
});
```

**(I) [1 P]** Was erhält der Client?

**(II) [1 P]** Was passiert bei der zweiten Zeile des Handlers, und warum?

**(III) [1 P]** Welchen `Content-Type` hätte die Antwort, wenn im Handler **nur** die Zeile mit `res.send` stünde, und welchen, wenn dort **nur** die Zeile mit `res.json` stünde?

**✍️ Deine Antwort:**

> (I) nichts. Wenn er keine Route angibt, nichts, aber wenn er Schnee angibt im Browser als Route, dann 45 cm und ein JSON-Objekt.
>
> (II) ein JSON-Objekt wird geschickt mit den Daten Schneehöhe und 45.
>
> (III) 1. applikation/text 2. applikation/json

## Frage 18 [3 P] PHP und Node.js im Vergleich

In `app.js` steht außerhalb aller Routen die Zeile `let schneedaten = new SchneeDaten()`. Eine POST-Anfrage fügt einen Datensatz hinzu, eine spätere GET-Anfrage findet ihn wieder.

**(I) [2 P]** Warum funktioniert das in Node.js, während eine Variable in einem PHP-Skript bei der nächsten Anfrage wieder leer ist?

**(II) [1 P]** Was passiert mit den Datensätzen, wenn der Server neu gestartet wird?

**✍️ Deine Antwort:**

> (I) bei der nächsten Anfrage ist die Variable in PHP wieder leer, weil Es mit dem Scope zu tun hat. Eine let Variable kann man verändern.
>
> (II) JavaScript ist persistent, PHP nnicht
