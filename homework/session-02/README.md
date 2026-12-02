# Hausaufgabe 02: Wiederholung Module 1–4

**Zeit:** etwa 70–80 Minuten (plus 10 Minuten optional) · **Hilfsmittel:** VS Code, Live Server, Browser mit Developer Tools, Dokumentation (z. B. [MDN](https://developer.mozilla.org/de/)) · **Abgabe:** deine bearbeiteten Dateien aus diesem Ordner

Diese Hausaufgabe wiederholt alles, was wir bisher gemeinsam gemacht haben: Web-Grundlagen (Modul 1), HTML (Modul 2), CSS (Modul 3) und das HTTP-Protokoll (Modul 4). PHP brauchst du dafür **nicht**.

Bearbeite die vier Teile der Reihe nach. Schreibe Erklärungen in eigenen Worten. Wenn du etwas nachschlägst, notiere die Quelle in der Reflexion am Ende von [theory.md](theory.md). **Bitte keine KI-Werkzeuge** (ChatGPT, Copilot usw.) verwenden.

> **Tipp aus Hausaufgabe 1:** Lies die Anforderungen wie ein Pflichtenheft. Arbeite sie als Checkliste ab und übernimm Werte **exakt** (z. B. `name="vorname"`, nicht `name="username"`). Ein Wert, der nur „ungefähr passt“, ist in der Klausur falsch.

| Teil | Inhalt                            | Dateien                                                                          | Zeit                         |
| ---- | --------------------------------- | -------------------------------------------------------------------------------- | ---------------------------- |
| 1    | Theorie (12 Fragen)               | [theory.md](theory.md)                                                           | 25 Min.                      |
| 2    | Praxisprojekt „Lerngruppen-Börse“ | [index.html](index.html), [styles.css](styles.css)                               | 30–35 Min.                   |
| 3    | Klausurähnliche CSS-Aufgabe       | [exam-exercise.html](exam-exercise.html), [exam-exercise.css](exam-exercise.css) | 10 Min.                      |
| 4    | HTTP-Praxis (curl optional)       | [http-practice.md](http-practice.md)                                             | 15 Min. (+ 10 Min. optional) |

---

## 1. Theorie (25 Minuten)

Öffne [theory.md](theory.md) und beantworte die zwölf Fragen direkt darunter. Die Fragen 1–2 gehören zu Modul 1, 3–4 zu Modul 2, 5–6 zu Modul 3 und 7–12 zu Modul 4.

**Akzeptanzkriterien**

- [ ] Alle zwölf Fragen sind beantwortet, jede Teilfrage einzeln.
- [ ] Wo ein Beispiel verlangt ist, steht ein konkretes Beispiel.
- [ ] Bei den Szenario-Tabellen (Fragen 9 und 10) steht zu jeder Zeile eine Begründung.
- [ ] Die Reflexion ist ausgefüllt.

---

## 2. Praxisprojekt: Lerngruppen-Börse (30–35 Minuten)

Erstelle in `index.html` und `styles.css` eine Seite, auf der Studierende sich für eine Lerngruppe anmelden können. Die Dateien enthalten TODO-Kommentare als Startpunkte. Lass die TODO-Kommentare stehen.

### HTML

1. Ergänze einen passenden Titel im Browser-Tab: `Lerngruppen-Börse`.
2. Im `header` stehen eine Hauptüberschrift (`h1`), ein kurzer Einführungssatz und eine `nav` mit Sprunglinks zu `#gruppen` und `#anmeldung`.
3. Im Abschnitt `#gruppen` stehen eine Überschrift (`h2`), ein kurzer Absatz und eine **ungeordnete** Liste mit **mindestens drei** Lerngruppen (Fach, Wochentag und Uhrzeit, z. B. „Datenbanken – Mittwoch, 16:00 Uhr“).
4. Im Abschnitt `#anmeldung` stehen eine Überschrift (`h2`), ein kurzer Hinweis und ein Formular mit `action="https://httpbin.org/get"` und `method="get"`.
5. Das Formular enthält **genau** diese Felder, jeweils mit `label`, passender eindeutiger `id` und dem angegebenen `name`:

   | Beschriftung      | `type`     | `name`     | Pflichtfeld? | Weitere Attribute        |
   | ----------------- | ---------- | ---------- | ------------ | ------------------------ |
   | Vorname           | `text`     | `vorname`  | ja           |                          |
   | E-Mail-Adresse    | `email`    | `email`    | ja           |                          |
   | Semester          | `number`   | `semester` | ja           | `min="1"` und `max="12"` |
   | Wunschtermin      | `date`     | `termin`   | nein         |                          |
   | Online teilnehmen | `checkbox` | `online`   | nein         | `value="ja"`             |

   Das `for` jedes Labels zeigt auf die `id` seines Feldes. Ergänze einen Button zum Absenden.

6. Im `footer` stehen ein Hinweis, dass dies eine Übungsseite ist, und ein Link „Nach oben“, der zu `#seitenanfang` springt.

### CSS

Setze die Gestaltung ausschließlich in `styles.css` um:

1. Verwende mindestens je einen **Elementselektor**, **Klassenselektor**, **ID-Selektor**, **gruppierten Selektor** und **Nachfahrenselektor**.
2. `body`: Hintergrund `#f5f3ee`, Schriftfarbe `#2b2b2b`, gut lesbarer Zeilenabstand, kein äußerer Standardabstand des Browsers.
3. `header`: Hintergrund `#3b2f63`, weiße Schrift, Innenabstand. Die Navigationslinks sind weiß und haben Abstand zueinander.
4. `main`: höchstens `760px` breit und mittig. Auf schmalen Fenstern bleibt links und rechts Innenabstand.
5. `.karte` mit **genau** diesen Werten: weißer Hintergrund, `padding: 20px`, `border: 1px solid #d6d0c4`, `margin-bottom: 24px`.
6. `#anmeldung` bekommt zusätzlich einen linken Rand `6px solid #3b2f63`.
7. `h1` und `h2` erhalten **gemeinsam** (gruppierter Selektor) keinen oberen Außenabstand.
8. Beschriftungen und Formularfelder stehen untereinander und haben gut erkennbaren Abstand. Der Button hat sichtbaren Hintergrund und Rahmen.

**Akzeptanzkriterien**

- [ ] Alle HTML-Anforderungen 1–6 sind erfüllt, alle `name`-Werte stimmen exakt.
- [ ] Ein Klick auf jedes Label setzt den Cursor ins richtige Feld.
- [ ] Ohne Vorname, E-Mail oder Semester lässt sich das Formular nicht absenden.
- [ ] Alle CSS-Anforderungen 1–8 sind erfüllt, die Werte stimmen exakt.
- [ ] Die Seite sieht auch in einem schmalen Browserfenster ordentlich aus.

---

## 3. Klausurähnliche CSS-Aufgabe (10 Minuten)

Öffne `exam-exercise.html` und lies die Struktur. **Ändere das HTML nicht.** Schreibe in `exam-exercise.css` **eine Regel pro Anforderung**:

1. Das Element mit `id="pflicht"` erhält `background-color: #eef4ff`.
2. Nur `li`-Elemente **innerhalb** von `#wahl` erhalten `padding: 6px`. Die Liste in `#pflicht` bleibt unverändert.
3. Alle Elemente mit `class="online"` erhalten `font-style: italic`, in **beiden** Listen.
4. Nur Elemente mit der Klasse `hinweis` **innerhalb** von `#pflicht` erhalten `color: #b02a37`. Der Hinweis in `#wahl` bleibt schwarz.
5. `h1` und `h2` erhalten mit **einer** Regel (gruppierter Selektor) `font-family: Georgia, serif`.
6. Nur Links **innerhalb** von `#pflicht` erhalten `color: #14532d`.

**Zusatzfrage zur Spezifität:** Angenommen, in der CSS-Datei stünden zusätzlich diese beiden Regeln:

```css
#highlight {
  color: purple;
}
#pflicht li {
  color: orange;
}
```

Welche Farbe hat der Text „Datenbanken“? Begründe deine Antwort als Kommentar am Ende von `exam-exercise.css`.

Öffne die Seite mit Live Server und kontrolliere jede Anforderung. Achte besonders auf den Unterschied zwischen einer Regel für das Element mit einer ID (`#pflicht`) und einer Regel für seine Nachfahren (`#pflicht li`).

---

## 4. HTTP-Praxis (15 Minuten, curl optional)

Öffne [http-practice.md](http-practice.md). Dort analysierst du HTTP-Nachrichten und untersuchst dein eigenes Formular aus Teil 2 im Network-Tab (GET und POST). Aufgabe 3 mit `curl` im Terminal ist **optional**.

**Akzeptanzkriterien**

- [ ] Die Tabelle zu Aufgabe 1 ist vollständig ausgefüllt.
- [ ] Die Vergleichstabelle GET/POST enthält deine echten Beobachtungen aus dem Network-Tab.
- [ ] Das Formular in `index.html` ist am Ende wieder auf `method="get"` und `action="https://httpbin.org/get"` eingestellt.
- [ ] _Optional:_ Zu jeder bearbeiteten curl-Aufgabe stehen der Befehl und deine Antwort.

---

## Start mit Live Server

Öffne diesen Ordner in VS Code. Klicke mit der rechten Maustaste auf `index.html` und wähle **Open with Live Server**. Für Teil 3 öffne `exam-exercise.html` auf dieselbe Weise.

## Abgabe

1. Prüfe alle Akzeptanzkriterien und lies deine Texte einmal auf Tippfehler durch.
2. Committe deine Änderungen und pushe sie auf den Branch **`homework`**:

   ```bash
   git switch homework
   git add homework/session-02
   git commit -m "Hausaufgabe 02: Wiederholung Module 1-4"
   git push
   ```

3. Gib Bescheid, wenn alles gepusht ist. Ich schaue mir deine Lösung vor der nächsten Sitzung an.
