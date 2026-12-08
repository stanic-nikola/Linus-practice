# Feedback Probeklausur Modul 5 (Klausurversion)

Bewertet ist deine **Papierversion** (Commit „Modul 5: Klausurversion“), so wie in der echten Klausur.

| Aufgabe                    | Punkte | Mentor  |
| -------------------------- | -----: | ------: |
| 1 Verarbeitungskette       |      5 |     3,5 |
| 2 Closures und Arrays      |      4 |     1,5 |
| 3 Ausgabe vorhersagen      |      6 |       3 |
| 4 Fehler finden            |      6 |     0,5 |
| 5 Vorlage vervollständigen |      8 |       0 |
| 6 Kurzfragen               |      5 |       0 |
| 7 Klasse implementieren    |      6 |       0 |
| **Summe**                  | **40** | **8,5** |

**Das Wichtigste vorweg:** 19 von 40 Punkten (Aufgaben 5–7) sind leer geblieben. In Aufgabe 6 stecken leichte Punkte (`include`/`require`, `isset`/`empty`, `==`/`===`). Merke dir für die Klausur: erst alle Aufgaben überfliegen, mit den leichten anfangen, und **jede** Teilfrage beantworten. Eine halbe Antwort gibt Teilpunkte, eine leere gibt 0.

Allgemein: Eine Abgabe ohne Tippfehler wirkt überzeugender und professioneller. Lies deine Antworten am Ende noch einmal durch.

---

## Aufgabe 1: Verarbeitungskette (3,5 / 5)

**(I) 2,5 / 4**

- ✅ DNS, TCP-Handshake und TLS in der richtigen Reihenfolge, gut!
- ✅ Du hast verstanden, dass der Server die `.php`-Datei an den PHP-Interpreter weitergibt und HTML zurückkommt.
- ❌ Die Aufgabe nennt den Webserver beim Namen. Wie heißt er, und wie heißt die Nachricht, die der Browser an ihn schickt?
- ❌ „interpretiert in html“: Was macht der Interpreter genau mit dem PHP-Code? Wird PHP „übersetzt“, oder passiert etwas anderes?
- ❌ Der letzte Schritt fehlt: Was macht der Browser mit dem HTML, das er bekommt?
- 💡 Der zweite Teil ab „Also von Client zu server …“ wiederholt Schritt 4 und ist schwer zu lesen („er“ = wer?). Eine nummerierte Liste mit einem Schritt pro Zeile ist klarer.

**(II) 1 / 1** ✅ Richtig.

## Aufgabe 2: Closures und Arrays (1,5 / 4)

**(I) 0 / 2**

- ❌ `$grenzen` gibt es nur **innerhalb** von `$notenrechner`. Von außen kommst du nicht dran.
- 💡 Was gibt `$notenrechner` zurück, wenn man es aufruft? Und wie rufst du dieses Ergebnis dann mit `"master"` und `"gut"` auf?
- ❌ Strings als Array-Schlüssel brauchen Anführungszeichen, und jede Anweisung endet mit `;`.

**(II) 1 / 1** ✅ Richtig.

**(III) 0,5 / 1**

- ✅ Richtig erkannt: Ohne `use` kennt die innere Funktion `$grenzen` nicht.
- ❌ Der Teil „Wozu dient …“ fehlt: Was macht `use` mit der Variable?
- ❌ „es wird nicht returned“: Stimmt das? Probiere es in Schritt 3 mit `check/task-2-closure.php` aus und schau, was PHP meldet.

## Aufgabe 3: Ausgabe vorhersagen (3 / 6)

(1), (2) und (4) sind richtig. ✅

- ❌ (3): Achte auf die Art der Anführungszeichen.
- ❌ (5): Welche Werte zählen bei `empty()` als „leer“? Gehört der String `"0"` dazu?
- ❌ (6): `count` stimmt. Bei welchem Index beginnt ein Array in PHP?

Schreibe in Schritt 3 zu jeder falschen Zeile unter die Tabelle, **warum** PHP diese Ausgabe erzeugt.

## Aufgabe 4: Fehler finden (0,5 / 6)

- ✅ Zeile 17 ist richtig erkannt (0,5 P), aber der Fehler ist ein anderes Wort in der Zeile.
- ❌ Zeile 20 ist korrekt, `$anzahlBestanden++` ist so richtig.

Zu deiner Frage mit dem Dollar: **In PHP beginnt jede Variable immer mit `$`**, egal ob du ihr etwas zuweist oder ihren Wert liest. Ein Unterschied „mit Dollar = Variable, ohne Dollar = Wert“ existiert nicht. Ein Wort ohne `$` hält PHP für eine Konstante oder einen Funktionsnamen. Schau dir Zeile 17 mit dieser Regel noch einmal an: Welches Wort ist eine Variable, hat aber kein `$`?

Hinweise für die anderen drei Fehler:

- Kann eine Funktion auf Variablen zugreifen, die außerhalb von ihr definiert sind? (Hängt mit Aufgabe 6 (II) zusammen.)
- Mit welchem Operator werden Strings in PHP verbunden?
- Wann setzt PHP den Wert einer Variable in einen String ein und wann nicht? (Hängt mit Aufgabe 3 (3) zusammen.)

## Aufgabe 5: Vorlage vervollständigen (0 / 8)


## Aufgabe 6: Kurzfragen (0 / 5)

- ❌ Leer. Hier waren die leichtesten Punkte der Klausur.

## Aufgabe 7: Klasse implementieren (0 / 6)

- ❌ Leer. Schon die Zeile für (I) (eine private Eigenschaft deklarieren) hätte 1 Punkt gegeben.

---

## Deine Korrekturen (Commit „wip“)

Die Punkte oben bleiben, sie gelten für die Papierversion. Hier geht es nur darum, ob deine Korrekturen stimmen.

**Aufgabe 2 (I)**

- ❌ Mit `global` klappt es auch nicht. `$grenzen` ist keine globale Variable, sie steht **in** der äußeren Funktion. Und `global` ist eine eigene Anweisung, kein Teil einer Zuweisung.
- 💡 Der Weg führt nicht über `$grenzen`, sondern über `$notenrechner`. Was bekommst du zurück, wenn du `$notenrechner()` aufrufst? Probiere es in `check/task-2-closure.php` aus.
- ❌ Die Anführungszeichen um `master` und `gut` fehlen immer noch.

**Aufgabe 3**

- ✅ Alle sechs Zeilen stimmen jetzt.
- ❌ Unter der Tabelle fehlt bei (3), (5) und (6) noch das **Warum**.

**Aufgabe 4**

- ✅ Zeile 17 und Zeile 26 hast du jetzt richtig erkannt und korrigiert. Gut, dass du Zeile 20 gestrichen hast.
- ❌ In der Spalte „Was ist falsch?“ steht nur der Code. In der Klausur gibt es die Punkte für die **Ursache**: Schreibe in einem kurzen Satz, warum das falsch ist.
- ❌ Zwei Fehler fehlen noch. Die beiden Hinweise oben zu Funktionen und zur String-Verkettung gelten weiter.

**Aufgabe 6**

- (I) ✅ Im Kern richtig. Ganz genau: Gibt `include` gar keine Meldung aus, oder nur eine schwächere?
- (II) ❌ Noch leer.
- (III) ✅ Die Werte stimmen. ❌ Die Funktion heißt nicht `insert`. In der Klausur kostet so etwas Punkte, weil der Korrektor nur sieht, was dasteht.
- (IV) ✅ Das Beispiel passt. ❌ Die Aufgabe sagt „Erläutern“: Schreibe auch dazu, **was** `===` zusätzlich zu `==` vergleicht.

**Aufgaben 5 und 7**

- ❌ Noch nicht angefangen, und die Dateien in `check/` sind unverändert. Hier stecken 14 Punkte, und dafür gibt es Tests: `php module-05/tests/run-tests.php 5` bzw. `7`.

---

## Was noch fehlt 

- [ ] Fotos der Papierversion in `module-05/paper/`
- [ ] Aufgaben 5 und 7 in den Dateien in `check/` lösen, bis die Tests bestanden sind
- [ ] Aufgabe 2 (I), Aufgabe 4 (zwei Fehler und die Ursachen) und Aufgabe 6 (II) verbessern
- [ ] Erklärungen unter der Tabelle in Aufgabe 3
- [ ] Selbsteinschätzung und 2–3 Sätze unter der Bewertungstabelle
- [ ] Commit „Modul 5: korrigiert“
