// Tests für die Übungen 4 und 5 der Hausaufgabe 5.
//
// Im Ordner homework/session-05:
//   node tests/run-tests.js      → Übung 4 und 5
//   node tests/run-tests.js 4    → nur Übung 4
//   node tests/run-tests.js 5    → nur Übung 5
//
// Ändere diese Datei nicht. Am Anfang schlagen alle Tests fehl, das ist normal.
// Übung 6 (Browser) hat keine Tests: Prüfe die Anforderungen in 06-dom/script.js selbst.
// Die Gesamtübung hat ihre eigenen Tests im Ordner gesamtuebung.

import { check, soll, abschnitt, zusammenfassung, ausgabenVon } from './test-helpers.js';

if (soll('4')) {
    abschnitt('Übung 4: Klasse InfektionsDaten');
    const { default: InfektionsDaten } = await import('../04-infektionsdaten-klasse.js');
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
    const modul = await import('../05-event-loop.js');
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
