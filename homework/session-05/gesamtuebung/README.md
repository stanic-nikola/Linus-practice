# Hausaufgabe 05: Gesamtübung „Luftmessnetz Rheinland“

**Zeit:** 90 Minuten · **Hilfsmittel am Rechner:** VS Code, Terminal, Browser mit Developer Tools, Vorlesungsfolien, Material aus den Sitzungen, [MDN](https://developer.mozilla.org/de/), [php.net](https://www.php.net/manual/de/) · **Abgabe:** Branch `homework-session-05`

Eine Übung, in der alles einmal vorkommt, was wir bisher gemacht haben: HTML, CSS, HTTP, PHP und JavaScript. Du baust eine kleine Webanwendung für Luft-Messwerte, vom Formular bis zum JavaScript im Browser. Jede Aufgabe ist so gewählt, dass sie zu einer Aufgabe aus deiner Klausur passt.

> **Bitte keine KI-Werkzeuge** (ChatGPT, Copilot usw.). In der Klausur hast du sie auch nicht. Fehler sind ausdrücklich erwünscht: Sie zeigen uns, was wir noch üben müssen.

|       | Was                                            | Datei                   |        Zeit | Bezug zur Klausur                   |
| ----- | ---------------------------------------------- | ----------------------- | ----------: | ----------------------------------- |
| **A** | **Papier:** vier Aufgaben im Klausurformat     | Foto in `paper/`        |     20 Min. | 1 a, 1 c, 2 a, 3 a                  |
| **B** | **Rechner:** 1. HTML-Formular                  | `index.html`            |     10 Min. | 1 c Formulare                       |
|       | 2. CSS-Selektoren                              | `styles.css`            |      5 Min. | 1 a Selektoren                      |
|       | 3. PHP: Closure aufrufen, Tabelle ausgeben     | `messwerte.php`         |     15 Min. | 2 b Closure-Aufruf                  |
|       | 4. JavaScript: Model-Klasse                    | `js/messdaten-model.js` |     10 Min. | 3 l Model der Programmieraufgabe    |
|       | 5. JavaScript im Browser                       | `js/script.js`          |     20 Min. | 3 l Frontend der Programmieraufgabe |
| **C** | **Kontrolle:** Network-Tab, Papier vergleichen | diese Datei             |     10 Min. |                                     |
|       |                                                | **Summe**               | **90 Min.** |                                     |

Stelle für jeden Block einen Timer. Wenn ein Schritt deutlich länger dauert, notiere das in Teil C und geh zum nächsten Schritt weiter.

## Start

```bash
git switch homework-session-05
cd homework/session-05/gesamtuebung
```

**Terminal 1:** der Server (liefert alle Seiten aus, Beenden mit `Strg` + `C`).

```bash
php -S localhost:8000
```

Startseite: <http://localhost:8000/> · Messwerte: <http://localhost:8000/messwerte.php> · Schnellerfassung: <http://localhost:8000/erfassung.html>

**Terminal 2:** die Tests.

```bash
node tests/run-tests.js          # HTML, CSS und JavaScript (oder nur eine Gruppe: html, css, model)
php tests/run-tests.php          # PHP
```

Ändere die Testdateien und `erfassung.html` nicht. Lass die `TODO`-Kommentare stehen.

---

## Teil A: Papier (20 P, 20 Minuten)

Kugelschreiber, kein Rechner, keine Unterlagen. 1 Punkt ≈ 1 Minute. Schreibe zu jeder Antwort den Buchstaben der Aufgabe und beantworte **jede** Teilfrage. Fotografiere das Blatt danach und lege das Foto in den Ordner `paper/` (den legst du selbst an).

### A [3 P] POST-Request (Originalfrage aus der Klausur, Aufgabe 1 c)

Wo befinden sich die Parameter eines Formulars, die per POST-Request abgesendet wurden, innerhalb des erzeugten HTTP-Requests? Zeigen Sie anhand eines Beispiels mit den Parametern `station` und `feinstaub`, wie die Daten bei einem POST-Request übertragen werden.

### B [6 P] CSS-Selektoren (Format der Klausur, Aufgabe 1 a)

Gegeben ist folgendes HTML-Beispiel:

```html
1 <!DOCTYPE html> 2
<html>
  3
  <head>
    4
    <link rel="stylesheet" type="text/css" href="./styles.css" />
    5
  </head>
  6
  <body>
    7
    <h1>Messstationen</h1>
    8
    <ul id="stadt">
      9
      <li class="verkehr">Aachen Innenstadt</li>
      10
      <li class="verkehr">Köln Ringstraße</li>
      11
      <li class="hintergrund">Jülich Marktplatz</li>
      12
    </ul>
    13
    <ul id="land">
      14
      <li class="wald">Eifel Nord</li>
      15
      <li class="wald">Eifel Süd</li>
      16
      <li class="industrie">Tagebau Hambach</li>
      17
      <li class="hintergrund">Nettetal</li>
      18
      <li class="berg">Hohes Venn</li>
      19
    </ul>
    20
  </body>
  21
</html>
```

Implementieren Sie das zugehörige CSS-File, sodass folgende Eigenschaften erfüllt sind:

- Die Hintergrundfarbe (`background-color`) der Unordered List (`ul`) mit den Stadtstationen soll hellgrau (`lightgray`) sein.
- Alle Verkehrs- und Industriestationen sollen die Schriftfarbe (`color`) rot (`red`) haben.
- Der Innenabstand (`padding`) aller Listenelemente der Landstationen soll 5 Pixel betragen.

### C [4 P] Verarbeitungskette (Format der Klausur, Aufgabe 2 a)

Sie haben die Seite `messwerte.php` in PHP geschrieben und diese mit dem Apache Webserver gehostet. Erläutern Sie kurz die Verarbeitungskette, die abläuft, wenn ein Benutzer ein Formular im Browser absendet, das seine Daten an `messwerte.php` schickt.

### D [7 P] Ausführungsmodell (Originalfrage aus der Klausur, Aufgabe 3 a)

Erläutern Sie das Ausführungsmodell von JavaScript im Browser. Welche Rolle spielt dabei die Event Loop? Kann es beim Zugriff auf Variablen zu Problemen kommen, weil zwei Threads gleichzeitig darauf zugreifen (z. B. Race Conditions)? Erläutern Sie Ihre Antwort.

---

## Teil B: Rechner (60 Minuten)

Lies jede Anforderung wie ein Pflichtenheft und übernimm alle Werte **exakt**.

### Schritt 1: HTML-Formular (10 Min.) → `index.html`

Ergänze im Abschnitt `#melden` ein Formular, das seine Daten per **POST** an `messwerte.php` schickt. Es enthält **genau** diese drei Felder, jeweils mit einem `label`, dessen `for` auf die `id` des Feldes zeigt, und **einen** Button zum Absenden:

| Beschriftung | `type`   | `name` und `id` | Pflichtfeld? |
| ------------ | -------- | --------------- | ------------ |
| Station      | `text`   | `station`       | ja           |
| Datum        | `text`   | `datum`         | ja           |
| Feinstaub    | `number` | `feinstaub`     | ja           |

```bash
node tests/run-tests.js html
```

### Schritt 2: CSS (5 Min.) → `styles.css`

Übertrage deine drei Regeln aus Papieraufgabe B an die markierte Stelle. Wenn ein Test fehlschlägt, korrigiere die Regel in der Datei, **nicht** auf dem Papier.

```bash
node tests/run-tests.js css
```

- [ ] Im Browser: Die Liste der Stadtstationen ist hellgrau hinterlegt, „Tagebau Hambach“ ist rot.

### Schritt 3: PHP (15 Min.) → `messwerte.php`

Die Seite zeigt alle Messwerte als Tabelle. Dein Formular aus Schritt 1 schickt einen neuen Messwert dorthin. Das Annehmen der Formulardaten (`$_POST`) ist gegeben: **Lies diesen Abschnitt im Code**, bevor du anfängst.

**3a** Ermittle den Grenzwert für `"feinstaub"` pro `"tag"` mit der gegebenen Funktion `$grenzwertRechner` und speichere ihn in `$grenzwert`. Schreibe nicht die Zahl hin, sondern rufe die Funktion auf. (Das ist das Muster der Farbmischung aus der Klausur.)

**3b** Gib für jeden Messwert eine Tabellenzeile mit genau drei `<td>` (ohne Attribute) aus. Ist der Feinstaubwert **größer** als `$grenzwert`, bekommt die Zeile `class="kritisch"`, sonst keine Klasse. Gib jeden Wert mit `htmlspecialchars()` aus.

```html
<tr class="kritisch">
  <td>aachen</td>
  <td>10.12.2026</td>
  <td>57</td>
</tr>
<tr>
  <td>koeln</td>
  <td>11.12.2026</td>
  <td>50</td>
</tr>
```

```bash
php tests/run-tests.php
```

- [ ] Im Browser: Formular auf der Startseite mit `juelich`, `14.12.2026`, `62` absenden. Der neue Messwert steht als letzte Zeile in der Tabelle, rot und fett.

### Schritt 4: JavaScript-Model (10 Min.) → `js/messdaten-model.js`

In der Klausur-Programmieraufgabe war ein Model gegeben. Hier baust du eine kleine Version selbst. Die Klasse `MessDaten` hält ihre Datensätze in einer **privaten** Eigenschaft (`#`).

| Methode                              | Rückgabe                                        |
| ------------------------------------ | ----------------------------------------------- |
| `addData(station, datum, feinstaub)` | die ID des neuen Datensatzes (fortlaufend ab 1) |
| `getDataById(id)`                    | der Datensatz als Objekt, oder `null`           |

Ein gespeicherter Datensatz sieht so aus: `{ id: 1, station: 'juelich', datum: '14.12.2026', feinstaub: 62 }`

```bash
node tests/run-tests.js model
```

### Schritt 5: JavaScript im Browser (20 Min.) → `js/script.js`

Das Frontend der Klausur-Programmieraufgabe (dort 10 P), noch ohne Server: Dein Model aus Schritt 4 übernimmt die Rolle des Backends. Den Server und `fetch` ergänzen wir in den nächsten Sitzungen.

Öffne <http://localhost:8000/erfassung.html> und lass die Konsole (F12) offen. Für diesen Schritt gibt es keine Tests, prüfe jede Anforderung selbst und hake sie ab:

- [ ] **5a** Beim Klick auf den Button `neuerEintrag` werden die Felder `station`, `datum` und `feinstaub` gelesen.
- [ ] **5b** Der Datensatz wird mit `messdaten.addData(...)` gespeichert, `feinstaub` dabei als **Zahl** (`input.value` ist immer ein String). Mit der zurückgegebenen ID holst du ihn über `getDataById(...)` wieder aus dem Model.
- [ ] **5c** Im `div` `datensatz` erscheint der Datensatz als JSON-Text: `{"id":1,"station":"juelich","datum":"14.12.2026","feinstaub":62}`
- [ ] **5d** Ist der Feinstaubwert **größer** als `grenzwert`, ist der Text rot (`style.color = 'red'`), sonst wieder normal (`style.color = ''`).
- [ ] **Test:** Erst `62` speichern (rot, `"id":1`), dann `50` (nicht rot, `"id":2`). In der Ausgabe steht `"feinstaub":62`, nicht `"feinstaub":"62"`.

---

## Teil C: Kontrolle (10 Minuten)

**C1 Network-Tab.** Öffne auf der Startseite die Developer Tools → **Network** und setze das Häkchen bei **Preserve log**. Sende das Formular mit `juelich`, `14.12.2026`, `62` ab. Klicke auf den Request an `messwerte.php` und sieh dir Methode, Header `Content-Type` und den Tab **Payload** an. Vergleiche mit deiner Papierantwort A.

> **✍️ Was hat in A gefehlt oder war falsch?**
>
> …

**C2 Papier vergleichen.** Vergleiche Aufgabe C mit [01-verarbeitungskette.md](../../../sessionExercise/session-04/01-php-wiederholung/01-verarbeitungskette.md) und Aufgabe D mit [event-loop.md](../../../sessionExercise/session-04/02-javascript-grundlagen/event-loop.md). Das Papier selbst änderst du nicht mehr.

> **✍️ Was hat in C und D gefehlt oder war falsch?**
>
> …

**C3 Selbsteinschätzung.** Wie viele Punkte hätte deine Papierversion bekommen?

| Aufgabe              | Möglich | Meine Schätzung |
| -------------------- | ------: | --------------: |
| A POST-Request       |       3 |                 |
| B CSS-Selektoren     |       6 |                 |
| C Verarbeitungskette |       4 |                 |
| D Ausführungsmodell  |       7 |                 |
| **Summe**            |  **20** |                 |

> **✍️ Wie lange habe ich insgesamt gebraucht, und welcher Schritt hat am längsten gedauert?**
>
> …

## Abgabe

- [ ] Das Foto der Papieraufgaben liegt in `paper/`.
- [ ] `node tests/run-tests.js` und `php tests/run-tests.php` zeigen alle Tests als bestanden.
- [ ] Die Checkliste in Schritt 5 ist im Browser geprüft und abgehakt.
- [ ] Teil C ist ausgefüllt.

```bash
git add .
git commit -m "Hausaufgabe 5: Gesamtübung"
git push -u origin homework-session-05
```

Gib Bescheid, wenn alles gepusht ist. Ich korrigiere zuerst deine **Papierversion** mit Punkten wie in der Klausur, danach besprechen wir den Code gemeinsam.
