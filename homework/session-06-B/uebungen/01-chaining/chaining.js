// =====================================================
// Hausaufgabe 6 B, Übung 1: Chaining
// =====================================================
//
// Klausur, Aufgabe 3 (b), 3 Punkte. Das Muster ist immer gleich. Nachlesen:
// sessionExercise/session-06/theorie/04-request-und-response.md, Abschnitt "Chaining".
//
// Ausführen (im Ordner homework/session-06-B):
//   node uebungen/01-chaining/chaining.js
// Tests:
//   node tests/run-tests.js 1

import { document } from "./bibliothek.js";

// ---------------------------------------------------------------
// (a) Die Originalaufgabe aus der Klausur
// ---------------------------------------------------------------
// "JavaScript-Bibliotheken machen häufig Gebrauch von Chaining. Im Folgenden wird eine
//  imaginäre Bibliothek verwendet, die Chaining nutzt. Der Entwickler, der den folgenden Code
//  geschrieben hat, weiß allerdings nicht, wie man Chaining richtig nutzt. Schreiben Sie den
//  Code unter Verwendung von Chaining um und halten Sie ihn so kurz wie möglich."
//
// TODO (a): Ersetze die vier Zeilen durch EINE Anweisung. Die Variable value muss am Ende
//           denselben Wert haben wie jetzt.

const value = document.getElementById("obj").set("color", "red").show().doStuff().get("value");

// ---------------------------------------------------------------
// (b) Chaining selbst bauen
// ---------------------------------------------------------------
// Die Klasse Bestellung funktioniert, erlaubt aber noch kein Chaining: Der Aufruf in der
// Funktion bestellen() weiter unten wirft
//   TypeError: Cannot read properties of undefined (reading 'add')
//
// TODO (b): Ändere die Klasse so, dass bestellen() funktioniert und 9 liefert.
//           Überlege bei JEDER der drei Methoden: Soll sie das Objekt zurückgeben oder einen Wert?

class Bestellung {
  #posten = [];
  #rabatt = 0;

  add(name, preis) {
    this.#posten.push({ name: name, preis: preis });
    return this;
  }

  mitRabatt(prozent) {
    this.#rabatt = prozent;
    return this;
  }

  summe() {
    let summe = 0;
    for (const posten of this.#posten) {
      summe = summe + posten.preis; // 12
    }
    return (summe * (100 - this.#rabatt)) / 100; // 9
  }
}

// Gegeben (nicht ändern): Pizza 9 Euro + Cola 3 Euro, 25 Prozent Rabatt → 9 Euro.
function bestellen() {
  return new Bestellung().add("Pizza", 9).add("Cola", 3).mitRabatt(25).summe();
}

// ---------------------------------------------------------------
// (c) Eine kaputte Kette reparieren
// ---------------------------------------------------------------
// Diese Funktion soll die Farbe der Lampe auf blau setzen, die Lampe anzeigen und ihre
// Helligkeit (80) zurückgeben. Sie wirft aber einen TypeError.
//
// TODO (c): Stelle die drei Aufrufe so um, dass die Funktion 80 liefert.
//           Schreibe in den Kommentar darunter in einem Satz, warum die Kette vorher abbricht.

function helligkeitLesen() {
  return document.getElementById("lampe").set("farbe", "blau").show().get("helligkeit");
}

// Warum bricht die Kette ab?
// Get gibt nicht ein Objekt zurück, sondern die zahl 80

// Gegeben (nicht ändern): Die Tests brauchen diese Zeile.
export { value, Bestellung, bestellen, helligkeitLesen };
