# Arbeitsblatt: JavaScript-Grundlagen im Klausurformat

**Auf Papier, mit Kugelschreiber, ohne Rechner.** 24 Punkte, 25 Minuten.

Regeln wie in der Klausur: erst alles überfliegen, mit dem Leichtesten anfangen, **jede Teilfrage** beantworten, Fachbegriffe verwenden.

---

## Aufgabe 1 [7 P] Ausführungsmodell (Originalfrage aus der Klausur)

Erläutern Sie das Ausführungsmodell von JavaScript im Browser. Welche Rolle spielt dabei die Event Loop? Kann es beim Zugriff auf Variablen zu Problemen kommen, weil zwei Threads gleichzeitig darauf zugreifen (z. B. Race Conditions)? Erläutern Sie Ihre Antwort.

> Tipp: Drei Fragen, drei Absätze. Eine kleine Skizze (Call Stack, Web APIs, Queue, Event Loop) hilft.

---

## Aufgabe 2 [8 P] Ausgabe vorhersagen

```js
const stadt = 'Köln';

console.log('3' + 5);                       // (1)
console.log('3' * 5);                       // (2)
console.log('5' === 5);                     // (3)
console.log(`Ich wohne in ${stadt}`);       // (4)
console.log('Ich wohne in ${stadt}');       // (5)
console.log(Boolean('0'));                  // (6)
console.log([10, 20, 30].length);           // (7)
console.log(typeof null);                   // (8)
```

| Zeile | Ausgabe |
| --- | --- |
| (1) | |
| (2) | |
| (3) | |
| (4) | |
| (5) | |
| (6) | |
| (7) | |
| (8) | |

---

## Aufgabe 3 [4 P] Event Loop: Reihenfolge

```js
console.log('A');
setTimeout(() => console.log('B'), 0);

function f() {
    console.log('C');
    setTimeout(() => console.log('D'), 0);
}

f();
console.log('E');
```

**(I) [2 P]** In welcher Reihenfolge erscheinen die Buchstaben?

**(II) [2 P]** Begründen Sie, warum `B` nicht direkt nach `A` erscheint, obwohl die Wartezeit 0 ms ist.

---

## Aufgabe 4 [5 P] Fehler finden

Das Programm soll `Summe: 508` ausgeben.

```js
 1  const daten = [
 2      { datum: '08.01.2021', neuinfiziert: '411' },
 3      { datum: '09.01.2021', neuinfiziert: '97' },
 4  ];
 5
 6  function summe(datensaetze, feld) {
 7      const ergebnis = 0;
 8      for (const datensatz in datensaetze) {
 9          ergebnis += datensatz.feld;
10      }
11      return ergebnis;
12  }
13
14  console.log('Summe: ${summe(daten, "neuinfiziert")}');
```

Finden Sie die **fünf Fehler** (Tipp: In einer Zeile stecken zwei). Geben Sie zu jedem Fehler **Zeile**, **Ursache** und **Korrektur** an (je 1 P).

| Zeile | Ursache | Korrektur (Code) |
| --- | --- | --- |
| | | |
| | | |
| | | |
| | | |
| | | |

---

**Danach am Rechner:** Aufgabe 4 abtippen, korrigieren und mit `node` ausführen. Kommt `Summe: 508` heraus?
