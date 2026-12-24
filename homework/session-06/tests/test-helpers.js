// Minimale Test-Hilfsfunktionen ohne externe Abhängigkeiten.
// Du musst diese Datei nicht verändern.

import { spawn } from 'node:child_process';
import net from 'node:net';

const PORT = 3000;
const ergebnisse = { bestanden: 0, fehler: 0 };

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

/** Soll diese Gruppe laufen? node tests/run-tests.js 3 → nur Gruppe "3". */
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

const warte = (ms) => new Promise((fertig) => setTimeout(fertig, ms));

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
 * Die Tests bekommen den Server als Parameter: server.ausgabe() ist alles, was er bisher
 * ins Terminal geschrieben hat (console.log).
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
 * Ein Objekt als body wird als JSON geschickt (Content-Type: application/json).
 * Ergebnis: { status, typ, daten }. daten ist bei JSON das Objekt, sonst der Text.
 * Bei einer leeren JSON-Antwort ist daten undefined.
 */
export async function anfrage(methode, pfad, body) {
    const optionen = { method: methode, signal: AbortSignal.timeout(2000) };
    if (body !== undefined) {
        optionen.headers = { 'Content-Type': 'application/json' };
        optionen.body = JSON.stringify(body);
    }
    let antwort;
    try {
        antwort = await fetch(`http://localhost:${PORT}${pfad}`, optionen);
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
