# Live Coding: Sitzung 2

Diese beiden kleinen Anwendungen entwickeln wir **gemeinsam** in der Sitzung. Die Dateien enthalten nur das Grundgerüst, die Daten und `TODO`-Kommentare. Die PHP-Logik schreibst du selbst.

Alle Befehle setzen voraus, dass der PHP-Server im Ordner `sessionExercise/session-02` läuft:

```bash
cd sessionExercise/session-02
php -S localhost:8000
```

---

## 1. Kursübersicht

**Dateien:** [course-overview/index.php](course-overview/index.php), [course-overview/functions.php](course-overview/functions.php), [course-overview/styles.css](course-overview/styles.css)
**Im Browser:** <http://localhost:8000/live-coding/course-overview/>

Die Seite zeigt die sieben Module von Web Engineering mit ihrem Status und dem Gesamtfortschritt.

### Anforderungen

- [ ] Die Module stehen in einem mehrdimensionalen assoziativen Array (`id`, `title`, `completed`). _(vorgegeben)_
- [ ] Die Liste wird mit `foreach` dynamisch erzeugt.
- [ ] Jedes Modul zeigt, ob es abgeschlossen oder offen ist.
- [ ] Der Status-Text kommt aus der Funktion `getStatusLabel()`.
- [ ] Abgeschlossene und offene Module sind per CSS-Klasse (`getStatusClass()`) unterschiedlich gestaltet.
- [ ] Gesamtzahl, Anzahl abgeschlossener Module und Fortschritt in Prozent werden berechnet und angezeigt.
- [ ] Ein `<progress>`-Element zeigt den Fortschritt an.

### Reihenfolge

1. Funktionen in `functions.php` umsetzen (TODOs in der Datei).
2. Tests laufen lassen (siehe unten).
3. In `index.php` TODO 1–3 (Berechnungen), dann TODO 4–6 (Ausgabe).
4. Zum Ausprobieren: `completed` bei Modul 4 auf `true` setzen und neu laden. Der Fortschritt muss sich ohne weitere Änderung anpassen.

**Erwartet** mit den vorgegebenen Daten: `3 von 7 Modulen abgeschlossen (42.9 %)`

---

## 2. Begrüßung (HTTP und PHP)

**Dateien:** [greeting/index.php](greeting/index.php), [greeting/functions.php](greeting/functions.php)
**Im Browser:** <http://localhost:8000/live-coding/greeting/>

Ein Formular mit einem Namensfeld. Nach dem Absenden begrüßt PHP die Person mit Namen.

### Anforderungen

- [ ] Das Formular sendet den Namen zunächst mit `GET`.
- [ ] PHP liest den Wert aus `$_GET` über die Funktion `readName()`.
- [ ] Fehlt der Name oder ist er leer, erscheint die Standardbegrüßung `Hallo, Gast!`.
- [ ] Kommt ein unerwarteter Typ an (z. B. ein Array über `?name[]=x`), stürzt die Seite nicht ab und es erscheint keine Warnung, sondern ebenfalls die Standardbegrüßung.
- [ ] Die Ausgabe ist mit `htmlspecialchars()` geschützt.
- [ ] Danach: Umstellung auf `POST` und `$_POST`.

### Ausprobieren

Rufe diese URLs auf und erkläre jeweils, was passiert:

| URL                                                                      | Erwartet                 |
| ------------------------------------------------------------------------ | ------------------------ |
| `http://localhost:8000/live-coding/greeting/`                            | `Hallo, Gast!`           |
| `http://localhost:8000/live-coding/greeting/?name=Linus`                 | `Hallo, Linus!`          |
| `http://localhost:8000/live-coding/greeting/?name=%20%20`                | `Hallo, Gast!`           |
| `http://localhost:8000/live-coding/greeting/?name[]=Linus`               | `Hallo, Gast!`, keine Warnung |
| `http://localhost:8000/live-coding/greeting/?name=%3Cb%3ELinus%3C%2Fb%3E` | `Hallo, <b>Linus</b>!` als **Text**, nicht fett |

### GET und POST im Network-Tab vergleichen

1. Öffne die Developer Tools → **Network** und setze das Häkchen bei **Preserve log** (**Log beibehalten**).
2. Sende das Formular mit `GET` ab. Notiere: Methode, URL, Statuscode und wo der Name steht (Tab **Payload**: _Query String Parameters_).
3. Stelle auf `POST` um (`method="post"` im Formular und `readName($_POST)` in `index.php`), lade die Seite neu und sende erneut ab.
4. Notiere wieder Methode, URL, Statuscode, den Request-Header `Content-Type` und wo der Name jetzt steht (_Form Data_).
5. Was passiert bei POST, wenn du die Ergebnisseite neu lädst?
6. Rufe nach der Umstellung `?name=Linus` in der URL auf. Warum erscheint jetzt `Hallo, Gast!`?

> Das ist bewusst ein sehr einfaches Beispiel. Formularvalidierung, Weiterleitungen nach POST (Post/Redirect/Get) und Sessions behandeln wir in Sitzung 3.

---

## Tests ausführen

Die Tests prüfen die Funktionen beider Anwendungen und einige Grenzfälle (leere Arrays, fehlende und unerwartete Formulareingaben, Escaping):

```bash
cd sessionExercise/session-02
php live-coding/tests/run-tests.php
```

Solange die TODOs noch offen sind, schlagen die meisten Tests fehl. Das ist gewollt. Ziel ist am Ende: **alle Tests bestanden**.
