# Hausaufgabe 04: PHP abschließen, JavaScript-Grundlagen üben

**Hilfsmittel:** VS Code, Terminal, Browser, Vorlesungsfolien, [php.net](https://www.php.net/manual/de/), [MDN](https://developer.mozilla.org/de/) · **Abgabe:** Branch `homework-session-04`

> **Bitte keine KI-Werkzeuge** (ChatGPT, Copilot usw.). In der Klausur hast du sie auch nicht. Fehler sind erwünscht: Sie zeigen uns, was wir noch üben müssen.

Alle Übungsdateien liegen in [sessionExercise/session-04](../../sessionExercise/session-04/README.md). Du bearbeitest sie direkt dort, auf deinem Branch.

```bash
git switch -c homework-session-04
```

## Teil 1: PHP (ca. 1 Stunde)

PHP ist nach dieser Hausaufgabe abgeschlossen. Ab jetzt geht es mit JavaScript und Node.js weiter.

| Nr. | Aufgabe | Pflicht? |
| --- | --- | --- |
| 1.1 | [PHP-Arbeitsblatt](../../sessionExercise/session-04/01-php-wiederholung/arbeitsblatt.md) **auf Papier**, Timer 30 Minuten. Fotos in `homework/session-04/paper/` | ✅ |
| 1.2 | PHP-Übung 3 (Fehler finden) und Übung 4 (Closures): alle Tests grün | ✅ |
| 1.3 | PHP-Übungen 1 und 2 (Summe, Tabelle) | wenn Zeit bleibt |

```bash
# im Ordner sessionExercise/session-04
php 01-php-wiederholung/tests/run-tests.php
```

Committen:

```bash
git add homework/session-04 sessionExercise/session-04/01-php-wiederholung
git commit -m "Hausaufgabe 4: PHP"
```

## Teil 2: JavaScript (ca. 2 Stunden)

| Nr. | Aufgabe | Pflicht? |
| --- | --- | --- |
| 2.1 | [JavaScript-Arbeitsblatt](../../sessionExercise/session-04/02-javascript-grundlagen/arbeitsblatt.md), die Aufgaben, die wir in der Sitzung nicht geschafft haben, **auf Papier**. Fotos in `paper/` | ✅ |
| 2.2 | [event-loop.md](../../sessionExercise/session-04/02-javascript-grundlagen/event-loop.md) lesen. Danach Aufgabe 1 des Arbeitsblatts **noch einmal** ohne Vorlage auf Papier beantworten | ✅ |
| 2.3 | JavaScript-Übungen 1 bis 5: alle Tests grün | ✅ |
| 2.4 | Übung 6 (Browser): alle Anforderungen in `script.js` erfüllt | ✅ |

```bash
# im Ordner sessionExercise/session-04/02-javascript-grundlagen
node tests/run-tests.js
```

Committen:

```bash
git add homework/session-04 sessionExercise/session-04/02-javascript-grundlagen
git commit -m "Hausaufgabe 4: JavaScript"
```

## Akzeptanzkriterien

- [ ] Fotos beider Arbeitsblätter liegen in `homework/session-04/paper/`.
- [ ] PHP-Übungen 3 und 4: alle Tests bestanden.
- [ ] JavaScript-Übungen 1–5: alle Tests bestanden, Übung 6 funktioniert im Browser.
- [ ] Bei Übung 5 (Event Loop) steht unter jeder falschen Vorhersage ein Kommentar, **warum** die Reihenfolge anders ist.
- [ ] In PHP-Übung 3 und JavaScript-Übung 3 (b) steht bei jedem korrigierten Fehler ein kurzer Kommentar mit der Ursache.

## Abgabe

```bash
git push -u origin homework-session-04
```

Gib Bescheid, wenn alles gepusht ist.
