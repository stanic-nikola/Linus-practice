// Minimale Test-Hilfsfunktionen ohne externe Abhängigkeiten.
// Du musst diese Datei nicht verändern.

import { spawn } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import net from 'node:net';

const PORT = 3000;
const ergebnisse = { bestanden: 0, fehler: 0 };

/** Die Gruppen der Gesamtübung: node tests/run-tests.js g startet alle fünf. */
export const GESAMT = ['html', 'css', 'model', 'backend', 'frontend'];
export const GRUPPEN = ['1', '2', '3', ...GESAMT];

/** Sortiert die Schlüssel von Objekten, damit die Reihenfolge beim Vergleich egal ist. */
function normalisiert(wert) {
    if (Array.isArray(wert)) return wert.map(normalisiert);
    if (wert !== null && typeof wert === 'object') {
        const sortiert = {};
        for (const schluessel of Object.keys(wert).sort()) {
            sortiert[schluessel] = normalisiert(wert[schluessel]);
        }
        return sortiert;
    }
    return wert;
}

function gleich(a, b) {
    return JSON.stringify(normalisiert(a)) === JSON.stringify(normalisiert(b));
}

function zeige(wert) {
    if (wert === undefined) return 'undefined';
    if (typeof wert === 'function') return 'eine Funktion';
    return JSON.stringify(wert);
}

/** Führt einen Test aus und vergleicht das Ergebnis mit dem erwarteten Wert. */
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

/**
 * Soll diese Gruppe laufen?
 *   node tests/run-tests.js 2      → nur Gruppe "2"
 *   node tests/run-tests.js css    → nur Gruppe "css"
 *   node tests/run-tests.js g      → alle Gruppen der Gesamtübung
 */
export function soll(gruppe) {
    const auswahl = process.argv[2];
    if (auswahl === undefined || auswahl === gruppe) return true;
    return auswahl === 'g' && GESAMT.includes(gruppe);
}

export function abschnitt(titel) {
    console.log(`\n${titel}`);
}

export function zusammenfassung() {
    const gesamt = ergebnisse.bestanden + ergebnisse.fehler;
    console.log(`\n${ergebnisse.bestanden} von ${gesamt} Tests bestanden.`);
    process.exitCode = ergebnisse.fehler === 0 ? 0 : 1;
}

/** Absoluter Pfad einer Datei im Ordner homework/session-06-B, egal von wo die Tests gestartet werden. */
export function pfad(datei) {
    return fileURLToPath(new URL(`../${datei}`, import.meta.url));
}

/** Liest eine Datei aus dem Ordner homework/session-06-B als Text. */
export function lies(datei) {
    return readFileSync(pfad(datei), 'utf8');
}

/** Quelltext einer JavaScript-Datei ohne Kommentare. */
export function quelltext(datei) {
    return lies(datei).replace(/\/\*[\s\S]*?\*\//g, '').replace(/(^|\s)\/\/.*$/gm, '');
}

export const warte = (ms) => new Promise((fertig) => setTimeout(fertig, ms));

// ---------------------------------------------------------------
// Server starten und Anfragen schicken
// ---------------------------------------------------------------

/** Nimmt auf Port 3000 gerade ein Server Verbindungen an? */
function portOffen() {
    return new Promise((fertig) => {
        const socket = net.connect({ port: PORT, host: 'localhost' });
        socket.once('connect', () => {
            socket.destroy();
            fertig(true);
        });
        socket.once('error', () => fertig(false));
    });
}

/** Startet eine Server-Datei als eigenen Prozess und wartet, bis Port 3000 offen ist. */
async function serverStarten(datei) {
    if (await portOffen()) {
        throw new Error(
            `Auf Port ${PORT} läuft schon ein Server. Beende ihn (Strg + C in seinem Terminal) und starte die Tests noch einmal.`,
        );
    }
    const prozess = spawn(process.execPath, [datei], { stdio: ['ignore', 'pipe', 'pipe'] });
    let ausgabe = '';
    let beendet = false;
    prozess.stdout.on('data', (text) => (ausgabe += text));
    prozess.stderr.on('data', (text) => (ausgabe += text));
    const ende = new Promise((fertig) => prozess.once('exit', () => {
        beendet = true;
        fertig();
    }));

    const stoppen = async () => {
        if (!beendet) {
            prozess.kill();
            await ende;
        }
    };

    for (let versuch = 0; versuch < 50 && !beendet; versuch++) {
        if (await portOffen()) {
            return { stoppen: stoppen, ausgabe: () => ausgabe };
        }
        await warte(100);
    }
    await stoppen();
    throw new Error(
        ausgabe.trim() !== ''
            ? `Das Programm ist beim Start abgestürzt:\n${ausgabe.trim()}`
            : `Das Programm hat Port ${PORT} nicht geöffnet. Steht app.listen(${PORT}) am Ende der Datei?`,
    );
}

/** Die wichtigsten Zeilen einer Fehlerausgabe von Node (ohne den langen Stacktrace). */
function kurz(text) {
    return text
        .split('\n')
        .filter((zeile) => zeile.trim() !== '' && !zeile.trim().startsWith('at ') && !zeile.includes('node:internal'))
        .slice(0, 8)
        .map((zeile) => `           ${zeile}`)
        .join('\n');
}

/**
 * Startet den Server aus der Datei, führt die Tests aus und beendet den Server wieder.
 * So testest du immer den aktuellen Stand deiner Datei.
 */
export async function mitServer(datei, tests) {
    let server;
    try {
        server = await serverStarten(datei);
    } catch (fehler) {
        ergebnisse.fehler++;
        console.log('  [FEHLER] Der Server startet nicht.');
        console.log(kurz(fehler.message));
        return;
    }
    try {
        await tests(server);
    } finally {
        await server.stoppen();
        const fehlerAusgabe = server.ausgabe().split('\n').filter((zeile) => /Error/.test(zeile));
        if (fehlerAusgabe.length > 0) {
            console.log('\n  Fehlermeldungen deines Servers (die erste ist meist die wichtigste):');
            console.log(kurz([...new Set(fehlerAusgabe)].join('\n')));
        }
    }
}

/**
 * Schickt eine HTTP-Anfrage an den Server auf Port 3000.
 * Ein Objekt als body wird als JSON geschickt (Content-Type: application/json),
 * mit alsFormular = true so, wie ein HTML-Formular es schickt (application/x-www-form-urlencoded).
 * Ergebnis: { status, typ, daten }. daten ist bei JSON das Objekt, sonst der Text.
 */
export async function anfrage(methode, pfadUndQuery, body, alsFormular = false) {
    const optionen = { method: methode, signal: AbortSignal.timeout(2000) };
    if (body !== undefined && alsFormular) {
        optionen.headers = { 'Content-Type': 'application/x-www-form-urlencoded' };
        optionen.body = new URLSearchParams(body).toString();
    } else if (body !== undefined) {
        optionen.headers = { 'Content-Type': 'application/json' };
        optionen.body = JSON.stringify(body);
    }
    let antwort;
    try {
        antwort = await fetch(`http://localhost:${PORT}${pfadUndQuery}`, optionen);
    } catch (fehler) {
        if (fehler.name === 'TimeoutError') {
            throw new Error('keine Antwort nach 2 Sekunden. Schickt der Handler eine Antwort (res.send, res.json)? Ruft die Middleware next() auf?');
        }
        throw new Error('Verbindung fehlgeschlagen. Ist der Server abgestürzt?');
    }
    const typ = (antwort.headers.get('content-type') ?? '').split(';')[0];
    const text = await antwort.text();
    let daten = text;
    if (typ === 'application/json') {
        // res.json(undefined) schickt einen leeren Body: Das ist kein gültiges JSON.
        daten = text === '' ? undefined : JSON.parse(text);
    } else if (antwort.status === 404 || antwort.status === 500) {
        // Express schickt bei Fehlern eine HTML-Seite. Uns interessiert nur die Meldung darin.
        const treffer = text.match(/<pre>(.*?)(<br>|<\/pre>)/s);
        daten = treffer ? treffer[1].replace(/&#39;/g, "'").replace(/&quot;/g, '"') : text;
    }
    return { status: antwort.status, typ: typ, daten: daten };
}

// ---------------------------------------------------------------
// HTML: sehr einfacher Leser (reicht für diese Übung, ersetzt keinen Browser)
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

const OHNE_ENDE = new Set(['meta', 'link', 'input', 'br', 'img', 'hr']);

/**
 * Baut aus dem HTML einen Baum aus Elementen:
 * { tag, id, klassen: [...], eltern, kinder: [...], text }.
 */
export function baum(html) {
    const wurzel = { tag: null, id: '', klassen: [], eltern: null, kinder: [], text: '' };
    let aktuell = wurzel;
    const muster = /<!--[\s\S]*?-->|<!doctype[^>]*>|<\/([a-zA-Z][a-zA-Z0-9]*)\s*>|<([a-zA-Z][a-zA-Z0-9]*)((?:"[^"]*"|'[^']*'|[^>"'])*)>|([^<]+)/gi;
    for (const treffer of html.matchAll(muster)) {
        if (treffer[1]) {
            const name = treffer[1].toLowerCase();
            for (let element = aktuell; element !== wurzel; element = element.eltern) {
                if (element.tag === name) {
                    aktuell = element.eltern;
                    break;
                }
            }
        } else if (treffer[2]) {
            const name = treffer[2].toLowerCase();
            const werte = attribute(treffer[3]);
            const element = {
                tag: name,
                id: werte.id ?? '',
                klassen: (werte.class ?? '').split(/\s+/).filter((klasse) => klasse !== ''),
                eltern: aktuell,
                kinder: [],
                text: '',
            };
            aktuell.kinder.push(element);
            if (!OHNE_ENDE.has(name) && !/\/\s*$/.test(treffer[3])) aktuell = element;
        } else if (treffer[4]) {
            aktuell.text += treffer[4];
        }
    }
    return wurzel;
}

function alleElemente(element, liste = []) {
    for (const kind of element.kinder) {
        liste.push(kind);
        alleElemente(kind, liste);
    }
    return liste;
}

// ---------------------------------------------------------------
// CSS: sehr einfacher Regel-Leser und Selektor-Prüfer
// ---------------------------------------------------------------

/** Liefert alle Regeln als Liste von { selektoren: [...], werte: { eigenschaft: wert } }. */
export function cssRegeln(css) {
    const ohne = css.replace(/\/\*[\s\S]*?\*\//g, '');
    const regeln = [];
    for (const treffer of ohne.matchAll(/([^{}]+)\{([^{}]*)\}/g)) {
        const selektoren = treffer[1].split(',').map((s) => s.trim().replace(/\s+/g, ' '));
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
 * Zerlegt einen Selektor wie "ul#alpen > li.offen" in seine Teile.
 * Unterstützt: Tag, #id, .klasse, Kombinationen davon, Leerzeichen (Nachfahre) und > (Kind).
 * Alles andere (z. B. :hover oder [type]) liefert null.
 */
function zerlege(selektor) {
    const teile = [];
    let kombinator = null;
    for (const stueck of selektor.trim().replace(/\s*>\s*/g, ' > ').split(/\s+/)) {
        if (stueck === '>') {
            kombinator = '>';
            continue;
        }
        const treffer = stueck.match(/^(\*|[a-zA-Z][a-zA-Z0-9]*)?((?:[#.][A-Za-z_][\w-]*)*)$/);
        if (!treffer || stueck === '') return null;
        const verbund = { tag: treffer[1] && treffer[1] !== '*' ? treffer[1].toLowerCase() : null, id: null, klassen: [] };
        for (const teil of treffer[2].match(/[#.][A-Za-z_][\w-]*/g) ?? []) {
            if (teil[0] === '#') verbund.id = teil.slice(1);
            else verbund.klassen.push(teil.slice(1));
        }
        teile.push({ verbund: verbund, kombinator: teile.length === 0 ? null : kombinator ?? ' ' });
        kombinator = null;
    }
    return teile.length > 0 ? teile : null;
}

function passtVerbund(element, verbund) {
    if (element.tag === null) return false;
    if (verbund.tag !== null && element.tag !== verbund.tag) return false;
    if (verbund.id !== null && element.id !== verbund.id) return false;
    return verbund.klassen.every((klasse) => element.klassen.includes(klasse));
}

function passt(element, teile, stelle = teile.length - 1) {
    if (!passtVerbund(element, teile[stelle].verbund)) return false;
    if (stelle === 0) return true;
    if (teile[stelle].kombinator === '>') {
        return element.eltern !== null && passt(element.eltern, teile, stelle - 1);
    }
    for (let vorfahre = element.eltern; vorfahre !== null; vorfahre = vorfahre.eltern) {
        if (passt(vorfahre, teile, stelle - 1)) return true;
    }
    return false;
}

/** Ein Name für die Ausgabe, der den Selektor nicht verrät. */
function name(element) {
    if (element.tag === 'li') return element.text.trim();
    if (element.tag === 'ul') {
        return `die Liste mit ${element.kinder.filter((kind) => kind.tag === 'li').map((kind) => kind.text.trim()).join(', ')}`;
    }
    return `<${element.tag}>`;
}

/**
 * Welche Elemente der Seite bekommen durch dein CSS diesen Wert?
 * Beispiel: getroffen(regeln, seite, ['color'], 'red') → ['Bödefeld', 'Garmisch', 'Mittenwald']
 * Listenelemente erscheinen mit ihrem Text, Listen mit ihren Einträgen, alles andere als <tag>.
 */
export function getroffen(regeln, wurzel, eigenschaften, wert) {
    const selektoren = regeln
        .filter((regel) => eigenschaften.some((eigenschaft) => regel.werte[eigenschaft] === wert))
        .flatMap((regel) => regel.selektoren)
        .map(zerlege)
        .filter((teile) => teile !== null);
    return alleElemente(wurzel)
        .filter((element) => selektoren.some((teile) => passt(element, teile)))
        .map(name);
}

// ---------------------------------------------------------------
// Browser nachbauen (für Schritt 5 der Gesamtübung): ein document mit den Elementen der Seite
// ---------------------------------------------------------------

function scheinElement(id) {
    const klick = [];
    // Wie im Browser: Alles, was man einem Element als Inhalt zuweist, wird zu Text.
    // Aus einem Objekt wird dabei "[object Object]".
    let inhalt = '';
    return {
        id: id,
        value: '',
        get innerHTML() {
            return inhalt;
        },
        set innerHTML(wert) {
            inhalt = String(wert);
        },
        get textContent() {
            return inhalt;
        },
        set textContent(wert) {
            inhalt = String(wert);
        },
        get innerText() {
            return inhalt;
        },
        set innerText(wert) {
            inhalt = String(wert);
        },
        style: { color: '' },
        onclick: null,
        get valueAsNumber() {
            return Number(this.value);
        },
        addEventListener(typ, funktion) {
            if (typ === 'click') klick.push(funktion);
        },
        /** Hat das Element einen Klick-Listener? */
        hatKlick() {
            return klick.length > 0 || typeof this.onclick === 'function';
        },
        /** Löst einen Klick aus. */
        klicken() {
            const ereignis = { type: 'click', target: this, preventDefault() {} };
            for (const funktion of klick) funktion.call(this, ereignis);
            if (typeof this.onclick === 'function') this.onclick(ereignis);
        },
        /** Was steht gerade im Element? */
        inhalt() {
            return inhalt;
        },
    };
}

/**
 * Legt ein document mit den genannten IDs als globale Variable an (wie im Browser)
 * und liefert { elemente, laden }. laden() löst das Ereignis DOMContentLoaded aus.
 */
export function scheinSeite(ids) {
    const alle = {};
    for (const id of ids) alle[id] = scheinElement(id);
    const beimLaden = [];
    const merken = (typ, funktion) => {
        if (typ === 'DOMContentLoaded' || typ === 'load') beimLaden.push(funktion);
    };
    globalThis.document = {
        getElementById: (id) => alle[id] ?? null,
        querySelector: (selektor) => (selektor.startsWith('#') ? alle[selektor.slice(1)] ?? null : null),
        addEventListener: merken,
    };
    globalThis.window = { addEventListener: merken, document: globalThis.document };
    return {
        elemente: alle,
        laden() {
            for (const funktion of beimLaden) funktion({ type: 'DOMContentLoaded' });
        },
    };
}
