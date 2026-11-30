# Übung 3: HTTP mit curl

**Zeit:** etwa 15 Minuten · **Hilfsmittel:** Terminal, `curl`, PHP-Entwicklungsserver

`curl` ist ein Kommandozeilen-Programm, das HTTP-Anfragen schickt und die Antwort anzeigt. Anders als der Browser stellt es nichts dar. Du siehst die **rohe** Antwort und damit genau, was HTTP überträgt.

## Vorbereitung

### curl prüfen

```bash
curl --version
```

- **macOS und Linux:** `curl` ist vorinstalliert.
- **Windows 10/11:** `curl.exe` ist vorinstalliert. **Wichtig:** In der Windows PowerShell 5 ist `curl` nur ein Alias für `Invoke-WebRequest`, das andere Optionen hat. Schreibe deshalb in PowerShell immer **`curl.exe`**. In der Eingabeaufforderung (`cmd`) und in Git Bash funktioniert `curl` direkt.

### Lokalen Server starten

Für die Aufgaben mit `localhost` startest du im Ordner `sessionExercise/session-02` den PHP-Entwicklungsserver (siehe [Session-README](../README.md#php-entwicklungsserver-starten)):

```bash
php -S localhost:8000
```

Lass dieses Terminal offen und öffne für die curl-Befehle ein **zweites** Terminal. Das Skript [request-info.php](request-info.php) antwortet dir mit allem, was beim Server angekommen ist.

### Hinweis zu Anführungszeichen

Setze URLs mit `?` oder `&` **immer in Anführungszeichen**. Sonst interpretiert die Shell `&` als „Befehl im Hintergrund starten“.

- macOS, Linux, Git Bash: einfache oder doppelte Anführungszeichen
- Windows (`cmd` und PowerShell): **doppelte** Anführungszeichen

---

## Die wichtigsten Befehle

| Befehl                         | Was passiert?                                                                                      |
| ------------------------------ | -------------------------------------------------------------------------------------------------- |
| `curl URL`                     | schickt einen `GET`-Request und zeigt **nur den Body** der Antwort                                 |
| `curl -i URL`                  | zeigt zusätzlich die **Statuszeile und Response-Header** (`-i` = include)                          |
| `curl -I URL`                  | schickt einen **`HEAD`**-Request: nur Statuszeile und Header, kein Body                            |
| `curl -v URL`                  | **verbose**: zeigt den Verbindungsaufbau (`*`), den gesendeten Request (`>`) und die Antwort-Header (`<`) |
| `curl "URL?name=wert&x=y"`     | `GET` mit Query-Parametern                                                                         |
| `curl -d "name=wert" URL`      | `POST` mit Formulardaten im Body (`-d` = data, setzt automatisch `POST` und `Content-Type: application/x-www-form-urlencoded`) |
| `curl --data-urlencode "name=Wert mit Leerzeichen" URL` | wie `-d`, kodiert den Wert aber automatisch (URL-Encoding)                    |
| `curl -X DELETE URL`           | andere Methode explizit festlegen                                                                  |
| `curl -L URL`                  | Weiterleitungen (`3xx`) automatisch folgen                                                         |

---

## Aufgaben

Notiere zu jeder Aufgabe den Befehl, den du ausgeführt hast, und beantworte die Fragen kurz.

### Aufgabe 1: Body und Header

```bash
curl https://example.com
curl -i https://example.com
```

1. Was ist der Unterschied in der Ausgabe?
2. Welche HTTP-Version, welcher Statuscode und welcher `Content-Type` stehen in der Antwort?

### Aufgabe 2: Nur die Header (HEAD)

```bash
curl -I https://example.com
```

1. Welche Methode hat curl hier verwendet? Woran erkennst du, dass kein Body übertragen wurde?
2. Wann ist ein `HEAD`-Request nützlich? Nenne ein Beispiel.

### Aufgabe 3: Den Request sehen

```bash
curl -v https://example.com
```

1. Finde die Zeilen, die mit `>` beginnen. Das ist der Request, den curl geschickt hat. Schreibe die Startzeile und alle Header ab.
2. Finde die Zeilen, die mit `*` beginnen. Welche Schritte des Verbindungsaufbaus erkennst du (IP-Adresse, Port, TLS)?
3. Vergleiche den `User-Agent` von curl mit dem deines Browsers aus Übung 2.

### Aufgabe 4: Weiterleitung

```bash
curl -I http://github.com
curl -IL http://github.com
```

1. Welchen Statuscode und welchen `Location`-Header bekommst du beim ersten Befehl?
2. Was macht `-L` anders?

### Aufgabe 5: GET mit Query-Parametern (lokal)

Der PHP-Server muss laufen.

```bash
curl "http://localhost:8000/module-04-http/request-info.php?modul=4&thema=http"
```

1. In welchem Abschnitt der Antwort tauchen `modul` und `thema` auf? Steht etwas im Body?
2. Ändere den Befehl so, dass zusätzlich der Parameter `suche` mit dem Wert `GET und POST` gesendet wird. Was musst du mit den Leerzeichen machen? (Tipp: siehe [theory.md](theory.md#url-encoding-prozent-kodierung))

### Aufgabe 6: POST mit Formulardaten (lokal)

```bash
curl -d "vorname=Linus&kurs=Web+Engineering" http://localhost:8000/module-04-http/request-info.php
curl -v -d "vorname=Linus&kurs=Web+Engineering" http://localhost:8000/module-04-http/request-info.php
```

1. Wo stehen die Daten jetzt: in der Query oder im Body?
2. Welche Methode und welchen `Content-Type` hat curl automatisch gesetzt (siehe `-v`)?
3. Schicke den Wert `Müller & Söhne` als Feld `firma` mit `--data-urlencode`. Wie sieht der Body aus?

### Aufgabe 7: Andere Methoden

```bash
curl -i -X DELETE "http://localhost:8000/module-04-http/request-info.php?id=17"
curl -i -X OPTIONS https://example.com
```

1. Welche Methode zeigt `request-info.php` an?
2. Unser Skript „löscht“ natürlich nichts. Was müsste ein echter Server bei `DELETE` tun, und welche Statuscodes wären sinnvoll (Erfolg, Ressource nicht vorhanden, nicht erlaubt)?

---

## Windows-Spickzettel (PowerShell)

```powershell
curl.exe -i https://example.com
curl.exe "http://localhost:8000/module-04-http/request-info.php?modul=4&thema=http"
curl.exe -d "vorname=Linus&kurs=Web+Engineering" http://localhost:8000/module-04-http/request-info.php
```
