# Beispiel-Shop: HTTP-Nachrichten

> **Illustratives Szenario.** Die folgenden Nachrichten zeigen, wie die Kommunikation für die Formulare aus [combined-example.html](combined-example.html) aussehen **könnte**. Der Server `example.com` und die Dateien `search.php`, `order.php` und `confirmation.php` sind erfunden. Echte Browser senden zusätzlich weitere Header (z. B. `User-Agent`, `Accept-Language`, `Cookie`). Sie sind hier weggelassen, damit das Wesentliche sichtbar bleibt.

Ablauf im Überblick:

```text
Browser                                         Server (example.com)
   │  (1) GET /search.php?query=Notebook  ──────────▶ │
   │  ◀────────────── (2) 200 OK + HTML mit Treffern  │
   │                                                  │
   │  (3) POST /order.php?productId=42    ──────────▶ │  Bestellung verarbeiten
   │  ◀──────── (4) 303 See Other, Location: …        │
   │                                                  │
   │  (5) GET /confirmation.php           ──────────▶ │
   │  ◀────────────── (6) 200 OK + Bestätigungsseite  │
```

---

## 1. Suche: GET-Request

Die Person gibt `Notebook` in das Suchfeld ein und klickt auf **Suchen**.

```http
GET /search.php?query=Notebook HTTP/1.1
Host: example.com
Accept: text/html
Cache-Control: no-cache
Connection: keep-alive

```

## 2. Suche: Response

```http
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8
Content-Length: 52

<h1>Ergebnisse</h1><ul><li>Notebook Pro 14</li></ul>
```

## 3. Bestellung: POST-Request

Die Person gibt als Menge `2` ein, setzt das Häkchen bei **Expressversand** und klickt auf **Bestellen**.

```http
POST /order.php?productId=42 HTTP/1.1
Host: example.com
Content-Type: application/x-www-form-urlencoded
Content-Length: 22
Connection: keep-alive

quantity=2&express=yes
```

## 4. Bestellung: Weiterleitung

```http
HTTP/1.1 303 See Other
Location: /confirmation.php
Content-Length: 0

```

## 5. Folge-Request nach der Weiterleitung

Diesen Request sendet der Browser **automatisch**, ohne dass die Person etwas tut.

```http
GET /confirmation.php HTTP/1.1
Host: example.com
Accept: text/html

```

## 6. Bestätigung: Response

```http
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8
Cache-Control: no-store
Content-Length: 32

<h1>Bestellung erfolgreich!</h1>
```

---

## Hinweise zur Darstellung

- In einer echten HTTP/1.1-Nachricht endet jede Zeile mit `CRLF` (`\r\n`). Die **leere Zeile** trennt die Header vom Body. Auch Nachrichten ohne Body (Nr. 1, 4 und 5) enden mit dieser Leerzeile.
- `Content-Length` zählt nur die **Bytes des Bodys**, ohne Startzeile, Header und Leerzeile. Alle Werte oben sind nachgezählt: `quantity=2&express=yes` hat 22 Bytes, `<h1>Bestellung erfolgreich!</h1>` hat 32 Bytes und der Such-Body 52 Bytes (jeweils ohne Zeilenumbruch am Ende).
- Die Bodys enthalten absichtlich nur ASCII-Zeichen. Ein Umlaut wie `ü` belegt in UTF-8 **zwei** Bytes. Dann wäre `Content-Length` größer als die Anzahl der sichtbaren Zeichen.
