// Tests für die Übungen zu Modul 9 (Node.js und Express).
//
// Im Ordner sessionExercise/session-06:
//   node tests/run-tests.js      → alle Übungen
//   node tests/run-tests.js 3    → nur Übung 3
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

if (soll('1')) {
    abschnitt('Übung 1: Erste Routen');
    await mitServer(pfad('01-erste-routen/app.js'), async () => {
        await check('(a) GET /hallo antwortet mit "Hallo Mensa"', async () => (await anfrage('GET', '/hallo')).daten, 'Hallo Mensa');
        await check('(b) GET /gerichte/dienstag', async () => (await anfrage('GET', '/gerichte/dienstag')).daten, { tag: 'dienstag', gericht: 'Gemüsecurry' });
        await check('(b) GET /gerichte/montag', async () => (await anfrage('GET', '/gerichte/montag')).daten, { tag: 'montag', gericht: 'Nudeln mit Tomatensoße' });
        await check('(b) die Antwort hat den Content-Type application/json', async () => (await anfrage('GET', '/gerichte/mittwoch')).typ, 'application/json');
        await check("(c) GET /preis?essen=4&getraenk=2 ergibt 6 (eine Zahl, nicht '42')", async () => (await anfrage('GET', '/preis?essen=4&getraenk=2')).daten, { summe: 6 });
        await check('(c) GET /preis?essen=10&getraenk=3 ergibt 13', async () => (await anfrage('GET', '/preis?essen=10&getraenk=3')).daten, { summe: 13 });
        await check('(d) POST /bestellungen antwortet mit Statuscode 201', async () => (await anfrage('POST', '/bestellungen', { gericht: 'Gemüsecurry', anzahl: 2 })).status, 201);
        await check('(d) POST /bestellungen schickt die Bestellung mit status zurück', async () => (await anfrage('POST', '/bestellungen', { gericht: 'Kartoffelsuppe', anzahl: 1 })).daten, { gericht: 'Kartoffelsuppe', anzahl: 1, status: 'angenommen' });
    });
}

if (soll('2')) {
    abschnitt('Übung 2: Router und Middleware');
    await check('(a) routes/kurse.js exportiert einen Router mit dem Namen router', async () => {
        const modul = await import(new URL('../uebungen/02-router/routes/kurse.js', import.meta.url));
        return typeof modul.router === 'function' && Array.isArray(modul.router.stack);
    }, true);
    await check('(a) am Router hängen drei Routen', async () => {
        const modul = await import(new URL('../uebungen/02-router/routes/kurse.js', import.meta.url));
        return modul.router.stack.filter((schicht) => schicht.route).length;
    }, 3);
    await check('(a) im Router steht der Anfang /kurse in keiner Route mehr', async () => {
        const modul = await import(new URL('../uebungen/02-router/routes/kurse.js', import.meta.url));
        return modul.router.stack.filter((schicht) => schicht.route).map((schicht) => schicht.route.path).sort();
    }, ['/', '/:id', '/anzahl']);
    await check('(b) in app.js steht kein app.get mehr', () => /\bapp\s*\.\s*get\s*\(/.test(quelltext('02-router/app.js')), false);
    await check("(b) app.js bindet den Router mit app.use('/kurse', …) ein", () => /\bapp\s*\.\s*use\s*\(\s*['"`]\/kurse\/?['"`]\s*,/.test(quelltext('02-router/app.js')), true);
    await mitServer(pfad('02-router/app.js'), async () => {
        await check('(b) GET /kurse?schluessel=fh2026 liefert alle drei Kurse', async () => (await anfrage('GET', '/kurse?schluessel=fh2026')).daten, [
            { id: 1, titel: 'Web Engineering' },
            { id: 2, titel: 'Datenbanken' },
            { id: 3, titel: 'Mathematik' },
        ]);
        await check('(b) GET /kurse/anzahl?schluessel=fh2026', async () => (await anfrage('GET', '/kurse/anzahl?schluessel=fh2026')).daten, { anzahl: 3 });
        await check('(b) GET /kurse/2?schluessel=fh2026', async () => (await anfrage('GET', '/kurse/2?schluessel=fh2026')).daten, { id: 2, titel: 'Datenbanken' });
        await check('(c) ohne Schlüssel: Statuscode 401', async () => (await anfrage('GET', '/kurse')).status, 401);
        await check('(c) ohne Schlüssel: Text "Zugriff verweigert"', async () => (await anfrage('GET', '/kurse')).daten, 'Zugriff verweigert');
        await check('(c) falscher Schlüssel: Statuscode 401', async () => (await anfrage('GET', '/kurse/2?schluessel=falsch')).status, 401);
    });
}

if (soll('3')) {
    abschnitt('Übung 3: Backend der Klausur-Programmieraufgabe');
    const juelich11 = { datum: '11.01.2021', neuinfiziert: '305', genesen: '99', verstorben: '5' };
    const juelich08 = { datum: '08.01.2021', neuinfiziert: '411', genesen: '103', verstorben: '8' };
    const aachen11 = { datum: '11.01.2021', neuinfiziert: '120', genesen: '40', verstorben: '2' };

    await mitServer(pfad('03-klausur-backend/app.js'), async () => {
        await check('POST /regionen/juelich antwortet mit dem hinzugefügten Datensatz', async () => (await anfrage('POST', '/regionen/juelich', juelich11)).daten, juelich11);
        await check('die Antwort hat den Content-Type application/json', async () => (await anfrage('POST', '/regionen/juelich', juelich08)).typ, 'application/json');
        await check('GET /regionen/juelich?datum=11.01.2021 liefert den Datensatz vom 11.01.', async () => (await anfrage('GET', '/regionen/juelich?datum=11.01.2021')).daten, juelich11);
        await check('GET /regionen/juelich?datum=08.01.2021 liefert den Datensatz vom 08.01.', async () => (await anfrage('GET', '/regionen/juelich?datum=08.01.2021')).daten, juelich08);
        await check('die Region kommt aus der URL: POST /regionen/aachen, dann GET /regionen/aachen?datum=11.01.2021', async () => {
            await anfrage('POST', '/regionen/aachen', aachen11);
            return (await anfrage('GET', '/regionen/aachen?datum=11.01.2021')).daten;
        }, aachen11);
        await check('juelich hat danach immer noch seinen eigenen Datensatz vom 11.01.', async () => (await anfrage('GET', '/regionen/juelich?datum=11.01.2021')).daten, juelich11);
    });

    const quelle = quelltext('03-klausur-backend/app.js');
    await check('"mit Hilfe eines Routers": die Routen hängen am Router (router.post und router.get)', () => /\brouter\s*\.\s*post\s*\(/.test(quelle) && /\brouter\s*\.\s*get\s*\(/.test(quelle), true);
    await check("der Router ist mit app.use('/regionen', router) eingebunden", () => /\bapp\s*\.\s*use\s*\(\s*['"`]\/regionen\/?['"`]\s*,\s*router\s*\)/.test(quelle), true);
    await check('keine Route hängt direkt an app (kein app.get, kein app.post)', () => /\bapp\s*\.\s*(get|post)\s*\(/.test(quelle), false);
}

zusammenfassung();
