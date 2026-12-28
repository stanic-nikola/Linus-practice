# Hausaufgabe 06 B: Klausurtraining JavaScript, Node.js und Express

**Zeit:** ca. 3,5 Stunden, am besten in drei Etappen · **Abgabe:** Branch `session-06-B-homework`

Jede Aufgabe ist einer Aufgabe aus deiner Klausur nachgebaut. Nachschlagen darfst du im [Material aus Sitzung 6](../../SessionExercise/session-06/README.md), in den Folien und auf [MDN](https://developer.mozilla.org/de/).

> **Bitte keine KI-Werkzeuge.** In der Klausur hast du sie auch nicht.

## Start

```bash
git fetch
git switch session-06-B-homework
cd homework/session-06-B
npm install                      # einmalig: lädt Express
node tests/run-tests.js 1        # Tests für Übung 1 (ebenso 2 und 3, g = Gesamtübung, ohne Angabe: alles)
```

Die Tests starten den Server selbst. **Beende vorher deinen eigenen Server**, sonst ist Port 3000 belegt.

Ändere die Tests und die Dateien mit dem Hinweis „GEGEBEN“ nicht, und lass die `TODO`-Kommentare stehen.

## Aufgaben

Die genaue Aufgabe steht als Kommentar oben in jeder Datei. Übernimm Pfade, Namen und Texte **exakt**.

| Nr. | Datei                                                                    | Was du machst                                                                       | Klausur               |     ca. |
| --- | ------------------------------------------------------------------------ | ----------------------------------------------------------------------------------- | --------------------- | ------: |
| 1   | [uebungen/01-chaining/chaining.js](uebungen/01-chaining/chaining.js)     | Chaining: die Originalaufgabe, Chaining selbst bauen, eine kaputte Kette reparieren | 3 (b), 3 P            | 15 Min. |
| 2   | [uebungen/02-klausur-backend/app.js](uebungen/02-klausur-backend/app.js) | die Programmieraufgabe zum Backend mit anderen Daten, mit Timer                     | 3 (l) I und II, 10 P  | 15 Min. |
| 3   | [uebungen/03-vier-fehler/app.js](uebungen/03-vier-fehler/app.js)         | vier Fehler finden, mit Zeilennummer und Lösungsvorschlag                           | Format von 3 (j), 6 P | 15 Min. |
| 4   | [gesamtuebung/](gesamtuebung/app.js)                                     | eine kleine Webanwendung vom Formular bis zum Backend, siehe unten                  | 1 (a), 1 (c), 3 (l)   | 85 Min. |
| 5   | [theorie.md](theorie.md)                                                 | 18 Fragen im Klausurformat, darunter die Originalfragen                             | Aufgaben 1 bis 3      | 80 Min. |

## Gesamtübung: Schneebericht

Skigebiete melden ihre Schneehöhe. Du baust alles einmal selbst: das Formular, das CSS, das Model, das Backend und das JavaScript im Browser. Starte den Server und lass ihn laufen, während du arbeitest:

```bash
node --watch gesamtuebung/app.js     # danach im Browser: http://localhost:3000/
```

| Schritt | Datei                                                                                       | Was du machst                                                    | Test       |     ca. |
| ------- | ------------------------------------------------------------------------------------------- | ---------------------------------------------------------------- | ---------- | ------: |
| 1       | [public/index.html](gesamtuebung/public/index.html)                                         | HTML-Formular mit fünf Feldern                                   | `html`     | 10 Min. |
| 2       | [public/styles.css](gesamtuebung/public/styles.css)                                         | drei CSS-Regeln                                                  | `css`      | 10 Min. |
| 3       | [modules/schneedaten-model.js](gesamtuebung/modules/schneedaten-model.js)                   | Model-Klasse mit drei Methoden                                   | `model`    | 15 Min. |
| 4       | [app.js](gesamtuebung/app.js) und [routes/skigebiete.js](gesamtuebung/routes/skigebiete.js) | zwei Middlewares, Router einbinden, drei Routen                  | `backend`  | 25 Min. |
| 5       | [public/js/script.js](gesamtuebung/public/js/script.js)                                     | Klick, Eingaben lesen, an das Backend schicken, Antwort anzeigen | `frontend` | 20 Min. |

Einen Schritt testest du mit `node tests/run-tests.js css`, die ganze Gesamtübung mit `node tests/run-tests.js g`.

Wenn alle Tests bestehen, prüfe im Browser (Server läuft, Developer Tools → **Network** offen):

- [ ] **Startseite:** Formular mit `winterberg`, `28.12.2026`, `52`, `25`, `11` absenden. Der Browser zeigt den gespeicherten Datensatz als JSON.
- [ ] **Schnellerfassung:** `willingen`, `28.12.2026`, `80`, `35`, `2` eintragen und auf den Button klicken. Der Datensatz erscheint unter dem Button, in Rot. Mit Neuschnee `12` ist er nicht mehr rot.
- [ ] **Network-Tab:** Klicke beide POST-Anfragen an und vergleiche den Request Header `Content-Type` und den Tab **Payload** („view source“). Das Ergebnis trägst du unten ein.

## Rückblick

Kurz ausfüllen, wenn du fertig bist.

|                 | Übung 1 | Übung 2 | Übung 3 | Gesamtübung | Theorie |
| --------------- | ------: | ------: | ------: | ----------: | ------: |
| Zeit in Minuten |         |         |         |             |         |

> **✍️ Übung 2: Wie viele der 10 Tests waren beim ersten Start bestanden, und was hat gefehlt oder war falsch?**
>
> 2 von 10, Die Logik war schnell richtig, mir hat nur das 'verkehrsdaten.' gefehlt

> **✍️ Übung 3: Wie viele der vier Zeilennummern hattest du beim Lesen richtig?**
>
> 3 von 4, Ich habe am Anfang nicht auf Params geachtet.

> **✍️ Network-Tab: Wie sieht der Body der Formular-Anfrage aus, wie der Body der Anfrage von der Schnellerfassung? Welchen `Content-Type` hat jede?**
>
> body skigebiet: gebiet=winterberg&datum=28.12.2026&schneehoehe=52&neuschnee=25&lifte=11 content-type: application/x-www-form-urlencoded
> body erfassung: {"datum":"","schneehoehe":80,"neuschnee":35,"lifte":2} content-type: application/json

> **✍️ Was war am schwierigsten, und was möchtest du in der nächsten Sitzung noch einmal sehen?**
>
> …

## Abgabe

- [ ] `node tests/run-tests.js` zeigt 64 von 64 Tests als bestanden.
- [ ] Die drei Punkte im Browser sind geprüft und abgehakt.
- [ ] In [theorie.md](theorie.md) sind alle 18 Fragen beantwortet.
- [ ] Der Rückblick ist ausgefüllt.

```bash
git add .
git commit -m "Hausaufgabe 6 B: Klausurtraining"
git push
```

Gib Bescheid, wenn alles gepusht ist.
