# 6. Modul 10 kompakt: Zustand, Validierung, Passwörter, WebSockets

**Vorlesung:** `10-nodejs-Teil2.pdf`

**Klausur:** Von Aufgabe 3 (63 P) kennen wir nur 36 Punkte aus den Fotos. Die übrigen 27 Punkte (Teilaufgaben c bis i und k) sind sehr wahrscheinlich **kurze Theoriefragen** wie in Aufgabe 1 und 2. Modul 10 liefert dafür typische Themen. Die Fragen in dieser Datei stammen **nicht** aus deiner Klausur, sie sind im gleichen Stil formuliert.

Den Teil „Formulare“ (GET → `req.query`, POST → `req.body`, Folien 20–22) kennst du schon aus [04-request-und-response.md](04-request-und-response.md).

## 6.1 Zustand: Cookies und Sessions (Folien 7–16)

**Das Problem:** HTTP ist **zustandslos**. Jede Anfrage steht für sich, der Server erkennt nicht von allein, dass zwei Anfragen vom selben Benutzer kommen. Für einen Login oder einen Warenkorb muss die **Anwendung** selbst dafür sorgen (Folie 7).

### Cookies: Daten beim Client

```http
HTTP/1.1 200 OK                               ← Antwort des Servers: Cookie SETZEN
Content-type: text/html
Set-Cookie: name=value
```

```http
GET / HTTP/1.1                                ← jede weitere Anfrage: Browser schickt es MIT
Host: www.example.org
Cookie: name=value
```

- Der Server setzt ein Cookie im **Header der Response** (`Set-Cookie`).
- Der Browser **speichert** es und schickt es bei **jeder weiteren Anfrage** an diese Website im Header `Cookie` mit.
- Nur die Website, die das Cookie gesetzt hat, kann es lesen.
- Ein gesetztes Cookie kann erst in der **nächsten** Anfrage gelesen werden (Folie 11).

| In Express | Code |
| --- | --- |
| Cookie setzen | `res.cookie('rememberme', '1', { expires: new Date(Date.now() + 900000), path: '/' })` |
| Cookie lesen | Middleware `cookie-parser` einbinden: `app.use(cookieParser())`, dann `req.cookies.rememberme` |
| Wichtige Optionen | `expires` (Verfallsdatum), `path`, `domain`, `httpOnly` (nur für den Webserver zugänglich, nicht für JavaScript im Browser) |

### Sessions: Daten beim Server

- Die Sitzungsdaten liegen **auf dem Server**.
- Der Client erhält nur eine **Session-ID** (als Cookie).
- In Express: Middleware `express-session`, Zugriff über `req.session`, Beenden mit `req.session.destroy()`.

```js
import session from 'express-session';

app.use(session({
    secret: 'ilovenode',                  // damit wird das Cookie signiert (Schutz vor Manipulation)
    cookie: { secure: true },             // Cookie nur über HTTPS
}));
```

### Vergleich

| | Cookie | Session |
| --- | --- | --- |
| Wo liegen die Daten? | **beim Client** (im Browser) | **auf dem Server** |
| Was hat der Client? | alle Daten | nur die **Session-ID** (in einem Cookie) |
| Kann der Benutzer die Daten ändern? | **ja**, sie sind manipulierbar | **nein** |
| Welche Daten? | kleine Texte | auch komplexe Daten (Arrays, Objekte) |
| In Express | `res.cookie(…)`, `req.cookies` (`cookie-parser`) | `req.session` (`express-session`) |

> **Mögliche Klausurfrage: Erläutern Sie den Unterschied zwischen Cookies und Sessions. Warum sind Sessions für einen Login besser geeignet?**
>
> - **Cookies** speichern alle Informationen **clientseitig**. Der Server setzt sie mit dem Header `Set-Cookie`, der Browser schickt sie bei jeder weiteren Anfrage im Header `Cookie` mit. Der Benutzer kann die Daten **manipulieren**.
> - **Sessions** speichern die Daten **serverseitig**. Der Client erhält nur eine **Session-ID** als Cookie, mit der der Server die Daten wiederfindet.
> - Für einen Login sind Sessions besser, weil der Benutzer die Daten (z. B. „ist angemeldet“, Benutzerrolle) **nicht verändern** kann: Sie verlassen den Server nicht.

## 6.2 Eingaben prüfen: „Never trust the user“ (Folien 23–29)

- Die **serverseitige** Prüfung von Nutzerdaten ist **zwingend erforderlich** (Folie 23). Eine Prüfung im Browser (`required`, JavaScript) lässt sich umgehen, z. B. mit `curl`. Das kennst du aus PHP, Modul 6.
- **Validieren** = prüfen, ob die Eingabe gültig ist. **Bereinigen** (Sanitizing) = die Eingabe korrigieren, z. B. Leerzeichen abschneiden (`trim`) oder HTML-Zeichen entschärfen (`escape`).
- In Express übernimmt das Modul **`express-validator`** die Prüfung. `check(…)` liefert eine **Middleware**, die vor dem Handler läuft:

```js
app.post('/form', [
    check('name').trim().notEmpty().withMessage('Name is required').isLength({ max: 50 }),
    check('email').isEmail().normalizeEmail(),
    check('age').optional().isInt({ min: 0, max: 100 }),
    validationError,                      // eigene Middleware: bei Fehlern Status 422, sonst next()
], (req, res) => { … });
```

Fällt dir etwas auf? `check('name').trim().notEmpty().withMessage(…)` ist **Chaining**, wie in Klausuraufgabe 3 (b).

> **Mögliche Klausurfrage: Warum reicht es nicht, Formulareingaben im Browser zu prüfen?**
>
> - Die clientseitige Prüfung kann **umgangen** werden: Ein Angreifer schickt den HTTP-Request direkt an den Server (z. B. mit `curl`) oder schaltet JavaScript ab.
> - Der Server darf Eingaben deshalb **nie vertrauen** („Never trust the user“) und muss sie **selbst** validieren und bereinigen.
> - Die Prüfung im Browser dient nur dem Komfort (schnelle Rückmeldung an den Benutzer).

## 6.3 Passwörter speichern (Folien 30–32)

- Passwörter **niemals im Klartext** speichern: Die Datenbank kann in falsche Hände geraten, und viele Nutzer verwenden dasselbe Passwort auf mehreren Seiten.
- Stattdessen einen **Hash-Wert** speichern, z. B. mit dem Modul **`argon2`**:

```js
const hash = await argon2.hash('superPW123');            // beim Registrieren: Hash speichern
const korrekt = await argon2.verify(hash, 'superPW123'); // beim Login: Eingabe gegen den Hash prüfen
```

- Derselbe Aufruf liefert **jedes Mal einen anderen Hash**, weil automatisch ein zufälliger **Salt** erzeugt wird. So haben zwei Benutzer mit gleichem Passwort verschiedene Hashes.
- Die Funktionen sind **asynchron** (`await`, kommt in Sitzung 7). Die asynchrone Variante ist zu bevorzugen, **damit die Event Loop nicht blockiert wird** (Folie 32).

> **Mögliche Klausurfrage: Wie sollten Passwörter in einer Webanwendung gespeichert werden? Begründen Sie.**
>
> - Nicht im Klartext, sondern als **Hash** (z. B. Argon2). Aus dem Hash lässt sich das Passwort nicht zurückrechnen.
> - Gerät die Datenbank in falsche Hände, sind die Passwörter nicht direkt lesbar. Das ist wichtig, weil Nutzer Passwörter oft mehrfach verwenden.
> - Ein zufälliger **Salt** pro Passwort sorgt dafür, dass gleiche Passwörter unterschiedliche Hashes ergeben.
> - Beim Login wird die Eingabe mit `verify` gegen den gespeicherten Hash geprüft.

## 6.4 WebSockets (Folien 34–45)

**Das Problem:** Bei HTTP antwortet der Server nur, wenn der Client **vorher gefragt** hat (Anfrage-Antwort-Prinzip). Der Server kann nicht von sich aus Daten schicken. Für einen Chat ist das ungeeignet.

**WebSockets:**

- ein **TCP-basiertes** Protokoll für eine **bidirektionale** Verbindung zwischen Browser und Server: **Beide** Seiten können jederzeit senden.
- Es ist nur **ein Verbindungsaufbau** nötig. Die TCP-Verbindung bleibt **offen**.
- Der Aufbau geschieht **über HTTP** (Handshake mit Upgrade):

```text
Client ── GET / HTTP/1.1, Upgrade: websocket ──────────▶ Server
Client ◀── HTTP/1.1 101 Switching Protocols ──────────── Server
Client ◀══════ Daten in beide Richtungen ══════════════▶ Server
Client ── Close ───────────────────────────────────────▶ Server
```

- Anwendungen: **Echtzeit**: Chats, Spiele, Server-Monitoring.

```js
// Client (Browser)
const socket = new WebSocket('ws://localhost:8080/');    // bei https: wss://
socket.onopen = function () { socket.send('Hi this is web client.'); };
socket.onmessage = function (e) { console.log('Received: ' + e.data); };
```

> **Mögliche Klausurfrage: Was sind WebSockets? Worin unterscheiden sie sich von HTTP, und wie wird die Verbindung aufgebaut?**
>
> - WebSockets sind ein TCP-basiertes Protokoll für eine **bidirektionale** Verbindung zwischen Browser und Server.
> - Unterschied: Bei HTTP setzt jede Serverantwort eine **Anfrage des Clients** voraus. Bei WebSockets bleibt die Verbindung **offen**, und auch der **Server** kann von sich aus Daten senden.
> - Aufbau: Der Client schickt einen HTTP-GET-Request mit dem Header `Upgrade: websocket`. Der Server antwortet mit `101 Switching Protocols`. Danach läuft die Kommunikation über das WebSocket-Protokoll.
> - Einsatz: Echtzeitanwendungen wie Chats.

## 6.5 Template-Engine (Folien 1–6)

- **Ziel:** saubere **Trennung von Darstellung und Inhalt**, also von HTML und Node.js-Code.
- **Idee:** Eine HTML-Vorlage (**Template**) enthält **Platzhalter**. Die Template-Engine ersetzt sie durch die Werte eines Objekts.
- Beispiel **Mustache**: Platzhalter in doppelten geschweiften Klammern. `{{ }}` **escaped** HTML automatisch.

```html
<div>
    <img src="img/avatars/{{avatar}}" />
    <p>{{name}}</p>
</div>
```

```js
res.render('vorlage.html', { name: 'Klaus', avatar: 'BudSpencer.jpg' });
```

Der Gedanke ist derselbe wie bei PHP in HTML (`<?= htmlspecialchars($name) ?>`), nur liegen Vorlage und Code in getrennten Dateien.

## Bewusst kurz gehalten

Details des WebSocket-Handshakes (Schlüssel, SHA-1), der Servercode mit dem Modul `ws` (Folien 43–45), `consolidate` (Folie 6), `bcryptjs` (Folie 32), die Optionen `resave` und `saveUninitialized` von `express-session` (Folie 15).
