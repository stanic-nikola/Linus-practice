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

>

---

## Frage 2 – HTML, CSS und JavaScript (Modul 1)

Welche Aufgabe hat jede der drei Sprachen? Gib zu **jeder** ein kurzes Codebeispiel (eine Zeile reicht).

**✍️ Deine Antwort:**

>

---

## Frage 3 – Element und Attribut (Modul 2)

**a)** Erkläre den Unterschied zwischen einem **Element** und einem **Attribut**. Nenne im folgenden Code das Element und alle Attribute (jeweils mit Name und Wert).

**b)** In welchem Teil des HTML5-Grundgerüsts steht das Element `<title>`, und wo sieht man seinen Inhalt im Browser?

```html
<a href="#anmeldung" class="button">Jetzt anmelden</a>
```

**✍️ Deine Antwort:**

>

---

## Frage 4 – Formulare (Modul 2)

Erkläre die Aufgabe der Attribute `action`, `method` und `name` in einem Formular. Wozu dienen `for` beim `label` und `id` beim `input`? Was passiert mit einem Feld, das **kein** `name`-Attribut hat?

**✍️ Deine Antwort:**

>

---

## Frage 5 – Selektoren (Modul 3)

Erkläre die folgenden fünf Selektorarten. Gib zu jeder **ein eigenes CSS-Beispiel** und sage in einem Satz, **welche Elemente** davon getroffen werden.

| Selektorart             | Beispiel | Was wird getroffen? |
| ----------------------- | -------- | ------------------- |
| Elementselektor         |          |                     |
| Klassenselektor         |          |                     |
| ID-Selektor             |          |                     |
| Gruppierter Selektor    |          |                     |
| Nachfahrenselektor      |          |                     |

---

## Frage 6 – Box-Modell und Spezifität (Modul 3)

**a)** Nenne die vier Bereiche des Box-Modells von innen nach außen. Wie breit ist die Box insgesamt (ohne `box-sizing`), wenn `width: 200px; padding: 10px; border: 2px solid; margin: 20px;` gesetzt ist? Zeige den Rechenweg.

**b)** Welche Farbe hat der Text? Begründe mit dem Begriff **Spezifität**.

```html
<p id="hinweis" class="wichtig">Bitte Ausweis mitbringen.</p>
```

```css
#hinweis { color: green; }
.wichtig { color: red; }
p { color: blue; }
```

**✍️ Deine Antwort:**

>

---

## Frage 7 – Aufbau von Request und Response (Modul 4)

Aus welchen vier Teilen besteht eine HTTP-Nachricht? Schreibe einen vollständigen `GET`-Request für die Seite `/kurse?semester=3` auf dem Host `campus.example.org` **und** eine passende erfolgreiche Response mit Statuszeile, mindestens zwei Headern und einem kurzen HTML-Body.

**✍️ Deine Antwort:**

```http

```

---

## Frage 8 – GET vs. POST (Modul 4)

Nenne **vier** Unterschiede zwischen `GET` und `POST`. Wann verwendest du welche Methode (je ein Beispiel)? Ist `POST` sicherer als `GET`? Begründe.

**✍️ Deine Antwort:**

>

---

## Frage 9 – Szenario: die richtige Methode (Modul 4)

Welche HTTP-Methode passt? Begründe jede Wahl in einem Satz.

| Szenario                                                                    | Methode | Begründung |
| --------------------------------------------------------------------------- | ------- | ---------- |
| a) Die Liste aller Lerngruppen wird angezeigt.                              |         |            |
| b) Eine neue Lerngruppe wird angelegt.                                      |         |            |
| c) Nur der Raum einer bestehenden Lerngruppe wird geändert.                 |         |            |
| d) Eine Lerngruppe wird gelöscht.                                           |         |            |
| e) Ein Programm will nur die Header einer Seite sehen, ohne den Body.       |         |            |

---

## Frage 10 – Szenario: der richtige Statuscode (Modul 4)

Welcher Statuscode passt? Nenne **Code und Bezeichnung** und begründe kurz.

| Szenario                                                                   | Statuscode | Begründung |
| -------------------------------------------------------------------------- | ---------- | ---------- |
| a) Die Seite wurde erfolgreich geliefert.                                  |            |            |
| b) Eine neue Anmeldung wurde gespeichert.                                  |            |            |
| c) Die Adresse `/raumplan.html` gibt es nicht.                             |            |            |
| d) Die Seite ist dauerhaft unter einer neuen Adresse erreichbar.           |            |            |
| e) Eine nicht angemeldete Person ruft den internen Bereich auf.            |            |            |
| f) Auf dem Server ist ein Programmfehler aufgetreten.                      |            |            |

Was unterscheidet die Klassen `4xx` und `5xx` grundsätzlich?

---

## Frage 11 – URL, Query und URL-Encoding (Modul 4)

Zerlege die URL in Schema, Host, Port, Pfad, Query-Parameter und Fragment:

`https://campus.example.org:8443/lerngruppen/suche?fach=Web+Engineering&ort=Aachen#ergebnisse`

**a)** Welcher Teil wird **nicht** an den Server geschickt, und wofür wird er verwendet?
**b)** Wie sieht die Query aus, wenn das Feld `name="fach"` den Wert `HTML & CSS` per GET sendet? Warum muss das `&` kodiert werden?

**✍️ Deine Antwort:**

>

---

## Frage 12 – Zustandslosigkeit und HTTPS (Modul 4)

**a)** Was bedeutet es, dass HTTP **zustandslos** ist? Welches Problem entsteht dadurch bei einem Login, und welcher Mechanismus löst es?
**b)** Was ist der Unterschied zwischen HTTP und HTTPS? Nenne die drei Schutzziele von TLS.

**✍️ Deine Antwort:**

>

---

## Reflexion

Was war leicht? Was war schwierig? Welche Begriffe möchtest du noch einmal besprechen? Hast du allein gearbeitet oder externe Quellen verwendet? Falls ja, welche?

**✍️ Deine Antwort:**

>
