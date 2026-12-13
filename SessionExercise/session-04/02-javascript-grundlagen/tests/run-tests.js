// Tests für die Übungen zu Modul 8.
//
// Im Ordner sessionExercise/session-04/02-javascript-grundlagen:
//   node tests/run-tests.js      → alle Übungen
//   node tests/run-tests.js 3    → nur Übung 3
//
// Ändere diese Datei nicht. Am Anfang schlagen alle Tests fehl, das ist normal.
// Übung 6 (Browser) hat keine Tests: Prüfe die Anforderungen in script.js selbst.

import { check, soll, abschnitt, zusammenfassung, ausgabenVon } from './test-helpers.js';

const daten = [
    { datum: '08.01.2021', neuinfiziert: '411', genesen: '103', verstorben: '8' },
    { datum: '09.01.2021', neuinfiziert: '97', genesen: '120', verstorben: '3' },
    { datum: '10.01.2021', neuinfiziert: '64', genesen: '88', verstorben: '1' },
    { datum: '11.01.2021', neuinfiziert: '305', genesen: '99', verstorben: '5' },
];

if (soll('1')) {
    abschnitt('Übung 1: Mit Datensätzen rechnen');
    const { summe, durchschnitt, datenUeber } = await import('../uebungen/01-datensaetze.js');
    await check("summe(daten, 'neuinfiziert') ist 877 (eine Zahl, kein Text)", () => summe(daten, 'neuinfiziert'), 877);
    await check("summe(daten, 'verstorben') ist 17", () => summe(daten, 'verstorben'), 17);
    await check('summe([], ...) ist 0', () => summe([], 'genesen'), 0);
    await check("durchschnitt(daten, 'genesen') ist 102.5", () => durchschnitt(daten, 'genesen'), 102.5);
    await check('durchschnitt([], ...) ist 0', () => durchschnitt([], 'genesen'), 0);
    await check("datenUeber(daten, 'neuinfiziert', 100)", () => datenUeber(daten, 'neuinfiziert', 100), ['08.01.2021', '11.01.2021']);
    await check("datenUeber(daten, 'neuinfiziert', 305) (305 ist nicht GRÖSSER als 305)", () => datenUeber(daten, 'neuinfiziert', 305), ['08.01.2021']);
    await check("datenUeber(daten, 'verstorben', 100) ist []", () => datenUeber(daten, 'verstorben', 100), []);
}

if (soll('2')) {
    abschnitt('Übung 2: Objekte und JSON');
    const { datensatzErstellen, alsJson, werteAusJson, alsText } = await import('../uebungen/02-objekte-und-json.js');
    const erwartet = { datum: '11.01.2021', neuinfiziert: 305, genesen: 99, verstorben: 5 };
    await check('datensatzErstellen() baut das Objekt', () => datensatzErstellen('11.01.2021', 305, 99, 5), erwartet);
    await check('alsJson() liefert einen String', () => typeof alsJson(erwartet), 'string');
    await check('alsJson() liefert gültiges JSON', () => alsJson(erwartet), '{"datum":"11.01.2021","neuinfiziert":305,"genesen":99,"verstorben":5}');
    await check("werteAusJson(..., 'datum')", () => werteAusJson(JSON.stringify(daten), 'datum'), ['08.01.2021', '09.01.2021', '10.01.2021', '11.01.2021']);
    await check("werteAusJson(..., 'verstorben')", () => werteAusJson(JSON.stringify(daten), 'verstorben'), ['8', '3', '1', '5']);
    await check('alsText()', () => alsText(erwartet), '11.01.2021: 305 neu, 99 genesen, 5 verstorben');
}

if (soll('3')) {
    abschnitt('Übung 3: Scope und Closures');
    const modul = await import('../uebungen/03-scope-und-closures.js');
    await check('(a) zaehlerErstellen(10) liefert eine Funktion', () => typeof modul.zaehlerErstellen(10), 'function');
    await check('(a) erster Aufruf: 11, zweiter: 12', () => {
        const zaehler = modul.zaehlerErstellen(10);
        return [zaehler(), zaehler()];
    }, [11, 12]);
    await check('(a) zwei Zähler sind unabhängig', () => {
        const z1 = modul.zaehlerErstellen(0);
        const z2 = modul.zaehlerErstellen(100);
        z1();
        z1();
        return [z1(), z2()];
    }, [3, 101]);
    await check('(b) funktionenListe() liefert 0, 1, 2', () => modul.funktionenListe().map((f) => f()), [0, 1, 2]);
    await check("(c) ergebnis ist 'orange'", () => modul.ergebnis, 'orange');
}

if (soll('4')) {
    abschnitt('Übung 4: Klasse InfektionsDaten');
    const { default: InfektionsDaten } = await import('../uebungen/04-infektionsdaten-klasse.js');
    await check('erste ID ist 1, zweite ID ist 2', () => {
        const d = new InfektionsDaten();
        return [d.addData('juelich', '11.01.2021', 305, 99, 5), d.addData('aachen', '11.01.2021', 120, 40, 2)];
    }, [1, 2]);
    await check('getDataById(2) liefert den zweiten Datensatz', () => {
        const d = new InfektionsDaten();
        d.addData('juelich', '11.01.2021', 305, 99, 5);
        d.addData('aachen', '11.01.2021', 120, 40, 2);
        const datensatz = d.getDataById(2);
        return [datensatz.region, datensatz.neuinfiziert];
    }, ['aachen', 120]);
    await check('getDataById(99) liefert null', () => new InfektionsDaten().getDataById(99), null);
    await check('getDataByRegionAndDate findet den ersten passenden Datensatz', () => {
        const d = new InfektionsDaten();
        d.addData('juelich', '10.01.2021', 64, 88, 1);
        d.addData('juelich', '11.01.2021', 305, 99, 5);
        d.addData('juelich', '11.01.2021', 1, 1, 1);
        const datensatz = d.getDataByRegionAndDate('juelich', '11.01.2021');
        return [datensatz.datum, datensatz.neuinfiziert];
    }, ['11.01.2021', 305]);
    await check('getDataByRegionAndDate ohne Treffer liefert null', () => new InfektionsDaten().getDataByRegionAndDate('bonn', '01.01.2021'), null);
    await check('zwei Objekte haben getrennte Daten (private Eigenschaft, nicht static)', () => {
        const a = new InfektionsDaten();
        const b = new InfektionsDaten();
        a.addData('juelich', '11.01.2021', 305, 99, 5);
        return b.addData('bonn', '11.01.2021', 1, 1, 1);
    }, 1);
    await check('die Datensätze sind privat (von außen nicht sichtbar)', () => Object.keys(new InfektionsDaten()), []);
}

if (soll('5')) {
    abschnitt('Übung 5: Event Loop');
    const modul = await import('../uebungen/05-event-loop.js');
    for (const teil of ['A', 'B', 'C', 'D']) {
        const vorhersage = modul[`vorhersage${teil}`];
        if (vorhersage.length === 0) {
            await check(`(${teil.toLowerCase()}) Vorhersage eingetragen`, () => 'leer', 'eingetragen');
            continue;
        }
        const tatsaechlich = await ausgabenVon(modul[`code${teil}`]);
        await check(`(${teil.toLowerCase()}) Vorhersage stimmt`, () => vorhersage, tatsaechlich);
    }
}

zusammenfassung();
