# Teil 1: Theorie

Antworte kurz in eigenen Worten. Ergänze unter jeder Frage deine Antwort.

---

## 💬 Feedback vorab

### Warum Formulierung so wichtig ist

Bei vielen Antworten merkt man, dass du die Idee grundsätzlich verstanden hast. **In der Klausur sieht der Professor aber nur, was auf dem Papier steht, nicht was du im Kopf hast.** Wenn eine Antwort ungenau, unvollständig oder mit falschen Begriffen formuliert ist, gibt es Punktabzug, auch wenn du es „eigentlich wusstest“.

### Drei Regeln für jede Antwort

1. **Beantworte jede Teilfrage.** Viele Fragen haben 2–3 Teile („Was …? Wo …? Warum …?“). Hake sie einzeln ab.
2. **Verwende die Fachbegriffe richtig.** Zum Beispiel _Element_, _Attribut_, _Selektor_, _Spezifität_, _Statuscode_, _Request/Response_.
3. **Gib ein konkretes Beispiel, wenn danach gefragt wird.** Ein Beispiel zeigt sofort, dass du es wirklich verstanden hast.

Achte außerdem auf Rechtschreibung und Groß-/Kleinschreibung („uli“ → URL, „atrebut“ → Attribut, „succses“ → success). Das kostet nicht immer Punkte, aber es wirkt unsicher.

### Übersicht

| Frage | Thema                     | Bewertung | Kurz gesagt                                |
| :---: | ------------------------- | :-------: | ------------------------------------------ |
|   1   | Client und Server         |    🟡     | Server-Seite fehlt                         |
|   2   | HTTP-Anfrage und -Antwort |    🟠     | Antwort-Teil und Beispiel fehlen           |
|   3   | HTML5-Grundstruktur       |    🟡     | „Wo steht der Titel?“ nicht beantwortet    |
|   4   | Element und Attribut      |    🟡     | Unterschied Element/Attribut fehlt         |
|   5   | HTML, CSS, JavaScript     |    🟡     | Beispiele fehlen                           |
|   6   | Formular-Attribute        |    🟠     | `action` und `name` falsch erklärt         |
|   7   | Selektoren                |    🔴     | Frage verfehlt, bitte wiederholen          |
|   8   | Box-Modell                |    🟢     | Fast richtig, nur präziser formulieren     |
|   9   | Spezifität                |    🟢     | Richtig (nach Korrektur), Begriff ergänzen |

**Legende:** 🟢 gut · 🟡 teilweise · 🟠 schwach · 🔴 nicht erfüllt

---

## Frage 1 – Client und Server

Du gibst die Adresse einer Webseite im Browser ein. Beschreibe die Aufgaben von Client und Server und nenne zwei Schritte, bis du die Seite siehst.

**✍️ Deine Antwort:**

> der browser sucht im DNS die IP die zu dem Server passt, dann fragt er den Verbindungsaufbau an, mittels 3-Way-Handshake. Wenn die verbindung sicher ist, dann fragt der client(browser) die html seite an

### 💬 Feedback: 🟡 teilweise

✅ **Gut:** DNS-Auflösung und TCP-Verbindungsaufbau (3-Way-Handshake) zu nennen, ist stark. Das geht über das Minimum hinaus.

❌ **Fehlt:**

- Die Frage will die **Aufgaben von Client _und_ Server**. Du beschreibst nur den Client. Was macht der Server? Er empfängt die Anfrage, sucht/erzeugt die Seite und schickt sie zurück.
- Der letzte Schritt fehlt: Der Browser **stellt die HTML-Seite dar** (rendert sie).

💡 **So überzeugt die Antwort:**

> Der Client (Browser) stellt eine Anfrage, der Server beantwortet sie und liefert die Dateien (z. B. HTML) zurück.
>
> 1. Der Browser ermittelt über DNS die IP-Adresse des Servers.
> 2. Er schickt eine HTTP-Anfrage (GET) an den Server.
> 3. Der Server sendet eine Antwort mit dem HTML, das der Browser anzeigt.

---

## Frage 2 – HTTP-Anfrage und -Antwort

Was enthält eine HTTP-Anfrage ungefähr, und was kommt in der HTTP-Antwort zurück? Erkläre an einem einfachen Beispiel, was `GET` und ein Statuscode wie `200` bedeuten.

**✍️ Deine Antwort:**

> HTTP-Version, Method, body und session cookie. get:eine methode die keinen http body besitzt und nützliche informationen mit query und params in der uli speichert. 200: ein statuscodes, der als antwort vom server kommt. er heißt succses oder "die daten sind angekommen.

### 💬 Feedback: 🟠 schwach

✅ **Gut:** Methode und Body gehören zur Anfrage. Dass GET keinen Body hat und Daten in der URL überträgt, ist richtig.

❌ **Nicht gut:**

- Das Wichtigste der Anfrage fehlt: **die URL bzw. der Pfad**, also _was_ angefragt wird. Auch **Header** sollten genannt werden. „Session Cookie“ ist ein spezieller Header, nicht das Allgemeine.
- Der zweite Teil der Frage, **was in der Antwort zurückkommt**, ist nicht beantwortet: Statuscode, Header und Body (z. B. die HTML-Seite).
- `200` heißt **„OK“**: Die Anfrage war erfolgreich. „Die Daten sind angekommen“ ist zu ungenau.
- Das verlangte **einfache Beispiel** fehlt.

💡 **So überzeugt die Antwort:**

> **Anfrage:** Methode, URL/Pfad, Header, ggf. Body.
> **Antwort:** Statuscode, Header, Body (z. B. HTML).
>
> **Beispiel:** Der Browser sendet `GET /index.html`, das heißt „gib mir diese Seite“. Der Server antwortet mit `200 OK` und schickt das HTML im Body mit.

---

## Frage 3 – HTML5-Grundstruktur

Wozu dienen `<!doctype html>`, `html`, `head` und `body` in einem HTML5-Dokument? Wo stehen der Seitentitel für den Browser-Tab und der sichtbare Haupttext?

**✍️ Deine Antwort:**

> Doctype sagt, dass es ein HTML-Dokument ist. `<html lang="de">` ist die wurzel dann `<head>` gibt unsichtbare meta informationen. `<body>` beinhaltet text, bilder links

### 💬 Feedback: 🟡 teilweise

✅ **Gut:** `html` als Wurzel, `head` für unsichtbare Metainformationen, `body` für sichtbaren Inhalt: Die Grundidee stimmt.

❌ **Fehlt:**

- Die Frage endet mit **„Wo stehen der Seitentitel … und der sichtbare Haupttext?“**. Das hast du nicht direkt beantwortet. Der Titel steht im **`<title>`-Element innerhalb von `<head>`**, der Haupttext im **`<body>`**.
- Doctype: genauer „sagt dem Browser, dass es ein **HTML5**-Dokument ist“.

💡 **Tipp:** Wenn eine Frage mit einer zweiten Frage endet, ist das oft der Teil, der die Punkte bringt.

---

## Frage 4 – Element und Attribut

Lies `<a href="/kurs" class="hinweis">Zum Kurs</a>`. Was ist das HTML-Element, was sind seine Attribute und was ist der sichtbare Text? Erkläre den Unterschied zwischen Element und Attribut.

**✍️ Deine Antwort:**

> a steht für anker und ist das element, es hat das href und class atrebut.der sichtbare text ist Zum Kurs dahinter befindet sich der link.

### 💬 Feedback: 🟡 gut erkannt, aber unvollständig

✅ **Gut:** `a` als Element, `href` und `class` als Attribute, „Zum Kurs“ als sichtbarer Text: alles richtig erkannt.

❌ **Fehlt:**

- Die Frage verlangt ausdrücklich: **„Erkläre den Unterschied zwischen Element und Attribut.“** Das fehlt komplett.
- Die Werte der Attribute (`/kurs`, `hinweis`) hättest du nennen können.

💡 **So überzeugt die Antwort:**

> Ein **Element** ist der Baustein der Seite (hier ein Link). Ein **Attribut** steht im Start-Tag und gibt dem Element zusätzliche Informationen, z. B. `href="/kurs"` = Linkziel, `class="hinweis"` = Klasse für CSS.

---

## Frage 5 – HTML, CSS und JavaScript

Eine Webseite soll Inhalt anzeigen, gestaltet sein und auf einen Klick reagieren. Welche Aufgaben übernehmen HTML, CSS und JavaScript jeweils? Nenne für jede Sprache ein kleines Beispiel.

**✍️ Deine Antwort:**

> html ist für text, bilder und co zuständig, CSS für das Design und javascipt für die dynamische interaktion mit der Seite

### 💬 Feedback: 🟡 richtig, aber Beispiele fehlen

✅ **Gut:** Die Aufgabenteilung (Inhalt / Design / Interaktion) ist richtig.

❌ **Fehlt:** **Für jede Sprache ein kleines Beispiel** war verlangt. Ohne Beispiele bekommst du hier wahrscheinlich nur einen Teil der Punkte.

💡 **So überzeugt die Antwort:**

| Sprache    | Aufgabe                  | Beispiel                                         |
| ---------- | ------------------------ | ------------------------------------------------ |
| HTML       | Inhalt und Struktur      | `<h1>Willkommen</h1>`                            |
| CSS        | Gestaltung               | `h1 { color: blue; }`                            |
| JavaScript | Verhalten / Interaktion  | Beim Klick auf einen Button erscheint eine Meldung |

---

## Frage 6 – Formular-Attribute

Lies diesen Ausschnitt. Was bewirken `action`, `method`, `type` und `name`? Welcher Wert wird beim Absenden unter welchem Namen übertragen?

```html
<form action="/anmelden" method="post">
  <input type="email" name="kontakt" />
  <button type="submit">Senden</button>
</form>
```

**✍️ Deine Antwort:**

> action ist die action, die ausgeführt wird wenn dass Formular ausgeführt wird. method ist entweder post oder get jenach welche daten gesendet werden, post schickt über htlm body und get über query und params in der url.type ist der type des inputs(text ist text password ist {/_/_} email ist a@b.c. und submut ist abschicken) name ist der tag für labels und co.

### 💬 Feedback: 🟠 `action` und `name` falsch erklärt

✅ **Gut:** Der Unterschied zwischen GET (URL) und POST (Body) ist richtig erklärt.

❌ **Nicht gut (das ist die wichtigste Korrektur):**

- `action` ist **keine Aktion, die ausgeführt wird**. Es ist die **Adresse (URL), an die die Formulardaten geschickt werden**, hier `/anmelden`. „Action ist die Action“ erklärt nichts; vermeide es, das Wort mit sich selbst zu erklären.
- `name` ist **nicht für Labels**. Labels verbinden sich über `for` mit der `id`. `name` ist der **Schlüssel, unter dem der Wert übertragen wird**.
- Die eigentliche Frage fehlt: **„Welcher Wert wird unter welchem Namen übertragen?“**

💡 **So überzeugt die Antwort:**

> - `action="/anmelden"`: Ziel-URL, an die gesendet wird.
> - `method="post"`: Die Daten gehen im Body der Anfrage mit.
> - `type="email"`: Eingabefeld für E-Mail-Adressen, der Browser prüft das Format.
> - `name="kontakt"`: Name, unter dem der Wert übertragen wird.
>
> Beim Absenden wird also die eingegebene E-Mail-Adresse als `kontakt=…` per POST an `/anmelden` geschickt.

---

## Frage 7 – Selektoren

Erkläre, welche Elemente die Selektoren `p`, `#info`, `.hinweis` und `nav a` in diesem Beispiel auswählen. Kann ein Element von mehreren Regeln gleichzeitig betroffen sein?

```html
<nav><a class="hinweis" href="#info">Info</a></nav>
<p id="info" class="hinweis">Treffpunkt: Bibliothek</p>
```

**✍️ Deine Antwort:**

> nav ist eine Navigationsbar mit einem Dropdown-Menü und im Dropdown-Menü sind mehrere Anker. .hinweis damit wird die Hinweisklasse von CSS in HTML angesprochen. #info, dieser Link führt zur ID-Info. p heißt Paragraph und ist ein Textabschnitt

### 💬 Feedback: 🔴 Frage verfehlt, bitte wiederholen

❌ **Nicht gut:**

- Hier hast du die **Frage verwechselt**. Du erklärst, was `nav`, `p` usw. _sind_. Gefragt war, **welche Elemente die Selektoren _auswählen_**.
- Im Beispiel gibt es kein Dropdown-Menü, und `#info` als _Selektor_ ist kein Link.
- Den zweiten Teil der Frage („Kann ein Element von mehreren Regeln betroffen sein?“) hast du nicht beantwortet.

💡 **So überzeugt die Antwort:**

| Selektor   | Wählt aus                                     | Warum                            |
| ---------- | --------------------------------------------- | -------------------------------- |
| `p`        | das `<p>` („Treffpunkt: Bibliothek“)          | Elementselektor                  |
| `#info`    | das `<p>`                                     | es hat `id="info"`               |
| `.hinweis` | **beide**: den Link **und** das `<p>`         | beide haben `class="hinweis"`    |
| `nav a`    | den Link                                      | `<a>` liegt **innerhalb** `<nav>` |

> Ja, ein Element kann von mehreren Regeln gleichzeitig betroffen sein. Das `<p>` wird z. B. von `p`, `#info` und `.hinweis` getroffen.

💡 **Tipp:** Bei so einer Frage am besten jeden Selektor durchgehen und jeweils das konkrete Element aus dem Beispiel nennen.

---

## Frage 8 – Box-Modell

Eine Karte hat einen Rahmen. Wo liegen `padding` und `margin` relativ zu Inhalt und Rahmen? Welcher Wert vergrößert den Abstand **innerhalb** der Karte?

**✍️ Deine Antwort:**

> padding ist der Abstand zwischen Karte und Border, Margin ist der Abstand zur nächsten Border. Das heißt, erst kommt die Karte, dann kommt Padding, dann Border, dann Margin.

### 💬 Feedback: 🟢 fast richtig, nur präziser formulieren

✅ **Gut:** Die Reihenfolge von innen nach außen hast du grundsätzlich richtig.

❌ **Ungenau:**

- Padding liegt zwischen dem **Inhalt** und dem Rahmen, nicht zwischen „Karte und Border“. Die Karte ist ja die ganze Box.
- Die direkte Frage **„Welcher Wert vergrößert den Abstand _innerhalb_ der Karte?“** hast du nicht ausdrücklich beantwortet. Die Antwort ist **`padding`**. Schreib das klar hin, auch wenn es aus deiner Erklärung folgt.

💡 **So überzeugt die Antwort:**

```text
┌──────────── margin (Außenabstand) ────────────┐
│  ┌──────────── border (Rahmen) ────────────┐  │
│  │  ┌──────── padding (Innenabstand) ───┐  │  │
│  │  │             Inhalt                │  │  │
│  │  └───────────────────────────────────┘  │  │
│  └─────────────────────────────────────────┘  │
└───────────────────────────────────────────────┘
```

> Von innen nach außen: Inhalt → `padding` → Rahmen (`border`) → `margin`. `padding` ist der Innenabstand zwischen Inhalt und Rahmen, `margin` der Außenabstand zu anderen Elementen. **Den Abstand innerhalb der Karte vergrößert `padding`.**

---

## Frage 9 – Spezifität

Für `<p id="meldung" class="hinweis">Hallo</p>` gelten diese Regeln. Welche Textfarbe gewinnt und warum?

```css
p {
  color: blue;
}
.hinweis {
  color: green;
}
#meldung {
  color: red;
}
```

**✍️ Deine Antwort:**

> ich würde sagen P gewinnt, weil P ganz außen steht und alles umschließt. Blau. meine Antwort ist falsch, ich habe sie nachgeguckt, aber erst nachdem ich die Antwort gegeben habe, sie ist rot, weil ID eindeutig ist, ist das stärkste. Danach kommt Class und danach kommt Selektor. meine Eselsbrücke ist je rarer ein Element, desto stärker.

### 💬 Feedback: 🟢 richtig (nach Korrektur)

✅ **Gut:**

- Sehr ehrlich, dass du deine erste Antwort korrigiert und angegeben hast, dass du nachgeschaut hast. 👍
- Die Endantwort **Rot** ist richtig, und die Reihenfolge ID > Klasse > Element stimmt.
- Deine Eselsbrücke „je seltener, desto stärker“ ist gut.

❌ **Ungenau:**

- „Danach kommt Selektor“: Alle drei sind Selektoren. Gemeint ist der **Elementselektor** (bzw. Typselektor).
- Den Fachbegriff **Spezifität** solltest du verwenden. Den will der Professor lesen.
- Deine erste Idee („p umschließt alles“) ist ein typischer Denkfehler: In CSS geht es nicht darum, was „außen“ steht, sondern darum, wie **spezifisch** ein Selektor ist.

💡 **So überzeugt die Antwort:**

> Rot gewinnt, weil `#meldung` ein ID-Selektor ist und die höchste **Spezifität** hat (ID > Klasse > Element). Alle drei Regeln treffen das Element, aber die spezifischste setzt sich durch.

---

## Teil 4: Reflexion

**Was war leicht?**

> Ich fand es gut, am Anfang war es einfach, Anforderungsbereich. 1, 2 und 3 waren für mich deutlich getrennt. Das ist cool.

**Was war schwierig?**

> 7, 8 und 9.

**Welche Konzepte möchtest du in der nächsten Sitzung noch einmal erklärt bekommen?**

> Wir können gerne bei der nächsten Sitzung alles nochmal durchgehen, ohne Hilfe, denn merke ich auch, was sitzen geblieben ist.

**Hast du die Aufgaben selbstständig gelöst oder externe Quellen verwendet? Falls ja, welche?**

> Manchmal habe ich Claude gefragt. Bei dem Boxmodell habe Quellcode anzeigen gedrückt und mir das Boxmodell angeguckt?

### 💬 Feedback zur Reflexion

✅ **Gut:** Ehrlich und offen, das ist wichtig.

❌ **Zwei Hinweise:**

- Laut Aufgabenstellung sind nur **VS Code, Live Server und Dokumentation** erlaubt, **keine KI** wie Claude. Für die Klausur ist es wichtig, dass du es ohne Hilfe kannst. Nutze lieber MDN (developer.mozilla.org) zum Nachschlagen.
- „Was war schwierig? 7, 8 und 9“: Schreib dazu, _was_ genau schwierig war (z. B. „Ich wusste nicht, wie Selektoren ausgewählt werden“). Dann können wir gezielt daran arbeiten.

---

## 🎯 Für die nächste Sitzung

1. **Selektoren** (Frage 7): Welcher Selektor trifft welches Element?
2. **Formular-Attribute** (Frage 6): `action`, `method`, `name`, `id`/`for`
3. **HTTP-Request/Response** (Frage 2): Was steht drin, was bedeuten die Statuscodes?

**Allgemein:** Lies jede Frage zweimal und prüfe am Ende, ob du jede Teilfrage beantwortet hast.
