# Feedback: Teil 2 (Praxisprojekt) und Teil 3 (Klausuraufgabe)

---

## 💬 Feedback vorab

### Lies die Aufgabe genau, wie ein Pflichtenheft

In der Praxis und in der Klausur gilt: **Es zählt, ob die technischen Anforderungen erfüllt sind.** Die README gibt dir eine genaue Liste: Elemente, Attribute, Namen, Typen, Farben. Der Professor prüft genau diese Punkte nacheinander ab.

Darum:

1. **Arbeite die Anforderungen als Checkliste ab** und hake jeden Punkt ab, wenn er fertig ist.
2. **Übernimm Werte exakt** (`name="vorname"`, nicht `name="username"`). Ein Wert, der „ungefähr passt“, ist in einer Prüfung falsch.
3. **Kopiere nichts aus anderen Aufgaben, ohne es anzupassen.** Dein Formular stammt aus der Sitzungsübung (Login-Formular) und erfüllt die Anforderungen dieser Aufgabe nicht.

**Zu Tippfehlern (z. B. „Übungsalte“ im Footer):** Sie ändern nichts an der Technik, aber eine Abgabe ohne Tippfehler wirkt professioneller und überzeugender. Lies deine Texte vor der Abgabe einmal durch.

### Übersicht

| Teil | Bereich                     | Bewertung | Kurz gesagt                         |
| :--: | --------------------------- | :-------: | ----------------------------------- |
|  2   | HTML: Grundstruktur         |    🟢     | Titel und Struktur korrekt          |
|  2   | HTML: Header und Navigation |    🟢     | Sprunglinks funktionieren           |
|  2   | HTML: Programm              |    🟢     | Alles vorhanden                     |
|  2   | HTML: Anmeldung / Formular  |    🔴     | Falsches Formular, bitte neu machen |
|  2   | HTML: Footer                |    🟢     | Vorhanden                           |
|  2   | CSS (deine eigene Version)  |    🟢     | Alle Anforderungen erfüllt          |
|  3   | Klausuraufgabe              |    🟢     | Alle fünf Regeln richtig            |

**Legende:** 🟢 gut · 🟡 teilweise · 🟠 schwach · 🔴 nicht erfüllt

---

# Teil 2: Praxisprojekt „Campus-Lernabend“

## HTML 1 – Grundstruktur und Titel

### 💬 Feedback: 🟢 erfüllt

✅ **Gut:** HTML5-Grundstruktur ist vollständig, `lang="de"` ist gesetzt, der Titel „Campus-Lernabend“ erscheint im Browser-Tab.

---

## HTML 2 – Header mit Navigation

**✍️ Dein Code:**

```html
<header id="seitenanfang">
  <h1>Campus-Lernabend</h1>
  <p>Hier geht es um ein Campus-Lernsystem, das aufgesetzt wird von Linus Fritz.</p>
  <nav>
    <a href="#programm">Programm</a>
    <a href="#anmeldung">Anmelden</a>
  </nav>
</header>
```

### 💬 Feedback: 🟢 erfüllt

✅ **Gut:** Hauptüberschrift (`h1`), Einführungssatz (`p`) und `<nav>` mit zwei funktionierenden Sprunglinks. `href="#programm"` zeigt richtig auf `id="programm"`, `href="#anmeldung"` auf `id="anmeldung"`. 👍

---

## HTML 3 – Abschnitt `#programm`

**✍️ Dein Code:**

```html
<section id="programm" class="karte">
  <h2>Programm</h2>
  <p>Aachen, 25. November ab 18:00 Uhr:</p>
  <ul>
    <li>Registrierung und Networking</li>
    <li>Keynote: How to build a Team</li>
    <li>GTA VI spielen</li>
  </ul>
</section>
```

### 💬 Feedback: 🟢 erfüllt

✅ **Gut:** `h2`, Absatz mit Ort und Beginn, ungeordnete Liste (`ul`) mit drei `li`, Klasse `karte`: alles da.

---

## HTML 4 + 5 – Abschnitt `#anmeldung` und Formular

**✍️ Dein Code:**

```html
<section id="anmeldung" class="karte">
  <h2>Anmelden</h2>
  <form action="/login" method="post">
    <label for="username">Benutzername:</label>
    <input type="text" name="username" id="username" />
    <label for="password">Passwort:</label>
    <input type="password" name="password" id="password" />
    <label for="mail">E-Mail: </label>
    <input type="email" name="mail" id="mail" />
    <button type="submit">Login</button>
  </form>
</section>
```

### 💬 Feedback: 🔴 falsches Formular, bitte neu machen

✅ **Gut:** Jedes `label` ist über `for` richtig mit der `id` seines Feldes verbunden. Das ist der wichtigste Teil für die Barrierefreiheit, und den hast du verstanden. Der Submit-Button ist vorhanden.

❌ **Nicht gut:** Das ist das **Login-Formular aus der Sitzungsübung**, nicht das verlangte Anmeldeformular.

**Warum `method="get"` und `action="#anmeldung"`?** So bleibt die Seite nach dem Absenden auf dem Anmeldeabschnitt, und du siehst die Werte in der URL, z. B. `?vorname=Linus&email=…&termin=2026-12-05&erinnerung=ja`. Das ist genau das, was du in Theorie-Frage 6 über `name` lernen solltest: **Der `name` ist der Schlüssel in der URL.**

**So sieht es richtig aus:**

```html
<section id="anmeldung" class="karte">
  <h2>Anmeldung</h2>
  <p>Felder mit * sind Pflichtfelder.</p>
  <form action="#anmeldung" method="get">
    <label for="vorname">Vorname *</label>
    <input type="text" id="vorname" name="vorname" required />

    <label for="email">E-Mail-Adresse *</label>
    <input type="email" id="email" name="email" required />

    <label for="termin">Wunschtermin *</label>
    <input type="date" id="termin" name="termin" required />

    <label for="erinnerung">
      <input type="checkbox" id="erinnerung" name="erinnerung" value="ja" />
      Erinnerung per E-Mail
    </label>

    <button type="submit">Anmelden</button>
  </form>
</section>
```

**Tipp zum Testen:** Lass ein Pflichtfeld leer und klick auf „Anmelden“. Der Browser verhindert das Absenden und zeigt eine Meldung. Füll alles aus, dann siehst du die Werte in der Adresszeile.

---

## HTML 6 – Footer und Klasse `karte`

### 💬 Feedback: 🟢 erfüllt

✅ **Gut:** Der Footer enthält einen Hinweis, dass die Seite eine Übung ist. Beide Abschnitte haben `class="karte"`.

---

## CSS – Gestaltung in `styles.css`

### ⚠️ Wichtig: Welche Version bewertet wird

Die eingereichte `styles.css` wurde laut deiner Commit-Nachricht **von Claude überarbeitet**. Erlaubt waren nur VS Code, Live Server und Dokumentation, also **keine KI**. Deshalb bewerte ich **deine eigene Version** aus dem Commit davor (`538d86f`).

**Deine eigene Version erfüllt bereits alle Anforderungen.** Die KI hat nichts ergänzt, was verlangt war, sondern nur Extras (`:hover`, `:focus`, `border-radius`, `box-sizing`, Schriftart). Du brauchst die KI hier also gar nicht, und in der Klausur hast du sie auch nicht.

**✍️ Deine eigene Version (Auszug):**

```css
body {
  background-color: #f3f7fb;
  color: #1d2a35;
  padding: 0px;
  margin: 0px;
  line-height: 1.5;
}
header,
nav {
  background-color: #17324d;
  color: white;
  padding: 10px;
}
header nav {
  background-color: #214466;
  text-align: center;
}
header nav a {
  margin-right: 10px;
  color: white;
}
main {
  max-width: 720px;
  margin: 0 auto;
  padding: 0 16px;
}
.karte {
  background-color: white;
  padding: 5px;
  border: 1px dashed gray;
  margin: 2px;
}
#anmeldung {
  border-left: 3px dashed #0b7285;
}
h1,
h2 {
  margin-top: 0px;
}
button {
  background-color: blue;
  border: 5px dashed red;
}
```

### 💬 Feedback: 🟢 alle Anforderungen erfüllt

| Anforderung                                         | Umsetzung                            |     |
| --------------------------------------------------- | ------------------------------------ | :-: |
| 1. Elementselektor                                  | `body`, `main`, `label`, …           | ✅  |
| 1. Klassenselektor                                  | `.karte`                             | ✅  |
| 1. ID-Selektor                                      | `#anmeldung`                         | ✅  |
| 1. Gruppierter Selektor                             | `h1, h2` und `header, nav`           | ✅  |
| 1. Nachfahrenselektor                               | `header nav`, `header nav a`         | ✅  |
| 2. `body`: Farben, Zeilenabstand, `margin: 0`       | alles exakt                          | ✅  |
| 3. Header dunkel, weiße Schrift, Innenabstand       | ja                                   | ✅  |
| 3. Navigationslinks weiß und getrennt               | `color: white`, `margin-right: 10px` | ✅  |
| 4. `main` max. 720px, mittig, seitlicher Abstand    | exakt richtig 👍                     | ✅  |
| 5. Karten: weiß, dünner Rahmen, Innen-/Außenabstand | ja                                   | ✅  |
| 5. `#anmeldung` farbiger linker Rand `#0b7285`      | ja                                   | ✅  |
| 6. `h1, h2` ohne oberen Außenabstand                | ja                                   | ✅  |
| 6. Abstände an Labels und Feldern                   | ja                                   | ✅  |
| 6. Button mit sichtbarem Hintergrund und Rahmen     | ja                                   | ✅  |

✅ **Besonders gut:**

- `main { margin: 0 auto; }` zum Zentrieren: genau richtig.
- `#anmeldung { border-left: … }` überschreibt den linken Rand von `.karte`. Das funktioniert wegen der **Spezifität** (ID > Klasse), genau das Thema aus Theorie-Frage 9. Du hast es hier schon richtig angewendet!

❌ **Technische Verbesserungen:**

- **`header, nav`** in einer Gruppe ist überflüssig: Das `nav` liegt ja _im_ Header, deshalb bekommt es Padding doppelt, und die Hintergrundfarbe überschreibst du direkt danach wieder mit `header nav`. Hier reicht `header { … }` allein.
- **`0px` → `0`:** Bei null braucht man keine Einheit.

---

# Teil 3: Klausurähnliche CSS-Aufgabe

**✍️ Dein Code:**

```css
#standorte {
  background-color: #eef4ff;
}
#standorte li {
  padding: 8px;
}
#hauptbibliothek {
  border: 2px solid #274690;
}
.barrierefrei {
  font-weight: bold;
}
#standorte a {
  color: #14532d;
}
```

### 💬 Feedback: 🟢 alles richtig 🎉

| Nr. | Anforderung                              | Dein Selektor      | Trifft                                          |     |
| :-: | ---------------------------------------- | ------------------ | ----------------------------------------------- | :-: |
|  1  | Hintergrund für `#standorte`             | `#standorte`       | die Section „Bibliotheken“                      | ✅  |
|  2  | Padding nur für `li` **in** `#standorte` | `#standorte li`    | Haupt- und Nordbibliothek, nicht „Weitere Orte“ | ✅  |
|  3  | Rahmen nur für `#hauptbibliothek`        | `#hauptbibliothek` | nur dieses eine `li`                            | ✅  |
|  4  | Fett für **alle** `.barrierefrei`        | `.barrierefrei`    | Hauptbibliothek **und** Lernraum                | ✅  |
|  5  | Linkfarbe nur **in** `#standorte`        | `#standorte a`     | die zwei Bibliothekslinks                       | ✅  |

✅ **Gut:** Du hast genau den Unterschied verstanden, um den es in der Aufgabe geht:

- `#standorte` → das Element **selbst**
- `#standorte li` → die Elemente **darin** (Nachfahrenselektor, mit Leerzeichen)

Außerdem hast du erkannt, dass `.barrierefrei` **nicht** auf `#standorte` beschränkt werden darf. Das HTML hast du nicht verändert. 👍

💡 **Typische Fehler, die du vermieden hast** (gut für die Klausur zu kennen):

| Falsch                           | Warum falsch                                             |
| -------------------------------- | -------------------------------------------------------- |
| `#standorte { padding: 8px; }`   | Gibt der Section selbst Padding, nicht den `li`          |
| `li { padding: 8px; }`           | Trifft auch die `li` in „Weitere Orte“                   |
| `#standorte .barrierefrei { … }` | Der Lernraum (außerhalb) würde nicht fett                |
| `#standorte, li { … }`           | Komma = Gruppe (beide einzeln), nicht „li in #standorte“ |

---

## 🎯 Für die nächste Sitzung

1. **Formular neu bauen** (HTML 4 + 5): genau nach Tabelle in der README, dann mit Live Server testen und die URL nach dem Absenden ansehen.
2. **CSS ohne KI fertigstellen:** Nimm deine eigene Version (`538d86f`) und übernimm die zwei technischen Verbesserungen (`header, nav` auflösen, `0px` → `0`).

**Allgemein:** Bevor du abgibst, geh die README Punkt für Punkt durch und vergleiche mit deinem Code. Genau so prüft auch der Professor.
