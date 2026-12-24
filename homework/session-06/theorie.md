# Verständnisfragen zu Node.js und Express

Zehn Fragen zu den Stellen, über die wir in der Sitzung gesprochen haben. Antworte **in eigenen Worten** direkt unter jeder Frage. 32 Punkte, etwa 30 Minuten (1 Punkt ≈ 1 Minute, pro Punkt eine Aussage).

Die drei Regeln aus den letzten Hausaufgaben gelten weiter:

1. **Beantworte jede Teilfrage.** Fast jede Frage hat zwei oder drei Teile. Hake sie einzeln ab.
2. **Verwende die Fachbegriffe korrekt**, z. B. _Route_, _Handler_, _Middleware_, _Pfadparameter_, _Query-Parameter_, _Body_, _Statuscode_.
3. **Gib ein konkretes Beispiel**, wenn danach gefragt wird.

In der Klausur zählt nur, was du hinschreibst. Schreibe ganze Sätze. Nachschlagen darfst du in der [Theorie der Sitzung](../../sessionExercise/session-06/README.md#theorie), aber schreibe nicht ab.

---

## Frage 1 [3 P] JavaScript, Node.js und Express

Erkläre in je einem Satz, was **JavaScript**, **Node.js** und **Express** sind. Ist Express eine eigene Programmiersprache? Begründe deine Antwort.

**✍️ Deine Antwort:**

> JavaScrippt ist eine Programmiersprache, node.js eine laufzeitumgebung. Exprees ist ein Framework

---

## Frage 2 [3 P] Die erste und die letzte Zeile

```js
const app = express();
// …
app.listen(3000);
```

Was macht jede der beiden Zeilen? Was bedeutet die Fehlermeldung `EADDRINUSE`, und wie behebst du sie?

**✍️ Deine Antwort:**

> die letzte Zeile bestimmt den Port, worauf der Webserver hört. Die erste Zeile erzeugt eine leere Anwendung von Express. EADDRINUSE der Port ist schon belegt.

---

## Frage 3 [3 P] Route

Aus welchen **drei** Bestandteilen besteht eine Route in Express? Zeige sie an einem eigenen Beispiel.
Ein Server hat nur die Route `app.post('/bestellungen', …)`. Was antwortet er auf die Anfrage `GET /bestellungen`, und warum?

**✍️ Deine Antwort:**

> eine Express-Route besteht aus HTTP-Methode (get, post), Pfad ('/buecher') und Handler-Funktion ((req, res) => ...). Beispiel: app.get('/buecher', (req, res) => res.send('Hallo')); Auf GET /bestellungen antwortet der Server mit 404 Not Found (Cannot GET /bestellungen), da Express immer die Kombination aus Methode und Pfad prüft und für GET keine Route existiert.

---

## Frage 4 [4 P] Drei Stellen für Daten

Ein Client schickt diese Anfrage:

```http
POST /saele/2/reservierungen?rabatt=schueler HTTP/1.1
Host: localhost:3000
Content-Type: application/json

{"film":"Lola rennt","plaetze":2}
```

**(a)** Wie lautet die erste Zeile der passenden Route (`app.post(…`)?
**(b)** Mit welchem Ausdruck liest du im Handler die Werte `2` (der Saal), `schueler` und `Lola rennt`?
**(c)** Welche dieser drei Werte sind im Handler **Strings**, auch wenn sie wie eine Zahl aussehen?

**✍️ Deine Antwort:**

> (a) app.post(express.json()); (b) entweder req.params, req.query oder req.body (c) req.params und req. query

---

## Frage 5 [4 P] `app.use(express.json());`

Was macht diese Zeile? Warum muss sie **vor** den Routen stehen? Was passiert in einer POST-Route, die `req.body.film` liest, wenn die Zeile fehlt? Für welche Routen brauchst du die Zeile **nicht**?

**✍️ Deine Antwort:**

> die zeile ist darfür, dass das script den hppt body lesen kann. sie muss vor den routen stehen weil sie den http body zugänglich macht. wennn app.use(express.json()) fehlt dann geht req.body.film nicht. (Cannot read body is Undefind) (es kommt ein fehler). ich brauche das für query und params nicht.

---

## Frage 6 [3 P] `res.send` und `res.json`

Worin unterscheiden sich `res.send('Hallo Mensa')` und `res.json({ gruss: 'Hallo Mensa' })`? Nenne auch den `Content-Type` der Antwort.
Wo kommt der Text `Hallo Mensa` an, und wo erscheint er **nicht**?
Was passiert, wenn ein Handler erst `res.send(…)` und danach `res.json(…)` aufruft?

**✍️ Deine Antwort:**

> res.json(...) sendet ein json object und res.send() sendet string.

---

## Frage 7 [4 P] Middleware und `next()`

Was ist eine Middleware in Express? Welche **zwei** Möglichkeiten hat sie, und was passiert, wenn sie keine von beiden nutzt? Nenne zwei Aufgaben, für die man Middleware einsetzt.

**✍️ Deine Antwort:**

> Eine Miiddelware ist eine funktion mit (req, res, next), die zwischen dem eingang und handler läuft(kettenmodell) wie eine passwortkontrolle. Wenn die validierung richtig ist wird mit next weitergegangen und wenn falsch dann bricht die kette ab(die Antwort kommt mit res.send() oder res.json()). wenn next oder res fehlen, hängt die Anfrage.

---

## Frage 8 [3 P] Router

Welches Problem löst ein Router? Nenne die **drei Schritte**, mit denen du einen Router benutzt.
Unter welcher URL ist diese Route erreichbar?

```js
router.get('/verfuegbar', …);
app.use('/buecher', router);
```

**✍️ Deine Antwort:**

> Der Anfang der url wiederholt sich, dafür sammelt ein Router routen. Drei Schritte: 1. Router erstellen const router = express.Router(); 2. routen an router hängen router.get(), 3. router an uri einbinden app.use("/", router); . die url iisrt unter get /buecher/verfuegbar erreichbar

---

## Frage 9 [3 P] Reihenfolge

„Die Reihenfolge im Quellcode bestimmt die Reihenfolge der Ausführung.“ Erkläre an diesen zwei Fällen, was das bedeutet:

**(a)** Warum muss `router.get('/anzahl', …)` **vor** `router.get('/:id', …)` stehen? Was liefert `/raeder/anzahl`, wenn die Reihenfolge vertauscht ist?
**(b)** In Übung 2 ist `/oeffnungszeiten` ohne Ausweis erreichbar, `/buecher` aber nicht. Wodurch wird das erreicht?

**✍️ Deine Antwort:**

> (a) die erste passende route gewinnt (b)

---

## Frage 10 [2 P] Chaining

```js
res.status(201).json(buch);
```

Warum kann man `.json(…)` direkt an `res.status(201)` anhängen? Schreibe die Zeile so um, dass sie **kein** Chaining mehr benutzt.

**✍️ Deine Antwort:**

> res.status gibt wieder ein objekt zurück, dannn kann man es mit chaning weiter benutzen bzw. die nächste funktion aufrufen.
