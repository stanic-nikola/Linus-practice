// Tests für Hausaufgabe 6 (Node.js und Express).
//
// Im Ordner homework/session-06:
//   node tests/run-tests.js           → Übungen 1 bis 4
//   node tests/run-tests.js 3         → nur Übung 3
//   node tests/run-tests.js zusatz    → nur der freiwillige Zusatz zu Übung 4
//
// Die Tests starten deinen Server selbst (auf Port 3000) und beenden ihn danach wieder.
// Läuft dort schon ein Server, beende ihn vorher mit Strg + C.
//
// Ändere diese Datei nicht. Am Anfang schlagen die meisten Tests fehl, das ist normal.

import fs from 'node:fs';
import { fileURLToPath } from 'node:url';
import { check, soll, abschnitt, zusammenfassung, mitServer, anfrage } from './test-helpers.js';

/** Absoluter Pfad einer Datei im Ordner uebungen, egal von wo die Tests gestartet werden. */
function pfad(datei) {
    return fileURLToPath(new URL(`../uebungen/${datei}`, import.meta.url));
}

/** Quelltext einer Übungsdatei ohne Kommentare. */
function quelltext(datei) {
    return fs.readFileSync(pfad(datei), 'utf8').replace(/(^|\s)\/\/.*$/gm, '');
}

/** Hat der Server (console.log) eine Zeile ausgegeben, die zum Muster passt? Wartet dafür kurz. */
async function imTerminal(server, muster) {
    for (let versuch = 0; versuch < 10; versuch++) {
        if (server.ausgabe().split('\n').some((zeile) => muster.test(zeile))) return true;
        await new Promise((fertig) => setTimeout(fertig, 50));
    }
    return false;
}

if (soll('1')) {
    abschnitt('Übung 1: Routen (Kino)');
    await mitServer(pfad('01-routen/app.js'), async () => {
        await check('(a) GET /willkommen antwortet mit "Willkommen im Kino"', async () => (await anfrage('GET', '/willkommen')).daten, 'Willkommen im Kino');
        await check('(b) GET /programm liefert das ganze Programm', async () => (await anfrage('GET', '/programm')).daten, { freitag: 'Das Boot', samstag: 'Lola rennt', sonntag: 'Good Bye, Lenin!' });
        await check('(b) die Antwort hat den Content-Type application/json', async () => (await anfrage('GET', '/programm')).typ, 'application/json');
        await check('(c) GET /programm/samstag', async () => (await anfrage('GET', '/programm/samstag')).daten, { tag: 'samstag', film: 'Lola rennt' });
        await check('(c) GET /programm/sonntag', async () => (await anfrage('GET', '/programm/sonntag')).daten, { tag: 'sonntag', film: 'Good Bye, Lenin!' });
        await check("(d) GET /karten?erwachsene=2&kinder=3 ergibt 5 Personen (eine Zahl, nicht '23') und 36 Euro", async () => (await anfrage('GET', '/karten?erwachsene=2&kinder=3')).daten, { personen: 5, summe: 36 });
        await check('(d) GET /karten?erwachsene=10&kinder=0 ergibt 10 Personen und 90 Euro', async () => (await anfrage('GET', '/karten?erwachsene=10&kinder=0')).daten, { personen: 10, summe: 90 });
        await check('(e) GET /saele/2/reihen/7 liefert Zahlen (nicht "2" und "7")', async () => (await anfrage('GET', '/saele/2/reihen/7')).daten, { saal: 2, reihe: 7 });
        await check('(e) GET /saele/1/reihen/12', async () => (await anfrage('GET', '/saele/1/reihen/12')).daten, { saal: 1, reihe: 12 });
        await check('(f) POST /reservierungen antwortet mit Statuscode 201', async () => (await anfrage('POST', '/reservierungen', { film: 'Lola rennt', plaetze: 2 })).status, 201);
        await check('(f) POST /reservierungen schickt die Reservierung mit status zurück', async () => (await anfrage('POST', '/reservierungen', { film: 'Das Boot', plaetze: 4 })).daten, { film: 'Das Boot', plaetze: 4, status: 'reserviert' });
    });
}

if (soll('2')) {
    abschnitt('Übung 2: Router und Middleware (Bibliothek)');
    const routen = async () => {
        const modul = await import(new URL('../uebungen/02-router/routes/buecher.js', import.meta.url));
        return modul.router.stack.filter((schicht) => schicht.route).map((schicht) => schicht.route);
    };
    await check('(a) routes/buecher.js exportiert einen Router mit dem Namen router', async () => {
        const modul = await import(new URL('../uebungen/02-router/routes/buecher.js', import.meta.url));
        return typeof modul.router === 'function' && Array.isArray(modul.router.stack);
    }, true);
    await check('(a) am Router hängen drei GET-Routen und eine POST-Route', async () => {
        const alle = await routen();
        return { get: alle.filter((route) => route.methods.get).length, post: alle.filter((route) => route.methods.post).length };
    }, { get: 3, post: 1 });
    await check('(a) im Router steht der Anfang /buecher in keiner Route mehr', async () => (await routen()).map((route) => route.path).sort(), ['/', '/', '/:id', '/verfuegbar']);
    await check('(b) in app.js hängt keine Bücher-Route mehr direkt an app', () => /\bapp\s*\.\s*(get|post)\s*\(\s*['"`]\/buecher/.test(quelltext('02-router/app.js')), false);
    await check("(b) app.js bindet den Router mit app.use('/buecher', …) ein", () => /\bapp\s*\.\s*use\s*\(\s*['"`]\/buecher\/?['"`]\s*,/.test(quelltext('02-router/app.js')), true);
    await check('(b) die Route /oeffnungszeiten steht weiter in app.js', () => /\bapp\s*\.\s*get\s*\(\s*['"`]\/oeffnungszeiten['"`]/.test(quelltext('02-router/app.js')), true);
    await mitServer(pfad('02-router/app.js'), async (server) => {
        await check('(b) GET /buecher?ausweis=bib-2026 liefert alle vier Bücher', async () => (await anfrage('GET', '/buecher?ausweis=bib-2026')).daten, [
            { id: 1, titel: 'Der Prozess', ausgeliehen: false },
            { id: 2, titel: 'Momo', ausgeliehen: true },
            { id: 3, titel: 'Die Physiker', ausgeliehen: false },
            { id: 4, titel: 'Tschick', ausgeliehen: true },
        ]);
        await check('(b) GET /buecher/verfuegbar?ausweis=bib-2026 liefert die zwei nicht ausgeliehenen Bücher', async () => (await anfrage('GET', '/buecher/verfuegbar?ausweis=bib-2026')).daten, [
            { id: 1, titel: 'Der Prozess', ausgeliehen: false },
            { id: 3, titel: 'Die Physiker', ausgeliehen: false },
        ]);
        await check('(b) GET /buecher/2?ausweis=bib-2026', async () => (await anfrage('GET', '/buecher/2?ausweis=bib-2026')).daten, { id: 2, titel: 'Momo', ausgeliehen: true });
        await check('(b) POST /buecher?ausweis=bib-2026 antwortet mit 201 und dem neuen Buch', async () => {
            const antwort = await anfrage('POST', '/buecher?ausweis=bib-2026', { titel: 'Der Vorleser' });
            return { status: antwort.status, daten: antwort.daten };
        }, { status: 201, daten: { id: 5, titel: 'Der Vorleser', ausgeliehen: false } });
        await check('(b) danach liefert GET /buecher/5?ausweis=bib-2026 das neue Buch', async () => (await anfrage('GET', '/buecher/5?ausweis=bib-2026')).daten, { id: 5, titel: 'Der Vorleser', ausgeliehen: false });
        await check('(c) protokoll: GET /buecher/2?ausweis=bib-2026 steht im Terminal des Servers', () => imTerminal(server, /GET.*\/buecher\/2/), true);
        await check('(c) protokoll: auch die POST-Anfrage steht im Terminal', () => imTerminal(server, /POST.*\/buecher/), true);
        await check('(d) GET /oeffnungszeiten geht ohne Ausweis', async () => {
            const antwort = await anfrage('GET', '/oeffnungszeiten');
            return { status: antwort.status, daten: antwort.daten };
        }, { status: 200, daten: 'Montag bis Freitag, 9 bis 18 Uhr' });
        await check('(d) ohne Ausweis: Statuscode 401', async () => (await anfrage('GET', '/buecher')).status, 401);
        await check('(d) ohne Ausweis: JSON mit der Fehlermeldung', async () => (await anfrage('GET', '/buecher')).daten, { fehler: 'Ausweis fehlt oder ist ungültig' });
        await check('(d) falscher Ausweis: Statuscode 401', async () => (await anfrage('GET', '/buecher/3?ausweis=falsch')).status, 401);
        await check('(d) die Prüfung gilt für alle Methoden: POST ohne Ausweis ergibt 401', async () => (await anfrage('POST', '/buecher', { titel: 'Ohne Ausweis' })).status, 401);
        await check('(c) protokoll läuft vor der Prüfung: Auch die abgelehnte Anfrage GET /buecher/3?ausweis=falsch steht im Terminal', () => imTerminal(server, /GET.*\/buecher\/3/), true);
    });
}

if (soll('3')) {
    abschnitt('Übung 3: Fehler finden (Fahrradverleih)');
    await mitServer(pfad('03-fehler-finden/app.js'), async () => {
        await check('GET /raeder liefert alle drei Räder', async () => (await anfrage('GET', '/raeder')).daten, [
            { id: 1, typ: 'Citybike', preisProTag: 12 },
            { id: 2, typ: 'E-Bike', preisProTag: 25 },
            { id: 3, typ: 'Lastenrad', preisProTag: 30 },
        ]);
        await check('GET /raeder/anzahl', async () => (await anfrage('GET', '/raeder/anzahl')).daten, { anzahl: 3 });
        await check('GET /raeder/2 liefert das E-Bike', async () => (await anfrage('GET', '/raeder/2')).daten, { id: 2, typ: 'E-Bike', preisProTag: 25 });
        await check('GET /raeder/2/preis?tage=3 ergibt 75', async () => (await anfrage('GET', '/raeder/2/preis?tage=3')).daten, { id: 2, tage: 3, preis: 75 });
        await check('GET /raeder/1/preis?tage=10 ergibt 120', async () => (await anfrage('GET', '/raeder/1/preis?tage=10')).daten, { id: 1, tage: 10, preis: 120 });
        let neu;
        await check('POST /raeder antwortet mit Statuscode 201', async () => {
            neu = await anfrage('POST', '/raeder', { typ: 'Tandem', preisProTag: 18 });
            return neu.status;
        }, 201);
        await check('POST /raeder schickt das neue Rad mit der ID 4 zurück', () => neu?.daten, { id: 4, typ: 'Tandem', preisProTag: 18 });
        await check('danach liefert GET /raeder/4 das Tandem', async () => (await anfrage('GET', '/raeder/4')).daten, { id: 4, typ: 'Tandem', preisProTag: 18 });
    });
    await check('über jeder der sechs Korrekturen steht ein Kommentar, der mit // FEHLER beginnt', () => {
        const zeilen = fs.readFileSync(pfad('03-fehler-finden/app.js'), 'utf8').split('\n');
        return zeilen.filter((zeile) => /^\s*\/\/\s*FEHLER\b/.test(zeile)).length >= 6;
    }, true);
}

const rur20 = { datum: '20.12.2026', pegel: '412', trend: 'steigend' };
const rur21 = { datum: '21.12.2026', pegel: '398', trend: 'fallend' };
const mosel20 = { datum: '20.12.2026', pegel: '275', trend: 'gleichbleibend' };

if (soll('4')) {
    abschnitt('Übung 4: Klausur-Backend (Pegelstände)');
    await mitServer(pfad('04-klausur-backend/app.js'), async () => {
        await check('POST /fluesse/rur antwortet mit dem hinzugefügten Datensatz', async () => (await anfrage('POST', '/fluesse/rur', rur20)).daten, rur20);
        await check('die Antwort hat den Content-Type application/json', async () => (await anfrage('POST', '/fluesse/rur', rur21)).typ, 'application/json');
        await check('GET /fluesse/rur?datum=20.12.2026 liefert den Datensatz vom 20.12.', async () => (await anfrage('GET', '/fluesse/rur?datum=20.12.2026')).daten, rur20);
        await check('GET /fluesse/rur?datum=21.12.2026 liefert den Datensatz vom 21.12.', async () => (await anfrage('GET', '/fluesse/rur?datum=21.12.2026')).daten, rur21);
        await check('der Fluss kommt aus der URL: POST /fluesse/mosel, dann GET /fluesse/mosel?datum=20.12.2026', async () => {
            await anfrage('POST', '/fluesse/mosel', mosel20);
            return (await anfrage('GET', '/fluesse/mosel?datum=20.12.2026')).daten;
        }, mosel20);
        await check('die Rur hat danach immer noch ihren eigenen Datensatz vom 20.12.', async () => (await anfrage('GET', '/fluesse/rur?datum=20.12.2026')).daten, rur20);
    });

    const quelle = quelltext('04-klausur-backend/app.js');
    await check('"mit Hilfe eines Routers": die Routen hängen am Router (router.post und router.get)', () => /\brouter\s*\.\s*post\s*\(/.test(quelle) && /\brouter\s*\.\s*get\s*\(/.test(quelle), true);
    await check("der Router ist mit app.use('/fluesse', router) eingebunden", () => /\bapp\s*\.\s*use\s*\(\s*['"`]\/fluesse\/?['"`]\s*,\s*router\s*\)/.test(quelle), true);
    await check('keine Route hängt direkt an app (kein app.get, kein app.post)', () => /\bapp\s*\.\s*(get|post|put|delete)\s*\(/.test(quelle), false);
}

// Der Zusatz läuft nur, wenn du ihn ausdrücklich auswählst: node tests/run-tests.js zusatz
if (process.argv[2] === 'zusatz') {
    abschnitt('Zusatz zu Übung 4: PUT und DELETE');
    const rur20neu = { datum: '20.12.2026', pegel: '430', trend: 'fallend' };
    await mitServer(pfad('04-klausur-backend/app.js'), async () => {
        await anfrage('POST', '/fluesse/rur', rur20);
        await anfrage('POST', '/fluesse/rur', rur21);
        await check('PUT /fluesse/rur?datum=20.12.2026 antwortet mit dem geänderten Datensatz', async () => (await anfrage('PUT', '/fluesse/rur?datum=20.12.2026', { pegel: '430', trend: 'fallend' })).daten, rur20neu);
        await check('danach liefert GET /fluesse/rur?datum=20.12.2026 den geänderten Datensatz', async () => (await anfrage('GET', '/fluesse/rur?datum=20.12.2026')).daten, rur20neu);
        await check('der Datensatz vom 21.12. ist unverändert', async () => (await anfrage('GET', '/fluesse/rur?datum=21.12.2026')).daten, rur21);
        await check('DELETE /fluesse/rur?datum=21.12.2026 antwortet mit dem gelöschten Datensatz', async () => (await anfrage('DELETE', '/fluesse/rur?datum=21.12.2026')).daten, rur21);
        await check('danach liefert GET /fluesse/rur?datum=21.12.2026 keinen Datensatz mehr (null)', async () => (await anfrage('GET', '/fluesse/rur?datum=21.12.2026')).daten, null);
        await check('der Datensatz vom 20.12. ist noch da', async () => (await anfrage('GET', '/fluesse/rur?datum=20.12.2026')).daten, rur20neu);
    });

    const quelle = quelltext('04-klausur-backend/app.js');
    await check('die neuen Routen hängen am Router (router.put und router.delete)', () => /\brouter\s*\.\s*put\s*\(/.test(quelle) && /\brouter\s*\.\s*delete\s*\(/.test(quelle), true);
}

zusammenfassung();
