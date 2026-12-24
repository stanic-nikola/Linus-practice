// Tests für Hausaufgabe 6 B (Klausurtraining JavaScript, Node.js und Express).
//
// Im Ordner homework/session-06-B:
//   node tests/run-tests.js             → alles
//   node tests/run-tests.js 1           → nur Übung 1 (ebenso 2 und 3)
//   node tests/run-tests.js g           → die ganze Gesamtübung
//   node tests/run-tests.js css         → nur ein Schritt der Gesamtübung:
//                                         html, css, model, backend, frontend
//
// Die Tests starten deinen Server selbst (auf Port 3000) und beenden ihn danach wieder.
// Läuft dort schon ein Server, beende ihn vorher mit Strg + C.
//
// Ändere diese Datei nicht. Am Anfang schlagen die meisten Tests fehl, das ist normal.

import {
    check, soll, abschnitt, zusammenfassung, GRUPPEN,
    pfad, lies, quelltext, warte, mitServer, anfrage,
    ohneKommentare, elemente, baum, cssRegeln, getroffen, scheinSeite,
} from './test-helpers.js';

const auswahl = process.argv[2];
if (auswahl !== undefined && auswahl !== 'g' && !GRUPPEN.includes(auswahl)) {
    console.log(`Die Gruppe "${auswahl}" gibt es nicht. Möglich sind: ${GRUPPEN.join(', ')} oder g (ganze Gesamtübung).`);
    process.exit(1);
}

/** Lädt ein Modul. Schlägt das fehl (z. B. Syntaxfehler), melden alle Tests dieser Gruppe den Fehler. */
async function lade(datei) {
    try {
        const modul = await import(new URL(`../${datei}`, import.meta.url));
        return () => modul;
    } catch (fehler) {
        return () => {
            throw fehler;
        };
    }
}

// =====================================================================
// Übung 1: Chaining
// =====================================================================
if (soll('1')) {
    abschnitt('Übung 1: Chaining');
    const { protokoll } = await import('../uebungen/01-chaining/bibliothek.js');
    const modul = await lade('uebungen/01-chaining/chaining.js');
    const nachA = [...protokoll];
    const quelle = quelltext('uebungen/01-chaining/chaining.js');

    await check('(a) value hat weiter den Wert 42', () => modul().value, 42);
    await check("(a) getElementById('obj') wird nur noch EINMAL aufgerufen", () => {
        modul();
        return nachA.filter((eintrag) => eintrag === 'getElementById(obj)').length;
    }, 1);
    await check('(a) die vier Methoden laufen in derselben Reihenfolge wie vorher', () => {
        modul();
        return nachA.filter((eintrag) => !eintrag.startsWith('getElementById'));
    }, ['set(color, red)', 'show()', 'doStuff()', 'get(value)']);
    await check('(a) alle Aufrufe hängen als EINE Kette aneinander (keine Hilfsvariable)', () => {
        const kette = /getElementById\(\s*['"`]obj['"`]\s*\)\s*\.\s*set\(\s*['"`]color['"`]\s*,\s*['"`]red['"`]\s*\)\s*\.\s*show\(\s*\)\s*\.\s*doStuff\(\s*\)\s*\.\s*get\(\s*['"`]value['"`]\s*\)/;
        return kette.test(quelle);
    }, true);

    await check('(b) bestellen() liefert 9', () => modul().bestellen(), 9);
    await check('(b) add() und mitRabatt() geben das Objekt selbst zurück', () => {
        const bestellung = new (modul().Bestellung)();
        return [bestellung.add('Wasser', 2) === bestellung, bestellung.mitRabatt(0) === bestellung];
    }, [true, true]);
    await check('(b) summe() liefert weiter eine Zahl (einen Wert, nicht das Objekt)', () => {
        const bestellung = new (modul().Bestellung)();
        bestellung.add('Wasser', 2);
        return bestellung.summe();
    }, 2);

    await check('(c) helligkeitLesen() liefert 80', () => modul().helligkeitLesen(), 80);
    await check('(c) alle drei Aufrufe sind noch da, und der Aufruf, der einen Wert liefert, läuft zuletzt', () => {
        protokoll.length = 0;
        modul().helligkeitLesen();
        return {
            aufrufe: protokoll.filter((eintrag) => !eintrag.startsWith('getElementById')).sort(),
            zuletzt: protokoll.at(-1),
        };
    }, { aufrufe: ['get(helligkeit)', 'set(farbe, blau)', 'show()'], zuletzt: 'get(helligkeit)' });
    await check('(c) unter der Funktion steht deine Begründung (nicht mehr nur …)', () => {
        const zeilen = lies('uebungen/01-chaining/chaining.js').split('\n');
        const stelle = zeilen.findIndex((zeile) => zeile.includes('Warum bricht die Kette ab?'));
        const antwort = stelle === -1 ? '' : (zeilen[stelle + 1] ?? '').replace(/^\s*\/\/\s*/, '').trim();
        return antwort.length > 10;
    }, true);
}

// =====================================================================
// Übung 2: Klausur-Backend (Verkehrszählung)
// =====================================================================
if (soll('2')) {
    abschnitt('Übung 2: Klausur-Backend (Verkehrszählung)');
    const datei = 'uebungen/02-klausur-backend/app.js';
    const ring28 = { datum: '28.12.2026', pkw: '840', lkw: '95', fahrraeder: '112' };
    const ring27 = { datum: '27.12.2026', pkw: '615', lkw: '40', fahrraeder: '57' };
    const allee28 = { datum: '28.12.2026', pkw: '1203', lkw: '210', fahrraeder: '8' };

    await check('(I) im Kommentar oben stehen statt der beiden ? die richtigen Methoden', () => {
        const zeilen = lies(datei).split('\n').filter((zeile) => /^\/\/.*\/strassen\/\{strasse\}/.test(zeile) && !/Beispiel/.test(zeile));
        const ohneDatum = zeilen.find((zeile) => !zeile.includes('?datum=')) ?? '';
        const mitDatum = zeilen.find((zeile) => zeile.includes('?datum=')) ?? '';
        return /^\/\/\s*POST\b/i.test(ohneDatum) && /^\/\/\s*GET\b/i.test(mitDatum);
    }, true);

    await mitServer(pfad(datei), async () => {
        await check('POST /strassen/ringstrasse antwortet mit dem hinzugefügten Datensatz', async () => (await anfrage('POST', '/strassen/ringstrasse', ring28)).daten, ring28);
        await check('die Antwort hat den Content-Type application/json', async () => (await anfrage('POST', '/strassen/ringstrasse', ring27)).typ, 'application/json');
        await check('GET /strassen/ringstrasse?datum=28.12.2026 liefert den Datensatz vom 28.12.', async () => (await anfrage('GET', '/strassen/ringstrasse?datum=28.12.2026')).daten, ring28);
        await check('GET /strassen/ringstrasse?datum=27.12.2026 liefert den Datensatz vom 27.12.', async () => (await anfrage('GET', '/strassen/ringstrasse?datum=27.12.2026')).daten, ring27);
        await check('die Straße kommt aus der URL: POST /strassen/allee, dann GET /strassen/allee?datum=28.12.2026', async () => {
            await anfrage('POST', '/strassen/allee', allee28);
            return (await anfrage('GET', '/strassen/allee?datum=28.12.2026')).daten;
        }, allee28);
        await check('die Ringstraße hat danach immer noch ihren eigenen Datensatz vom 28.12.', async () => (await anfrage('GET', '/strassen/ringstrasse?datum=28.12.2026')).daten, ring28);
    });

    const quelle = quelltext(datei);
    await check('"mit Hilfe eines Routers": die Routen hängen am Router (router.post und router.get)', () => /\brouter\s*\.\s*post\s*\(/.test(quelle) && /\brouter\s*\.\s*get\s*\(/.test(quelle), true);
    await check('der Router ist mit app.use(…, router) eingebunden', () => /\bapp\s*\.\s*use\s*\(\s*(['"`][^'"`]*['"`]\s*,\s*)?router\s*\)/.test(quelle), true);
    await check('keine Route hängt direkt an app (kein app.get, kein app.post)', () => /\bapp\s*\.\s*(get|post|put|delete)\s*\(/.test(quelle), false);
}

// =====================================================================
// Übung 3: Vier Fehler finden (Parkhäuser)
// =====================================================================
if (soll('3')) {
    abschnitt('Übung 3: Vier Fehler finden (Parkhäuser)');
    const datei = 'uebungen/03-vier-fehler/app.js';
    const zentrum28 = { datum: '28.12.2026', frei: '34' };
    const zentrum29 = { datum: '29.12.2026', frei: '120' };
    const bahnhof28 = { datum: '28.12.2026', frei: '7' };

    await mitServer(pfad(datei), async () => {
        await check('POST /parkhaeuser/zentrum antwortet mit dem hinzugefügten Datensatz', async () => (await anfrage('POST', '/parkhaeuser/zentrum', zentrum28)).daten, zentrum28);
        await check('ein zweiter POST für den 29.12. antwortet mit dem zweiten Datensatz', async () => (await anfrage('POST', '/parkhaeuser/zentrum', zentrum29)).daten, zentrum29);
        await check('GET /parkhaeuser/zentrum?datum=28.12.2026 liefert den Datensatz vom 28.12.', async () => (await anfrage('GET', '/parkhaeuser/zentrum?datum=28.12.2026')).daten, zentrum28);
        await check('GET /parkhaeuser/zentrum?datum=29.12.2026 liefert den Datensatz vom 29.12.', async () => (await anfrage('GET', '/parkhaeuser/zentrum?datum=29.12.2026')).daten, zentrum29);
        await check('das Parkhaus kommt aus der URL: POST /parkhaeuser/bahnhof, dann GET /parkhaeuser/bahnhof?datum=28.12.2026', async () => {
            await anfrage('POST', '/parkhaeuser/bahnhof', bahnhof28);
            return (await anfrage('GET', '/parkhaeuser/bahnhof?datum=28.12.2026')).daten;
        }, bahnhof28);
    });

    await check('Zeilennummern: So viele deiner vier Angaben unten in der Datei stimmen', () => {
        // Die Zeilennummern beziehen sich auf die Datei, wie du sie bekommen hast.
        const richtig = [43, 44, 45, 48];
        const genannt = lies(datei)
            .split('\n')
            .map((zeile) => zeile.match(/^\s*\/\/\s*Fehler\s*\d\s*:\s*Zeile\s*(\d+)/i))
            .filter((treffer) => treffer !== null)
            .map((treffer) => Number(treffer[1]));
        return new Set(genannt.filter((nummer) => richtig.includes(nummer))).size;
    }, 4);
}

// =====================================================================
// Gesamtübung, Schritt 1: HTML
// =====================================================================
if (soll('html')) {
    abschnitt('Gesamtübung, Schritt 1: HTML-Formular (public/index.html)');
    const html = ohneKommentare(lies('gesamtuebung/public/index.html'));

    const formular = elemente(html, 'form')[0];
    await check('<form> mit action="/skigebiete"', () => formular?.attribute.action, '/skigebiete');
    await check('<form> mit method="post"', () => formular?.attribute.method?.toLowerCase(), 'post');

    const felder = elemente(formular?.inhalt ?? '', 'input');
    const labels = elemente(html, 'label').map((label) => label.attribute.for);
    const beschreibe = (name) => {
        const feld = felder.find((f) => f.attribute.name === name);
        if (!feld) return `kein <input name="${name}"> im Formular gefunden`;
        const a = feld.attribute;
        return [
            `type=${a.type}`,
            `id=${a.id}`,
            'required' in a ? 'Pflichtfeld' : 'kein Pflichtfeld',
            labels.includes(a.id) ? 'label passt' : `kein <label for="${a.id}">`,
        ].join(', ');
    };
    await check('Feld gebiet', () => beschreibe('gebiet'), 'type=text, id=gebiet, Pflichtfeld, label passt');
    await check('Feld datum', () => beschreibe('datum'), 'type=text, id=datum, Pflichtfeld, label passt');
    await check('Feld schneehoehe', () => beschreibe('schneehoehe'), 'type=number, id=schneehoehe, Pflichtfeld, label passt');
    await check('Feld neuschnee', () => beschreibe('neuschnee'), 'type=number, id=neuschnee, Pflichtfeld, label passt');
    await check('Feld lifte', () => beschreibe('lifte'), 'type=number, id=lifte, Pflichtfeld, label passt');
    await check('Es gibt genau diese fünf Eingabefelder (keine weiteren mit name)',
        () => felder.filter((f) => f.attribute.name !== undefined).map((f) => f.attribute.name), ['gebiet', 'datum', 'schneehoehe', 'neuschnee', 'lifte']);
    await check('Ein Button zum Absenden im Formular', () => {
        const buttons = elemente(formular?.inhalt ?? '', 'button').filter((b) => (b.attribute.type ?? 'submit') === 'submit');
        const inputs = felder.filter((f) => f.attribute.type === 'submit');
        return buttons.length + inputs.length;
    }, 1);
}

// =====================================================================
// Gesamtübung, Schritt 2: CSS
// =====================================================================
if (soll('css')) {
    abschnitt('Gesamtübung, Schritt 2: CSS-Selektoren (public/styles.css)');
    const seite = baum(lies('gesamtuebung/public/index.html'));
    const regeln = cssRegeln(lies('gesamtuebung/public/styles.css'));

    await check('1. Hellblauer Hintergrund: Diese Elemente trifft deine Regel',
        () => getroffen(regeln, seite, ['background-color', 'background'], 'lightblue'), ['die Liste mit Winterberg, Willingen, Bödefeld']);
    await check('2. Rote Schrift: Diese Elemente trifft deine Regel',
        () => getroffen(regeln, seite, ['color'], 'red'), ['Bödefeld', 'Garmisch', 'Mittenwald']);
    await check('3. Innenabstand 5px: Diese Elemente trifft deine Regel',
        () => getroffen(regeln, seite, ['padding'], '5px'), ['Oberstdorf', 'Zugspitze', 'Garmisch', 'Mittenwald', 'Hintertux']);
}

// =====================================================================
// Gesamtübung, Schritt 3: Model
// =====================================================================
if (soll('model')) {
    abschnitt('Gesamtübung, Schritt 3: Model (modules/schneedaten-model.js)');
    const modul = await lade('gesamtuebung/modules/schneedaten-model.js');
    const gefuellt = () => {
        const SchneeDaten = modul().default;
        const m = new SchneeDaten();
        m.addData('winterberg', '27.12.2026', 45, 12, 9);
        m.addData('winterberg', '28.12.2026', 52, 25, 11);
        m.addData('willingen', '27.12.2026', 30, 5, 4);
        return m;
    };

    await check('addData(): erste ID ist 1, zweite ID ist 2', () => {
        const m = new (modul().default)();
        return [m.addData('winterberg', '27.12.2026', 45, 12, 9), m.addData('willingen', '27.12.2026', 30, 5, 4)];
    }, [1, 2]);
    await check('getDataById(2) liefert den ganzen Datensatz mit id und gebiet',
        () => gefuellt().getDataById(2), { id: 2, gebiet: 'winterberg', datum: '28.12.2026', schneehoehe: 52, neuschnee: 25, lifte: 11 });
    await check('getDataById(99) liefert null', () => gefuellt().getDataById(99), null);
    await check("getDataByGebietAndDate('winterberg', '27.12.2026') liefert den ersten Datensatz",
        () => gefuellt().getDataByGebietAndDate('winterberg', '27.12.2026'), { id: 1, gebiet: 'winterberg', datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 });
    await check("getDataByGebietAndDate('willingen', '27.12.2026') achtet auch auf das Gebiet (ID 3, nicht 1)",
        () => gefuellt().getDataByGebietAndDate('willingen', '27.12.2026')?.id, 3);
    await check("getDataByGebietAndDate('winterberg', '28.12.2026') achtet auch auf das Datum (ID 2, nicht 1)",
        () => gefuellt().getDataByGebietAndDate('winterberg', '28.12.2026')?.id, 2);
    await check("getDataByGebietAndDate('willingen', '28.12.2026') liefert null (nicht undefined)",
        () => gefuellt().getDataByGebietAndDate('willingen', '28.12.2026'), null);
    await check('zwei Objekte haben getrennte Daten (nicht static)', () => {
        const SchneeDaten = modul().default;
        const a = new SchneeDaten();
        const b = new SchneeDaten();
        a.addData('winterberg', '27.12.2026', 45, 12, 9);
        return b.addData('willingen', '27.12.2026', 30, 5, 4);
    }, 1);
    await check('die Datensätze sind privat (#, von außen nicht sichtbar)', () => Object.keys(gefuellt()), []);
}

// =====================================================================
// Gesamtübung, Schritt 4: Backend
// =====================================================================
if (soll('backend')) {
    abschnitt('Gesamtübung, Schritt 4: Backend (app.js und routes/skigebiete.js)');
    const winterberg27 = { datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 };
    const willingen27 = { datum: '27.12.2026', schneehoehe: 30, neuschnee: 5, lifte: 4 };
    const formular = { gebiet: 'winterberg', datum: '28.12.2026', schneehoehe: '52', neuschnee: '25', lifte: '11' };

    await check('(I) im Kommentar von routes/skigebiete.js stehen statt der drei ? die richtigen Methoden', () => {
        const zeilen = lies('gesamtuebung/routes/skigebiete.js').split('\n');
        const methode = (nummer) => (zeilen.find((zeile) => new RegExp(`^//\\s*${nummer}\\s+\\S+\\s+/skigebiete`).test(zeile)) ?? '').split(/\s+/)[2];
        return [1, 2, 3].every((nummer) => ['POST', 'GET', 'POST'][nummer - 1] === (methode(nummer) ?? '').toUpperCase());
    }, true);

    await mitServer(pfad('gesamtuebung/app.js'), async () => {
        await check('gegeben: GET /index.html liefert die Startseite', async () => {
            const antwort = await anfrage('GET', '/index.html');
            return { status: antwort.status, typ: antwort.typ };
        }, { status: 200, typ: 'text/html' });

        await check('1: POST /skigebiete/winterberg (JSON) antwortet mit dem Datensatz, id 1, gebiet aus der URL',
            async () => (await anfrage('POST', '/skigebiete/winterberg', winterberg27)).daten, { id: 1, gebiet: 'winterberg', ...winterberg27 });
        await check('1: die Antwort hat den Content-Type application/json',
            async () => (await anfrage('POST', '/skigebiete/willingen', willingen27)).typ, 'application/json');
        await check('2: GET /skigebiete/winterberg?datum=27.12.2026 liefert den Datensatz mit der id 1',
            async () => (await anfrage('GET', '/skigebiete/winterberg?datum=27.12.2026')).daten, { id: 1, gebiet: 'winterberg', ...winterberg27 });
        await check('2: GET /skigebiete/willingen?datum=27.12.2026 liefert den Datensatz mit der id 2',
            async () => (await anfrage('GET', '/skigebiete/willingen?datum=27.12.2026')).daten, { id: 2, gebiet: 'willingen', ...willingen27 });
        await check('3: POST /skigebiete (Formulardaten) antwortet mit dem Datensatz: gebiet aus dem Body, die drei Zahlen als ZAHLEN',
            async () => (await anfrage('POST', '/skigebiete', formular, true)).daten, { id: 3, gebiet: 'winterberg', datum: '28.12.2026', schneehoehe: 52, neuschnee: 25, lifte: 11 });
        await check('3: danach findet GET /skigebiete/winterberg?datum=28.12.2026 den Datensatz aus dem Formular',
            async () => (await anfrage('GET', '/skigebiete/winterberg?datum=28.12.2026')).daten?.id, 3);
    });

    const app = quelltext('gesamtuebung/app.js');
    const routen = quelltext('gesamtuebung/routes/skigebiete.js');
    await check("app.js bindet den Router mit app.use('/skigebiete', router) ein", () => /\bapp\s*\.\s*use\s*\(\s*['"`]\/skigebiete\/?['"`]\s*,/.test(app), true);
    await check('die drei Routen hängen am Router (zweimal router.post, einmal router.get)', () => ({
        post: (routen.match(/\brouter\s*\.\s*post\s*\(/g) ?? []).length,
        get: (routen.match(/\brouter\s*\.\s*get\s*\(/g) ?? []).length,
    }), { post: 2, get: 1 });
    await check('im Router steht der Anfang /skigebiete in keiner Route', () => /\brouter\s*\.\s*(get|post)\s*\(\s*['"`]\/skigebiete/.test(routen), false);
}

// =====================================================================
// Gesamtübung, Schritt 5: Frontend
// =====================================================================
if (soll('frontend')) {
    abschnitt('Gesamtübung, Schritt 5: Frontend (public/js/script.js)');

    // Die Seite erfassung.html nachbauen: ein document mit den sieben Elementen.
    const seite = scheinSeite(['gebiet', 'datum', 'schneehoehe', 'neuschnee', 'lifte', 'neuerEintrag', 'datensatz']);
    const { gebiet, datum, schneehoehe, neuschnee, lifte, neuerEintrag, datensatz } = seite.elemente;

    // Das Backend nachbauen: fetch merkt sich die Anfrage und antwortet wie dein Server aus Schritt 4.
    const anfragen = [];
    const echtesFetch = globalThis.fetch;
    globalThis.fetch = async (url, optionen = {}) => {
        const daten = JSON.parse(optionen.body ?? '{}');
        const antwort = { id: anfragen.length + 1, gebiet: decodeURIComponent(String(url).split('/').pop()), ...daten };
        anfragen.push({ methode: optionen.method ?? 'GET', url: String(url), daten: daten, antwort: antwort });
        return { ok: true, status: 200, json: async () => antwort };
    };

    const modul = await lade('gesamtuebung/public/js/script.js');
    const klick = async (werte) => {
        modul();
        gebiet.value = werte.gebiet;
        datum.value = werte.datum;
        schneehoehe.value = String(werte.schneehoehe);
        neuschnee.value = String(werte.neuschnee);
        lifte.value = String(werte.lifte);
        anfragen.length = 0;
        if (!neuerEintrag.hatKlick()) throw new Error('Am Button neuerEintrag hängt kein click-Listener.');
        neuerEintrag.klicken();
        await warte(30);
    };

    try {
        seite.laden();
    } catch (fehler) {
        console.log(`  Beim Laden der Seite ist ein Fehler aufgetreten: ${fehler.name}: ${fehler.message}`);
    }

    await check('5a/5c: ein Klick schickt genau EINE Anfrage: POST /skigebiete/winterberg', async () => {
        await klick({ gebiet: 'winterberg', datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 });
        return anfragen.map((a) => `${a.methode} ${a.url}`);
    }, ['POST /skigebiete/winterberg']);
    await check('5b: im Body stehen datum als String und die drei anderen Werte als ZAHLEN, das Gebiet nicht',
        () => anfragen[0]?.daten, { datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 });
    await check('5d: im div datensatz steht die Antwort des Backends als JSON-Text (mit id und gebiet)', () => {
        const text = datensatz.inhalt();
        try {
            return JSON.parse(text);
        } catch {
            return text;
        }
    }, { id: 1, gebiet: 'winterberg', datum: '27.12.2026', schneehoehe: 45, neuschnee: 12, lifte: 9 });
    await check('5e: Neuschnee 12 → der Text ist nicht rot', () => datensatz.style.color === 'red', false);
    await check('5e: Neuschnee 35 → der Text ist rot', async () => {
        await klick({ gebiet: 'willingen', datum: '27.12.2026', schneehoehe: 80, neuschnee: 35, lifte: 2 });
        return datensatz.style.color;
    }, 'red');
    await check('5e: Neuschnee 20 → der Text ist wieder normal (20 übersteigt 20 nicht)', async () => {
        await klick({ gebiet: 'willingen', datum: '28.12.2026', schneehoehe: 95, neuschnee: 20, lifte: 6 });
        return datensatz.style.color === 'red';
    }, false);

    globalThis.fetch = echtesFetch;
}

zusammenfassung();
