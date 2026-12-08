# 1. Verarbeitungskette: vom URL-Aufruf bis zur fertigen Seite

**Klausur:** Diese Frage kam in der echten Klausur (4 P) und in deiner Probeklausur (5 P). Sie kommt sehr wahrscheinlich wieder. Wenn du dieses Schema auswendig kannst, hast du die Punkte sicher.

## Das Schema

```text
Browser ──(1) HTTP-Request──▶ Apache ──(2) .php?──▶ PHP-Interpreter
   ▲                                                      │
   │                                              (3) führt Skript aus,
   │                                                  erzeugt HTML
   │                                                      │
Browser ◀──(4) HTTP-Response── Apache ◀────── HTML ───────┘
(5) rendert HTML
```

| Schritt | Komponente | Was passiert? | Fachbegriffe, die vorkommen müssen |
| --- | --- | --- | --- |
| 1 | **Browser** | Löst den Domainnamen per DNS in eine IP-Adresse auf, baut die Verbindung auf (TCP, bei `https` zusätzlich TLS) und schickt einen **HTTP-Request** `GET /kurse.php` an den Server. | DNS, HTTP-Request, GET |
| 2 | **Webserver (Apache)** | Nimmt den Request an. An der Endung `.php` erkennt er, dass er die Datei **nicht direkt ausliefert**, sondern an den PHP-Interpreter übergibt. | Apache, Endung `.php`, Übergabe |
| 3 | **PHP-Interpreter** | **Führt** das PHP-Skript **aus** (Zeile für Zeile, ggf. mit Dateien oder Datenbank). Alles, was das Skript mit `echo` oder als HTML ausgibt, ist das Ergebnis: ein **HTML-Dokument**. | Interpreter, ausführen, Ausgabe = HTML |
| 4 | **Apache** | Schickt das erzeugte HTML als **HTTP-Response** zurück: Statuscode `200 OK`, Header `Content-Type: text/html`, HTML im **Body**. | HTTP-Response, Statuscode, Body |
| 5 | **Browser** | **Rendert** das HTML (stellt es dar) und lädt CSS, JavaScript und Bilder mit **weiteren Requests** nach. | rendern, weitere Requests |

## Warum sieht man im Quelltext kein PHP?

> PHP läuft **serverseitig**. Der Interpreter führt den Code auf dem Server aus. Beim Browser kommt nur die **Ausgabe** (HTML) an, nie der PHP-Quellcode.

## Typische Fehler (auch aus deiner Probeklausur)

| ❌ So nicht | ✅ Besser |
| --- | --- |
| „Der Interpreter interpretiert in HTML“ / „wandelt PHP in HTML um“ | Der Interpreter **führt** das Skript **aus**. Die **Ausgabe** des Skripts ist HTML. PHP wird nicht „übersetzt“. |
| „der Server“ | **Apache** (die Aufgabe nennt ihn, also nenne ihn auch) |
| „der Client will kurse.php“ | Der Browser schickt einen **HTTP-Request** (`GET /kurse.php`) |
| Ende bei „der User sieht es im Browser“ | Der Browser **rendert** das HTML und lädt CSS/JS/Bilder nach |
| Fließtext mit „er“, „es“, „dann“ | **Nummerierte Liste**, ein Schritt pro Zeile, jede Komponente beim Namen |

## Selbst üben

Schreibe das Schema dreimal **auf Papier**, ohne hier nachzuschauen. Vergleiche danach mit der Tabelle oben: Sind alle fünf Komponenten und alle Fachbegriffe drin?

1. URL `https://www.example.org/kurse.php` (wie in der Klausur)
2. URL `http://localhost/index.php` (Was fällt bei `http` weg? Was bei `localhost`?)
3. Ein Formular wird mit `method="post"` an `anmeldung.php` geschickt. (Was ändert sich in Schritt 1?)
