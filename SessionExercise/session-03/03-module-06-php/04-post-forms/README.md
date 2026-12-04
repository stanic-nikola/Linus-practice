# Block 6.4: POST-Formulare verarbeiten

**Folien:** 10–12 · **Dauer:** 25–30 Minuten (Beispiele 15, Übung 15) · **Priorität:** Kern (Beispiel 03 und 04: empfohlen)

## Lernziele

Nach diesem Block kannst du …

- erklären, wo die Daten bei POST stehen (Body) und was `Content-Type` dabei angibt.
- `application/x-www-form-urlencoded` und `multipart/form-data` unterscheiden.
- mit `$_SERVER['REQUEST_METHOD']` erkennen, ob ein Formular abgeschickt wurde.
- Werte aus `$_POST` sicher lesen, auch Checkboxen und fehlende Felder.
- erklären, wie ein Request gleichzeitig Query-Parameter (`$_GET`) und Body-Daten (`$_POST`) enthalten kann.
- begründen, warum PHP-Variablen zwischen zwei Requests nicht erhalten bleiben.

## Voraussetzungen

- Block 6.3 (GET-Formulare) oder zumindest die Funktion `readQueryString()` daraus
- **Kurz wiederholt aus Modul 4:** Ein POST-Request hat einen Body. Der Header `Content-Type` beschreibt dessen Format, `Content-Length` seine Länge in Bytes. POST ist **nicht** verschlüsselt – dafür braucht es HTTPS.

## Dateien

| Datei | Thema | Ausführen |
| ----- | ----- | --------- |
| [helpers.php](helpers.php) | `isPostRequest()`, `readTextInput()` | wird eingebunden |
| [01-contact-form.php](01-contact-form.php) | Kontaktformular: `$_POST`, `REQUEST_METHOD`, Checkbox, Pflichtfelder, Wiederbefüllen | Browser |
| [02-query-and-body.php](02-query-and-body.php) | `action="...?action=unsubscribe"` + POST-Body → `$_GET` **und** `$_POST` (Folie 10) | Browser |
| [03-form-encodings.php](03-form-encodings.php) | `enctype`: urlencoded vs. multipart/form-data | Browser |
| [04-stateless-requests.php](04-stateless-requests.php) | Variablen überleben keinen Request; verstecktes Feld | Browser |
| [exercise/](exercise/) | Übung: Workshop-Anmeldung | Browser |

## Ausführen

```bash
cd sessionExercise/session-03
php -S localhost:8000 router.php
```

- <http://localhost:8000/03-module-06-php/04-post-forms/01-contact-form.php>
- <http://localhost:8000/03-module-06-php/04-post-forms/02-query-and-body.php>
- <http://localhost:8000/03-module-06-php/04-post-forms/03-form-encodings.php>
- <http://localhost:8000/03-module-06-php/04-post-forms/04-stateless-requests.php>

POST-Requests ohne Browser (zweites Terminal, Server läuft):

```bash
curl -i -d "name=Linus&message=Hallo" http://localhost:8000/03-module-06-php/04-post-forms/01-contact-form.php
curl -d "nickname=Linus" "http://localhost:8000/03-module-06-php/04-post-forms/02-query-and-body.php?action=unsubscribe"
curl -F "course=PHP" http://localhost:8000/03-module-06-php/04-post-forms/03-form-encodings.php
```

`-d` sendet urlencoded, `-F` sendet multipart/form-data.

## Erwartete Ergebnisse

- Kontaktformular mit Name und Nachricht → „Danke, Linus! …“. Ohne Haken bei „Newsletter“ fehlt das Feld `newsletter` komplett in `$_POST`.
- Leeres Absenden → „Bitte fülle noch aus: Name, Nachricht“ – keine Warnung.
- Query + Body: „Linus wurde abgemeldet“; `$_GET` enthält `action`, `$_POST` enthält `nickname`.
- Kodierungen: `Content-Type` ist einmal `application/x-www-form-urlencoded`, einmal `multipart/form-data; boundary=…` – `$_POST['course']` ist in beiden Fällen gleich.
- Zustandslos: Versuch 1 bleibt immer bei 1, Versuch 2 zählt weiter (weil der Browser den Wert mitschickt).

## Häufige Fehler

- `method="post"` vergessen → Standard ist GET.
- Checkbox mit `$_POST['newsletter']` direkt lesen → Warnung, wenn sie nicht angehakt ist.
- Werte zum Wiederbefüllen ohne `htmlspecialchars()` in `value="..."` schreiben.
- Annehmen, POST sei „sicher“ oder „verschlüsselt“.
- Daten aus versteckten Feldern vertrauen (Preise, Rechte) – der Client kann sie ändern.
- Erwarten, dass eine Variable beim nächsten Request noch ihren Wert hat.

## Übung: Workshop-Anmeldung

**Dateien:** [exercise/functions.php](exercise/functions.php), [exercise/index.php](exercise/index.php)
**Im Browser:** <http://localhost:8000/03-module-06-php/04-post-forms/exercise/>

Beim ersten Aufruf erscheint das Anmeldeformular. Nach dem Absenden zeigt die Seite eine Bestätigung oder einen Hinweis. Es wird nichts gespeichert.

1. Setze `isPostMethod()`, `readTextField()`, `readCheckbox()` und `createRegistrationSummary()` um.
2. Ergänze in `index.php` TODO 1–6.

**Erwartet:** `Linus ist für den Workshop "HTTP verstehen" angemeldet. Teilnahmebescheinigung: ja`

**Akzeptanzkriterien**

- [ ] Das Formular sendet mit `method="post"`; im Network-Tab stehen die Daten unter „Form Data“.
- [ ] Fehlt Name oder Workshop (oder ist der Workshop unbekannt), erscheint „Bitte Name und Workshop angeben.“
- [ ] Nicht angehakte Checkbox → „nein“, ohne Warnung.
- [ ] Alle Ausgaben sind mit `htmlspecialchars()` geschützt.
- [ ] Alle Tests sind bestanden.

**Hinweise (nur bei Bedarf)**

1. Vergleiche `helpers.php`: `isPostMethod()` und `readTextField()` sind fast identisch, nur mit Parameter statt Superglobaler.
2. `readCheckbox()`: `($input[$key] ?? null) === 'yes'`
3. In der Bestätigung brauchst du den Anzeigetext: `$workshops[$workshopKey]`.

**Bonus:** Query-Parameter `?source=exercise` an die `action` hängen und in der Bestätigung anzeigen.

## Tests

```bash
php 03-module-06-php/04-post-forms/tests/run-tests.php
```
