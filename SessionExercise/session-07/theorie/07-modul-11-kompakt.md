# 7. Modul 11 kompakt: Datenbank, SQL Injection, Exceptions, Prototypen

**Vorlesung:** `11-JavaScript-Teil2.pdf`, Folien 32–67

**Klausur:** Von Aufgabe 3 (63 P) kennen wir nur 36 Punkte aus den Fotos. Die übrigen 27 Punkte sind sehr wahrscheinlich **kurze Theoriefragen**. Der zweite Teil von Modul 11 liefert dafür typische Themen. Die Fragen in dieser Datei stammen **nicht** aus deiner Klausur, sie sind im gleichen Stil formuliert.

**Zum Lesen nach den Dateien 1 bis 6.** Hier gibt es keine Beispiele zum Ausführen.

## 7.1 Datenbankzugriff mit Sequelize (Folien 32–34, 42–43)

- Daten in **Dateien** zu halten ist nicht zu empfehlen. Man nimmt eine **Datenbank** (Folie 32). Die Vorlesung nutzt SQLite.
- **Sequelize** ist ein Third-Party-Modul für Node.js (Installation mit `npm`, wie Express). Es ist ein **ORM** (Object-Relational Mapping): Man arbeitet mit JavaScript-Objekten, ohne SQL schreiben zu müssen. SQL-Abfragen von Hand („Raw Queries“) gehen auch.
- Jeder Datenbankzugriff ist **asynchron** und liefert ein **Promise**. Hier brauchst du also alles aus den Dateien 1 bis 3:

```js
// mit then (Folie 34)
sequelize.authenticate()
    .then(() => console.log('Connection has been established successfully.'))
    .catch((err) => console.error('Unable to connect to the database:', err));

// mit await, in einer async-Funktion (Folie 42)
const results = await sequelize.query('SELECT * FROM user WHERE id = ?', {
    replacements: [req.params.id],
    type: sequelize.QueryTypes.SELECT,
});
```

## 7.2 SQL Injection und Prepared Statements (Folien 35–41)

**Das Problem:** Wird eine Benutzereingabe **direkt in den SQL-Text eingebaut**, kann ein Angreifer eigenes SQL einschleusen.

```js
// ❌ anfällig für SQL Injection (Folie 35)
sequelize.query('SELECT * FROM user WHERE id = ' + id);
```

Die Beispiele der Vorlesung (Folien 36–37):

| | Aufruf | Erzeugtes SQL |
| --- | --- | --- |
| erwartet | `/page?id=42` | `SELECT titel, text FROM artikel WHERE ID=42;` |
| Angriff | `/page?id=42;DROP+TABLE+user` | `SELECT titel, text FROM artikel WHERE ID=42;DROP TABLE user;` |
| erwartet | `user=admin&pw=honigkuchen` | `… WHERE name = 'admin' AND pw = '…'` |
| Angriff | `user=admin'+OR+1='1'--&pw=asdf` | `… WHERE name = 'admin' OR 1='1' --AND pw = '…'` |

Im ersten Angriff wird eine Tabelle gelöscht. Im zweiten ist die Bedingung immer wahr, und `--` macht den Rest der Abfrage zum Kommentar: Die Anmeldung gelingt **ohne Passwort**.

**Die Lösung: Prepared Statements** (Folie 38)

- Die Anweisung wird mit **Platzhaltern** an die Datenbank geschickt. Die Werte werden **getrennt** davon übergeben.
- Das Datenbanksystem kümmert sich um das **Escapen** der Werte. Eine Eingabe kann so nie als SQL-Befehl ausgeführt werden.
- Zusätzlicher Vorteil: Wird das Statement mehrfach ausgeführt, ist es **schneller**, weil es der Datenbank schon vorliegt.

```js
// ✅ unbenannter Platzhalter: ?  (Folie 39)
sequelize.query('SELECT * FROM user WHERE id = ?', {
    replacements: [req.params.id],
    type: sequelize.QueryTypes.SELECT,
});

// ✅ benannter Platzhalter: :id  (Folie 40)
sequelize.query('SELECT * FROM user WHERE id = :id', {
    replacements: { id: req.params.id },
    type: sequelize.QueryTypes.SELECT,
});
```

> **Mögliche Klausurfrage: Was ist eine SQL Injection? Wie verhindert man sie?**
>
> - Bei einer SQL Injection schleust ein Angreifer über eine **Benutzereingabe** eigenen SQL-Code in eine Datenbankabfrage ein. Das ist möglich, wenn die Eingabe **ungeprüft** in den SQL-Text eingefügt wird.
> - Beispiel: Aus `…?id=42;DROP TABLE user` wird `SELECT … WHERE ID=42;DROP TABLE user;`.
> - Folgen: Daten lesen, ändern oder löschen, Anmeldung ohne Passwort.
> - Schutz: **Prepared Statements**. Die Abfrage enthält Platzhalter (`?` oder `:name`), die Werte werden getrennt übergeben, und die Datenbank escaped sie.

Das Thema kommt in Modul 18 (OWASP, „Injections“) noch einmal.

## 7.3 Exceptions (Folien 45–48)

- Tritt ein Problem auf, wird eine **Exception geworfen**: `throw new Error('Meldung')`.
- Gängige Typen (Folie 46): `Error` (Basisklasse), `ReferenceError` (ungültige Referenz, z. B. unbekannte Variable), `TypeError` (falscher Typ), `SyntaxError` (falsche Syntax), `RangeError` (Wert außerhalb der gültigen Grenzen).
- Eigenschaften eines Fehlers: `name`, `message`, `stack`.
- Behandeln mit `try`/`catch`. Danach läuft das Programm in der ersten Zeile **nach** dem `catch`-Block weiter.
- Es gibt nur **einen** `catch`-Block pro `try` (Folie 48). Verschiedene Fehlertypen unterscheidet man darin mit `instanceof`:

```js
try {
    // Code, der eine Exception werfen kann
} catch (ex) {
    if (ex instanceof TypeError) { … }
    else if (ex instanceof ReferenceError) { … }
}
```

Zwei dieser Fehler hast du in den Beispielen gesehen: `TypeError: Promise resolver Pizza is not a function` und `SyntaxError` bei `await` ohne `async`. Und die Verbindung zu Datei 3: Ein `throw` in einer `async`-Funktion **lehnt ihr Promise ab**, ein abgelehntes Promise wirft bei `await` einen Fehler.

## 7.4 Prototypen und Vererbung (Folien 49–63)

**`const` schützt nur die Variable, nicht den Inhalt** (Folie 49):

```js
const vs = { name: 'Volker Sander', beruf: 'Professor' };
vs.name = 'V.Sander';             // erlaubt: Das Objekt wird geändert
// vs = { … };                    // nicht erlaubt: neue Zuweisung an die Konstante
```

**Vererbung läuft in JavaScript über Prototypen** (Folien 50–53): Objekte erben von Objekten, nicht Klassen von Klassen.

- Jedes Objekt hat einen versteckten Verweis auf ein anderes Objekt, sein **Prototypobjekt** (`__proto__`).
- Auch das Prototypobjekt hat wieder einen Prototyp. So entsteht die **Prototype Chain**. Sie endet beim Prototyp von `Object`, dessen Prototyp `null` ist.
- **Zugriff auf ein Attribut** `obj.a` (Folie 53): Hat `obj` selbst ein Attribut `a`? Wenn nicht: Hat es `obj.__proto__`? Wenn nicht: `obj.__proto__.__proto__`? Das geht so weiter, bis das Attribut gefunden ist. Sonst ist das Ergebnis `undefined`.
- Jede **Funktion** hat ein Attribut `prototype`. Alle Objekte, die mit `new Funktion()` erzeugt werden, bekommen dieses Objekt als `__proto__`. Methoden im Prototyp gibt es deshalb nur **einmal** für alle Objekte.

`Object.create(proto)` erzeugt ein Objekt mit `proto` als Prototyp (Folien 59–62):

```js
var obj1 = { a: 1 };
var obj2 = Object.create(obj1);
obj2.b = 2;
var obj3 = Object.create(obj2);
obj3.c = 3;

obj3.a;       // 1: nicht in obj3, nicht in obj2, aber in obj1 gefunden
```

Die Schreibweise mit `class` und `extends` aus Sitzung 4 ist eine bequemere **Schreibweise** für genau diesen Mechanismus.

Drei Wege, ein Objekt zu erzeugen (Folie 63): `Object.create(…)`, die Schreibweise mit geschweiften Klammern (`{ foo: 1, bar: 2 }`) und eine Konstruktorfunktion mit `new`.

> **Mögliche Klausurfrage: Wie funktioniert Vererbung in JavaScript? Was passiert beim Zugriff auf `obj.a`?**
>
> - JavaScript verwendet **Prototypen**: Objekte erben von Objekten. Jedes Objekt verweist auf ein Prototypobjekt (`__proto__`).
> - Beim Zugriff auf `obj.a` wird zuerst im Objekt selbst gesucht, dann in seinem Prototyp, dann in dessen Prototyp, entlang der **Prototype Chain**.
> - Wird das Attribut nirgends gefunden, ist das Ergebnis `undefined`.
> - `class` und `extends` sind eine Schreibweise für diesen Mechanismus.

## 7.5 ECMAScript und Babel (Folien 64–66)

- **ECMAScript** ist der Standard, der JavaScript festlegt. Folie 64 nennt für ECMAScript 7 (2016): die Kurzschreibweise `x ** y` für `Math.pow`, `Array.prototype.includes` und `async`/`await` als wesentliche Neuerung.
- **Babel** ist ein JavaScript-Compiler („Transpiler“): Er übersetzt neuen JavaScript-Code in älteren, damit er auch dort läuft, wo die neuen Sprachmittel fehlen.

## 7.6 Sechs Regeln für Node.js (Folie 67)

Die letzte Folie des Moduls fasst zusammen. Bei der Nutzung von Node.js sollten Sie:

1. die **Event Loop nicht blockieren**,
2. Fehler immer **sauber behandeln**,
3. Async-Code **konsequent und einheitlich** schreiben,
4. **Streaming** für große Datenmengen nutzen,
5. das Projekt **sauber strukturieren**,
6. **Skalierung und Ressourcenverbrauch** früh mitdenken.

Die ersten drei kannst du jetzt begründen: mit Sitzung 4 und 6 (Event Loop), mit `catch` und `try`/`catch` (Fehler) und mit `async`/`await` statt verschachtelter Callbacks.

## Bewusst kurz gehalten

Die Verbindungsoptionen von Sequelize (Folie 33), Array-Replacements und der `%`-Operator (Folie 41), das ORM-Beispiel mit `define`, `sync` und `findAll` (Folie 43), `[Funktion].prototype` im Detail (Folien 53–58), der zweite Parameter von `Object.create` (Folie 62), die Browser-Tabelle zu ECMAScript 7 (Folie 65).
