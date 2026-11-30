# Übung 4: GET vs. POST

**Zeit:** etwa 10–15 Minuten · **Dateien:** [exercise-04-get-vs-post.html](exercise-04-get-vs-post.html), [request-info.php](request-info.php)

In dieser Übung siehst du, wie dasselbe Formular je nach `method` eine ganz andere HTTP-Anfrage erzeugt. Gib nur harmlose Beispieldaten ein (z. B. ein Lernthema), keine persönlichen Daten.

## Vorbereitung

Starte im Ordner `sessionExercise/session-02` den PHP-Server und öffne die Seite **über den Server**, nicht per Doppelklick:

```bash
php -S localhost:8000
```

→ <http://localhost:8000/module-04-http/exercise-04-get-vs-post.html>

> Warum über den Server? Das Formular schickt die Daten an `request-info.php`. Nur ein Server, der PHP ausführen kann, liefert dort eine sinnvolle Antwort.

## Schritt 1: Vorhersage

Lies das Formular im Quelltext. Schreibe **vor** dem Absenden auf, welchen Request der Browser erzeugt:

```http
??? ??? HTTP/1.1
Host: localhost:8000
...
```

- Methode:
- Request-Target (Pfad und Query):
- Body:

## Schritt 2: Mit GET absenden

1. Öffne die Developer Tools und den Network-Tab.
2. Gib einen Wert ein, z. B. `HTTP & PHP`, und klicke auf **Absenden**.
3. Sieh dir die **Adressleiste** an.
4. Klicke im Network-Tab auf die Anfrage `request-info.php?…` und sieh dir **Headers** und **Payload** an.

**Fragen:**

1. Wie sieht die URL genau aus? Wie wurden Leerzeichen und `&` kodiert?
2. Stimmt deine Vorhersage aus Schritt 1?
3. In welchem Abschnitt zeigt `request-info.php` deinen Wert an?

## Schritt 3: Auf POST umstellen

1. Ändere im Quelltext `method="get"` in `method="post"` (siehe TODO-Kommentar) und speichere.
2. Lade die Formularseite neu und sende denselben Wert erneut ab.

**Fragen:**

4. Was steht jetzt in der Adressleiste?
5. Welche **Methode** und welcher **`Content-Type`**-Request-Header werden im Network-Tab angezeigt?
6. Wo findest du deinen Wert im Network-Tab (Tab **Payload** bzw. **Anfrage**)?
7. Drücke auf der Ergebnisseite `F5`. Was fragt der Browser dich, und warum passiert das bei GET nicht?

## Schritt 4: Vergleich

Fülle die Tabelle aus:

|                                    | GET | POST |
| ---------------------------------- | --- | ---- |
| Wo stehen die Daten?               |     |      |
| In der Adressleiste sichtbar?      |     |      |
| Als Lesezeichen speicherbar?       |     |      |
| `Content-Type` im Request?         |     |      |
| Gut geeignet für …                 |     |      |

**Abschlussfrage:** Erkläre in zwei bis drei Sätzen den Unterschied zwischen **Query-Parametern** und **Request-Body**. Ist POST „sicher“, weil man die Daten nicht in der URL sieht? Begründe.
