// =====================================================
// Übung 1: die "imaginäre Bibliothek" der Klausuraufgabe (GEGEBEN, nicht ändern)
// =====================================================
//
// In der Klausur stand document.getElementById('obj'). Das Objekt document gibt es nur im
// Browser. Damit du die Aufgabe mit node ausführen kannst, baut diese Datei ein kleines
// document nach. Die Methoden set, show und doStuff geben das Objekt selbst zurück
// (return this), get gibt einen WERT zurück.

/** Merkt sich jeden Aufruf. Daran sehen die Tests, wie oft und in welcher Reihenfolge du aufrufst. */
export const protokoll = [];

const startwerte = {
    obj: { value: 42 },
    lampe: { helligkeit: 80 },
};

class Knoten {
    #werte;

    constructor(id) {
        this.#werte = { ...startwerte[id] };
    }

    set(name, wert) {
        protokoll.push(`set(${name}, ${wert})`);
        this.#werte[name] = wert;
        return this;
    }

    show() {
        protokoll.push('show()');
        return this;
    }

    doStuff() {
        protokoll.push('doStuff()');
        return this;
    }

    get(name) {
        protokoll.push(`get(${name})`);
        return this.#werte[name];
    }
}

const knoten = {};

export const document = {
    getElementById(id) {
        protokoll.push(`getElementById(${id})`);
        if (knoten[id] === undefined) knoten[id] = new Knoten(id);
        return knoten[id];
    },
};
