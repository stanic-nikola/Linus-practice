# Feedback Hausaufgabe 6 B (Ohne Theorie)

| Teil                           | Status                        |
| ------------------------------ | ----------------------------- |
| Übung 1 Chaining               | ✅ 10 von 10 Tests            |
| Übung 2 Klausur-Backend        | ✅ 10 von 10 Tests            |
| Übung 3 Vier Fehler            | ✅ 6 von 6 Tests              |
| Gesamtübung Schritt 1 HTML     | ✅ 9 von 9 Tests              |
| Gesamtübung Schritt 2 CSS      | ✅ 3 von 3 Tests              |
| Gesamtübung Schritt 3 Model    | ✅ 9 von 9 Tests              |
| Gesamtübung Schritt 4 Backend  | ✅ 11 von 11 Tests            |
| Gesamtübung Schritt 5 Frontend | ✅ 6 von 6 Tests              |
| Theorie (18 Fragen, 79 P)      | ❌ noch leer                  |
| Rückblick                      | 2 von 4 Fragen, Zeiten fehlen |

Insgesamt bestehen 64 von 64 Tests.

**Das Wichtigste vorweg:** Der ganze Programmierteil ist fertig und richtig, und die Gesamtübung läuft auch im Browser. Offen sind die Theorie und der Rückblick. Zwei Dinge für die Klausur:

1. **In der Klausur zählt die erste Version.** Übung 2 besteht jetzt alle Tests. Dein erster Commit (15:56 Uhr) hatte aber noch vier Lücken, im Rückblick nennst du eine.
2. **Jetzt die Theorie.** Dort liegen die meisten Punkte.

---

## Übung 1: Chaining

- ✅ (a) Eine Anweisung, `get` steht am Ende.
- ✅ (b) `return this` in `add` und `mitRabatt`, `summe` gibt weiter den Wert zurück.
- ✅ (c) Reihenfolge und Begründung stimmen: `get` liefert einen Wert, kein Objekt.
- 💡 (c) Dein Satz nennt die Ursache. Die Folge fehlt: Was passiert, wenn danach `.set(…)` an der Zahl 80 aufgerufen wird? Denk an die Regel: 1 Punkt ≈ 1 Aussage.

## Übung 2: Klausur-Backend

- ✅ Endstand: beide Routen am Router, `express.json()` vor den Routen, Router unter `/strassen` eingebunden.
- ✅ Schon in der ersten Version richtig: beide Pfade mit `:strasse`, und jeder Wert kommt aus der richtigen Stelle (`params`, `body`, `query`).
- ❌ Die erste Version (Commit „Ü2“) hätte in der Klausur geschätzt etwa die Hälfte der 9 Punkte gebracht. Sieh dir den Unterschied an: `git diff 0a0c923 86bad27`. Beantworte für dich:
  - `req.body` war `undefined`. Welche Zeile hat gefehlt?
  - `addData({ … })`: Wie viele Argumente erwartet `addData` laut Aufgabe, und in welcher Form?
  - POST: Was bekommt der Client, wenn eine Route nichts sendet? Was sollte laut Aufgabe zurückkommen?
  - GET: Du hattest `return …` geschrieben. Wer bekommt diesen Wert, und wer nicht?
- 💡 Stell dir diese vier Fragen ab jetzt bei jeder Route, **bevor** du die Tests startest.
- 💡 (I) HTTP-Methoden schreibt man groß. Klein geschrieben ist `post` der Name der Express-Funktion. Das gilt auch für die Tabelle in `routes/skigebiete.js`.
- 💡 `res.send(…)` funktioniert hier, weil du ein Objekt übergibst. Welche Methode schickt **immer** JSON? Das ist Frage 17 in [theorie.md](theorie.md).

## Übung 3: Vier Fehler

- ✅ Alle vier Zeilennummern und alle vier Korrekturen stimmen, der Code läuft.
- ✅ Dein Rückblick ist ehrlich: 3 von 4 beim Lesen, Zeile 44 übersehen.
- 💡 Zeile 44 ist die Frage „Woher kommt der Wert?“. Beim Schreiben (Übung 2) machst du das richtig, beim Lesen hast du es übersehen. Geh bei fremdem Code jede Route mit drei Fragen durch: Stimmt der Pfad? Woher kommt jeder Wert? Was wird zurückgeschickt?
- 💡 Schreib als Lösungsvorschlag die **ganze** korrigierte Zeile hin, nicht nur das geänderte Stück.
- 💡 „ohne querys“ stimmt. Kannst du auch sagen, warum der Teil hinter dem `?` nicht in den Pfad der Route gehört?

## Gesamtübung

- ✅ **Schritt 1:** Formular mit POST an `/skigebiete`, fünf Pflichtfelder mit passendem `label` und richtigem Typ, ein Button.
- ✅ **Schritt 2:** Alle drei Selektoren stimmen. In Hausaufgabe 5 waren auf dem Papier alle drei falsch (`body ul #stadt`). Frage 1 in der Theorie ist dieselbe Aufgabe ohne Test.
- ✅ **Schritt 3:** Private Eigenschaft, drei Methoden, `null`, wenn nichts gefunden wird. Die dritte Methode hast du selbst aus der zweiten abgeleitet.
- ✅ **Schritt 4:** Beide Middlewares stehen vor dem Router, der Router hängt unter `/skigebiete`. Alle drei Routen stimmen: Das Gebiet kommt in Route 1 aus der URL und in Route 3 aus dem Body, und die drei Formularwerte werden zu Zahlen.
- 💡 **Schritt 4:** Auch hier steht `res.send(…)`. Probier es aus: Starte den Server und frage ein Datum ab, das es nicht gibt: `curl -i "http://localhost:3000/skigebiete/winterberg?datum=01.01.2000"`. Was kommt zurück, und welcher `Content-Type`? Ersetze dann `res.send` durch `res.json` und vergleiche.
- ✅ **Schritt 5:** Listener am Button, die Werte werden **im** Listener gelesen, drei davon als Zahlen. Die Antwort erscheint als JSON-Text und wird nur über 20 rot, sonst wieder normal.
- 💡 **Schritt 5:** Zwei Fragen zum Verständnis, beide gehören zu Frage 8 und 10 der Theorie:
  - Warum liest du `.value` im Listener und nicht darüber?
  - Warum steht die Anzeige **im** Callback von `sendeMeldung` und nicht in der Zeile danach?
- ❌ **Browser:** Die drei Prüfungen in der README sind noch nicht abgehakt. Wichtig ist die dritte (Network-Tab), sie ist eine Frage im Rückblick.

## Theorie

[theorie.md](theorie.md) ist unverändert. Beantworte zuerst alle 18 Fragen ohne nachzuschlagen. Ergänze erst danach, mit `Nachtrag:` davor. So sehen wir, was du ohne Hilfe kannst.

## Rückblick

- Die Zeiten in der Tabelle fehlen. Trag sie ein, auch für Übung 2 (vom Start bis „alle Tests bestanden“).
- Übung 2: Ergänze deine Antwort um die drei anderen Lücken von oben.
- Zwei Fragen sind noch offen (Network-Tab, „Was war am schwierigsten?“).

---

## Was noch fehlt

- [ ] [theorie.md](theorie.md): alle 18 Fragen
- [ ] Die drei Prüfungen im Browser, Network-Tab im Rückblick eintragen
- [ ] Rückblick: Zeiten und die offenen Fragen
- [ ] Commit „Hausaufgabe 6 B: Klausurtraining“ und pushen
