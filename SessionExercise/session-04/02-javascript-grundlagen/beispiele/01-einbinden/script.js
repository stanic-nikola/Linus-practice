// =====================================================
// 1. JavaScript im Browser: Einbinden, Events, DOM ändern
// Folien: Modul 8, Folien 13–21
// =====================================================
//
// Unterschied zu PHP:
//   PHP läuft auf dem SERVER und erzeugt HTML, bevor die Seite verschickt wird.
//   JavaScript läuft im BROWSER, NACHDEM die Seite angekommen ist.
//   Es kann die Seite verändern, ohne sie neu zu laden.

// console.log ist die "Ausgabe" von JavaScript. Im Browser siehst du sie
// nur in den Developer Tools (F12 → Konsole), nicht auf der Seite.
console.log('script.js wurde geladen');

// DOMContentLoaded: Der DOM-Baum ist fertig aufgebaut.
// Mit defer im script-Tag ist das ohnehin schon so. In der Klausur steht
// dieses Gerüst aber oft schon in der Vorlage, daher hier zum Wiedererkennen.
document.addEventListener('DOMContentLoaded', function () {

    // 1. Elemente aus dem HTML holen (über ihre id)
    const eingabe = document.getElementById('zahl');
    const knopf = document.getElementById('anzeigen');
    const ausgabe = document.getElementById('ausgabe');

    // 2. Auf ein Event reagieren: Beim Klick wird die Funktion ausgeführt
    knopf.addEventListener('click', function () {

        // 3. Wert aus dem Eingabefeld lesen. .value ist IMMER ein String!
        const wert = Number(eingabe.value);

        // 4. DOM ändern: Inhalt des div setzen
        ausgabe.innerHTML = `Neuinfektionen: ${wert}`;

        // 5. CSS-Klasse setzen oder entfernen
        if (wert > 100) {
            ausgabe.classList.add('rot');
        } else {
            ausgabe.classList.remove('rot');
        }

        console.log('Geklickt, Wert:', wert);
    });
});

// ✏️ Probiere aus
// 1. Ändere die Zahl auf 50 und klicke. Was passiert mit der Farbe?
// 2. Entferne "defer" im HTML UND das DOMContentLoaded-Gerüst. Lies die
//    Fehlermeldung in der Konsole. Warum ist knopf jetzt null?
