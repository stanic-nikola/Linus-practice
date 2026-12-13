// Tests für die Gesamtübung (HTML, CSS, JavaScript). Der PHP-Test steht in run-tests.php.
//
// Im Ordner homework/session-05/gesamtuebung:
//   node tests/run-tests.js          → alle Gruppen
//   node tests/run-tests.js html     → nur Schritt 1 (index.html)
//   node tests/run-tests.js css      → nur Schritt 2 (styles.css)
//   node tests/run-tests.js model    → nur Schritt 4 (js/messdaten-model.js)
//
// Ändere diese Datei nicht. Am Anfang schlagen fast alle Tests fehl, das ist normal.
// Schritt 5 (Browser) hat keine Tests: Prüfe die Checkliste in der README selbst.

import {
    check, soll, abschnitt, zusammenfassung,
    lies, ohneKommentare, elemente, cssRegeln, cssWert,
} from './test-helpers.js';

// ---------------------------------------------------------------
// Schritt 1: HTML
// ---------------------------------------------------------------
if (soll('html')) {
    abschnitt('Schritt 1: HTML (index.html)');
    const html = ohneKommentare(lies('index.html'));

    const formular = elemente(html, 'form')[0];
    await check('<form> mit action="messwerte.php"', () => formular?.attribute.action, 'messwerte.php');
    await check('<form> mit method="post"', () => formular?.attribute.method?.toLowerCase(), 'post');

    const felder = elemente(formular?.inhalt ?? '', 'input');
    const labels = elemente(html, 'label').map((l) => l.attribute.for);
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
    await check('Feld station', () => beschreibe('station'), 'type=text, id=station, Pflichtfeld, label passt');
    await check('Feld datum', () => beschreibe('datum'), 'type=text, id=datum, Pflichtfeld, label passt');
    await check('Feld feinstaub', () => beschreibe('feinstaub'), 'type=number, id=feinstaub, Pflichtfeld, label passt');
    await check('Es gibt genau diese drei Eingabefelder (keine weiteren mit name)',
        () => felder.filter((f) => f.attribute.name !== undefined).map((f) => f.attribute.name), ['station', 'datum', 'feinstaub']);
    await check('Ein Button zum Absenden im Formular', () => {
        const buttons = elemente(formular?.inhalt ?? '', 'button').filter((b) => (b.attribute.type ?? 'submit') === 'submit');
        const inputs = felder.filter((f) => f.attribute.type === 'submit');
        return buttons.length + inputs.length;
    }, 1);
}

// ---------------------------------------------------------------
// Schritt 2: CSS
// ---------------------------------------------------------------
if (soll('css')) {
    abschnitt('Schritt 2: CSS (styles.css)');
    const regeln = cssRegeln(lies('styles.css'));

    await check('Liste der Stadtstationen: background-color', () => cssWert(regeln, ['#stadt'], 'background-color'), 'lightgray');
    await check('Verkehrs- und Industriestationen (EINE Regel): color', () => cssWert(regeln, ['.verkehr', '.industrie'], 'color'), 'red');
    await check('Listenelemente der Landstationen: padding', () => cssWert(regeln, ['#land li'], 'padding'), '5px');
}

// ---------------------------------------------------------------
// Schritt 4: JavaScript-Model
// ---------------------------------------------------------------
if (soll('model')) {
    abschnitt('Schritt 4: js/messdaten-model.js');
    const { default: MessDaten } = await import('../js/messdaten-model.js');
    const gefuellt = () => {
        const m = new MessDaten();
        m.addData('juelich', '13.12.2026', 44);
        m.addData('juelich', '14.12.2026', 62);
        return m;
    };

    await check('addData(): erste ID ist 1, zweite ID ist 2', () => {
        const m = new MessDaten();
        return [m.addData('juelich', '14.12.2026', 62), m.addData('aachen', '14.12.2026', 39)];
    }, [1, 2]);
    await check('getDataById(2) liefert den ganzen Datensatz mit id',
        () => gefuellt().getDataById(2), { id: 2, station: 'juelich', datum: '14.12.2026', feinstaub: 62 });
    await check('getDataById(1) liefert den ersten Datensatz', () => gefuellt().getDataById(1)?.feinstaub, 44);
    await check('getDataById(99) liefert null', () => gefuellt().getDataById(99), null);
    await check('zwei Objekte haben getrennte Daten (nicht static)', () => {
        const a = new MessDaten();
        const b = new MessDaten();
        a.addData('juelich', '14.12.2026', 62);
        return b.addData('bonn', '14.12.2026', 1);
    }, 1);
    await check('die Datensätze sind privat (#, von außen nicht sichtbar)', () => Object.keys(gefuellt()), []);
}

zusammenfassung();
