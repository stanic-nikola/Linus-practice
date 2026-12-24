# Hausaufgabe 06: Node.js und Express wiederholen

**Zeit:** ca. 2 Stunden · **Abgabe:** Branch `homework-session-06`

In der Sitzung haben wir die Übungen 1 und 2 gemeinsam gelöst. Hier machst du dasselbe noch einmal **allein**, mit anderen Daten. Nachschlagen darfst du im [Material aus Sitzung 6](../../sessionExercise/session-06/README.md), in den Folien und auf [MDN](https://developer.mozilla.org/de/).

> **Bitte keine KI-Werkzeuge.** In der Klausur hast du sie auch nicht.

## Start

```bash
git switch -c homework-session-06
cd homework/session-06
npm install                                  # einmalig: lädt Express
node --watch uebungen/01-routen/app.js       # Server starten, beenden mit Strg + C
node tests/run-tests.js 1                    # Tests für Übung 1 (ohne Zahl: alle Übungen)
```

Die Tests starten den Server selbst. **Beende vorher deinen eigenen Server**, sonst ist Port 3000 belegt.

Ändere die Tests und das Model in Übung 4 nicht, und lass die `TODO`-Kommentare stehen.

## Aufgaben

Die genaue Aufgabe steht als Kommentar oben in jeder Datei. Übernimm Pfade, Namen und Texte **exakt**.

| Nr. | Datei | Was du machst | ca. |
| --- | --- | --- | ---: |
| 1 | [uebungen/01-routen/app.js](uebungen/01-routen/app.js) | sechs Routen für ein Kino: Text, JSON, Pfad- und Query-Parameter, POST mit Body | 20 Min. |
| 2 | [uebungen/02-router/](uebungen/02-router/app.js) | vier Routen in einen Router verschieben, zwei Middlewares schreiben | 25 Min. |
| 3 | [uebungen/03-fehler-finden/app.js](uebungen/03-fehler-finden/app.js) | sechs Fehler finden und über jede Korrektur die Ursache schreiben | 20 Min. |
| 4 | [uebungen/04-klausur-backend/app.js](uebungen/04-klausur-backend/app.js) | die Klausuraufgabe zum Backend mit anderen Daten, siehe unten | 20 Min. |
| 5 | [theorie.md](theorie.md) | zehn Verständnisfragen in eigenen Worten beantworten | 30 Min. |

## Übung 4: Pegelstände

Dasselbe Format wie Aufgabe 3 (l), Teil I und II deiner Klausur (10 P). Gegeben sind folgende (unvollständige) REST-Schnittstellen:

| Methode | Relative URL | Request Body | Funktion | Beispiel-Rückgabewert |
| --- | --- | --- | --- | --- |
| | `/fluesse/{fluss}` | `{"datum": "20.12.2026", "pegel": "412", "trend": "steigend"}` | Fügt den neuen Datensatz zum Modell hinzu. | `{"datum": "20.12.2026", "pegel": "412", "trend": "steigend"}` |
| | `/fluesse/{fluss}?datum={datum}` | | Gibt den Datensatz für den Fluss `{fluss}` zurück, welcher das Datum `{datum}` hat. | `{"datum": "21.12.2026", "pegel": "398", "trend": "fallend"}` |

Beispiel-URLs: `/fluesse/rur` und `/fluesse/rur?datum=21.12.2026`

**(I)** Ergänze die Methoden für die beiden REST-URLs. Trage sie im Kommentar oben in der Datei ein, dort stehen zwei `?`.

**(II)** Implementiere die beiden Schnittstellen und binde die Routen mit Hilfe eines **Routers** ein. Eine Fehlerbehandlung ist nicht nötig. Das Model ist gegeben, du rufst seine Funktionen nur auf:

- `addData(fluss, datum, pegel, trend)` fügt einen Datensatz zu dem Fluss hinzu und gibt die **ID** des Datensatzes zurück.
- `getDataById(id)` gibt den Datensatz mit dieser ID zurück.
- `getDataByFlussAndDate(fluss, datum)` gibt den Datensatz für diesen Fluss und dieses Datum zurück.

### Zusatz (freiwillig): PUT und DELETE

| Methode | Relative URL | Request Body | Funktion | Beispiel-Rückgabewert |
| --- | --- | --- | --- | --- |
| | `/fluesse/{fluss}?datum={datum}` | `{"pegel": "430", "trend": "fallend"}` | Ändert Pegel und Trend des Datensatzes. | `{"datum": "20.12.2026", "pegel": "430", "trend": "fallend"}` |
| | `/fluesse/{fluss}?datum={datum}` | | Löscht den Datensatz. | `{"datum": "21.12.2026", "pegel": "398", "trend": "fallend"}` |

Weitere Funktionen des Models: `updateData(fluss, datum, pegel, trend)` gibt den geänderten Datensatz zurück, `deleteData(fluss, datum)` den gelöschten.

```bash
node tests/run-tests.js zusatz
```

## Rückblick

Kurz ausfüllen, wenn du fertig bist.

| | Übung 1 | Übung 2 | Übung 3 | Übung 4 | Fragen |
| --- | ---: | ---: | ---: | ---: | ---: |
| Zeit in Minuten | | | | | |

> **✍️ Übung 3: Wie viele der sechs Fehler hast du beim Lesen gefunden, bevor du die Tests gestartet hast?**
>
> …

> **✍️ Was war am schwierigsten, und was möchtest du in der nächsten Sitzung noch einmal sehen?**
>
> …

## Abgabe

- [ ] `node tests/run-tests.js` zeigt 48 von 48 Tests als bestanden (der Zusatz zählt nicht mit).
- [ ] In [theorie.md](theorie.md) sind alle zehn Fragen beantwortet.
- [ ] Der Rückblick ist ausgefüllt.

```bash
git add .
git commit -m "Hausaufgabe 6: Node.js und Express"
git push -u origin homework-session-06
```

Gib Bescheid, wenn alles gepusht ist.
