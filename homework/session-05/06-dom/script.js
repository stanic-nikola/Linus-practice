// =====================================================
// Übung 6: Klick, Eingaben lesen, Ergebnis anzeigen
// =====================================================
//
// Siehe beispiele/01-einbinden/script.js.
//
// Das ist das Frontend aus der Klausur-Programmieraufgabe (dort 10 P), nur
// ohne Server. Den Server (Node.js) und fetch lernen wir in den nächsten Sitzungen.
// Dann ersetzt du nur noch Schritt 3 durch einen fetch-Aufruf.
//
// Anforderungen (prüfe sie selbst im Browser):
//   [ ] Beim Klick auf den Button "neuerEintrag" werden alle fünf Eingabefelder gelesen.
//   [ ] Daraus entsteht ein Objekt { region, datum, neuinfiziert, genesen, verstorben }.
//       Die drei Zahlen sind ZAHLEN, keine Strings (input.value ist immer ein String!).
//   [ ] Das Objekt wird mit console.log ausgegeben.
//   [ ] Im div "datensatz" erscheint:  juelich, 11.01.2021: 305 neu, 99 genesen, 5 verstorben
//   [ ] Ist neuinfiziert GRÖSSER als 100, ist der Text rot (style.color = 'red'),
//       sonst wieder schwarz (style.color = '').
//
// Die Vorlage in der Klausur sah so aus. Bleib bei diesem Gerüst:

document.addEventListener("DOMContentLoaded", function () {
  const datenKnoten = document.getElementById("datensatz");
  const knopf = document.getElementById("neuerEintrag");
  // TODO 1: Den Button holen und einen click-Listener anhängen.

  document.addEventListener("click", function () {
    {
      const datensatz = {
        region: document.getElementById("region").value,
        datum: document.getElementById("datum").value,
        neuinfiziert: Number(document.getElementById("neuinfiziert").value),
        genesen: Number(document.getElementById("genesen").value),
        verstorben: Number(document.getElementById("verstorben").value),
      };
      datenKnoten.innerHTML = "Er";

      if (datensatz.neuinfiziert > 99) {
        datenKnoten.style.color = "red";
      } else {
        datenKnoten.style.color = "green";
      }
    }
  });
  // TODO 2: Im Listener: die fünf Werte lesen und ein Objekt bauen.

  // TODO 3: Text in datenKnoten.innerHTML schreiben.

  // TODO 4: Farbe abhängig von neuinfiziert setzen.
});
