# Teil 4: HTTP-Praxis

Schreibe deine Antworten direkt in diese Datei. Für Aufgabe 2 brauchst du dein fertiges Formular aus Teil 2.

> **📌 Noch offen (Stand: 04.12.):** Dieser Teil ist noch **komplett leer**. Pflicht sind Aufgabe 1 (Tabelle) und Aufgabe 2 (Vergleichstabelle plus drei Fragen). Aufgabe 3 ist optional.
>
> Tipp: Für Aufgabe 2 brauchst du ein Formular, das sich absenden lässt. Prüf vorher in deiner `index.html` das Attribut `max` beim Semester-Feld. Dort stimmt etwas mit den Anführungszeichen nicht.

> **Datenschutz:** Die Formulardaten werden an den öffentlichen Testdienst `httpbin.org` geschickt, der sie nur als Antwort zurückspiegelt. Verwende deshalb **nur ausgedachte Daten**, z. B. die E-Mail-Adresse `test@example.org`.

---

## Aufgabe 1: HTTP-Nachrichten lesen (5 Minuten)

### Nachricht A

```http
GET /lerngruppen?fach=Datenbanken&tag=Mittwoch HTTP/1.1
Host: campus.example.org
User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0
Accept: text/html
Accept-Language: de-DE

```

### Nachricht B

```http
HTTP/1.1 302 Found
Location: /login
Content-Length: 0
Date: Mon, 07 Dec 2026 18:30:00 GMT

```

| Bestandteil                       | Deine Antwort |
| --------------------------------- | ------------- |
| A: Methode                        |               |
| A: Request-Target                 |               |
| A: HTTP-Version                   |               |
| A: Query-Parameter (Name = Wert)  |               |
| A: Header (nur Namen)             |               |
| A: Body                           |               |
| B: Statuscode und Kategorie       |               |
| B: Was macht der Browser danach, und welcher Header ist dafür entscheidend? |   |
| B: Warum gibt es keinen `Content-Type`? |         |

---

## Aufgabe 2: Dein Formular im Network-Tab (10 Minuten)

### a) Mit GET

1. Öffne deine `index.html` mit **Live Server**.
2. Öffne die Developer Tools → **Network** und setze das Häkchen bei **Preserve log** (**Log beibehalten**).
3. Fülle das Formular mit Testdaten aus und sende es ab. Du landest auf einer Seite von `httpbin.org`, die dir als JSON zeigt, was dort angekommen ist.
4. Klicke im Network-Tab auf die Anfrage an `httpbin.org`.

### b) Mit POST

1. Ändere im Formular `method="get"` in `method="post"` und `action` in `https://httpbin.org/post`.
2. Lade deine Seite neu, sende das Formular erneut ab und untersuche die neue Anfrage.
3. **Stelle danach wieder `method="get"` und `action="https://httpbin.org/get"` ein.** Die Abgabe soll die GET-Variante enthalten.

### c) Vergleich

|                                          | GET | POST |
| ---------------------------------------- | --- | ---- |
| Request-URL (vollständig)                |     |      |
| Methode                                  |     |      |
| Statuscode                               |     |      |
| Wo stehen deine Daten? (Tab **Payload**) |     |      |
| Request-Header `Content-Type`            |     |      |
| Response-Header `Content-Type`           |     |      |
| Protokoll (Spalte **Protocol**)          |     |      |

**Fragen:**

1. Wie wurden Leerzeichen, `@` und Umlaute in der GET-URL kodiert? Nenne ein Beispiel aus deiner URL.
2. Was ist mit dem Kontrollkästchen passiert, wenn du es **nicht** angehakt hast? Was, wenn doch?
3. In welchem Feld der JSON-Antwort von httpbin stehen deine Daten bei GET (`args`) und bei POST (`form`)? Warum unterscheiden sich die beiden Felder?

**✍️ Deine Antworten:**

> 1.
>
> 2.
>
> 3.

---

## Aufgabe 3 (optional): curl (10 Minuten)

Diese Aufgabe ist freiwillig. Sie zeigt dir dieselben HTTP-Nachrichten noch einmal ohne Browser, direkt im Terminal.

Öffne ein Terminal. Unter **Windows (PowerShell)** schreibst du immer `curl.exe` statt `curl`. Setze URLs mit `?` oder `&` immer in **doppelte Anführungszeichen**.

Notiere zu jeder Aufgabe den verwendeten Befehl und deine Antwort.

**1.** Vergleiche die Ausgaben:

```bash
curl https://example.com
curl -i https://example.com
curl -I https://example.com
```

Was zeigt jeder der drei Befehle? Welche Methode verwendet `-I`?

**2.** Sieh dir den Request an, den curl verschickt:

```bash
curl -v https://example.com
```

Schreibe die Startzeile und die Header des **Requests** ab (Zeilen mit `>`). Welche HTTP-Version wurde verwendet?

**3.** Sende einen GET-Request mit den Query-Parametern `fach=Web Engineering` und `semester=3` an `https://httpbin.org/get`. Wie musst du das Leerzeichen schreiben? Wo tauchen die Parameter in der Antwort auf?

**4.** Sende dieselben Daten per POST als Formulardaten an `https://httpbin.org/post` (Tipp: `-d`). Wo stehen die Daten jetzt? Welchen `Content-Type` hat curl automatisch gesetzt?

> Falls `httpbin.org` nicht erreichbar ist, verwende `https://postman-echo.com/get` bzw. `https://postman-echo.com/post`. Gib in der Antwort an, welchen Dienst du benutzt hast.
