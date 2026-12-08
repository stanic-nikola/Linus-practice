// =====================================================
// 6. Klassen
// Folien: Modul 8, Folien 76–85
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-04/02-javascript-grundlagen):
//   node beispiele/06-klassen.js
//
// Klassen sehen aus wie in Java. Unterschiede:
//   - kein Typ bei Attributen und Parametern
//   - private Attribute mit # statt "private", und sie müssen OBEN deklariert werden
//   - Methoden ohne das Wort "function"
//   - Zugriff auf Attribute IMMER mit this. (in Java optional)

class Rechteck {
    #hoehe;                                   // private, vorher deklarieren!
    #breite;

    static anzahl = 0;                        // gehört zur Klasse, nicht zum Objekt

    constructor(hoehe, breite) {
        this.#hoehe = hoehe;
        this.#breite = breite;
        Rechteck.anzahl++;
    }

    flaeche() {                               // normale Methode
        return this.#hoehe * this.#breite;
    }

    get umfang() {                            // Getter: Aufruf OHNE Klammern
        return 2 * (this.#hoehe + this.#breite);
    }

    static groesseres(r1, r2) {               // statische Methode: Rechteck.groesseres(...)
        return r1.flaeche() > r2.flaeche() ? r1 : r2;
    }
}

const r1 = new Rechteck(5, 10);
const r2 = new Rechteck(10, 10);

console.log(r1.flaeche());                    // 50
console.log(r1.umfang);                       // 30   ← Getter, ohne ()
console.log(Rechteck.groesseres(r1, r2).flaeche());   // 100
console.log(Rechteck.anzahl);                 // 2
console.log(r1.hoehe);                        // undefined (#hoehe ist privat, und hoehe gibt es nicht)

// =====================================================
// Vererbung
// =====================================================

class Tier {
    constructor(name) {
        this.name = name;                     // öffentlich (ohne #)
    }

    sprich() {
        return `${this.name} macht ein Geräusch`;
    }
}

class Hund extends Tier {
    sprich() {                                // überschreibt die Methode von Tier
        return `${this.name} bellt`;
    }
}

console.log(new Tier('Katze').sprich());      // Katze macht ein Geräusch
console.log(new Hund('Wuffi').sprich());      // Wuffi bellt

// Achtung: Private #-Attribute der Elternklasse sieht die Kindklasse NICHT.
// Darum ist name hier öffentlich (auf Folie 83 ist das ein Fehler im Beispiel).

// ✏️ Probiere aus
// 1. Gib r1.flaeche ohne Klammern aus. Was erscheint?
// 2. Ergänze in Hund einen constructor(name, rasse), der super(name) aufruft.
