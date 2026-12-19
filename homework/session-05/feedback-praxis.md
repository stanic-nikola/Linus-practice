# Feedback Hausaufgabe 05 (Stand: 19.12.)

Zwischenstand, damit du weitermachen kannst. Bewertet ist der Commit „wip“ vom 19.12.

| Teil                           | Status                                         |
| ------------------------------ | ---------------------------------------------- |
| Gesamtübung Teil A (Papier)    | **7 von 20 Punkten**                           |
| Gesamtübung Schritt 1 HTML     | ✅ 7 von 7 Tests                               |
| Gesamtübung Schritt 2 CSS      | ✅ 3 von 3 Tests                               |
| Gesamtübung Schritte 3, 4, 5   | ❌ noch nicht angefangen                       |
| Gesamtübung Teil C             | ❌ noch leer                                   |

**Das Wichtigste vorweg:** Am Rechner mit Tests klappt es: Klasse, Formular und CSS sind richtig. Auf dem Papier gehen die Punkte verloren, und die Klausur ist auf Papier. Zwei Regeln für Teil A:

1. **1 Punkt ≈ 1 Aussage.** Aufgabe C hat 4 Punkte, deine Antwort ist ein Satz.
2. **Jede Teilfrage beantworten.** Aufgabe D fragt nach der Event Loop, das Wort kommt in deiner Antwort nicht vor.

---

## Gesamtübung Teil A: Papier (7 / 20)

Bewertet ist die Abschrift in `paper/teil-a-antworten.md`. Ein Foto des Blatts liegt nicht im Ordner.

| Aufgabe              | Möglich | Erreicht |
| -------------------- | ------: | -------: |
| A POST-Request       |       3 |      1,5 |
| B CSS-Selektoren     |       6 |        3 |
| C Verarbeitungskette |       4 |      1,5 |
| D Ausführungsmodell  |       7 |        1 |
| **Summe**            |  **20** |    **7** |

**A (1,5 / 3)**

- ✅ „im HTTP-Body“ ist richtig.
- ❌ So wie in deinem Beispiel sehen die Daten im Body nicht aus. Welches Zeichen steht zwischen Name und Wert, und welches zwischen zwei Parametern?
- ❌ Ein Beispiel für einen Request hat mehr als die Daten. Was steht in der ersten Zeile, und was kommt vor dem Body?
- 💡 Teil C1 (Network-Tab → Payload → „view source“) zeigt dir genau diese Antwort.

**B (3 / 6)**

- ✅ Alle drei Deklarationen stimmen, und du kennst das Komma für zwei Selektoren.
- ❌ Alle drei Selektoren sind falsch. `body ul #stadt` und `body ul #land` treffen **kein einziges** Element.
- 💡 Ein Leerzeichen heißt „irgendwo darin“. Liegt das Element mit der ID `stadt` **in** einem `ul`, oder **ist** es das `ul`?
- 💡 Regel 2: Rot werden sollen die Zeilen 9, 10 und 16 im HTML. Woran erkennst du diese Elemente: an einer ID oder an einer Klasse?
- 💡 Regel 3: Wer bekommt den Innenabstand, die Liste oder ihre Listenelemente?
- 💡 In deiner `styles.css` stehen alle drei Regeln richtig. Vergleiche sie mit dem Papier. In der Klausur gibt es keinen Test, der dir den Fehler zeigt.

**C (1,5 / 4)**

- ✅ Die Reihenfolge stimmt, und du nennst Apache und den PHP-Interpreter beim Namen. Das hat in der Modul-5-Klausur noch gefehlt.
- ❌ An jeder Station fehlt, **was** dort passiert:
  - Wie heißt die Nachricht, die der Browser schickt, und wo stehen darin die Formulardaten?
  - Was macht der Interpreter mit dem Skript, und was kommt dabei heraus?
  - „dann wieder zurück“: Was genau schickt Apache zurück?
  - Was macht der Browser am Ende damit?
- 💡 Schreibe eine nummerierte Liste, ein Schritt pro Zeile.

**D (1 / 7)**

- ✅ Die Grundidee stimmt: erst der Code, der sofort laufen kann, der Rest später.
- ❌ Die Fachbegriffe fehlen. Wie viele Threads führen deinen Code aus? Wie heißt der Ort, an dem er abgearbeitet wird? Wo warten die Callbacks, und wer kümmert sich solange um den Timer?
- ❌ Die Event Loop fehlt ganz (2 P). Was prüft sie, und was macht sie dann?
- ❌ Race Conditions (2 P): Du erklärst, was das ist. Gefragt ist: Kann das in JavaScript passieren, **ja oder nein**, und warum? Der Hinweis steckt in der Frage nach den Threads.
- ❌ `const` schützt nicht vor Race Conditions. Was verhindert `const`?
- 💡 Übung 5 hast du richtig gelöst, du kannst das Modell also anwenden. Jetzt musst du es in Worten beschreiben können: [event-loop.md](../../SessionExercise/session-04/02-javascript-grundlagen/event-loop.md).


## Gesamtübung Teil B: Rechner

- ✅ **Schritt 1:** Formular mit POST an `messwerte.php`, drei Felder mit passendem `label`, alle Pflichtfelder, ein Button.
- ✅ **Schritt 2:** Alle drei Regeln richtig.
- ❌ **Schritt 3:** `messwerte.php` ist unverändert. Tipp zu 3a: Was gibt `$grenzwertRechner` zurück, wenn du es aufrufst? Das ist die Frage aus der Modul-5-Klausur, Aufgabe 2 (I).
- ❌ **Schritt 4:** `js/messdaten-model.js` ist unverändert. Das ist die Klasse aus Übung 4 mit weniger Feldern, die hast du schon gebaut.
- ❌ **Schritt 5:** `js/script.js` ist unverändert. Das Muster ist das von Übung 6. Mach Übung 6 zuerst fertig.

---

## Was noch fehlt


- [ ] Gesamtübung Schritte 3, 4 und 5, bis `node tests/run-tests.js` und `php tests/run-tests.php` alles bestehen
- [ ] Teil C: C1 Network-Tab, C2 Vergleich, C3 Selbsteinschätzung
- [ ] Commit „Hausaufgabe 5: Gesamtübung“ und pushen
