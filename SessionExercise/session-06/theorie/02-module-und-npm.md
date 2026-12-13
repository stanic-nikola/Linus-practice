# 2. Module und npm

**Vorlesung:** `09-nodejs-Teil1.pdf`, Folien 13–29 · `10-nodejs-Teil2.pdf`, Folie 33 · **Beispiel:** [beispiele/02-module/](../beispiele/02-module/app.js)

**Klausur:** Die Vorlage der Programmieraufgabe beginnt mit zwei `import`-Zeilen. Du musst sie **lesen** können: Was ist ein Third-Party-Modul, was ist eine eigene Datei?

```js
import express from 'express'                                      // Third-Party-Modul
import InfektionsDaten from './modules/infektionsdaten-model.js'   // lokales Modul (eigene Datei)
```

(In der Klausur stand `'/modules/…'` ohne den Punkt. Gemeint ist die eigene Datei im Unterordner `modules`. Damit Node sie findet, muss der Pfad mit `./` beginnen.)

## Die drei Arten von Modulen (Folie 13)

Ein **Modul** ist eine JavaScript-Datei, die Funktionen, Klassen oder Variablen für andere Dateien bereitstellt.

| Art | Beispiele | Installieren? | So erkennst du es im `import` |
| --- | --- | --- | --- |
| **Integriertes Modul** (Kernmodul) | `fs` (Dateien), `http`, `path`, `url`, `os` | nein, gehört zu Node.js | nur ein Name: `from 'fs'` |
| **Lokales Modul** | deine eigenen Dateien | nein | **Pfad** mit `./` und Endung `.js`: `from './modules/model.js'` |
| **Third-Party-Modul** | `express`, `mustache`, `sequelize` | **ja**, mit `npm install` | nur ein Name: `from 'express'` |

## npm: der Node Package Manager (Folien 15–17)

npm verwaltet die Third-Party-Module eines Projekts. Die Konfiguration steht in der Datei **`package.json`**.

| Befehl | Was passiert? |
| --- | --- |
| `npm init` | erzeugt (mit Fragen an dich) eine `package.json` |
| `npm install express` | lädt das Paket in den Ordner **`node_modules`** und trägt es in der `package.json` unter `dependencies` ein |
| `npm install` | installiert **alle** Pakete, die in der `package.json` stehen |

```json
{
  "name": "session-06-nodejs-express",
  "private": true,
  "type": "module",
  "dependencies": {
    "express": "^4.21.2"
  }
}
```

| Eintrag | Bedeutung |
| --- | --- |
| `"dependencies"` | Liste der benötigten Third-Party-Module mit Version |
| `"^4.21.2"` | Version, **ab der** die Kompatibilität gewährleistet ist (Folie 17): 4.21.2 oder neuer, aber nicht Version 5 |
| `"type": "module"` | Die `.js`-Dateien sind ES-Module: Du darfst `import` und `export` schreiben (Folie 23) |
| `"private": true` | Das Projekt wird nicht bei npm veröffentlicht |

Der Ordner `node_modules` gehört **nicht** ins Git-Repository (er steht in `.gitignore`). Wer das Projekt klont, führt einmal `npm install` aus.

### Sicherheit: schädliche Module (Modul 10, Folie 33)

- **Jeder** kann Module bei npm veröffentlichen, also auch Schadcode.
- **Typosquatting:** Ein Paket heißt fast wie ein bekanntes (`socketio` statt `socket.io`). Ein Tippfehler bei `npm install` reicht.
- Auch bekannte Module können durch ein Update verwundbar werden.
- Schutz: **Version** in der `package.json` **fixieren** und das Projekt mit **`npm audit`** auf bekannte Schwachstellen prüfen.

## Importieren und exportieren (Folien 23, 27–28)

Es gibt zwei Schreibweisen. Die Vorlesung nennt `require` die „alte Methode“, die Klausur verwendet `import`.

| | Alt: CommonJS | Neu: ES-Module (ECMAScript 6) |
| --- | --- | --- |
| Einbinden | `const express = require('express');` | `import express from 'express';` |
| Bereitstellen | `module.exports = Cat;` oder `exports.hello = …;` | `export default class Cat { … }` oder `export function hello() { … }` |
| Voraussetzung | Standard in alten Projekten | `"type": "module"` in der `package.json` (oder Endung `.mjs`) |
| Laden | blockierend | asynchron, passt zu Promises (Folie 23) |

### Benannter Export und Default-Export

| | Benannter Export (Folie 27) | Default-Export (Folie 28) |
| --- | --- | --- |
| Exportieren | `export const GRENZWERT = 50;`<br>`export function istKritisch(w) { … }`<br>`export { router };` | `export default class Station { … }`<br>`export default router;` |
| Wie viele pro Datei? | beliebig viele | genau **einer** |
| Importieren | `import { GRENZWERT, istKritisch } from './grenzwerte.js';` | `import Station from './Station.js';` |
| Geschweifte Klammern? | **ja** | **nein** |
| Name beim Import | muss **genau** stimmen | frei wählbar |

**Merkregel:** Geschweifte Klammern beim `import` ⇔ das Modul exportiert **mit Namen** (ohne `default`).

In der Klausurvorlage steht `import InfektionsDaten from '…'` **ohne** Klammern. Die Model-Datei exportiert ihre Klasse also mit `export default class InfektionsDaten`. Genau so hast du sie in Sitzung 4 (Übung 4) geschrieben.

## ❌ Typische Fehler

| ❌ So nicht | Fehlermeldung | ✅ Richtig |
| --- | --- | --- |
| `import { Station } from './Station.js'` (Klammern bei Default-Export) | `The requested module './Station.js' does not provide an export named 'Station'` | `import Station from './Station.js'` |
| `from './grenzwerte'` (Endung fehlt) | `Cannot find module '…/grenzwerte'` | `from './grenzwerte.js'` |
| `from 'grenzwerte.js'` (`./` fehlt) | `Cannot find package 'grenzwerte.js'`: Node sucht ein Third-Party-Modul | `from './grenzwerte.js'` |
| `import express from 'express'` ohne `npm install` | `Cannot find package 'express'` | erst `npm install` ausführen |
| `require('express')` in einem Projekt mit `"type": "module"` | `require is not defined in ES module scope` | `import express from 'express'` |

## Mögliche Klausurfrage mit Musterantwort

> **Welche Aufgabe hat die Datei `package.json`? Was bewirkt der Befehl `npm install`?**

- Die `package.json` ist die **Konfigurationsdatei** eines Node.js-Projekts. Sie enthält Metainformationen (Name, Version, Lizenz) und die **Abhängigkeiten**: alle benötigten Third-Party-Module mit ihren Versionen.
- `npm install` (ohne Paketnamen) installiert **alle** in der `package.json` angegebenen Abhängigkeiten in den lokalen Ordner `node_modules`.
- `npm install <paket>` lädt ein einzelnes Paket nach `node_modules` **und** trägt es in die `package.json` ein.

## Bewusst kurz gehalten

`module.exports` und `exports` (Folien 20–26): `exports` ist nur ein **Alias** für `module.exports`. Bei Klassen nimmt man `module.exports = Klasse`. Du musst diese Schreibweise nur lesen können.
