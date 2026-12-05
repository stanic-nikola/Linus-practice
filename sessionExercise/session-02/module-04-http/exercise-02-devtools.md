# Übung 2: HTTP im Browser untersuchen (Developer Tools)

**Zeit:** etwa 10–15 Minuten · **Hilfsmittel:** Chrome, Edge oder Firefox

Jeder moderne Browser zeigt dir in den Entwicklerwerkzeugen alle HTTP-Anfragen einer Seite. In dieser Übung siehst du die Theorie „in echt“.

## Schritt für Schritt

1. **Webseite öffnen:** Öffne `https://developer.mozilla.org/de/` (oder eine andere Seite, die du gut kennst).
2. **Developer Tools öffnen:**
   - Windows/Linux: `F12` oder `Strg` + `Umschalt` + `I`
   - macOS: `Cmd` + `Option` + `I`
   - alternativ: Rechtsklick auf die Seite → **Untersuchen**
3. **Network-Tab öffnen:** Klicke oben im Entwicklerbereich auf **Network** (deutsch: **Netzwerk**).
4. **Seite neu laden:** Drücke `F5` bzw. `Cmd` + `R`. Die Liste füllt sich mit Anfragen.
   - Tipp: Setze das Häkchen bei **Disable cache** (**Cache deaktivieren**), damit alles neu geladen wird.
   - Tipp: Rechtsklick auf die Spaltenüberschriften → Spalte **Protocol** (**Protokoll**) einblenden.
5. **Hauptdokument untersuchen:** Klicke auf die **erste** Anfrage in der Liste (Typ `document`). Rechts erscheinen die Details.
6. **Request und Response ablesen:** Sieh dir die Bereiche **Headers** (Request Headers und Response Headers), **Response** bzw. **Preview** und **Timing** an.
7. **Ressourcen vergleichen:** Filtere oben nach **CSS** und danach nach **Img**. Klicke jeweils eine Anfrage an.
8. **Protokollversion bestimmen:** Lies in der Spalte **Protocol** ab, welche HTTP-Version verwendet wird (`http/1.1`, `h2` = HTTP/2 oder `h3` = HTTP/3).

## Fragen

Beantworte die Fragen schriftlich in eigenen Worten.

### Zum Hauptdokument

1. Welche **Methode**, welche **URL** und welcher **Statuscode** stehen bei der ersten Anfrage?
2. Welchen **Content-Type** hat die Antwort?
3. Nenne drei **Request-Header** und erkläre, was jeder davon dem Server mitteilt.
4. Nenne drei **Response-Header** und erkläre, was jeder davon dem Browser mitteilt.
5. Wie viele Anfragen hat die Seite insgesamt ausgelöst (Zeile unten im Network-Tab)? Warum sind es so viele, obwohl du nur **eine** Adresse eingegeben hast?

### Vergleich HTML, CSS und Bild

Fülle die Tabelle aus:

| Anfrage        | Methode | Statuscode | Content-Type | Protokoll | Größe |
| -------------- | ------- | ---------- | ------------ | --------- | ----- |
| Hauptdokument  |         |            |              |           |       |
| eine CSS-Datei |         |            |              |           |       |
| ein Bild       |         |            |              |           |       |

6. Was haben die drei Anfragen gemeinsam, was unterscheidet sie?
7. Woran erkennt der Browser, dass er die CSS-Datei als Stylesheet und das Bild als Bild behandeln soll?

### Cache und Protokoll

8. Entferne das Häkchen bei **Disable cache** und lade die Seite erneut. Was ändert sich in den Spalten **Status** und **Size**? Erkläre die Beobachtung (Stichwort: `304` bzw. „from memory/disk cache“).
9. Welche HTTP-Version wird verwendet? Werden alle Anfragen über dieselbe Version geladen? Was bringt diese Version gegenüber HTTP/1.1?
10. Öffne den Bereich **Timing** des Hauptdokuments. Welche Phasen erkennst du (z. B. DNS Lookup, Initial Connection, SSL, Waiting)? Ordne sie dem Ablauf aus [theory.md](theory.md#2-der-ablauf-einer-anfrage-request-response-lebenszyklus) zu.

## Bonus

Öffne `http://example.com` (ohne **s**). Was zeigt der Network-Tab? Wirst du auf HTTPS umgeleitet? Falls ja: mit welchem Statuscode und welchem Header?
