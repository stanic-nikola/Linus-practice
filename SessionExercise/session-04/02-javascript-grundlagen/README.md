# Modul 8: JavaScript-Grundlagen

**Vorlesung:** `08-JS-Basic.pdf` (108 Folien) · **Voraussetzung:** Node.js (`node -v`, Version 18 oder neuer)

## Warum jetzt JavaScript?

In der Klausur gibt es für **JavaScript und Node.js 63 von 120 Punkten**, also mehr als die Hälfte. Diese Sitzung legt die Grundlagen. In den nächsten Sitzungen bauen wir darauf auf: Node.js mit Express (Server), Promises und `fetch` (Daten zwischen Browser und Server). Am Ende kannst du die große Programmieraufgabe der Klausur (20 P) lösen.

## Du kennst schon PHP und Java. Das ist in JavaScript anders

| Thema | PHP | JavaScript |
| --- | --- | --- |
| Variable anlegen | `$name = "Linus";` | `const name = 'Linus';` oder `let` (kein `$`!) |
| Strings verbinden | `.` | `+` |
| Variable im String | `"Hallo $name"` | `` `Hallo ${name}` `` (Backticks) |
| `'…'` vs. `"…"` | verschieden | **gleich** |
| `"3" + 5` | `8` | `'35'` (verkettet!) |
| Anzahl Elemente | `count($a)` | `a.length` |
| Schleife über Werte | `foreach ($a as $x)` | `for (const x of a)` |
| Schlüssel → Wert | assoziatives Array `["a" => 1]` | Objekt `{ a: 1 }` |
| Funktion sieht äußere Variablen | **nein** (`global`, `use`) | **ja**, automatisch |
| `"0"` / `'0'` im `if` | falsch (leer) | wahr (truthy) |
| Ausgabe | `echo` | `console.log` (Konsole) oder DOM ändern |
| Wo läuft der Code? | Server | Browser (und mit Node.js auch auf dem Server) |

## Reihenfolge

| Nr. | Datei | Thema | Folien | Klausur |
| --- | --- | --- | --- | --- |
| 1 | [beispiele/01-einbinden/](beispiele/01-einbinden/index.html) | `<script defer>`, `DOMContentLoaded`, Klick, DOM ändern (Browser) | 13–21 | Frontend der Programmieraufgabe |
| 2 | [beispiele/02-variablen-und-typen.js](beispiele/02-variablen-und-typen.js) | `let`/`const`, Typen, Umwandlung, `==`/`===`, falsy | 22–31 | Ausgabe vorhersagen |
| 3 | [beispiele/03-strings-arrays-schleifen.js](beispiele/03-strings-arrays-schleifen.js) | Template Literals, Arrays, `for…of`, `map`/`filter` | 32–39 | |
| 4 | [beispiele/04-objekte-und-json.js](beispiele/04-objekte-und-json.js) | Objekte, `this`, JSON | 46–47, 64–75 | REST-Daten |
| 5 | [beispiele/05-funktionen-scope-closures.js](beispiele/05-funktionen-scope-closures.js) | Funktionen, Arrow-Funktionen, Scope, Hoisting, Closures | 42–63, 86–91 | |
| 6 | [beispiele/06-klassen.js](beispiele/06-klassen.js) | `class`, `#privat`, `static`, `extends` | 76–85 | Model im Backend |
| 7 | [beispiele/07-event-loop.js](beispiele/07-event-loop.js) + [event-loop.md](event-loop.md) | Call Stack, Web APIs, Queue, Event Loop | 93–107 | **7 P, Originalfrage** |

So arbeitest du mit den Beispielen: Abschnitt lesen → Ausgabe **vorhersagen** → ausführen → vergleichen → „✏️ Probiere aus“.

```bash
# im Ordner sessionExercise/session-04/02-javascript-grundlagen
node beispiele/02-variablen-und-typen.js
```

Beispiel 1 öffnest du im Browser (Live Server), mit offenen Developer Tools (F12 → Konsole).

## Übungen

Erst das [Arbeitsblatt](arbeitsblatt.md) auf Papier, dann:

| Übung | Datei | Was du übst |
| --- | --- | --- |
| 1 | [uebungen/01-datensaetze.js](uebungen/01-datensaetze.js) | Summe, Durchschnitt, Filtern, Strings → Zahlen |
| 2 | [uebungen/02-objekte-und-json.js](uebungen/02-objekte-und-json.js) | Objekte bauen, `JSON.stringify`/`parse`, Template Literals |
| 3 | [uebungen/03-scope-und-closures.js](uebungen/03-scope-und-closures.js) | Zähler-Closure, `var`-Fehler, Closure-Aufruf |
| 4 | [uebungen/04-infektionsdaten-klasse.js](uebungen/04-infektionsdaten-klasse.js) | Das Model aus der Klausur-Programmieraufgabe als Klasse |
| 5 | [uebungen/05-event-loop.js](uebungen/05-event-loop.js) | Reihenfolge vorhersagen |
| 6 | [uebungen/06-dom/](uebungen/06-dom/index.html) | Frontend aus der Klausur (ohne Server): Klick, Eingaben, Anzeige, rot ab 100 |

```bash
node tests/run-tests.js       # alle Übungen (außer 6, die prüfst du im Browser)
node tests/run-tests.js 4     # nur Übung 4
```

> Ändere die Testdateien nicht. Keine KI-Werkzeuge: In der Klausur hast du sie auch nicht.

## Bewusst kurz gehalten

`this` mit `apply`/`call`/`bind`, Konstruktorfunktionen und Prototypen, `arguments`, Self-Invoking-Konstruktor. Einmal gesehen haben reicht, wir vertiefen nur, was in der Klausur gebraucht wird.
