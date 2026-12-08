# Event Loop: die Klausurfrage

**Klausur:** Diese Frage kam in der echten Klausur, Aufgabe 3 (a), **7 Punkte**:

> Erläutern Sie das Ausführungsmodell von JavaScript im Browser. Welche Rolle spielt dabei die Event Loop? Kann es beim Zugriff auf Variablen zu Problemen kommen, weil zwei Threads gleichzeitig darauf zugreifen (z. B. Race Conditions)? Erläutern Sie Ihre Antwort.

Die Frage hat **drei Teile**. Jeder Teil braucht eine eigene Antwort.

## Die vier Bausteine (Folien 94–107)

```text
            ┌───────────────┐        ┌──────────────────────┐
  Code ───▶ │  Call Stack   │ ─────▶ │ Web APIs (Browser)   │
            │ (1 Thread!)   │        │ setTimeout, Klick,   │
            └───────▲───────┘        │ fetch …              │
                    │                └──────────┬───────────┘
                    │                           │ wenn fertig:
                    │                           ▼ Callback einreihen
            ┌───────┴───────┐        ┌──────────────────────┐
            │  Event Loop   │ ◀───── │  Queue (Warteschlange)│
            └───────────────┘        └──────────────────────┘
       "Ist der Stack leer? Dann nimm das erste Element aus der Queue."
```

| Baustein | Was ist das? |
| --- | --- |
| **Call Stack** | Hier wird der Code ausgeführt. Jeder Funktionsaufruf kommt oben drauf und wird nach dem Ende entfernt. Es gibt **nur einen** Call Stack, also nur **einen Thread**. |
| **Web APIs** | Vom Browser bereitgestellt (nicht Teil von JavaScript selbst): Timer (`setTimeout`), Events (Klick), Netzwerk (`fetch`). Sie arbeiten **im Hintergrund**, während JavaScript weiterläuft. |
| **Queue** | Wenn eine Web API fertig ist (Timer abgelaufen, Button geklickt), legt sie die zugehörige **Callback-Funktion** in die Warteschlange. |
| **Event Loop** | Prüft ständig: Ist der Call Stack **leer**? Dann holt sie die **erste** Funktion aus der Queue und legt sie auf den Stack. |

## Musterantwort zum Lernen

**Teil 1: Ausführungsmodell**

- JavaScript ist **single-threaded**: Es gibt nur einen Call Stack, der Code wird Schritt für Schritt ausgeführt.
- JavaScript ist **non-blocking** und **asynchron**: Lange dauernde Aufgaben (Timer, Netzwerk, Warten auf Benutzereingaben) übernimmt der Browser über die **Web APIs** im Hintergrund. JavaScript läuft währenddessen weiter.
- JavaScript ist **event-basiert**: Wenn die Aufgabe fertig ist oder ein Event eintritt (Klick), wird eine **Callback-Funktion** in die **Queue** gelegt.

**Teil 2: Rolle der Event Loop**

- Die Event Loop prüft, ob der Call Stack leer ist. Wenn ja, nimmt sie die erste Callback-Funktion aus der Queue und führt sie aus.
- Darum läuft ein Callback **nie mitten** in anderem Code, sondern erst, wenn der aktuelle Code fertig ist. Beispiel: Bei `setTimeout(f, 0)` läuft `f` erst, nachdem der restliche Code durchgelaufen ist.
- Folge: Man darf die Event Loop **nicht blockieren**. Eine lange Schleife verhindert, dass Klicks oder Timer verarbeitet werden, und die Seite friert ein.

**Teil 3: Race Conditions?**

- **Nein.** Es gibt nur **einen Thread**, der JavaScript-Code ausführt. Zwei Funktionen laufen nie gleichzeitig, und jede Funktion läuft vollständig durch, bevor die nächste aus der Queue drankommt.
- Deshalb können nicht zwei Threads gleichzeitig auf dieselbe Variable zugreifen. Die klassischen Probleme paralleler Programme (Race Conditions beim Variablenzugriff) entstehen so nicht.
- Asynchron heißt also **nicht parallel**: „Asynchronität ohne Nebenläufigkeit“ (Folie 105).

## ❌ Typische Fehler (aus deiner Klausur)

| ❌ So nicht | Warum falsch | ✅ Stattdessen |
| --- | --- | --- |
| „JavaScript wird über HTML in die Website eingebunden und macht sie dynamisch“ | Beantwortet die Frage nicht (es geht um das **Ausführungs**modell) | Call Stack, single-threaded, Web APIs, Queue |
| „Die Event Loop wird von oben nach unten abgearbeitet“ | Der **Code** läuft von oben nach unten, die Event Loop holt Callbacks aus der Queue | „Die Event Loop holt die nächste Funktion aus der Queue, wenn der Stack leer ist“ |
| „Die Event Loop parallelisiert / verteilt auf Threads“ | Genau das Gegenteil: Es gibt nur **einen** Thread | „Asynchron, aber nicht parallel“ |
| Teil 3 (Race Conditions) nicht beantwortet | Dafür gibt es eigene Punkte | Klares **Nein** + Begründung |

## Ausgabe vorhersagen (kommt auch gern vor)

Regel: **Erst der ganze synchrone Code, dann die Callbacks aus der Queue in der Reihenfolge, in der sie eingereiht wurden.**

Übe mit [beispiele/07-event-loop.js](beispiele/07-event-loop.js) und [uebungen/05-event-loop.js](uebungen/05-event-loop.js). Zum Zuschauen: <http://latentflip.com/loupe/>
