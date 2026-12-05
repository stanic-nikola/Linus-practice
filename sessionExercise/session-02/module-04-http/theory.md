# Modul 4: HTTP-Protokoll – Theorie

Dieses Dokument ist die Grundlage für den Theorieteil der Sitzung. Die Abschnitte 1–9 sind der Schwerpunkt. Die Abschnitte 10–14 behandeln wir kürzer; du solltest sie aber in eigenen Worten erklären können.

---

## 1. Client-Server-Architektur

Im Web gibt es zwei Rollen:

- **Client:** stellt Anfragen. Meist ist das der Browser, es kann aber auch `curl`, eine App oder ein anderes Programm sein.
- **Server:** wartet auf Anfragen, verarbeitet sie und schickt eine Antwort zurück, zum Beispiel eine HTML-Seite, ein Bild oder JSON-Daten.

Der Client beginnt **immer** die Kommunikation. Ein Server schickt bei klassischem HTTP nie von sich aus etwas an den Browser.

```text
Client (Browser)                       Server
      |  ---------- Request ---------->  |
      |                                  |  verarbeitet die Anfrage
      |  <--------- Response ----------  |
```

## 2. Der Ablauf einer Anfrage (Request-Response-Lebenszyklus)

Was passiert, wenn du `https://www.example.com/kurse?id=4` im Browser eingibst?

1. **URL zerlegen:** Der Browser erkennt Schema (`https`), Host (`www.example.com`), Pfad (`/kurse`) und Query (`id=4`).
2. **DNS-Auflösung:** Der Browser fragt das Domain Name System nach der IP-Adresse des Hosts, zum Beispiel `93.184.215.14`.
3. **Verbindungsaufbau:** Der Browser baut eine TCP-Verbindung zum Server auf (3-Way-Handshake: SYN → SYN-ACK → ACK). Bei HTTPS folgt danach der **TLS-Handshake**, bei dem die Verschlüsselung ausgehandelt wird.
4. **Request senden:** Der Browser schickt die HTTP-Anfrage, zum Beispiel `GET /kurse?id=4 HTTP/1.1`.
5. **Verarbeitung auf dem Server:** Der Server liest die Anfrage, führt eventuell ein Programm aus (z. B. PHP) und erzeugt eine Antwort.
6. **Response empfangen:** Der Server schickt Statuscode, Header und Body zurück.
7. **Darstellen:** Der Browser liest das HTML, lädt weitere Ressourcen (CSS, Bilder, JavaScript) mit **eigenen** Anfragen nach und stellt die Seite dar (Rendering).

> **Merke:** Eine Webseite besteht fast nie aus nur einer Anfrage. Jede CSS-Datei, jedes Bild und jedes Skript ist eine eigene HTTP-Anfrage. Das siehst du in Übung 2 im Network-Tab.

## 3. Zustandslosigkeit (Statelessness)

HTTP ist **zustandslos**: Jede Anfrage steht für sich allein. Der Server „erinnert“ sich nach der Antwort nicht automatisch daran, wer du bist oder was du vorher angefragt hast.

**Beispiel:** Du rufst zuerst `/warenkorb` und dann `/kasse` auf. Für HTTP sind das zwei völlig unabhängige Anfragen. Damit der Server weiß, dass beide von dir kommen, braucht es zusätzliche Mechanismen wie **Cookies** und **Sessions**. Diese behandeln wir in Sitzung 3.

**Vorteil:** Server sind einfacher und lassen sich gut skalieren, weil jede Anfrage von jedem Server bearbeitet werden kann.

## 4. URI, URL und URN

| Begriff | Bedeutung                                                         | Beispiel                                  |
| ------- | ----------------------------------------------------------------- | ----------------------------------------- |
| **URI** | Uniform Resource Identifier: Oberbegriff, **identifiziert** eine Ressource | alle Beispiele unten              |
| **URL** | Uniform Resource Locator: sagt, **wo** und **wie** man die Ressource erreicht | `https://www.example.com/index.html` |
| **URN** | Uniform Resource Name: ein dauerhafter **Name**, unabhängig vom Ort | `urn:isbn:978-3-16-148410-0`              |

> **Merke:** Jede URL ist eine URI, aber nicht jede URI ist eine URL. Eine URN sagt dir, _was_ etwas ist (z. B. ein bestimmtes Buch), aber nicht, _wo_ du es abrufen kannst.

## 5. Aufbau einer URL, Query-Parameter und URL-Encoding

```text
https://www.example.com:443/kurse/web?modul=4&sprache=de#statuscodes
\___/   \_____________/ \_/ \_______/ \__________________/ \_________/
Schema       Host       Port   Pfad          Query           Fragment
```

- **Schema:** Protokoll, z. B. `http` oder `https`.
- **Host:** Domain oder IP-Adresse des Servers.
- **Port:** optional. Standard ist `80` für HTTP und `443` für HTTPS.
- **Pfad:** welche Ressource auf dem Server gemeint ist.
- **Query:** beginnt mit `?`. Mehrere **Parameter** werden mit `&` getrennt, jeder Parameter ist ein Paar `name=wert`.
- **Fragment:** beginnt mit `#`. Es wird **nicht** an den Server geschickt, sondern nur vom Browser verwendet (z. B. Sprunglinks wie in Hausaufgabe 1).

### Absolute und relative URLs

- **Absolut:** enthält alles, inklusive Schema und Host: `https://www.example.com/css/styles.css`
- **Relativ:** wird vom Browser anhand der aktuellen Seite ergänzt:
  - `styles.css` → im selben Ordner wie die aktuelle Seite
  - `../bilder/logo.png` → einen Ordner höher, dann in `bilder`
  - `/kurse` → ab dem Wurzelverzeichnis des aktuellen Hosts

### URL-Encoding (Prozent-Kodierung)

In einer URL sind nur bestimmte Zeichen erlaubt. Andere Zeichen werden als `%` plus Hexadezimalwert kodiert:

| Zeichen    | kodiert             |
| ---------- | ------------------- |
| Leerzeichen | `%20` (in Formularen oft `+`) |
| `ä`        | `%C3%A4` (UTF-8)    |
| `&`        | `%26`               |
| `=`        | `%3D`               |
| `?`        | `%3F`               |

**Beispiel:** Die Suche nach `Müller & Söhne` wird zu `?suche=M%C3%BCller+%26+S%C3%B6hne`. Ohne Kodierung würde der Server das `&` als Trennzeichen zwischen zwei Parametern verstehen.

## 6. Aufbau von Request und Response

Eine HTTP-Nachricht (bei HTTP/1.1) ist Text und hat immer denselben Aufbau:

1. **Startzeile**
2. **Header** (jeweils `Name: Wert`)
3. **eine Leerzeile**
4. **Body** (optional)

### Request

```http
POST /anmeldung HTTP/1.1
Host: www.example.com
User-Agent: Mozilla/5.0
Content-Type: application/x-www-form-urlencoded
Content-Length: 26

vorname=Linus&kurs=web-eng
```

- Startzeile: **Methode** (`POST`), **Request-Target** (`/anmeldung`), **HTTP-Version** (`HTTP/1.1`)
- Header: Zusatzinformationen über die Anfrage
- Body: die eigentlichen Daten (hier Formulardaten)

### Response

```http
HTTP/1.1 201 Created
Content-Type: text/html; charset=UTF-8
Content-Length: 54
Date: Mon, 30 Nov 2026 10:00:00 GMT

<html><body><p>Anmeldung gespeichert</p></body></html>
```

- Startzeile (Statuszeile): **HTTP-Version**, **Statuscode** (`201`), **Reason Phrase** (`Created`)
- Header: Informationen über die Antwort
- Body: der Inhalt, z. B. HTML

## 7. Header und Body

**Header** sind Metadaten: Sie beschreiben die Nachricht, sind aber nicht der eigentliche Inhalt. Wichtige Beispiele:

| Header           | Richtung  | Bedeutung                                                     |
| ---------------- | --------- | ------------------------------------------------------------- |
| `Host`           | Request   | Welcher Host gemeint ist (bei HTTP/1.1 Pflicht)               |
| `User-Agent`     | Request   | Welcher Client anfragt (Browser, curl …)                      |
| `Accept`         | Request   | Welche Formate der Client verarbeiten kann                    |
| `Content-Type`   | beide     | Welches Format der Body hat                                   |
| `Content-Length` | beide     | Länge des Bodys in Bytes                                      |
| `Cookie`         | Request   | Vom Server gesetzte Werte zurückschicken (Thema Sitzung 3)    |
| `Set-Cookie`     | Response  | Server bittet den Browser, ein Cookie zu speichern            |
| `Location`       | Response  | Ziel einer Weiterleitung (bei `3xx`) oder einer neu erstellten Ressource |
| `Cache-Control`  | beide     | Regeln für das Zwischenspeichern                              |

Der **Body** enthält die eigentlichen Daten. Ein `GET`-Request hat normalerweise keinen Body; eine Response hat meistens einen (Ausnahme: z. B. `HEAD`, `204 No Content`).

## 8. HTTP-Methoden

| Methode   | Zweck                                                      | Body im Request? | sicher¹ | idempotent² |
| --------- | ---------------------------------------------------------- | :--------------: | :-----: | :---------: |
| `GET`     | Ressource **abrufen**                                      | nein             | ja      | ja          |
| `POST`    | Daten **senden**, z. B. etwas Neues anlegen                | ja               | nein    | nein        |
| `PUT`     | Ressource **vollständig ersetzen** (oder anlegen)          | ja               | nein    | ja          |
| `PATCH`   | Ressource **teilweise ändern**                             | ja               | nein    | nein        |
| `DELETE`  | Ressource **löschen**                                      | meist nein       | nein    | ja          |
| `HEAD`    | wie `GET`, aber die Antwort hat **nur Header**, keinen Body | nein            | ja      | ja          |
| `OPTIONS` | fragen, welche Methoden/Optionen erlaubt sind (z. B. bei CORS) | nein         | ja      | ja          |
| `TRACE`   | Anfrage wird als Diagnose zurückgespiegelt; aus Sicherheitsgründen fast immer deaktiviert | nein | ja | ja |

¹ **sicher:** ändert nichts auf dem Server.
² **idempotent:** mehrmals ausführen hat dieselbe Wirkung wie einmal. Zweimal dieselbe Ressource löschen → sie ist danach gelöscht, egal wie oft. Zweimal `POST` auf „Bestellung anlegen“ → zwei Bestellungen.

> **Wichtig:** HTML-Formulare kennen nur `GET` und `POST`. Die anderen Methoden werden z. B. von JavaScript (`fetch`) oder Tools wie `curl` verwendet.

## 9. Statuscodes

Der Statuscode ist eine dreistellige Zahl. Die **erste Ziffer** gibt die Kategorie an:

| Klasse | Bedeutung                    | Wichtige Beispiele                                                                 |
| ------ | ---------------------------- | ---------------------------------------------------------------------------------- |
| `1xx`  | Information                  | `101 Switching Protocols`                                                          |
| `2xx`  | Erfolg                       | `200 OK`, `201 Created`, `204 No Content`                                          |
| `3xx`  | Umleitung                    | `301 Moved Permanently`, `302 Found`, `304 Not Modified`                           |
| `4xx`  | Fehler beim **Client**       | `400 Bad Request`, `401 Unauthorized`, `403 Forbidden`, `404 Not Found`, `405 Method Not Allowed`, `422 Unprocessable Content` |
| `5xx`  | Fehler beim **Server**       | `500 Internal Server Error`, `502 Bad Gateway`, `503 Service Unavailable`          |

**Merkhilfen:**

- `401` = „Ich weiß nicht, wer du bist“ (nicht angemeldet). `403` = „Ich weiß, wer du bist, aber du darfst das nicht“.
- `4xx` = der Client hat etwas falsch gemacht (falsche URL, falsche Daten). `5xx` = der Server hat ein Problem, obwohl die Anfrage in Ordnung war.
- `304 Not Modified` = „Deine zwischengespeicherte Version ist noch aktuell“. Das siehst du oft beim Neuladen im Network-Tab.

## 10. GET vs. POST

|                         | `GET`                                     | `POST`                                         |
| ----------------------- | ----------------------------------------- | ---------------------------------------------- |
| Daten stehen …          | in der **URL** (Query-Parameter)          | im **Body**                                    |
| sichtbar in Adressleiste | ja                                       | nein                                           |
| Lesezeichen/Teilen      | möglich                                   | nicht möglich                                  |
| Browserverlauf/Logs     | Daten landen im Verlauf und in Server-Logs | Body normalerweise nicht                      |
| Datenmenge              | begrenzt (URL-Länge)                      | praktisch unbegrenzt, auch Dateien            |
| typische Verwendung     | suchen, filtern, Seiten abrufen           | Formulare absenden, Daten anlegen, Login       |
| Neuladen                | unproblematisch                           | Browser fragt, ob Daten erneut gesendet werden |

> **Achtung:** `POST` ist **nicht verschlüsselt**, nur weniger sichtbar. Ohne HTTPS kann jeder auf dem Übertragungsweg auch den Body mitlesen.

## 11. HTML-Formulare und HTTP-Anfragen

Ein Formular beschreibt, **welche** Anfrage der Browser beim Absenden erzeugt:

```html
<form action="/suche" method="get">
  <label for="query">Suchbegriff</label>
  <input id="query" name="q" type="text" />
  <button type="submit">Suchen</button>
</form>
```

- `action` → **Ziel-URL** der Anfrage (Request-Target)
- `method` → **HTTP-Methode** (`get` oder `post`, Standard ist `get`)
- `name` jedes Feldes → **Name des Parameters**. Felder ohne `name` werden nicht gesendet!

Bei der Eingabe `HTTP Grundlagen` erzeugt der Browser:

```http
GET /suche?q=HTTP+Grundlagen HTTP/1.1
Host: localhost:8000
```

Mit `method="post"` steht `q=HTTP+Grundlagen` stattdessen im Body, und der Header `Content-Type: application/x-www-form-urlencoded` wird mitgeschickt.

## 12. HTTP vs. HTTPS

**HTTPS** ist HTTP über eine mit **TLS** verschlüsselte Verbindung (Standardport `443`). TLS sorgt für:

- **Vertraulichkeit:** Niemand auf dem Weg kann mitlesen (Header, Body, Pfad und Query sind verschlüsselt).
- **Integrität:** Niemand kann die Daten unbemerkt verändern.
- **Authentizität:** Über ein **Zertifikat** wird geprüft, dass du wirklich mit dem richtigen Server sprichst.

Sichtbar bleiben für Dritte nur die IP-Adressen und in der Regel der Hostname, nicht aber Pfad, Query oder Inhalt.

## 13. MIME-Types und Content-Type

Ein **MIME-Type** (Medientyp) beschreibt das Format von Daten: `typ/untertyp`. Der Header `Content-Type` sagt dem Empfänger, wie er den Body interpretieren soll.

| MIME-Type                           | Inhalt                         |
| ----------------------------------- | ------------------------------ |
| `text/html; charset=UTF-8`          | HTML-Seite                     |
| `text/css`                          | Stylesheet                     |
| `text/javascript`                   | JavaScript                     |
| `application/json`                  | JSON-Daten                     |
| `image/png`, `image/jpeg`, `image/svg+xml` | Bilder                  |
| `application/x-www-form-urlencoded` | Formulardaten (Standard bei `POST`) |
| `multipart/form-data`               | Formulare mit Datei-Upload     |

Der Browser entscheidet anhand des `Content-Type` und **nicht** anhand der Dateiendung, wie er eine Antwort darstellt.

## 14. HTTP-Versionen, Keep-Alive, Pipelining und Multiplexing

| Version      | Jahr | Wichtigste Eigenschaft                                                                                         |
| ------------ | ---- | -------------------------------------------------------------------------------------------------------------- |
| **HTTP/1.0** | 1996 | Standardmäßig **eine TCP-Verbindung pro Anfrage**. Danach wird die Verbindung geschlossen.                     |
| **HTTP/1.1** | 1997 | **Keep-Alive** ist Standard: Eine Verbindung wird für mehrere Anfragen wiederverwendet. `Host`-Header ist Pflicht. **Pipelining** möglich. |
| **HTTP/2**   | 2015 | **Binär** statt Text, **Multiplexing** über eine Verbindung, Header-Kompression (HPACK).                       |
| **HTTP/3**   | 2022 | Läuft über **QUIC** (auf UDP statt TCP), schnellerer Verbindungsaufbau, TLS 1.3 fest eingebaut.                |

- **Keep-Alive:** Die TCP-Verbindung bleibt offen und wird für die nächste Anfrage wiederverwendet. Das spart den erneuten Verbindungsaufbau (Handshake).
- **Pipelining (HTTP/1.1):** Der Client schickt mehrere Anfragen hintereinander, ohne auf die Antworten zu warten. Der Server muss aber **in derselben Reihenfolge** antworten. Eine langsame Antwort blockiert alle folgenden (**Head-of-Line-Blocking**). Deshalb wird Pipelining in Browsern praktisch nicht genutzt.
- **Multiplexing (HTTP/2):** Mehrere Anfragen und Antworten laufen **gleichzeitig und verschachtelt** über eine Verbindung (in sogenannten Streams). Eine langsame Antwort blockiert die anderen auf HTTP-Ebene nicht mehr.
- **HTTP/3 und QUIC:** Bei HTTP/2 kann ein verlorenes TCP-Paket trotzdem alle Streams aufhalten, weil TCP die Reihenfolge erzwingt. QUIC verwaltet die Streams selbst über UDP, sodass ein verlorenes Paket nur den betroffenen Stream verzögert.

## 15. Forward Proxy, Reverse Proxy und CDN

- **Forward Proxy:** steht **auf der Seite des Clients**. Clients schicken ihre Anfragen an den Proxy, der sie ins Internet weiterleitet. Beispiel: Firmen- oder Uni-Netz, das Zugriffe filtert oder zwischenspeichert. Der Server sieht den Proxy statt des einzelnen Clients.
- **Reverse Proxy:** steht **auf der Seite des Servers**. Der Client glaubt, mit dem Server zu sprechen, redet aber mit dem Proxy, der die Anfrage an einen oder mehrere interne Server weiterleitet. Aufgaben: Lastverteilung (Load Balancing), TLS-Terminierung, Caching, Schutz. Beispiele: nginx, Apache, Traefik.
- **CDN (Content Delivery Network):** ein weltweit verteiltes Netz von Reverse Proxys, das Inhalte (Bilder, CSS, Videos) **nahe beim Nutzer** zwischenspeichert. Das verkürzt die Ladezeit und entlastet den Ursprungsserver.

```text
Forward Proxy:   [Clients] → [Proxy] → Internet → [Server]
Reverse Proxy:   [Client] → Internet → [Proxy] → [Server 1, Server 2, …]
```

---

## Selbstcheck

Kannst du diese Fragen ohne Nachschlagen beantworten?

1. Warum braucht man Cookies, wenn man sich bei einer Webseite anmeldet?
2. Welche drei Teile hat die Startzeile eines Requests, welche drei die einer Response?
3. Wann ist `404` die richtige Antwort, wann `400` und wann `500`?
4. Warum wird das Fragment (`#…`) nie an den Server geschickt?
5. Was ist der Unterschied zwischen Pipelining und Multiplexing?
