// =====================================================
// Gesamtübung, Schritt 5: Klick, Eingaben lesen, an das Backend schicken, Antwort anzeigen
// =====================================================
//
// Das Frontend der Klausur-Programmieraufgabe, Teil (III), 10 Punkte:
//
//   "Beim Klick auf den Button soll der Datensatz mit den in den Inputfeldern angegebenen
//    Daten an die entsprechende REST-Schnittstelle des Backends gesendet werden. Anschließend
//    soll der erfolgreich hinzugefügte Datensatz (Response aus dem Backend) als Inhalt des
//    Knotens datensatz angezeigt werden. Falls der Wert des Neuschnees 20 übersteigt, soll
//    der Datensatz in der Farbe rot angezeigt werden."
//
// Die Seite (erfassung.html) enthält:
//   - zwei Inputfelder vom Typ "text" mit den ids gebiet und datum
//   - drei Inputfelder vom Typ "number" mit den ids schneehoehe, neuschnee und lifte
//   - einen Button mit der id neuerEintrag
//   - ein div-Element mit der id datensatz
//
// Test:  node tests/run-tests.js frontend     (baut die Seite nach, ohne Browser)
// Danach im Browser prüfen, siehe README.

// Gegeben (nicht ändern): schickt den Datensatz an dein Backend, siehe backend.js.
import { sendeMeldung } from "./backend.js";

// Die Vorlage in der Klausur sah so aus. Bleib bei diesem Gerüst:
document.addEventListener("DOMContentLoaded", function () {
  let datenKnoten = document.getElementById("datensatz");

  // TODO 5a: Den Button holen und einen click-Listener anhängen.
  //          Alles Weitere passiert IM Listener.
  const knopf = document.getElementById("neuerEintrag");
  knopf.addEventListener("click", () => {
    const gebiet = document.getElementById("gebiet").value;
    const datum = document.getElementById("datum").value;
    const schneehoehe = Number(document.getElementById("schneehoehe").value);
    const neuschnee = Number(document.getElementById("neuschnee").value);
    const lifte = Number(document.getElementById("lifte").value);

    sendeMeldung(
      gebiet,
      { datum: datum, schneehoehe: schneehoehe, neuschnee: neuschnee, lifte: lifte },
      function (antwort) {
        datenKnoten.textContent = JSON.stringify(antwort);

        if (antwort.neuschnee > 20) {
          datenKnoten.style.color = "red";
        } else {
          datenKnoten.style.color = "";
        }
      },
    );
  });

  // TODO 5b: Die fünf Werte lesen. gebiet und datum bleiben Strings, die drei anderen
  //          werden ZAHLEN (input.value ist immer ein String).

  // TODO 5c: sendeMeldung(gebiet, { datum: …, schneehoehe: …, neuschnee: …, lifte: … }, function (antwort) { … })
  //          aufrufen. Das Gebiet steht in der URL, darum ist es ein eigener Parameter.

  // TODO 5d: IM Callback: die Antwort als JSON-Text in datenKnoten anzeigen (JSON.stringify).

  // TODO 5e: IM Callback: Ist antwort.neuschnee größer als 20, wird der Text rot
  //          (style.color = 'red'), sonst wieder normal (style.color = '').
});
