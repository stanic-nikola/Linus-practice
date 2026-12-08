# Probeklausur Modul 6: Formulare, Dateien und Validierung

**Bearbeitungszeit:** 40 Minuten · **Punkte:** 40 · **Hilfsmittel:** keine

> **Erst bearbeiten, wenn wir Modul 6 in der Sitzung durchgenommen haben.**

Lies zuerst den Ablauf in der [README](../README.md). Faustregel aus der Klausur: **1 Punkt ≈ 1 Minute.**

## Bewertung

| Aufgabe                          | Punkte | Selbsteinschätzung | Mentor |
| -------------------------------- | -----: | -----------------: | -----: |
| 1 Formulardaten im HTTP-Request  |      4 |                    |        |
| 2 HTML-Formulare                 |      3 |                    |        |
| 3 Ausgabe vorhersagen            |      5 |                    |        |
| 4 Fehler finden                  |      6 |                    |        |
| 5 Vorlage vervollständigen       |      8 |                    |        |
| 6 Dateizugriff                   |      6 |                    |        |
| 7 Dynamisches HTML               |      4 |                    |        |
| 8 Validierung und Zustand        |      4 |                    |        |
| **Summe**                        | **40** |                    |        |

> Trage die Selbsteinschätzung erst in Schritt 2 ein: Wie viele Punkte hätte deine **Papierversion** bekommen?

---

## Aufgabe 1 [4 Punkte] Formulardaten im HTTP-Request

Gegeben ist folgendes Formular auf der Seite `https://www.example.org/login.html`:

```html
<form action="anmeldung.php" method="post">
    <input type="text" name="username">
    <input type="password" name="passwort">
    <button type="submit">Anmelden</button>
</form>
```

Der Benutzer gibt `linus` und `geheim 123` ein und klickt auf „Anmelden“.

**(I) [2 P]** Zeigen Sie den erzeugten HTTP-Request: Startzeile, die zwei für Formulardaten wichtigen Header und den Body. Wo genau stehen die Formulardaten?

**(II) [1 P]** Wie greifen Sie in `anmeldung.php` auf den eingegebenen Benutzernamen zu?

**(III) [1 P]** Was ändert sich an Request und PHP-Zugriff, wenn das Formular `method="get"` verwendet?

**✍️ Antwort (I):**

```http

```

**✍️ Antwort (II):**

>

**✍️ Antwort (III):**

>

---

## Aufgabe 2 [3 Punkte] HTML-Formulare

Beantworten Sie folgende Fragen:

**(I) [1 P]** Wofür wird das `action`-Attribut eines Formulars benötigt?

**(II) [1 P]** Mit welchem Attribut innerhalb eines `<input>`-Tags legen Sie die Art des Formularfeldes (z. B. checkbox, email, …) fest?

**(III) [1 P]** Welches Attribut eines `<input>`-Tags bestimmt, unter welchem Schlüssel der Wert in `$_GET` bzw. `$_POST` ankommt?

**✍️ Antwort (I):**

>

**✍️ Antwort (II):**

>

**✍️ Antwort (III):**

>

---

## Aufgabe 3 [5 Punkte] Ausgabe vorhersagen

Geben Sie für jede Zeile die **genaue** Ausgabe an. `var_dump()` gibt Typ und Wert aus, z. B. `int(3)` oder `bool(false)`.

```php
<?php
$bereich = ["options" => ["min_range" => 1, "max_range" => 10]];

var_dump(filter_var("42", FILTER_VALIDATE_INT));                 // (1)
var_dump(filter_var("4.2", FILTER_VALIDATE_INT));                // (2)
var_dump(filter_var("0", FILTER_VALIDATE_INT, $bereich));        // (3)
var_dump(filter_var("linus.example.org", FILTER_VALIDATE_EMAIL)); // (4)
echo htmlspecialchars("<b>Hallo</b>");                           // (5)
```

**✍️ Antwort:**

| Zeile | Ausgabe |
| ----- | ------- |
| (1)   |         |
| (2)   |         |
| (3)   |         |
| (4)   |         |
| (5)   |         |

---

## Aufgabe 4 [6 Punkte] Fehler finden

Das Formular soll den Vornamen per **GET** an `greeting.php` senden. `greeting.php` soll „Hallo Linus!“ ausgeben bzw. „Bitte Vornamen eingeben.“, wenn das Feld leer ist oder der Parameter fehlt. Es dürfen keine Warnungen erscheinen.

**form.html**

```html
 1  <!doctype html>
 2  <html lang="de">
 3  <body>
 4      <form action="greeting.php" method="get">
 5          <label for="vorname">Vorname</label>
 6          <input type="text" id="vorname">
 7          <button type="submit">Senden</button>
 8      </form>
 9  </body>
10  </html>
```

**greeting.php**

```php
 1  <?php
 2  $vorname = trim($_POST["vorname"]);
 3
 4  if ($vorname = "") {
 5      echo "<p>Bitte Vornamen eingeben.</p>";
 6  } else {
 7      echo "<p>Hallo $vorname!</p>";
 8  }
```

**(I) [5 P]** Finden Sie die **fünf Fehler** (Datei, Zeilennummer, Lösungsvorschlag; je 1 P). Tipp: Einer der Fehler ist eine Sicherheitslücke.

**(II) [1 P]** Welcher der Fehler ist eine Sicherheitslücke? Wie heißt der Angriff, und was könnte ein Angreifer eingeben?

**✍️ Antwort (I):**

| Datei | Zeile | Was ist falsch? | Korrektur (Code) |
| ----- | ----- | --------------- | ---------------- |
|       |       |                 |                  |
|       |       |                 |                  |
|       |       |                 |                  |
|       |       |                 |                  |
|       |       |                 |                  |

**✍️ Antwort (II):**

>

---

## Aufgabe 5 [8 Punkte] Vorlage vervollständigen

Die Seite `course-registration.php` enthält ein Anmeldeformular und verarbeitet es auch selbst (das Formular sendet an dieselbe Seite).

- **(I) [3 P]** Lesen Sie bei einem POST-Request `name` und `semester` aus `$_POST` und prüfen Sie:
  - `name` darf nach `trim()` nicht leer sein. Sonst Fehlermeldung `Bitte Namen eingeben.`
  - `semester` muss eine ganze Zahl von 1 bis 12 sein (verwenden Sie `filter_var`). Sonst Fehlermeldung `Semester muss zwischen 1 und 12 liegen.`
  - Fehlende Felder dürfen keine Warnung erzeugen. Alle Fehlermeldungen werden im Array `$fehler` gesammelt.
- **(II) [2 P]** Gibt es Fehler, werden sie als Liste `<ul class="fehler">` mit je einem `<li>` ausgegeben.
- **(III) [1 P]** War der POST-Request fehlerfrei, erscheint `<p class="erfolg">Anmeldung gespeichert: NAME, Semester X</p>`.
- **(IV) [2 P]** Ergänzen Sie die beiden Eingabefelder mit Label. Nach dem Absenden bleibt der eingegebene Name im Feld stehen (sicher ausgegeben).

```php
<?php
$fehler = [];
$name = "";
$semester = "";
$gesendet = $_SERVER["REQUEST_METHOD"] === "POST";

if ($gesendet) {
    // (I)






}
?>
<!doctype html>
<html lang="de">
<head><meta charset="utf-8"><title>Kursanmeldung</title></head>
<body>
    <h1>Kursanmeldung</h1>

    <?php // (II) und (III) ?>






    <form action="course-registration.php" method="post">
        <!-- (IV) -->




        <button type="submit">Anmelden</button>
    </form>
</body>
</html>
```

**✍️ Antwort:** Schreibe deine Lösung auf Papier in die Lücken. In Schritt 2 überträgst du sie in [check/course-registration.php](check/course-registration.php).

---

## Aufgabe 6 [6 Punkte] Dateizugriff

Die Datei `data/courses.txt` hat folgenden Inhalt (jede Zeile endet mit einem Zeilenumbruch):

```text
Web Engineering
Datenbanken
Mathematik 2
```

**(I) [1 P]** Welchen Wert hat `count(file("data/courses.txt"))`? Was ist der Unterschied zwischen den Array-Elementen mit und ohne `FILE_IGNORE_NEW_LINES`?

**(II) [3 P]** Vervollständigen Sie die Funktion `kursListe($datei)`. Sie gibt die Kurse als HTML-Liste `<ul>` mit je einem `<li>` pro Kurs zurück (als String, nicht mit `echo`). Leere Zeilen werden übersprungen, jeder Kursname wird sicher ausgegeben.

**(III) [2 P]** Vervollständigen Sie die Funktion `kursHinzufuegen($datei, $kurs)`. Sie hängt den Kurs als **neue Zeile** an das Ende der Datei an. Der bisherige Inhalt bleibt erhalten.

```php
<?php
function kursListe(string $datei): string
{
    // (II)




}

function kursHinzufuegen(string $datei, string $kurs): void
{
    // (III)

}

echo kursListe(__DIR__ . "/data/courses.txt");
```

**✍️ Antwort (I):**

>

**✍️ Antwort (II) und (III):** Schreibe deine Lösung auf Papier in die Lücken. In Schritt 2 überträgst du sie in [check/task-6-courses.php](check/task-6-courses.php).

---

## Aufgabe 7 [4 Punkte] Dynamisches HTML

Auf einer Kursübersicht wählt man über ein GET-Formular eine Kategorie:

```php
$kategorien = ["alle" => "Alle Kurse", "pflicht" => "Pflichtkurse", "wahl" => "Wahlkurse"];
```

Schreiben Sie den PHP-Code für ein `<select name="kategorie">`:

- Die `<option>`-Elemente werden mit `foreach` aus `$kategorien` erzeugt. Der Schlüssel ist der `value`, der Wert der angezeigte Text.
- Die Kategorie aus `$_GET["kategorie"]` ist vorausgewählt (`selected`). Fehlt der Parameter oder ist er unbekannt, ist `alle` vorausgewählt, ohne Warnung.

**✍️ Antwort:** Schreibe deine Lösung auf Papier. In Schritt 2 überträgst du sie in [check/task-7-category-select.php](check/task-7-category-select.php).

---

## Aufgabe 8 [4 Punkte] Validierung und Zustand

**(I) [2 P]** Ein Formularfeld hat `required` und `min="1" max="12"`. Warum muss der Server die Eingabe trotzdem prüfen? Nennen Sie eine konkrete Möglichkeit, wie jemand die Prüfung im Browser umgehen kann.

**(II) [2 P]** Gegeben ist die Datei `counter.php`:

```php
<?php
$zaehler = 0;
$zaehler++;
echo "Besuch Nr. $zaehler";
```

Ein Benutzer lädt die Seite dreimal hintereinander neu. Was zeigt der Browser beim dritten Mal an? Begründen Sie Ihre Antwort mit einer Eigenschaft von HTTP.

**✍️ Antwort (I):**

>

**✍️ Antwort (II):**

>
