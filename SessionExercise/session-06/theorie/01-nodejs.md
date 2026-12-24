# 1. Node.js: JavaScript auf dem Server

**Vorlesung:** `09-nodejs-Teil1.pdf`, Folien 2–12 · **Beispiel:** [beispiele/01-blockierend-und-nicht-blockierend.js](../beispiele/01-blockierend-und-nicht-blockierend.js)

**Klausur:** Das Ausführungsmodell (Event Loop, 7 P) kennst du aus Sitzung 4. Node.js arbeitet **genauso**, nur auf dem Server. Eine Theoriefrage dazu („threadbasiert oder eventbasiert?“) ist gut möglich: Aufgabe 3 heißt „JavaScript | node.js“.

## Was ist Node.js?

- Node.js ist eine **Laufzeitumgebung**: Software, die JavaScript **außerhalb des Browsers** ausführt, vor allem **auf dem Server** (Folie 2).
- Es basiert auf **V8**, der JavaScript-Engine von Google Chrome (Folie 4).
- Es ist **eventbasiert** und **nicht-blockierend**: Es arbeitet mit **einer Event Loop** (Folie 4).
- Vorteil: **eine Sprache** für Client und Server, gleiche Syntax, teilweise gleiche Bibliotheken (Folie 2).

Du startest ein Programm im Terminal mit `node datei.js`. Das kennst du schon aus Sitzung 4.

## PHP mit Apache und Node.js im Vergleich

| | PHP mit Apache | Node.js |
| --- | --- | --- |
| Wer nimmt die HTTP-Anfrage an? | **Apache** (eigener Webserver) | **dein Programm selbst** (es enthält den Webserver) |
| Wie startet der Code? | Apache übergibt jede Anfrage an den PHP-Interpreter, das Skript läuft **von vorn** | Du startest das Programm **einmal** (`node app.js`), es läuft dauerhaft und wartet auf Anfragen |
| Variablen zwischen zwei Anfragen | **weg** (jede Anfrage beginnt neu) | Variablen außerhalb der Handler **bleiben erhalten**, solange das Programm läuft |
| Viele gleichzeitige Anfragen | ein Thread oder Prozess **pro Verbindung** | **ein** Thread mit Event Loop |
| Code geändert | Seite neu laden reicht | Programm **neu starten** (`Strg` + `C`, dann wieder `node app.js`) |

Die dritte Zeile erklärt, warum das Model der Klausuraufgabe (`let infektionsdaten = new InfektionsDaten()`) funktioniert: Das Objekt wird **einmal** beim Start angelegt und speichert die Datensätze im Arbeitsspeicher, bis der Server beendet wird.

## Das Gedankenmodell der Vorlesung: König und Diener (Folie 5)

> Ihr Code ist der König. Der König erteilt seinen Dienern Aufträge und arbeitet weiter, ohne zu warten. Wer fertig ist, stellt sich in einer Schlange an. Es kann immer nur **ein Diener nach dem anderen** berichten.

| Im Bild | In Node.js | Im Browser (Sitzung 4) |
| --- | --- | --- |
| **König** | dein JavaScript-Code: **ein** Thread, **ein** Call Stack | genauso |
| **Diener** | versteckte Threads von Node.js (Bibliothek `libuv`) und das Betriebssystem: Datei lesen, Netzwerk, Timer | Web APIs |
| **Auftrag erteilen** | Funktion mit **Callback** aufrufen, z. B. `fs.readFile(datei, callback)` | `setTimeout(callback, ms)` |
| **Schlange** | **Event Queue** (Warteschlange, FIFO) | Queue |
| **Bericht anhören** | Die **Event Loop** holt den nächsten Callback, wenn der Call Stack **leer** ist | genauso |

Merksatz der Vorlesung (Folie 7): Node.js ist **asynchron + single-threaded**. Events **unterbrechen nicht**, sie **reihen sich ein**.

## Threadbasiert oder eventbasiert (Folie 7)

| | Threadbasierter Webserver (z. B. Apache) | Eventbasierter Webserver (Node.js) |
| --- | --- | --- |
| Prinzip | **ein Thread oder Prozess pro Verbindung** | **ein** Thread, der alle Verbindungen über die Event Loop bedient |
| Warten auf Datei, Datenbank, Netzwerk | Der Thread **wartet** (blockiert) | Auftrag mit **Callback** abgeben, **weiterarbeiten** |
| Gut bei | komplexen Anwendungen mit **viel Rechenlast** | **sehr vielen Verbindungen** mit viel Ein-/Ausgabe (REST-Dienste, Streaming, Chats) |
| Problem | Sehr viele Verbindungen = sehr viele Threads (**C10K-Problem**: 10 000 gleichzeitige Verbindungen) | Eine lange **Berechnung blockiert alle**, weil es nur einen Thread gibt |

## Blockierend und nicht-blockierend (Folie 12)

```js
// blockierend: Der Code wartet in dieser Zeile, bis die Datei gelesen ist.
let data = fs.readFileSync('data.csv');

// nicht-blockierend: Auftrag abgeben, sofort weiterlaufen.
fs.readFile('data.csv', function (err, data) {
    // läuft später, wenn die Datei gelesen ist (Callback)
});
```

Ein Server soll **nie blockieren**: Während `readFileSync` wartet, kann er keine andere Anfrage beantworten. Bei `readFile` läuft er weiter und bedient andere Benutzer.

### „Never block the Event Loop“ (Folie 11)

Auch eine lange **Berechnung** blockiert: Solange dein Code rechnet, ist der einzige Thread besetzt, und kein Callback kommt dran. In einem Server warten dann **alle** Benutzer. Rechenintensive Aufgaben lagert man deshalb aus (Thread Pool von `libuv`, Worker Threads). Im Beispiel siehst du das in Teil 1.3.

## Mögliche Klausurfrage mit Musterantwort

> **Erläutern Sie den Unterschied zwischen einem threadbasierten und einem eventbasierten Webserver. Welches Modell verwendet Node.js, und was darf man dort nicht tun?**

Die Frage hat **drei Teile**. Jeder Teil braucht eine eigene Antwort.

**Teil 1: Unterschied**

- **Threadbasiert:** Der Server startet für **jede Verbindung** einen eigenen Thread oder Prozess. Das ist sinnvoll bei viel Rechenlast, aber problematisch bei sehr vielen Verbindungen, weil dann sehr viele Threads laufen (C10K-Problem).
- **Eventbasiert:** **Ein** Thread bedient alle Verbindungen. Lange dauernde Aufträge (Datei, Datenbank, Netzwerk) werden mit einer **Callback-Funktion** abgegeben. Wenn der Auftrag fertig ist, reiht sich das Event in die **Event Queue** ein.

**Teil 2: Node.js**

- Node.js ist **eventbasiert**: **asynchron und single-threaded**. Die **Event Loop** holt den nächsten Callback aus der Queue, sobald der Call Stack leer ist. Der Server wartet nicht auf Aufträge, sondern arbeitet weiter (**nicht-blockierend**).

**Teil 3: Was man nicht tun darf**

- Die **Event Loop blockieren**, z. B. durch eine lange Berechnung oder blockierende Aufrufe wie `readFileSync`. Weil es nur einen Thread gibt, kann der Server in dieser Zeit **keine andere Anfrage** bearbeiten.

## ❌ Typische Fehler

| ❌ So nicht | Warum falsch | ✅ Stattdessen |
| --- | --- | --- |
| „Node.js ist eine Programmiersprache“ | Die Sprache ist JavaScript | „Node.js ist eine **Laufzeitumgebung** für JavaScript auf dem Server“ |
| „Node.js startet für jede Anfrage einen Thread“ | Das ist das **thread**basierte Modell (Apache) | „**Ein** Thread mit Event Loop, Aufträge laufen über Callbacks“ |
| „Nicht-blockierend heißt parallel“ | Dein Code läuft nie gleichzeitig mit anderem JavaScript-Code | „Asynchron, aber single-threaded“ |
| „Die Callbacks unterbrechen den laufenden Code“ | Events reihen sich in die Queue ein | „Ein Callback läuft erst, wenn der Call Stack leer ist“ |

## Bewusst kurz gehalten

Historie (Folie 3), Größe des Thread Pools von `libuv` (Folie 9), Worker Threads (Folien 10–11): Ein Worker Thread ist eine **eigene** JavaScript-Engine mit **eigener** Event Loop in einem separaten Thread. Er tauscht Daten nur über **Nachrichten** aus (`postMessage`). Einmal gelesen haben reicht.
