# Teil 1: Theorie (Module 1–4)

Antworte in eigenen Worten direkt unter jeder Frage. Denk an die drei Regeln aus dem Feedback zu Hausaufgabe 1:

1. **Beantworte jede Teilfrage.** Die meisten Fragen haben zwei oder drei Teile. Hake sie einzeln ab.
2. **Verwende die Fachbegriffe korrekt**, z. B. _Element_, _Attribut_, _Selektor_, _Request_, _Response_, _Header_, _Statuscode_.
3. **Gib ein konkretes Beispiel**, wenn danach gefragt wird.

Nachschlagen darfst du in den Unterlagen aus den Sitzungen, z. B. in der [HTTP-Theorie](../../sessionExercise/session-02/module-04-http/theory.md). Schreib aber in eigenen Worten.

## 💬 Feedback vorab

Du hast alle Fragen bearbeitet, und bei HTTP-Methoden, URL und Box-Modell sitzt schon viel. Oft fehlt aber eine Teilfrage, ein Beispiel oder eine Begründung. **Der Professor sieht nur, was auf dem Papier steht.**

**Deine Aufgabe:** Lies das Feedback zu jeder Frage und schreib unter **✍️ Verbesserte Antwort** eine neue, vollständige Antwort. Bei 🟢 reicht es, den genannten Punkt zu ergänzen. Bitte ohne KI.

Eine Abgabe ohne Tippfehler und in Schriftsprache (statt gesprochener Sprache) wirkt sicherer und professioneller.

## 📌 Noch offen (Stand: 04.12.)

- [ ] **Frage 8:** Deine verbesserte Antwort gehört zu Frage 11. Die Unterschiede GET/POST fehlen noch.
- [ ] **Frage 9e:** noch nicht verbessert
- [ ] **Frage 10:** Codes korrigieren und **alle Begründungen** ergänzen
- [ ] **Frage 11:** noch nicht verbessert
- [ ] **Teil 4:** [http-practice.md](http-practice.md) ist noch komplett leer

Suche in dieser Datei nach **📌**. Dort steht jeweils, was noch fehlt.

---

## Frage 1 – Vom Eintippen bis zur fertigen Seite (Modul 1)

Du gibst `https://www.example.com/kontakt` im Browser ein. Beschreibe die Aufgaben von **Client** und **Server** und nenne die Schritte in der richtigen Reihenfolge, bis die Seite angezeigt wird. Erwähne dabei DNS, den Verbindungsaufbau, Request, Response und das Darstellen.

**✍️ Deine Antwort:**

> der Client guckt erstmal im DNS-Katalog, welche IP-Adresse zu dem Hostname passt., dann kontaktiert er den Server und der Verbindungsaufbau mit TCP Three-Ray Handshake kann beginnen. Der Client fragt den Server, kann ich synchronisen? Der Server antwortet ja, Acknowledgement und fragt den Client zurück, ob ich synchronisen kann, und dann antwortet der Client wieder Acknowledgement und da sind drei Wege. Danach kommt TLS. Das ist die Sicherheitsstufe.

**💬 Feedback: 🟡 teilweise**

✅ DNS, TCP-3-Way-Handshake und TLS in der richtigen Reihenfolge.
❌ Du hörst nach dem Verbindungsaufbau auf. Es fehlen **Request, Response, Darstellen** und die **Aufgabe des Servers**. Tipp: Nummeriere die Schritte.

**✍️ Verbesserte Antwort:**

> Der Client schickt einen Request an den Server, der Server schickt einen Response und der Client stellt die Response vom Server im Browser dar. Der Server hat die Aufgabe, dem Client auf seine Fragen jederzeit zu antworten.

---

## Frage 2 – HTML, CSS und JavaScript (Modul 1)

Welche Aufgabe hat jede der drei Sprachen? Gib zu **jeder** ein kurzes Codebeispiel (eine Zeile reicht).

**✍️ Deine Antwort:**

> HTML baut die Struktur, CSS ist für das Aussehen zuständig und JavaScript für das Verhalten, also User Interaktion.
>
> Zum Beispiel ein Button, der wird in HTML angelegt und in CSS schöner gemacht, und in JavaScript mit Add-Event Listener, get Element by ID, wenn der Button angeklickt wird, dann erscheint der Text unter die Änderung mittels JavaScript.

**💬 Feedback: 🟡 teilweise**

✅ Die Aufgaben der drei Sprachen stimmen, und die Button-Idee ist gut.
❌ Verlangt war **echter Code**, je eine Zeile für HTML, CSS und JavaScript. Du beschreibst ihn nur in Worten.

**✍️ Verbesserte Antwort:**

> HTML baut die Struktur, CSS ist für das Aussehen zuständig und JavaScript für das Verhalten, also User Interaktion. <button id="btn">Login</button> #### button{color: green} #### document.addEventListener(function dokument.getElementByID("btn").textContent() = "Hallo"

---

## Frage 3 – Element und Attribut (Modul 2)

**a)** Erkläre den Unterschied zwischen einem **Element** und einem **Attribut**. Nenne im folgenden Code das Element und alle Attribute (jeweils mit Name und Wert).

**b)** In welchem Teil des HTML5-Grundgerüsts steht das Element `<title>`, und wo sieht man seinen Inhalt im Browser?

```html
<a href="#anmeldung" class="button">Jetzt anmelden</a>
```

**✍️ Deine Antwort:**

> a) Das HTML-Element ist a, also ein Anker. Die Attribute sind href und class.
> `href="#anmeldung"` `class="button"`, die Attribute sind. Ein Attribut steht in einem Element, ist Teil davon. Ohne Element gibt es kein Attribut. Aber ohne Attribut kann es ein Element geben.
>
> b) Im head. Den Titel sieht man im Tab des Fensters. Also nicht auf der Webseite, sondern der Tab.

**💬 Feedback: 🟢 gut**

✅ Element, Attribute mit Werten und b) sind richtig.
❌ Erkläre, was ein Element und was ein Attribut **ist**. Wo steht das Attribut genau, und in welcher Form wird es geschrieben?

**✍️ Verbesserte Antwort:**

> ein Element ist ein HTML Tag. Es wird in Klammern geschrieben(<>). Ein Attribut wird innerhalb eines Tags verwendet, um ihn besser für CSS zu beschreiben.

---

## Frage 4 – Formulare (Modul 2)

Erkläre die Aufgabe der Attribute `action`, `method` und `name` in einem Formular. Wozu dienen `for` beim `label` und `id` beim `input`? Was passiert mit einem Feld, das **kein** `name`-Attribut hat?

**✍️ Deine Antwort:**

> Action sagt, was passieren soll, wenn das Formular abgeschickt wird? Methode sagt Get oder Post, je nachdem, welche Methode benutzt wird, get ist nur etwas beim Server anfragen, nichts ändern und Post ist beim Server etwas schicken und dabei kann auch was geändert werden.
>
> Name steht in dem Formular wegen dem Name, die dieses Formular hat. Beziehungsweise dieser Input wird für den Label benutzt, um dieses Feld zu benennen, für Screenreader, für Barrierefreiheit. ID ist, jeder Input hat eine eindeutige ID, zugewiesen wird. Wenn ein Feld kein Name, Attribut hat, dann gibt es auch kein Label und später weiß der Surfer nicht, wo die Antwort gestanden hat.
>
> In dem Action-Attribut steht die Zieladresse.

**💬 Feedback: 🟠 schwach**

✅ `action` (Zieladresse) und `method` stimmen. In deiner `index.html` setzt du `name`, `id` und `for` sogar richtig.
❌ `name` hat **nichts mit dem Label** zu tun. Schau dir nach dem Absenden deines Formulars die URL an: Wofür steht `vorname=` dort?
❌ Ein Feld ohne `name` hat nichts mit einem fehlenden Label zu tun. Probier es aus: Entferne bei einem Feld `name` und sende das Formular ab.
❌ `for`/`id`: Was passiert, wenn du auf ein Label klickst?

**✍️ Verbesserte Antwort:**

> das Nameattribut ist zum Zuordnen für den Server gedacht und ist der Schlüssel vom Argumenten Paar.

---

## Frage 5 – Selektoren (Modul 3)

Erkläre die folgenden fünf Selektorarten. Gib zu jeder **ein eigenes CSS-Beispiel** und sage in einem Satz, **welche Elemente** davon getroffen werden.

| Selektorart          | Beispiel     | Was wird getroffen?                                  |
| -------------------- | ------------ | ---------------------------------------------------- |
| Elementselektor      | `nav`        | Alle Elemente mit dem Element Nav, Navigationsbar.   |
| Klassenselektor      | `.karte`     | Alle Klassen Class cls.                              |
| ID-Selektor          | `#anmeldung` | Alle IDs mit ID.                                     |
| Gruppierter Selektor | `h1, h2`     | Das Komma ist ein und, alle Überschriften h1 und h2. |
| Nachfahrenselektor   | `nav a`      | Alle Anker-Elemente in einer Navigationsbar.         |

**💬 Feedback: 🟡 teilweise**

✅ Element-, Gruppen- und Nachfahrenselektor sind richtig.
❌ `.cls` und `#id` sind Platzhalter, keine eigenen Beispiele. Nimm echte Namen aus deiner Seite.
❌ Ein Selektor trifft immer **Elemente**, keine „Klassen“ oder „IDs“. Und wie viele Elemente darf es mit derselben ID geben?

**✍️ Verbesserte Tabelle:**

| Selektorart     | Beispiel   | Was wird getroffen?                                              |
| --------------- | ---------- | ---------------------------------------------------------------- |
| Klassenselektor | .karte     | es werden alle HTML-Elemente getroffen, die Teil der Klasse ist. |
| ID-Selektor     | #anmeldung | eine ID ist eindeutig. Deshalb wird nur eine getroffen.          |

---

## Frage 6 – Box-Modell und Spezifität (Modul 3)

**a)** Nenne die vier Bereiche des Box-Modells von innen nach außen. Wie breit ist die Box insgesamt (ohne `box-sizing`), wenn `width: 200px; padding: 10px; border: 2px solid; margin: 20px;` gesetzt ist? Zeige den Rechenweg.

**b)** Welche Farbe hat der Text? Begründe mit dem Begriff **Spezifität**.

```html
<p id="hinweis" class="wichtig">Bitte Ausweis mitbringen.</p>
```

```css
#hinweis {
  color: green;
}
.wichtig {
  color: red;
}
p {
  color: blue;
}
```

**✍️ Deine Antwort:**

> a) Zuerst kommt das Element, danach Padding, dann Border und danach Margin. 264 px insgesamt. Zweimal den Margin, zweimal Border links und rechts, zweimal Padding links und rechts und einmal die Breite.
>
> b) Der Text hat die Farbe grün, eine ID ist seltener als eine Klasse. Und eine Klasse ist seltener als ein Paragraph. Deshalb ist die Spezifität ID das höchste, Klasse, Mittel und Paragraph oder Element am niedrigsten. Und deshalb ist die Farbe grün.
>
> Am Anfang ist die Farbe blau, die wird durch Rot überschrieben und rot wird durch Grün überschrieben.

**💬 Feedback: 🟡 a) gut, b) Begründung ungenau**

✅ Reihenfolge, 264 px und Grün sind richtig.
❌ a) Schreib den Rechenweg als Rechnung mit Zahlen.
❌ b) „Seltener“ ist kein Fachbegriff. Gib die Spezifität als Zahlen an, z. B. (1,0,0).
❌ b) „Blau wird durch Rot überschrieben …“: Entscheidet hier die **Reihenfolge** im Code? Welche Farbe hätte der Text, wenn `#hinweis` ganz unten stünde?

**✍️ Verbesserte Antwort:**

> 200px + 2*10px + 2*20px +2\*2px = 264px. ID: (1,0,0) Class: (0,1,0) Element: (0,0,1). Die Farben werden deshalb überschrieben, weil die Selektoren immer spezifischer werden, höher gewichtet.

---

## Frage 7 – Aufbau von Request und Response (Modul 4)

Aus welchen vier Teilen besteht eine HTTP-Nachricht? Schreibe einen vollständigen `GET`-Request für die Seite `/kurse?semester=3` auf dem Host `campus.example.org` **und** eine passende erfolgreiche Response mit Statuszeile, mindestens zwei Headern und einem kurzen HTML-Body.

**✍️ Deine Antwort:**

> Die vier Teile einer HTTP-Nachricht sind Methode, URL, Protokoll, also 1.1, 2 oder 3, Header und Body.

```http
GET /kurse?semester=3 [Protokoll]
Host: campus.example.org

HTTP/1.1 200 OK
Date: [Datum]
Server: nginx
Content-Length: [Zahl]

<!DOCTYPE html>
<html lang="de">
  [head, title, body]
```

**💬 Feedback: 🟠 schwach**

✅ Die Grundstruktur von Request und Response stimmt.
❌ Methode, URL und Protokoll sind zusammen nur **ein** Teil. Wie heißt diese erste Zeile, und welcher Teil fehlt noch zwischen Header und Body?

**✍️ Verbesserte Antwort:**

> der Server trennt die verschiedenen HTTP-Nachrichten durch ein Leerzeichen.

```http
GET /kurse?semester=3 HTTPS 3
Host: campus.example.org

HTTP/1.1 200 OK
Date: 2026-12-03
Server: nginx
Content-Length: 27

<!DOCTYPE html>
<html lang="de">
  [head, title, body]

```

---

## Frage 8 – GET vs. POST (Modul 4)

Nenne **vier** Unterschiede zwischen `GET` und `POST`. Wann verwendest du welche Methode (je ein Beispiel)? Ist `POST` sicherer als `GET`? Begründe.

**✍️ Deine Antwort:**

> Post ist nicht idempotent, das heißt, Post legt beim zehnfachen Abschicken einfach zehn User an, anstatt zu gucken, ob der User schon existiert. Get schickt die Werte zum Beispiel von einem HTML-Formular in der URL mit und Post im HTTP-Body.
>
> Post benutze ich, wenn ich userspezifische Daten eingebe, und Get benutze ich, wenn ich zum Beispiel einen Claude- oder ChatGPT-Link schicken möchte und möchte, dass der andere diese Unterhaltung mitlesen kann. Post und Get haben beide Existenzberechtigung.
>
> Post ist für Passwörter da, aber wenn keine TLS-Verbindung aufgebaut wurde, also kein HTTPS steht, dann ist Post auch Kacke. Und man sollte auf SQL-Injection achten und Co. Post ist nicht pauschal sicher.

**💬 Feedback: 🟡 teilweise**

✅ Idempotenz, URL vs. Body und die Sicherheitsfrage (nur HTTPS schützt) sind richtig.
❌ Nur **2 von 4** Unterschieden. Denk an Lesezeichen und Verlauf, Länge der URL und Caching.

**✍️ Verbesserte Antwort:**

> lesezeichen werden mit #coding hinter der URL notiert, damit der Browser weiß, wohin er in der HTML-Seite scrollen muss. Diese lesezeichen werden jedoch nicht an den Server geschickt, beziehungsweise tauchen nicht im Serverlog auf. Deshalb ist dies eine bedeutende Methode für XML-Hacker.

**📌 Noch offen:** Diese Antwort beantwortet Frage **11a** (Fragment), nicht Frage 8. Verschieb sie dorthin. Hier fehlen weiterhin die **zwei weiteren Unterschiede** zwischen GET und POST (siehe Feedback oben). Schreib sie als Liste:

> 1. Idempotenz:
> 2. Wo stehen die Daten (URL oder Body):
> 3.
> 4.

---

## Frage 9 – Szenario: die richtige Methode (Modul 4)

Welche HTTP-Methode passt? Begründe jede Wahl in einem Satz.

| Szenario                                                              | Methode | Begründung                                   |
| --------------------------------------------------------------------- | ------- | -------------------------------------------- |
| a) Die Liste aller Lerngruppen wird angezeigt.                        | GET     | GET holt nur Daten, ändert nichts.           |
| b) Eine neue Lerngruppe wird angelegt.                                | POST    | POST legt einen neuen Datensatz an.          |
| c) Nur der Raum einer bestehenden Lerngruppe wird geändert.           | PATCH   | PATCH verändert einen bestehenden Datensatz. |
| d) Eine Lerngruppe wird gelöscht.                                     | DELETE  | DELETE löscht den Datensatz.                 |
| e) Ein Programm will nur die Header einer Seite sehen, ohne den Body. | FETCH   |                                              |

**💬 Feedback: 🟢 gut, bis auf e)**

✅ a) bis d) sind richtig, PATCH bei c) ist genau erkannt.
❌ e) `fetch` ist eine JavaScript-Funktion, keine HTTP-Methode. Such in der HTTP-Theorie die Methode, die nur die Header liefert, und ergänze die Begründung.

**✍️ Verbesserung e):**

**📌 Noch offen:** Methode **und** Begründung in einem Satz.

> Methode:
> Begründung:

---

## Frage 10 – Szenario: der richtige Statuscode (Modul 4)

Welcher Statuscode passt? Nenne **Code und Bezeichnung** und begründe kurz.

| Szenario                                                         | Statuscode            | Begründung |
| ---------------------------------------------------------------- | --------------------- | ---------- | --- |
| a) Die Seite wurde erfolgreich geliefert.                        | 200 OK                |            |
| b) Eine neue Anmeldung wurde gespeichert.                        | 201 Created           |            |
| c) Die Adresse `/raumplan.html` gibt es nicht.                   | 404 Not Found         |            |
| d) Die Seite ist dauerhaft unter einer neuen Adresse erreichbar. | 30x Permenandly Moved |            |     |
| e) Eine nicht angemeldete Person ruft den internen Bereich auf.  | 403 not authorysied   |            |
| f) Auf dem Server ist ein Programmfehler aufgetreten.            | 50x Server Error      |            |

Was unterscheidet die Klassen `4xx` und `5xx` grundsätzlich?

> 4xx ist Client Error und 5xx ist Server Error.

**💬 Feedback: 🟠 unvollständig**

✅ a), b) und der Unterschied 4xx/5xx sind richtig.
❌ c) bis f) und **alle Begründungen** fehlen. Tipp: Du kennst die Klassen schon. Überleg bei jeder Zeile zuerst, ob es 3xx, 4xx oder 5xx ist, und schlag dann den genauen Code in der HTTP-Theorie nach.
❌ 4xx/5xx: Ergänze einen Satz dazu, **wer** jeweils den Fehler verursacht hat.

**✍️ Verbesserte Tabelle:**

**📌 Noch offen:** Du hast die Codes oben in die Originaltabelle geschrieben. Trag sie bitte **hier** ein, mit diesen Korrekturen:

- d) und f): `30x` und `50x` reichen nicht. Gesucht ist der **genaue** Code mit korrekter Bezeichnung.
- e) `403` passt nicht. Schlag nach, welcher 4xx-Code „nicht angemeldet“ bedeutet und was der Unterschied zu 403 ist.
- In **jede** Zeile gehört eine kurze Begründung (ein Halbsatz reicht).
- Ergänze unten den Satz zu 4xx/5xx: **Wer** hat den Fehler jeweils verursacht?

| Szenario | Statuscode  | Begründung |
| -------- | ----------- | ---------- |
| a)       | 200 OK      |            |
| b)       | 201 Created |            |
| c)       |             |            |
| d)       |             |            |
| e)       |             |            |
| f)       |             |            |

4xx/5xx – wer verursacht den Fehler?

>

---

## Frage 11 – URL, Query und URL-Encoding (Modul 4)

Zerlege die URL in Schema, Host, Port, Pfad, Query-Parameter und Fragment:

`https://campus.example.org:8443/lerngruppen/suche?fach=Web+Engineering&ort=Aachen#ergebnisse`

**a)** Welcher Teil wird **nicht** an den Server geschickt, und wofür wird er verwendet?
**b)** Wie sieht die Query aus, wenn das Feld `name="fach"` den Wert `HTML & CSS` per GET sendet? Warum muss das `&` kodiert werden?

**✍️ Deine Antwort:**

> - Schema: `https` (danach `://`)
> - Host: `campus.example.org`
> - Port: `8443`
> - Pfad: `/lerngruppen/suche`
> - Query: `fach=Web+Engineering&ort=Aachen`
> - Fragment: `#ergebnisse`
>
> a) Fragment, nur Lesezeichen für den Client.
>
> b) Das & muss kodiert werden, weil es einen neuen Query-Parameter trennt. Das Plus ist für Leerzeichen.

**💬 Feedback: 🟢 gut**

✅ Die Zerlegung ist komplett richtig, ebenso die Begründung zum `&`.
❌ a) Was macht der Browser genau mit `#ergebnisse`?
❌ b) Die **Query selbst** fehlt. Schreib sie auf. Wie wird `&` kodiert?

**✍️ Verbesserte Antwort:**

>

---

## Frage 12 – Zustandslosigkeit und HTTPS (Modul 4)

**a)** Was bedeutet es, dass HTTP **zustandslos** ist? Welches Problem entsteht dadurch bei einem Login, und welcher Mechanismus löst es?
**b)** Was ist der Unterschied zwischen HTTP und HTTPS? Nenne die drei Schutzziele von TLS.

**✍️ Deine Antwort:**

> a) Ich weiß nicht genau, was damit gemeint ist. HTTP ist zustandslos, das heißt, der Server hat Amnesie und kennt bei zwei aufeinanderfolgenden Antworten den Kontext nicht.
> Das Problem beim Login kann ich leider nicht beantworten, weil mir der Kontext fehlt.
> Vermutlich schickt der Client einen Session-Cookie mit.
>
> b) HTTP heißt Hypertext Transfer Protocol, HTTPS Hypertext Transfer Protocol Secure. Wenn man eine HTTP-Verbindung aufbaut, braucht man keinen TLS-Handshake (Transport Layer Security), bei HTTPS schon.
> Schutzziele:

**💬 Feedback: 🟡 teilweise**

✅ „Der Server hat Amnesie“ ist ein gutes Bild, und der Session-Cookie ist die richtige Lösung.
❌ a) Überleg: Du loggst dich ein und klickst auf die nächste Seite. Was weiß der Server bei dieser zweiten Anfrage über dich, ohne Cookie? Was wäre die Folge?
❌ b) Die drei Schutzziele fehlen (siehe unten).

**❓ Deine Frage: Was sind „Schutzziele“?**

Ein Schutzziel ist das, was eine Sicherheitsmaßnahme garantieren soll: „Wovor schützt mich TLS?“ Stell dir einen Brief vor, der unterwegs durch fremde Hände geht:

- **Vertraulichkeit:** Niemand unterwegs kann mitlesen. Der Brief ist versiegelt, keine Postkarte. TLS erreicht das durch Verschlüsselung.
- **Integrität:** Niemand kann den Inhalt unbemerkt ändern. Ein gebrochenes Siegel fällt auf.
- **Authentizität:** Der Absender ist wirklich der, der er vorgibt zu sein. Bei TLS beweist das Zertifikat, dass du mit dem echten Server sprichst.

**✍️ Verbesserte Antwort:**

> wenn ich zum Beispiel bei Amazon erstmal was in den Warenkorb lege, dann in den wahren Korb geher lädt die Seite neu, das heißt der Client schickt eine neue Infrage an den Server, und dann, da der Server zustandslos ist, weiß er nicht mehr, wer der Client ist und um das Problem zu lösen, gibt es die Session ID, da schickt der Client alle Informationen mit, damit der Server ihn wieder erkennt. ohne Cookie würde der Server nichts von dir wissen. Es gibt drei schutzziele, die TlS beim verbindungsaufbau sicherstellt: vertraulichkeit, der Inhalt ist sicher. Verschlüsselt hinter einem schlüssel, zum Beispiel mit dem RSA-Verfahren. Integrität, wenn jemand versucht, den Schlüssel zu fälschen., dann wird das unterbunden. Authenticität: der Server speichert Zertifikate von mehreren Personen und weiß dadurch immer ganz genau, welcher Client zu ihm spricht und kann versichern, dass das du bist und kein Fremder.

---

## Reflexion

Was war leicht? Was war schwierig? Welche Begriffe möchtest du noch einmal besprechen? Hast du allein gearbeitet oder externe Quellen verwendet? Falls ja, welche?

**✍️ Deine Antwort:**

> Die Statuscode-Klassen kenne ich natürlich: 1xx ist Information, 2xx ist Success, 3xx ist Redirect, 4xx ist Clientfehler, 5xx ist Serverfehler. Aber die einzelnen Nummern kenne ich nicht. Das fand ich schwer. Ich weiß nicht, was mit dem Wort Schutzziele gemeint ist.
>
> Besprechen möchte ich noch Statuscodes und Schutzziele. Und gerne auch noch das, was ich falsch gemacht habe.
>
> Quellen: Claude hat abgetippt, Nikolas theory.md nachgeschlagen, Podcast gehört.

**💬 Feedback**

✅ Ehrliche Reflexion mit Quellenangabe, danke! Statuscodes und Schutzziele besprechen wir in der nächsten Sitzung.

❓ **Frage zu „Claude hat abgetippt“:** Was genau hat Claude gemacht?
Jede Frage einzeln gestellt, ich habe die beantwortet und Claude hat das in die MD-Datei hier geschrieben.

- Hast du nur **diktiert**, und Claude hat es Wort für Wort aufgeschrieben? ja
- Oder hat Claude auch etwas **umformuliert, ergänzt oder erklärt**? nein, nichts ungeschrieben, eins zu eins übernommen. Aber ich werde das in Zukunft nicht mehr so machen.

**✍️ Deine Antwort:**

>

Fürs Diktieren kannst du die Diktierfunktion von macOS nehmen (zweimal `Fn` drücken). In der Klausur schreibst du aber selbst, also übe das ruhig schon jetzt.
