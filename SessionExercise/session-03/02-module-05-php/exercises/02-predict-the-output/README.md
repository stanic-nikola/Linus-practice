# Übung 02: Vorhersage – Was gibt PHP aus?

**Priorität:** Kern · **Dauer:** etwa 15 Minuten · **Datei:** [exercise.php](exercise.php)

## Aufgabe

In [exercise.php](exercise.php) stehen 27 kurze PHP-Ausdrücke zu Typumwandlung, Operatoren, Vergleichen und Logik. Sage für jeden Ausdruck **vorher** das Ergebnis voraus, mit Datentyp (z. B. `int(8)` oder `bool(false)`). Führe die Datei erst danach aus und erkläre jede Abweichung.

## Lernziel

- implizite und explizite Typumwandlung sicher vorhersagen
- den Unterschied zwischen `==` und `===` sowie `!=` und `!==` erklären
- erkennen, wo sich PHP 8 von älteren PHP-Versionen unterscheidet
- logische Operatoren `&&`, `||` und `!` auswerten

## Passende Lernbeispiele

- [03-type-casting.php](../../examples/03-type-casting.php)
- [04-operators-and-comparisons.php](../../examples/04-operators-and-comparisons.php)

## Startcode

Der obere Teil der Datei enthält die Ausdrücke mit leeren Zeilen `Vorhersage:` und `Erklärung:`. Der untere Teil wertet alle Ausdrücke aus. Diesen Teil musst du nicht ändern.

## Ausführen

```bash
cd sessionExercise/session-03
php 02-module-05-php/exercises/02-predict-the-output/exercise.php
```

## Erwartete Ausgabe

Für jeden Ausdruck eine Zeile mit der Nummer und dem Ergebnis von `var_dump()`, z. B.:

```text
--- A) Typumwandlung ---
A1: int(42)
A2: ...
```

Die Lösungen stehen absichtlich **nicht** hier. Die Datei selbst liefert sie dir, sobald du sie ausführst.

## Akzeptanzkriterien

- [ ] Alle 27 Vorhersagen stehen **vor** dem ersten Ausführen in der Datei.
- [ ] Falsche Vorhersagen sind nicht überschrieben, sondern mit einer Erklärung ergänzt.
- [ ] Die drei Abschlussfragen am Ende der Datei sind beantwortet.

## Tipps (nur bei Bedarf lesen)

<details>
<summary>Tipp 1: Welche Strings sind falsy?</summary>

Nur zwei Strings werden zu `false`: der leere String `""` und der String `"0"`. Alles andere, auch `"false"` oder `" "`, ist `true`.
</details>

<details>
<summary>Tipp 2: Zahl mit String vergleichen (PHP 8)</summary>

Ist der String eine gültige Zahl (z. B. `"5"`), vergleicht PHP als Zahlen. Ist er **keine** Zahl (z. B. `"a"`), wandelt PHP 8 stattdessen die Zahl in einen String um und vergleicht zwei Strings.
</details>

## Bonus (optional)

1. Ergänze drei eigene Ausdrücke, bei denen du dir unsicher bist, und prüfe sie.
2. Warum liefert `0.1 + 0.2 == 0.3` den Wert `false`? Recherchiere das Stichwort „Gleitkommazahl“.
