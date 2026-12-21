// Minimale Test-Hilfsfunktionen ohne externe Abhängigkeiten.
// Du musst diese Datei nicht verändern.

import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const ergebnisse = { bestanden: 0, fehler: 0 };

function gleich(a, b) {
    if (typeof a === 'number' && typeof b === 'number') {
        return Math.abs(a - b) < 0.001;
    }
    return JSON.stringify(a) === JSON.stringify(b);
}

function zeige(wert) {
    if (wert === undefined) return 'undefined';
    if (typeof wert === 'function') return 'eine Funktion';
    return JSON.stringify(wert);
}

/**
 * Führt einen Test aus und vergleicht das Ergebnis mit dem erwarteten Wert.
 * Arrays und Objekte werden nach Inhalt verglichen, Zahlen mit kleiner Toleranz.
 */
export async function check(beschreibung, test, erwartet) {
    let erhalten;
    let ok;
    let fehlerText = null;
    try {
        erhalten = await test();
        ok = gleich(erhalten, erwartet);
    } catch (fehler) {
        fehlerText = `${fehler.name}: ${fehler.message}`;
        ok = false;
    }
    if (ok) {
        ergebnisse.bestanden++;
        console.log(`  [OK]     ${beschreibung}`);
    } else {
        ergebnisse.fehler++;
        console.log(`  [FEHLER] ${beschreibung}`);
        console.log(`           erwartet: ${zeige(erwartet)}`);
        console.log(`           erhalten: ${fehlerText ?? zeige(erhalten)}`);
    }
}

/** Soll diese Gruppe laufen? node tests/run-tests.js css → nur die Gruppe "css". */
export function soll(gruppe) {
    const auswahl = process.argv[2];
    return auswahl === undefined || auswahl === gruppe;
}

export function abschnitt(titel) {
    console.log(`\n${titel}`);
}

export function zusammenfassung() {
    const gesamt = ergebnisse.bestanden + ergebnisse.fehler;
    console.log(`\n${ergebnisse.bestanden} von ${gesamt} Tests bestanden.`);
    process.exitCode = ergebnisse.fehler === 0 ? 0 : 1;
}

/**
 * Ruft eine Funktion auf und sammelt alles, was sie mit console.log ausgibt,
 * auch Ausgaben aus setTimeout (bis zu 150 ms später).
 */
export async function ausgabenVon(funktion) {
    const ausgaben = [];
    const original = console.log;
    console.log = (...werte) => ausgaben.push(werte.join(' '));
    try {
        await funktion();
        await new Promise((fertig) => setTimeout(fertig, 150));
    } finally {
        console.log = original;
    }
    return ausgaben;
}

/** Liest eine Datei aus dem Ordner gesamtuebung als Text. */
export function lies(datei) {
    return readFileSync(fileURLToPath(new URL(`../${datei}`, import.meta.url)), 'utf8');
}

// ---------------------------------------------------------------
// HTML: sehr einfacher Tag-Leser (reicht für diese Übung, ersetzt keinen Browser)
// ---------------------------------------------------------------

function attribute(text) {
    const ergebnis = {};
    const muster = /([a-zA-Z][a-zA-Z0-9-]*)(?:\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s"'>]+)))?/g;
    for (const treffer of text.matchAll(muster)) {
        ergebnis[treffer[1].toLowerCase()] = treffer[2] ?? treffer[3] ?? treffer[4] ?? '';
    }
    return ergebnis;
}

/** HTML ohne Kommentare (TODO-Kommentare sollen nicht mitgezählt werden). */
export function ohneKommentare(html) {
    return html.replace(/<!--[\s\S]*?-->/g, '');
}

/**
 * Liefert alle Elemente mit diesem Tag-Namen als Liste von
 * { attribute: { name: wert, ... }, inhalt: 'Text bis zum schließenden Tag' }.
 */
export function elemente(html, name) {
    const liste = [];
    const muster = new RegExp(`<${name}\\b([^>]*)>`, 'gi');
    for (const treffer of html.matchAll(muster)) {
        const start = treffer.index + treffer[0].length;
        const ende = html.toLowerCase().indexOf(`</${name}`, start);
        liste.push({
            attribute: attribute(treffer[1]),
            inhalt: ende === -1 ? '' : html.slice(start, ende),
        });
    }
    return liste;
}

/** Text eines Elements ohne Tags und ohne überflüssige Leerzeichen. */
export function text(inhalt) {
    return inhalt.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
}

// ---------------------------------------------------------------
// CSS: sehr einfacher Regel-Leser
// ---------------------------------------------------------------

/**
 * Liefert alle Regeln als Liste von { selektoren: [...], werte: { eigenschaft: wert } }.
 * Die Selektoren einer Regel sind sortiert, damit die Reihenfolge egal ist.
 */
export function cssRegeln(css) {
    const ohne = css.replace(/\/\*[\s\S]*?\*\//g, '');
    const regeln = [];
    for (const treffer of ohne.matchAll(/([^{}]+)\{([^{}]*)\}/g)) {
        const selektoren = treffer[1]
            .split(',')
            .map((s) => s.trim().replace(/\s+/g, ' '))
            .sort();
        const werte = {};
        for (const zeile of treffer[2].split(';')) {
            const stelle = zeile.indexOf(':');
            if (stelle > 0) {
                const eigenschaft = zeile.slice(0, stelle).trim().toLowerCase();
                werte[eigenschaft] = zeile.slice(stelle + 1).trim().toLowerCase().replace(/\s+/g, ' ');
            }
        }
        regeln.push({ selektoren, werte });
    }
    return regeln;
}

/**
 * Sucht die Regel mit GENAU diesen Selektoren (z. B. ['h1', 'h2'] für "h1, h2")
 * und liefert den Wert der Eigenschaft, oder einen Hinweistext.
 */
export function cssWert(regeln, selektoren, eigenschaft) {
    const gesucht = [...selektoren].sort().join(', ');
    const passend = regeln.filter((regel) => regel.selektoren.join(', ') === gesucht);
    if (passend.length === 0) {
        return `keine Regel mit dem Selektor "${selektoren.join(', ')}" gefunden`;
    }
    let wert;
    for (const regel of passend) {
        if (regel.werte[eigenschaft] !== undefined) wert = regel.werte[eigenschaft];
    }
    return wert ?? `"${eigenschaft}" fehlt in der Regel "${selektoren.join(', ')}"`;
}
