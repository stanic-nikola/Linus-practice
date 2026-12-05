# Teil A: HTTP-Theorie

Antworte in eigenen Worten direkt unter jeder Frage. Denk an die Regeln aus dem Feedback zu Hausaufgabe 1:

1. **Beantworte jede Teilfrage.** Viele Fragen haben zwei oder drei Teile.
2. **Verwende die Fachbegriffe korrekt** (Request, Response, Header, Body, Statuscode, Methode …).
3. **Gib ein konkretes Beispiel**, wenn danach gefragt wird.

Grundlage: [Theorie Modul 4](../../sessionExercise/session-02/module-04-http/theory.md)

---

## Frage 1 – Zustandslosigkeit

Was bedeutet es, dass HTTP **zustandslos** ist? Nenne einen Vorteil dieser Eigenschaft und erkläre an einem Beispiel aus dem Alltag (z. B. Onlineshop), welches Problem dadurch entsteht.

**✍️ Deine Antwort:**

>

---

## Frage 2 – Client und Server

Beschreibe die Rollen von Client und Server. Wer beginnt die Kommunikation? Nenne zwei Beispiele für Clients, die **kein** Browser sind.

**✍️ Deine Antwort:**

>

---

## Frage 3 – URI, URL und URN

Erkläre den Unterschied zwischen URI, URL und URN. Ordne die folgenden Beispiele zu und begründe kurz:

- `https://www.fh-aachen.de/studium`
- `urn:isbn:978-3-89864-829-7`
- `mailto:info@example.org`

**✍️ Deine Antwort:**

>

---

## Frage 4 – Aufbau einer URL

Zerlege die folgende URL in ihre Bestandteile (Schema, Host, Port, Pfad, Query-Parameter, Fragment). Welcher Bestandteil wird **nicht** an den Server gesendet, und warum?

`https://shop.example.org:8443/produkte/suche?kategorie=buecher&seite=2#ergebnisse`

**✍️ Deine Antwort:**

>

---

## Frage 5 – URL-Encoding

Warum gibt es URL-Encoding? Wie sieht die Query aus, wenn ein Suchfeld mit `name="q"` den Wert `Tom & Jerry` per GET sendet? Was würde der Server ohne Kodierung falsch verstehen?

**✍️ Deine Antwort:**

>

---

## Frage 6 – Aufbau von Request und Response

Aus welchen vier Teilen besteht eine HTTP-Nachricht? Schreibe einen vollständigen, minimalen `GET`-Request für die Seite `/kontakt` auf dem Host `www.example.org` und die passende erfolgreiche Response (mit Statuszeile, mindestens zwei Headern und kurzem HTML-Body).

**✍️ Deine Antwort:**

```http

```

---

## Frage 7 – GET vs. POST

Nenne vier Unterschiede zwischen `GET` und `POST`. Ist `POST` sicherer als `GET`? Begründe deine Antwort.

**✍️ Deine Antwort:**

>

---

## Frage 8 – Szenario: die richtige Methode

Welche HTTP-Methode passt jeweils? Begründe jede Wahl in einem Satz.

| Szenario                                                                         | Methode | Begründung |
| -------------------------------------------------------------------------------- | ------- | ---------- |
| a) Die Liste aller Kurse wird angezeigt.                                         |         |            |
| b) Ein neuer Kommentar wird unter einen Beitrag geschrieben.                     |         |            |
| c) Nur die E-Mail-Adresse eines bestehenden Profils wird geändert.               |         |            |
| d) Ein Benutzerkonto wird gelöscht.                                              |         |            |
| e) Ein Programm will nur wissen, wie groß eine Datei ist, ohne sie herunterzuladen. |      |            |
| f) Eine Suchseite soll als Lesezeichen gespeichert werden können.                |         |            |
| g) Ein komplettes Profil wird durch eine neue Version ersetzt.                   |         |            |

---

## Frage 9 – HTTP-Header

Was sind HTTP-Header? Erkläre die Aufgabe der folgenden Header und gib an, ob sie im Request, in der Response oder in beiden vorkommen: `Host`, `User-Agent`, `Content-Type`, `Location`, `Set-Cookie`.

**✍️ Deine Antwort:**

>

---

## Frage 10 – Szenario: der richtige Statuscode

Welcher Statuscode passt jeweils? Nenne Code **und** Bezeichnung und begründe kurz.

| Szenario                                                                                   | Statuscode | Begründung |
| ------------------------------------------------------------------------------------------ | ---------- | ---------- |
| a) Die angefragte Seite wurde erfolgreich geliefert.                                       |            |            |
| b) Ein neuer Benutzer wurde erfolgreich angelegt.                                          |            |            |
| c) Die Seite `/impressum.html` gibt es nicht.                                              |            |            |
| d) Die Seite ist dauerhaft unter einer neuen Adresse erreichbar.                           |            |            |
| e) Eine nicht angemeldete Person ruft den internen Bereich auf.                            |            |            |
| f) Eine angemeldete Person ohne Admin-Rechte ruft die Admin-Seite auf.                     |            |            |
| g) Im PHP-Skript tritt ein Programmierfehler auf.                                          |            |            |
| h) Der Browser hat die Datei im Cache, und sie hat sich seitdem nicht geändert.            |            |            |
| i) Ein Formular wird mit `DELETE` an eine Adresse geschickt, die nur `GET` und `POST` erlaubt. |        |            |

Erkläre zusätzlich: Was unterscheidet die Klassen `4xx` und `5xx` grundsätzlich?

---

## Frage 11 – HTTPS

Was ist der Unterschied zwischen HTTP und HTTPS? Nenne die drei Schutzziele, die TLS erfüllt, und erkläre jedes in einem Satz. Welche Informationen kann ein Angreifer im selben WLAN trotz HTTPS noch sehen?

**✍️ Deine Antwort:**

>

---

## Frage 12 – Keep-Alive und HTTP-Versionen

Was bedeutet **Keep-Alive**, und warum wurde es mit HTTP/1.1 zum Standard? Vergleiche dazu kurz, wie HTTP/1.0 und HTTP/1.1 Verbindungen nutzen.

**✍️ Deine Antwort:**

>

---

## Frage 13 – Pipelining und Multiplexing

Erkläre den Unterschied zwischen **Pipelining** (HTTP/1.1) und **Multiplexing** (HTTP/2). Was ist **Head-of-Line-Blocking**, und welches der beiden Verfahren löst es (auf HTTP-Ebene)?

**✍️ Deine Antwort:**

>

---

## Frage 14 – HTTP/3 und QUIC

Auf welchem Transportprotokoll basiert HTTP/3? Welches Problem von HTTP/2 über TCP löst QUIC? Nenne einen weiteren Vorteil von HTTP/3.

**✍️ Deine Antwort:**

>

---

## Frage 15 – Forward Proxy und Reverse Proxy

Erkläre den Unterschied zwischen einem Forward Proxy und einem Reverse Proxy. Nenne für jeden ein typisches Einsatzbeispiel. Was hat ein CDN mit einem Reverse Proxy zu tun?

**✍️ Deine Antwort:**

>

---

## Frage 16 – Praxis: Developer Tools

Öffne eine Webseite deiner Wahl (nicht example.com) mit geöffnetem Network-Tab.

1. Welche Seite hast du untersucht?
2. Wie viele Requests wurden insgesamt geladen?
3. Nenne für das Hauptdokument: Methode, Statuscode, HTTP-Version und `Content-Type`.
4. Finde eine Anfrage mit einem anderen Statuscode als `200` (z. B. `204`, `301`, `304`). Welcher ist es, und was bedeutet er?

**✍️ Deine Antwort:**

>

---

## Reflexion

Was war leicht? Was war schwierig? Welche Begriffe möchtest du noch einmal besprechen? Hast du allein gearbeitet oder externe Quellen verwendet? Falls ja, welche?

**✍️ Deine Antwort:**

>
