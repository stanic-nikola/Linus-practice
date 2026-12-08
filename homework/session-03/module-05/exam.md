# Probeklausur Modul 5: PHP-Grundlagen

**Bearbeitungszeit:** 40 Minuten · **Punkte:** 40 · **Hilfsmittel:** keine

Lies zuerst den Ablauf in der [README](../README.md). Die Aufgaben sind so formuliert wie in der Klausur („Erläutern Sie …“). Faustregel aus der Klausur: **1 Punkt ≈ 1 Minute.**

## Bewertung

| Aufgabe                    | Punkte | Selbsteinschätzung | Mentor |
| -------------------------- | -----: | -----------------: | -----: |
| 1 Verarbeitungskette       |      5 |                    |        |
| 2 Closures und Arrays      |      4 |                    |        |
| 3 Ausgabe vorhersagen      |      6 |                    |        |
| 4 Fehler finden            |      6 |                    |        |
| 5 Vorlage vervollständigen |      8 |                    |        |
| 6 Kurzfragen               |      5 |                    |        |
| 7 Klasse implementieren    |      6 |                    |        |
| **Summe**                  | **40** |                    |        |

> Trage die Selbsteinschätzung erst in Schritt 2 ein (nach der Kontrolle am Rechner): Wie viele Punkte hätte deine **Papierversion** bekommen?

---

## Aufgabe 1 [5 Punkte] Verarbeitungskette

Sie haben eine Website in PHP geschrieben und diese mit dem Apache Webserver gehostet. Ein Benutzer ruft im Browser die URL `https://www.example.org/kurse.php` auf.

**(I) [4 P]** Erläutern Sie die Verarbeitungskette vom Aufruf der URL bis zur Darstellung der Seite im Browser. Nennen Sie alle beteiligten Komponenten in der richtigen Reihenfolge und beschreiben Sie, was jede Komponente macht.

**(II) [1 P]** Der Benutzer öffnet im Browser den Seitenquelltext. Warum sieht er dort keinen PHP-Code?

> Tipp für die Klausur: Eine nummerierte Liste oder eine kleine Skizze (Browser → … → Browser) ist oft klarer als ein Fließtext.

**✍️ Antwort (I):**

> 1. DNS, sucht die IP-Adresse aus der DNS Tabelle, 2. 3-Way-Handshake, Server und Client bauen eine Verbindung auf, 3. TLS, für die verschlüsselte Verbindung 4. der client will kurse.php und der server merkt es ist php, schickt es zur php interpreter dann kommt html zurück. Also von Client zu server, er kann php nicht in html umwandeln, also schickt er es weiter, zum php interpreter. Der interpreter interpretiert in html und schickt html an den server, der server dann zum Client, dann kann der user es im Browser sehen.

**✍️ Antwort (II):**

> weil der server/interpreter html an den client schickt, der client bekommt nie php zu sehen

---

## Aufgabe 2 [4 Punkte] Closures und verschachtelte Arrays

Gegeben sei folgende Funktion, die für einen Studiengang und eine Notenstufe die Mindestpunktzahl ermittelt. Hierzu wird ein verschachteltes Array verwendet:

```php
$notenrechner = function () {
    $grenzen = array(
        "bachelor" => array("sehr gut" => 90, "gut" => 75, "bestanden" => 50),
        "master"   => array("sehr gut" => 92, "gut" => 80, "bestanden" => 60)
    );

    return function ($studiengang, $stufe) use ($grenzen) {
        return $grenzen[$studiengang][$stufe];
    };
};
```

**(I) [2 P]** Geben Sie den zugehörigen Funktionsaufruf an, der die Mindestpunktzahl für die Stufe `"gut"` im Studiengang `"master"` ermittelt, und speichern Sie das Ergebnis in einer Variablen `$ergebnis`.

**(II) [1 P]** Welchen Wert hat `$ergebnis`?

**(III) [1 P]** Wozu dient `use ($grenzen)`? Was passiert, wenn man es weglässt?

**✍️ Antwort (I):**

```php
    $ergebnis = global $grenzen[master][gut];
```

**✍️ Antwort (II):**

> 80 Punkte

**✍️ Antwort (III):**

> wenn man une ($grenzen) weglässt, kennt die annonyme funktion darin das array nicht und es wird nicht returned.

---

## Aufgabe 3 [6 Punkte] Ausgabe vorhersagen

Geben Sie für jede Zeile die **genaue** Ausgabe an. Jede Zeile wird für sich betrachtet. `var_dump()` gibt Typ und Wert aus, z. B. `int(3)` oder `bool(true)`.

```php
<?php
$name = "Linus";
$liste = [3, 8, 1];

var_dump("5" == 5);                          // (1)
var_dump("5" === 5);                         // (2)
echo 'Hallo $name';                          // (3)
var_dump((int) "12abc");                     // (4)
var_dump(empty("0"));                        // (5)
echo count($liste) . " / " . $liste[1];      // (6)
```

**✍️ Antwort:**

| Zeile | Ausgabe     |
| ----- | ----------- |
| (1)   | bool(true)  |
| (2)   | bool(false) |
| (3)   | Hallo $name |
| (4)   | int(12)     |
| (5)   | bool(true)  |
| (6)   | 3 / 8       |

---

## Aufgabe 4 [6 Punkte] Fehler finden

Das folgende Skript soll für jede Person ausgeben, ob sie bestanden hat (ab 50 Punkten), und am Ende die Anzahl der bestandenen Personen. Die Ausgabe soll wie folgt aussehen:

```text
Anna: bestanden
Ben: nicht bestanden
Cem: bestanden
Bestanden: 2 von 3
```

```php
 1  <?php
 2  $grenze = 50;
 3
 4  $studierende = [
 5      ["name" => "Anna", "punkte" => 82],
 6      ["name" => "Ben", "punkte" => 45],
 7      ["name" => "Cem", "punkte" => 67],
 8  ];
 9
10  function hatBestanden(int $punkte): bool
11  {
12      return $punkte >= $grenze;
13  }
14
15  $anzahlBestanden = 0;
16
17  foreach ($studierende as student) {
18      if (hatBestanden($student["punkte"])) {
19          echo $student["name"] + ": bestanden\n";
20          $anzahlBestanden++;
21      } else {
22          echo $student["name"] . ": nicht bestanden\n";
23      }
24  }
25
26  echo 'Bestanden: $anzahlBestanden von ' . count($studierende) . "\n";
```

Finden Sie die **vier Fehler** im Code. Geben Sie zu jedem Fehler die **Zeilennummer**, die **Ursache** und den zugehörigen **Lösungsvorschlag** an (je 1,5 P).

**✍️ Antwort:**

| Zeile | Was ist falsch?                    | Korrektur (Code)                   |
| ----- | ---------------------------------- | ---------------------------------- |
| 17    | student                            | $student                           |
|       |                                    |                                    |
| 26    | 'Bestanden: $anzahlBestanden von ' | "Bestanden: $anzahlBestanden von " |
|       |                                    |                                    |

---

## Aufgabe 5 [8 Punkte] Vorlage vervollständigen

Für eine Region sind die Infektionszahlen mehrerer Tage gegeben. Die Zahlen liegen, wie bei einer REST-Schnittstelle üblich, als **Strings** vor.

Vervollständigen Sie die Vorlage:

- **(I) [3 P]** Die Funktion `summe($datensaetze, $feld)` gibt die Summe des angegebenen Feldes (z. B. `"neuinfiziert"`) über alle Datensätze als `int` zurück.
- **(II) [2 P]** Die Funktion `durchschnitt($datensaetze, $feld)` gibt den Durchschnitt als `float` zurück. Bei einem leeren Array wird `0.0` zurückgegeben (keine Division durch 0).
- **(III) [3 P]** Geben Sie in der Tabelle für jeden Datensatz eine Zeile mit Datum, Neuinfizierten, Genesenen und Verstorbenen aus. Zeilen, in denen der Wert der Neuinfektionen **100 übersteigt**, erhalten die CSS-Klasse `rot`. Unter der Tabelle steht `Summe Neuinfizierte: …`.

```php
<?php
$datensaetze = [
    ["datum" => "08.01.2021", "neuinfiziert" => "411", "genesen" => "103", "verstorben" => "8"],
    ["datum" => "09.01.2021", "neuinfiziert" => "97",  "genesen" => "120", "verstorben" => "3"],
    ["datum" => "10.01.2021", "neuinfiziert" => "64",  "genesen" => "88",  "verstorben" => "1"],
    ["datum" => "11.01.2021", "neuinfiziert" => "305", "genesen" => "99",  "verstorben" => "5"],
];

function summe(array $datensaetze, string $feld): int
{
    // (I)
    foreach()


}

function durchschnitt(array $datensaetze, string $feld): float
{
    // (II)



}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Infektionszahlen</title>
    <style> .rot { color: red; } </style>
</head>
<body>
    <table>
        <tr><th>Datum</th><th>Neuinfiziert</th><th>Genesen</th><th>Verstorben</th></tr>
        <!-- (III) -->






    </table>
    <!-- (III) Summe -->

</body>
</html>
```

**✍️ Antwort:** Schreibe deine Lösung auf Papier direkt in die Lücken. In Schritt 2 überträgst du sie in [check/task-5-infection-table.php](check/task-5-infection-table.php).

---

## Aufgabe 6 [5 Punkte] Kurzfragen

**(I) [1 P]** Was ist der Unterschied zwischen `include` und `require`, wenn die eingebundene Datei nicht existiert?

**(II) [2 P]** Eine Funktion soll die Variable `$grenze` verwenden, die **außerhalb** der Funktion definiert wurde. Warum funktioniert ein direkter Zugriff nicht? Nennen Sie **zwei** Möglichkeiten, den Wert trotzdem in der Funktion zu verwenden.

**(III) [1 P]** Was liefern `isset($x)` und `empty($x)` für `$x = 0;`?

**(IV) [1 P]** Erläutern Sie den Unterschied zwischen `==` und `===` an einem eigenen Beispiel.

**✍️ Antwort (I):**

> Das Script bbricht bei require ab und wirfft einen fehler, include nicht.

**✍️ Antwort (II):**

>

**✍️ Antwort (III):**

> empty(0) ist true und insert(0) auch

**✍️ Antwort (IV):**

> if(false == 0) ist true und mit === fasle

---

## Aufgabe 7 [6 Punkte] Klasse implementieren

Implementieren Sie die Klasse `InfektionsDaten` in PHP. Sie verwaltet Datensätze in einem **privaten** Array. Ein Datensatz ist ein assoziatives Array mit den Schlüsseln `region`, `datum`, `neuinfiziert`, `genesen` und `verstorben`.

- **(I) [1 P]** Deklarieren Sie die private Eigenschaft für die Datensätze.
- **(II) [2 P]** `addData($region, $datum, $neuinfiziert, $genesen, $verstorben)` fügt einen Datensatz hinzu und gibt seine **ID** zurück. Die IDs werden fortlaufend vergeben und beginnen bei **1**.
- **(III) [1 P]** `getDataById($id)` gibt den Datensatz mit dieser ID zurück, oder `null`, wenn es ihn nicht gibt.
- **(IV) [2 P]** `getDataByRegionAndDate($region, $datum)` gibt den ersten Datensatz mit dieser Region und diesem Datum zurück, oder `null`.

```php
<?php
class InfektionsDaten
{
    // (I)


    public function addData(string $region, string $datum, int $neuinfiziert, int $genesen, int $verstorben): int
    {
        // (II)


    }

    public function getDataById(int $id): ?array
    {
        // (III)

    }

    public function getDataByRegionAndDate(string $region, string $datum): ?array
    {
        // (IV)



    }
}

$infektionsdaten = new InfektionsDaten();
$id = $infektionsdaten->addData("juelich", "11.01.2021", 305, 99, 5);   // $id ist 1
print_r($infektionsdaten->getDataByRegionAndDate("juelich", "11.01.2021"));
```

**✍️ Antwort:** Schreibe deine Lösung auf Papier in die Lücken. In Schritt 2 überträgst du sie in [check/task-7-infection-data.php](check/task-7-infection-data.php).
