# Arbeitsblatt: PHP im Klausurformat

**Auf Papier, mit Kugelschreiber, ohne Rechner.** 30 Punkte, 30 Minuten (1 Punkt ≈ 1 Minute).

Die Aufgaben sind so gebaut wie in der Klausur. Fast alle Fehler aus deiner Probeklausur kommen hier wieder vor, mit anderem Inhalt.

Regeln wie in der Klausur:

- Erst alle Aufgaben überfliegen, dann mit der leichtesten anfangen.
- **Jede Teilfrage** beantworten, auch wenn du nur einen Teil weißt.
- Aufgabennummer zu jeder Antwort schreiben, z. B. „2 (I)“.
- Fachbegriffe verwenden (Request, Response, Interpreter, Body, Scope …).

---

## Aufgabe 1 [5 P] Verarbeitungskette

Ein Benutzer gibt im Browser `https://shop.example.org/index.php` ein.

**(I) [4 P]** Erläutern Sie die Verarbeitungskette bis zur Darstellung der Seite. Nennen Sie alle beteiligten Komponenten in der richtigen Reihenfolge und was jede Komponente macht. Der Server ist ein Apache.

**(II) [1 P]** Warum kann der Benutzer den PHP-Code nicht sehen?

---

## Aufgabe 2 [4 P] Closures

```php
$mensa = function () {
    $preise = array(
        "student" => array("menue" => 3.2, "salat" => 2.1),
        "gast"    => array("menue" => 5.9, "salat" => 3.8)
    );

    return function ($gruppe, $gericht) use ($preise) {
        return $preise[$gruppe][$gericht];
    };
};
```

**(I) [2 P]** Geben Sie den Funktionsaufruf an, der den Preis für einen `"gast"` und das Gericht `"menue"` ermittelt. Speichern Sie das Ergebnis in `$ergebnis`.

**(II) [1 P]** Welchen Wert hat `$ergebnis`?

**(III) [1 P]** Wozu dient `use ($preise)`? Was passiert, wenn man es weglässt?

---

## Aufgabe 3 [8 P] Ausgabe vorhersagen

Geben Sie für jede Zeile die genaue Ausgabe an. Jede Zeile wird für sich betrachtet.

```php
<?php
$stadt = "Köln";
$zahlen = [10, 20, 30, 40];
$person = ["name" => "Mia", "alter" => 21];

echo "Ich wohne in $stadt";              // (1)
echo 'Ich wohne in $stadt';              // (2)
echo $zahlen[2];                         // (3)
echo count($zahlen);                     // (4)
echo $person["name"] . " ist " . $person["alter"];   // (5)
echo "7" + "3";                          // (6)
var_dump("10" === 10);                   // (7)
var_dump(empty("0"));                    // (8)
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

## Aufgabe 4 [5 P] Fehler finden

Das Skript soll genau das ausgeben:

```text
PHP lernen: empfohlen
HTML kompakt: nicht empfohlen
HTTP verstehen: empfohlen
Empfohlen: 2 von 3
Erstes Buch: PHP lernen
```

```php
 1  <?php
 2  $mindestSterne = 4;
 3
 4  $buecher = [
 5      ["titel" => "PHP lernen", "sterne" => 5],
 6      ["titel" => "HTML kompakt", "sterne" => 3],
 7      ["titel" => "HTTP verstehen", "sterne" => 4],
 8  ];
 9
10  function istEmpfohlen(int $sterne): bool
11  {
12      return $sterne >= $mindestSterne;
13  }
14
15  $anzahl = 0;
16
17  foreach ($buecher as buch) {
18      if (istEmpfohlen($buch["sterne"])) {
19          echo $buch["titel"] + ": empfohlen\n";
20          $anzahl++;
21      } else {
22          echo $buch["titel"] . ": nicht empfohlen\n";
23      }
24  }
25
26  echo 'Empfohlen: $anzahl von ' . count($buecher) . "\n";
27  echo "Erstes Buch: " . $buecher[1]["titel"] . "\n";
```

Finden Sie die **fünf Fehler**. Geben Sie zu jedem Fehler **Zeilennummer**, **Ursache** (ein kurzer Satz: warum ist das falsch?) und **Korrektur** an (je 1 P).

| Zeile | Ursache | Korrektur (Code) |
| --- | --- | --- |
| | | |
| | | |
| | | |
| | | |
| | | |

---

## Aufgabe 5 [4 P] Code schreiben

Gegeben ist:

```php
$bestellungen = [
    ["produkt" => "Kaffee", "menge" => "3"],
    ["produkt" => "Tee",    "menge" => "1"],
    ["produkt" => "Kakao",  "menge" => "5"],
];
```

Schreiben Sie eine Funktion `gesamtMenge(array $bestellungen): int`, die die Summe aller Mengen zurückgibt (hier: 9). Beachten Sie, dass die Mengen als Strings vorliegen. Rufen Sie die Funktion danach auf und geben Sie das Ergebnis mit `echo` aus.

---

## Aufgabe 6 [4 P] Kurzfragen

**(I) [1 P]** Was ist der Unterschied zwischen `include` und `require`, wenn die Datei nicht existiert?

**(II) [2 P]** Warum kann eine Funktion nicht direkt auf eine Variable zugreifen, die außerhalb definiert wurde? Nennen Sie zwei Möglichkeiten, den Wert trotzdem zu verwenden.

**(III) [1 P]** Erläutern Sie den Unterschied zwischen `==` und `===` an einem eigenen Beispiel (nicht `"5"` und `5`).

---

**Danach am Rechner:** Aufgabe 4 korrigierst du in [uebungen/03-fehler-finden.php](uebungen/03-fehler-finden.php), bis der Test bestanden ist. Die anderen Aufgaben besprechen wir gemeinsam.
