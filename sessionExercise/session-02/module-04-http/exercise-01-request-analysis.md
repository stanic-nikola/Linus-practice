# Übung 1: HTTP-Requests und -Responses analysieren

**Zeit:** etwa 10–15 Minuten · **Hilfsmittel:** [theory.md](theory.md)

Unten stehen vier echte HTTP-Nachrichten im Textformat von HTTP/1.1. Bestimme für jede Nachricht die Bestandteile aus der Tabelle. Schreibe „—“, wenn ein Bestandteil nicht vorhanden ist. Trage deine Antworten direkt in die Tabellen ein.

---

## Beispiel A: GET-Request mit Query-Parametern

```http
GET /kurse/suche?fach=web-engineering&semester=3&sprache=de HTTP/1.1
Host: campus.example.org
User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/133.0
Accept: text/html,application/xhtml+xml
Accept-Language: de-DE,de;q=0.9,en;q=0.8
Connection: keep-alive

```

| Bestandteil                   | Deine Antwort                              |
| ----------------------------- | ------------------------------------------ |
| HTTP-Methode                  | GET                                        |
| Request-Target (Pfad)         | /kurse/suche                               |
| HTTP-Version                  | 1.1                                        |
| Query-Parameter (Name = Wert) | fach=web-engineering&semester=3&sprache=de |
| Header (Namen auflisten)      | Host: campus.example.org                   |

User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/133.0
Accept: text/html,application/xhtml+xml
Accept-Language: de-DE,de;q=0.9,en;q=0.8
Connection: keep-alive |
| Body | x |

**Zusatzfrage:** Welcher Header verrät, dass der Client die Verbindung offen halten möchte? Wie heißt dieses Konzept?

> Connection: keep-alive

---

## Beispiel B: Response auf Beispiel A

```http
HTTP/1.1 200 OK
Date: Mon, 30 Nov 2026 09:15:02 GMT
Server: nginx
Content-Type: text/html; charset=UTF-8
Content-Length: 127
Cache-Control: no-cache

<!doctype html>
<html lang="de">
  <head><title>Suchergebnisse</title></head>
  <body><h1>3 Kurse gefunden</h1></body>
</html>
```

| Bestandteil              | Deine Antwort            |
| ------------------------ | ------------------------ |
| HTTP-Version             | 1.1                      |
| Statuscode und Bedeutung | 200 OK, SUCESS           |
| Content-Type             | text/html; charset=UTF-8 |
| Header (Namen auflisten) | Content-Type,            |

Content-Length,
Cache-Control |
| Body (was ist es?) | <!doctype html>

<html lang="de">
  <head><title>Suchergebnisse</title></head>
  <body><h1>3 Kurse gefunden</h1></body>
</html>|

---

## Beispiel C: POST-Request aus einem Formular

```http
POST /kurse/anmeldung HTTP/1.1
Host: campus.example.org
User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 14_0) Safari/605.1.15
Content-Type: application/x-www-form-urlencoded
Content-Length: 53
Origin: https://campus.example.org

vorname=Linus&kurs=Web+Engineering&notiz=Gruppe+A%2FB
```

| Bestandteil                   | Deine Antwort |
| ----------------------------- | ------------- |
| HTTP-Methode                  |               |
| Request-Target                |               |
| HTTP-Version                  |               |
| Query-Parameter               |               |
| Content-Type                  |               |
| Body (dekodiert, Name = Wert) |               |

**Zusatzfragen:**

1. Wofür steht `+` und wofür `%2F` im Body?
2. Wie sähe das HTML-Formular aus, das diese Anfrage erzeugt? Notiere `action`, `method` und die `name`-Attribute.

---

## Beispiel D: Response auf Beispiel C

```http
HTTP/1.1 303 See Other
Date: Mon, 30 Nov 2026 09:16:40 GMT
Location: /kurse/anmeldung/bestaetigung
Content-Length: 0

```

| Bestandteil              | Deine Antwort |
| ------------------------ | ------------- |
| Statuscode und Kategorie |               |
| Content-Type             |               |
| Body                     |               |

**Zusatzfragen:**

1. Was macht der Browser, nachdem er diese Antwort erhalten hat? Welcher Header ist dafür entscheidend?
2. Welche Anfrage schickt der Browser als Nächstes (Methode und Pfad)?

---

## Transferfrage

Ein Server antwortet auf `DELETE /kurse/17` mit `405 Method Not Allowed`. Ein anderer Server antwortet auf `GET /kurse/999` mit `404 Not Found`. Erkläre den Unterschied in einem Satz.
