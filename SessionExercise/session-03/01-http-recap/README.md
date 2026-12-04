# HTTP-Wiederholung: Beispiel-Shop

**Dauer:** 10–15 Minuten · **Modul:** 4 (HTTP-Protokoll) · **Dateien:** [combined-example.html](combined-example.html), [http-messages.md](http-messages.md)

In Sitzung 2 hast du HTTP Schritt für Schritt kennengelernt. Heute fassen wir alles an **einem** Beispiel zusammen: einem kleinen Online-Shop mit einer Produktsuche (GET) und einem Bestellformular (POST).

## Deine Aufgabe

> **Erkläre anhand dieses Beispiels Schritt für Schritt, was vom Absenden des HTML-Formulars bis zum Empfang und zur Darstellung der HTTP Response passiert. Erkläre dabei auch die Bedeutung der einzelnen Bestandteile der HTTP Requests und Responses.**

So gehst du vor:

1. Öffne [combined-example.html](combined-example.html) und lies die beiden Formulare im Quelltext.
2. Öffne [http-messages.md](http-messages.md). Dort stehen die sechs HTTP-Nachrichten, die dabei ausgetauscht werden.
3. Erkläre den Ablauf **mit eigenen Worten**, zuerst für die Suche, dann für die Bestellung. Gehe dabei jede Zeile der Nachrichten durch.

Es gibt hier absichtlich keine Liste mit Einzelfragen. Du entscheidest selbst, was zu einer vollständigen Erklärung gehört.

## Optional: im Browser nachprüfen

Starte den PHP-Server im Ordner `sessionExercise/session-03` (siehe [README der Sitzung](../README.md#beispiele-ausführen)) und öffne:

<http://localhost:8000/01-http-recap/combined-example.html>

Öffne die Developer Tools → **Network**, aktiviere **Preserve log** und sende beide Formulare ab. Die Ziele `/search.php` und `/order.php` gibt es auf deinem Rechner nicht. Der Server antwortet deshalb mit `404 Not Found`. Den Request, den dein Browser gesendet hat, siehst du trotzdem vollständig.

Probiere außerdem: Was steht im Request, wenn das Häkchen bei **Expressversand** nicht gesetzt ist? Was passiert, wenn du das Mengenfeld leer lässt?

## Zum Nachschlagen

Die ausführliche Theorie aus Sitzung 2 musst du nicht noch einmal lesen. Wenn dir bei der Erklärung etwas fehlt, schau gezielt dort nach:

- [Theorie Modul 4](../../session-02/module-04-http/theory.md), besonders die Abschnitte 2 (Ablauf), 3 (Zustandslosigkeit), 5 (URL und Query-Parameter), 6–7 (Aufbau, Header und Body), 9 (Statuscodes), 10 (GET vs. POST), 11 (Formulare) und 12 (HTTPS)
- [Übung 1: Requests und Responses analysieren](../../session-02/module-04-http/exercise-01-request-analysis.md)
- [Übung 4: GET vs. POST](../../session-02/module-04-http/exercise-04-get-vs-post.md)

## Überleitung zu PHP

> Wir wissen jetzt, wie der Browser eine Anfrage an den Server sendet. Aber was passiert auf dem Server, nachdem er diese Anfrage erhalten hat?

Weiter geht es mit [Modul 5: PHP-Einführung](../02-module-05-php/README.md).
