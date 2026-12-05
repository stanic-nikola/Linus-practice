# Block 6.2: Dynamische Webseiten

**Folien:** 6–9 · **Dauer:** 20–25 Minuten (Beispiele 10, Übung 15) · **Priorität:** Kern

## Lernziele

Nach diesem Block kannst du …

- statische und dynamische Webseiten unterscheiden und Beispiele für beide nennen.
- den Ablauf beim Aufruf einer dynamischen Seite beschreiben (Browser → Server → PHP-Interpreter → HTML → Browser).
- Listen und Tabellen mit `foreach` aus einem Array erzeugen.
- HTML abhängig von Bedingungen ausgeben und CSS-Klassen dynamisch setzen.
- die Kurzform `<?= ... ?>` und die alternative Syntax (`foreach (...):` … `endforeach;`) in Vorlagen einsetzen.
- begründen, warum Texte mit `htmlspecialchars()` ausgegeben werden.

## Voraussetzungen

- Arrays (auch mehrdimensional), `foreach`, `if`/`else`, ternärer Operator (Modul 5)
- **Wiederholung:** Das Modul-5-Beispiel [../../02-module-05-php/examples/18-dynamic-html/](../../02-module-05-php/examples/18-dynamic-html/) zeigt bereits PHP in HTML, `<?= ... ?>`, Listen, Tabellen und `htmlspecialchars()`. Dieser Block baut darauf auf und ergänzt den Vergleich statisch/dynamisch sowie die alternative Syntax. Wenn du Beispiel 18 schon kennst, kannst du Beispiel 03 hier überfliegen und direkt zur Übung gehen.

## Dateien

| Datei | Thema | Ausführen |
| ----- | ----- | --------- |
| [01-static-page.html](01-static-page.html) | Eine statische Seite zum Vergleich | Browser |
| [02-dynamic-page.php](02-dynamic-page.php) | Dieselbe Seite dynamisch: Uhrzeit, Bedingung, Zufallstipp | Browser |
| [03-course-catalog.php](03-course-catalog.php) | Liste, Tabelle, dynamische CSS-Klassen, alternative Syntax, Escaping | Browser |
| [exercise/](exercise/) | Übung: Produktübersicht | Browser |

## Ausführen

```bash
cd sessionExercise/session-03
php -S localhost:8000 router.php
```

- <http://localhost:8000/03-module-06-php/02-dynamic-html/01-static-page.html>
- <http://localhost:8000/03-module-06-php/02-dynamic-html/02-dynamic-page.php>
- <http://localhost:8000/03-module-06-php/02-dynamic-html/03-course-catalog.php>

## Erwartete Ergebnisse

- Die statische Seite sieht bei jedem Neuladen gleich aus. Die dynamische zeigt eine neue Uhrzeit und oft einen anderen Lerntipp.
- Im Seitenquelltext beider Seiten ist **kein** PHP-Code zu sehen.
- Der Kurskatalog zeigt „4 von 6 Modulen abgeschlossen, insgesamt 34 Stunden.“ Vier Zeilen haben die Klasse `completed`, zwei die Klasse `open`. Der Titel von Modul 6 erscheint mit sichtbaren spitzen Klammern.

## Häufige Fehler

- `endforeach;` / `endif;` vergessen → `Parse error: unexpected end of file`.
- Berechnungen mitten im HTML statt vorher im PHP-Teil → schwer lesbare Vorlagen.
- Texte ohne `htmlspecialchars()` ausgeben.
- Die PHP-Datei per Doppelklick oder mit Live Server öffnen → PHP wird nicht ausgeführt.

## Ausblick: Datenbanken

Auf Folie 9 holt PHP die Daten aus einer Datenbank. Der Ablauf bleibt gleich, nur die Stelle, an der das Array entsteht, ändert sich. Datenbanken behandeln wir in einer späteren Sitzung.

## Übung: Produktübersicht

**Dateien:** [exercise/functions.php](exercise/functions.php), [exercise/index.php](exercise/index.php)
**Im Browser:** <http://localhost:8000/03-module-06-php/02-dynamic-html/exercise/>

Ein fiktiver Shop zeigt seine Produkte in einer Tabelle. Je nach Lagerbestand bekommt jede Zeile eine andere CSS-Klasse.

1. Setze `getAvailabilityLabel()`, `getAvailabilityClass()` und `formatPrice()` in `functions.php` um.
2. Erzeuge in `index.php` die Tabelle und die Zusammenfassung (TODO 1–3).

**Erwartet:** „3 von 4 Produkten sind vorrätig.“, eine grüne, zwei gelbe und eine graue Zeile, Preise im Format `1.299,00 €`.

**Akzeptanzkriterien**

- [ ] Kein Produktname und kein Preis steht fest im HTML.
- [ ] Grenzen stimmen: 0 → ausverkauft, 1–5 → wenig, ab 6 → auf Lager.
- [ ] `Tastatur <Compact>` und `Monitor 27"` werden korrekt als Text angezeigt.
- [ ] Bei leerem `$products` erscheint nur der Hinweis „Keine Produkte vorhanden.“ (ausprobieren und zurücksetzen).
- [ ] Alle Tests sind bestanden.

**Hinweise (nur bei Bedarf):** Prüfe die Bedingungen von unten nach oben (`=== 0`, dann `<= 5`). Für die Klasse in der Zeile: `<tr class="<?= getAvailabilityClass($product['stock']) ?>">`.

**Bonus:** Nach Preis sortieren (`usort()`) und den Lagerwert anzeigen.

## Tests

```bash
php 03-module-06-php/02-dynamic-html/tests/run-tests.php
```

Teil A (Lernbeispiele) ist sofort grün, Teil B (Übung) erst nach der Bearbeitung.
