# Modul 5: PHP-Einführung – Übungen

Jede Übung ist eine eigenständige Datei. Du kannst sie einzeln im Terminal ausführen oder über den PHP-Entwicklungsserver im Browser öffnen. Die Dateien enthalten Erklärungen, Vorhersagefragen und `TODO`-Kommentare.

**Arbeitsweise bei Vorhersagefragen:** Lies den Code, schreibe deine Vorhersage als Kommentar in die Datei (`// Vorhersage: …`) und führe die Datei **erst danach** aus. Wenn das Ergebnis abweicht: Warum?

| Nr. | Datei                                                        | Thema                                                   | Pflicht? |
| --- | ------------------------------------------------------------ | ------------------------------------------------------- | -------- |
| 1   | [01-hello-world.php](01-hello-world.php)                     | PHP einrichten, Terminal und Browser                    | ja       |
| 2   | [02-variables-and-types.php](02-variables-and-types.php)     | Datentypen, dynamische Typisierung, `var_dump()`        | ja       |
| 3   | [03-operators.php](03-operators.php)                         | Operatoren, `==` vs. `===`, Type Casting                | ja       |
| 4   | [04-strings.php](04-strings.php)                             | Anführungszeichen, Interpolation, `.` und `.=`          | ja       |
| 5   | [05-arrays.php](05-arrays.php)                               | indizierte, assoziative und mehrdimensionale Arrays     | ja       |
| 6   | [06-control-structures.php](06-control-structures.php)       | `if`, `for`, `while`, `foreach`, `break`, `continue`    | ja       |
| 7   | [07-functions.php](07-functions.php)                         | Funktionen, Typen, `echo` vs. `return`, Scope           | ja       |
| 8   | [08-extras/](08-extras/)                                     | `isset()`, `empty()`, `??`, Konstanten, `include`/`require` | optional |
| 9   | [09-advanced/](09-advanced/)                                 | Klassen, Closures, Exceptions                           | optional, Ausblick |

---

## Übung 1: PHP einrichten und Hello World

### 1. Ist PHP installiert?

```bash
php -v
```

Du solltest etwas wie `PHP 8.3.x (cli)` sehen. Wir brauchen **PHP 8.0 oder neuer**.

Falls der Befehl nicht gefunden wird:

- **macOS:** [Homebrew](https://brew.sh/) installieren, dann `brew install php`
- **Windows:** Lade auf <https://windows.php.net/download/> das aktuelle **VS17 x64 Non Thread Safe**-ZIP herunter, entpacke es z. B. nach `C:\php` und füge `C:\php` in den Windows-Einstellungen zur Umgebungsvariable **Path** hinzu. Öffne danach ein **neues** Terminal und prüfe `php -v`. Alternativ funktioniert auch [XAMPP](https://www.apachefriends.org/); dann liegt `php.exe` unter `C:\xampp\php`.
- **Linux (Debian/Ubuntu):** `sudo apt install php-cli`

### 2. PHP im Terminal ausführen

PHP kann ganz ohne Browser laufen. Wechsle in diesen Ordner und führe die Datei aus:

```bash
cd sessionExercise/session-02/module-05-php
php 01-hello-world.php
```

Du siehst **HTML-Text** im Terminal. PHP hat den Code ausgeführt und das Ergebnis ausgegeben. Es gibt aber keinen Browser, der das HTML darstellt.

### 3. Den PHP-Entwicklungsserver starten

PHP bringt einen kleinen Webserver für die Entwicklung mit. Starte ihn im Ordner `sessionExercise/session-02`:

```bash
php -S localhost:8000
```

- `-S` startet den eingebauten Server.
- `localhost:8000` heißt: nur auf deinem Rechner, auf Port `8000`.
- Der Ordner, in dem du den Befehl ausführst, wird zum **Wurzelverzeichnis** (Document Root).
- Beenden mit `Strg` + `C`.

### 4. Die Seite im Browser öffnen

<http://localhost:8000/module-05-php/01-hello-world.php>

Rechtsklick → **Seitenquelltext anzeigen**: Vom PHP-Code ist **nichts** zu sehen, nur das fertige HTML. Im Terminal mit dem Server siehst du außerdem für jede Anfrage eine Log-Zeile mit Methode, Pfad und Statuscode.

### 5. Warum reicht Live Server nicht?

Die VS-Code-Erweiterung **Live Server** ist ein reiner Dateiserver: Sie liefert Dateien **unverändert** aus. Eine `.php`-Datei würde dein Browser als Text oder Download bekommen, der PHP-Code würde nie ausgeführt. Für PHP brauchst du einen Server, der vor dem Ausliefern den **PHP-Interpreter** startet, zum Beispiel `php -S`, Apache oder nginx mit PHP-FPM.

```text
Live Server:  Browser → Datei lesen → Datei unverändert zurückschicken
php -S:       Browser → PHP ausführen → nur das Ergebnis (HTML) zurückschicken
```

### Fragen zu Übung 1

1. Was ist der Unterschied zwischen `php 01-hello-world.php` und dem Aufruf im Browser?
2. Warum siehst du im Seitenquelltext keinen PHP-Code?
3. Lade die Seite mehrmals neu. Was ändert sich und warum? Was würde sich bei einer statischen HTML-Datei ändern?
4. Was steht in der Log-Zeile des Servers, wenn du `http://localhost:8000/gibt-es-nicht.php` aufrufst?
