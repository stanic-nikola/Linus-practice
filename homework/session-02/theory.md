# Teil 1: Theorie (Module 1–4)

Antworte in eigenen Worten direkt unter jeder Frage. Denk an die drei Regeln aus dem Feedback zu Hausaufgabe 1:

1. **Beantworte jede Teilfrage.** Die meisten Fragen haben zwei oder drei Teile. Hake sie einzeln ab.
2. **Verwende die Fachbegriffe korrekt**, z. B. _Element_, _Attribut_, _Selektor_, _Request_, _Response_, _Header_, _Statuscode_.
3. **Gib ein konkretes Beispiel**, wenn danach gefragt wird.

Nachschlagen darfst du in den Unterlagen aus den Sitzungen, z. B. in der [HTTP-Theorie](../../sessionExercise/session-02/module-04-http/theory.md). Schreib aber in eigenen Worten.

---

## Frage 1 – Vom Eintippen bis zur fertigen Seite (Modul 1)

Du gibst `https://www.example.com/kontakt` im Browser ein. Beschreibe die Aufgaben von **Client** und **Server** und nenne die Schritte in der richtigen Reihenfolge, bis die Seite angezeigt wird. Erwähne dabei DNS, den Verbindungsaufbau, Request, Response und das Darstellen.

**✍️ Deine Antwort:**

> der Client guckt erstmal im DNS-Katalog, welche IP-Adresse zu dem Hostname passt., dann kontaktiert er den Server und der Verbindungsaufbau mit TCP Three-Ray Handshake kann beginnen. Der Client fragt den Server, kann ich synchronisen? Der Server antwortet ja, Acknowledgement und fragt den Client zurück, ob ich synchronisen kann, und dann antwortet der Client wieder Acknowledgement und da sind drei Wege. Danach kommt TLS. Das ist die Sicherheitsstufe.

---

## Frage 2 – HTML, CSS und JavaScript (Modul 1)

Welche Aufgabe hat jede der drei Sprachen? Gib zu **jeder** ein kurzes Codebeispiel (eine Zeile reicht).

**✍️ Deine Antwort:**

> HTML baut die Struktur, CSS ist für das Aussehen zuständig und JavaScript für das Verhalten, also User Interaktion.
>
> Zum Beispiel ein Button, der wird in HTML angelegt und in CSS schöner gemacht, und in JavaScript mit Add-Event Listener, get Element by ID, wenn der Button angeklickt wird, dann erscheint der Text unter die Änderung mittels JavaScript.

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

---

## Frage 4 – Formulare (Modul 2)

Erkläre die Aufgabe der Attribute `action`, `method` und `name` in einem Formular. Wozu dienen `for` beim `label` und `id` beim `input`? Was passiert mit einem Feld, das **kein** `name`-Attribut hat?

**✍️ Deine Antwort:**

> Action sagt, was passieren soll, wenn das Formular abgeschickt wird? Methode sagt Get oder Post, je nachdem, welche Methode benutzt wird, get ist nur etwas beim Server anfragen, nichts ändern und Post ist beim Server etwas schicken und dabei kann auch was geändert werden.
>
> Name steht in dem Formular wegen dem Name, die dieses Formular hat. Beziehungsweise dieser Input wird für den Label benutzt, um dieses Feld zu benennen, für Screenreader, für Barrierefreiheit. ID ist, jeder Input hat eine eindeutige ID, zugewiesen wird. Wenn ein Feld kein Name, Attribut hat, dann gibt es auch kein Label und später weiß der Surfer nicht, wo die Antwort gestanden hat.
>
> In dem Action-Attribut steht die Zieladresse.

---

## Frage 5 – Selektoren (Modul 3)

Erkläre die folgenden fünf Selektorarten. Gib zu jeder **ein eigenes CSS-Beispiel** und sage in einem Satz, **welche Elemente** davon getroffen werden.

| Selektorart          | Beispiel | Was wird getroffen?                                  |
| -------------------- | -------- | ---------------------------------------------------- |
| Elementselektor      | `nav`    | Alle Elemente mit dem Element Nav, Navigationsbar.   |
| Klassenselektor      | `.cls`   | Alle Klassen Class cls.                              |
| ID-Selektor          | `#id`    | Alle IDs mit ID.                                     |
| Gruppierter Selektor | `h1, h2` | Das Komma ist ein und, alle Überschriften h1 und h2. |
| Nachfahrenselektor   | `nav a`  | Alle Anker-Elemente in einer Navigationsbar.         |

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

---

## Frage 8 – GET vs. POST (Modul 4)

Nenne **vier** Unterschiede zwischen `GET` und `POST`. Wann verwendest du welche Methode (je ein Beispiel)? Ist `POST` sicherer als `GET`? Begründe.

**✍️ Deine Antwort:**

> Post ist nicht idempotent, das heißt, Post legt beim zehnfachen Abschicken einfach zehn User an, anstatt zu gucken, ob der User schon existiert. Get schickt die Werte zum Beispiel von einem HTML-Formular in der URL mit und Post im HTTP-Body.
>
> Post benutze ich, wenn ich userspezifische Daten eingebe, und Get benutze ich, wenn ich zum Beispiel einen Claude- oder ChatGPT-Link schicken möchte und möchte, dass der andere diese Unterhaltung mitlesen kann. Post und Get haben beide Existenzberechtigung.
>
> Post ist für Passwörter da, aber wenn keine TLS-Verbindung aufgebaut wurde, also kein HTTPS steht, dann ist Post auch Kacke. Und man sollte auf SQL-Injection achten und Co. Post ist nicht pauschal sicher.

---

## Frage 9 – Szenario: die richtige Methode (Modul 4)

Welche HTTP-Methode passt? Begründe jede Wahl in einem Satz.

| Szenario                                                              | Methode | Begründung |
| --------------------------------------------------------------------- | ------- | ---------- |
| a) Die Liste aller Lerngruppen wird angezeigt.                        | GET | GET holt nur Daten, ändert nichts. |
| b) Eine neue Lerngruppe wird angelegt.                                | POST | POST legt einen neuen Datensatz an. |
| c) Nur der Raum einer bestehenden Lerngruppe wird geändert.           | PATCH | PATCH verändert einen bestehenden Datensatz. |
| d) Eine Lerngruppe wird gelöscht.                                     | DELETE | DELETE löscht den Datensatz. |
| e) Ein Programm will nur die Header einer Seite sehen, ohne den Body. | FETCH |            |

---

## Frage 10 – Szenario: der richtige Statuscode (Modul 4)

Welcher Statuscode passt? Nenne **Code und Bezeichnung** und begründe kurz.

| Szenario                                                         | Statuscode | Begründung |
| ---------------------------------------------------------------- | ---------- | ---------- |
| a) Die Seite wurde erfolgreich geliefert.                        | 200 OK |            |
| b) Eine neue Anmeldung wurde gespeichert.                        | 201 Created |            |
| c) Die Adresse `/raumplan.html` gibt es nicht.                   |            |            |
| d) Die Seite ist dauerhaft unter einer neuen Adresse erreichbar. |            |            |
| e) Eine nicht angemeldete Person ruft den internen Bereich auf.  |            |            |
| f) Auf dem Server ist ein Programmfehler aufgetreten.            |            |            |

Was unterscheidet die Klassen `4xx` und `5xx` grundsätzlich?

> 4xx ist Client Error und 5xx ist Server Error.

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

---

## Reflexion

Was war leicht? Was war schwierig? Welche Begriffe möchtest du noch einmal besprechen? Hast du allein gearbeitet oder externe Quellen verwendet? Falls ja, welche?

**✍️ Deine Antwort:**

> Die Statuscode-Klassen kenne ich natürlich: 1xx ist Information, 2xx ist Success, 3xx ist Redirect, 4xx ist Clientfehler, 5xx ist Serverfehler. Aber die einzelnen Nummern kenne ich nicht. Das fand ich schwer. Ich weiß nicht, was mit dem Wort Schutzziele gemeint ist.
>
> Besprechen möchte ich noch Statuscodes und Schutzziele. Und gerne auch noch das, was ich falsch gemacht habe.
>
> Quellen: Claude hat abgetippt, Nikolas theory.md nachgeschlagen, Podcast gehört.
