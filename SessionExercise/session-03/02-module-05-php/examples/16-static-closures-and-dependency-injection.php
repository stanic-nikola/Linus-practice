<?php

// =====================================================
// Thema: static vs. Closures, Closure-Fabriken, Dependency Injection
// Folien: Modul 5, Folien 40–41
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/16-static-closures-and-dependency-injection.php
//
// Frage dieser Folien: Wie baut man einen Zähler, der sich seinen Wert
// zwischen Aufrufen merkt? Drei Wege – mit unterschiedlichen Eigenschaften.

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Zähler mit static (Folie 40, links)
// =====================================================

echo "--- 1. static ---\n";

// static $c = 0; wird nur beim ersten Aufruf ausgeführt.
// Danach behält $c seinen Wert (siehe 10-variable-scope.php).
function counterStatic(): int
{
    static $c = 0;
    return ++$c;
}

echo counterStatic() . "\n"; // 1
echo counterStatic() . "\n"; // 2

// Einschränkung: Es gibt genau EINEN Zähler. Jeder Aufruf von
// counterStatic(), egal von wo, erhöht denselben Wert. Einen zweiten,
// unabhängigen Zähler kann man so nicht bekommen.

// =====================================================
// 2. Zähler mit einer Closure (Folie 40, rechts)
// =====================================================

echo "\n--- 2. Closure ---\n";

// Eine anonyme Funktion wird SOFORT aufgerufen: (function () { ... })()
// Sie legt $c an und gibt eine innere Closure zurück, die $c per
// Referenz (&) einfängt. Nur so kann die innere Funktion $c verändern.
$counter = (function () {
    $c = 0;
    return function () use (&$c): int {
        return ++$c;
    };
})();

echo $counter() . "\n"; // 1
echo $counter() . "\n"; // 2

// Ohne & würde jede Ausführung mit der Kopie 0 starten und immer 1 liefern.

// =====================================================
// 3. Closure-Fabrik: beliebig viele unabhängige Zähler
// =====================================================

echo "\n--- 3. Closure-Fabrik ---\n";

// Folie 40: "Closures erlauben im Gegensatz zu static-Variablen eine
// beliebig häufige Instanziierung."
//
// makeCounter() ist eine "Fabrik": Jeder Aufruf legt ein NEUES $c an und
// gibt eine neue Closure zurück, die genau dieses $c einfängt.
function makeCounter(): Closure
{
    $c = 0;
    return function () use (&$c): int {
        return ++$c;
    };
}

$visitsCounter = makeCounter();
$clicksCounter = makeCounter();

echo 'Besuche: ' . $visitsCounter() . "\n"; // 1
echo 'Besuche: ' . $visitsCounter() . "\n"; // 2
echo 'Besuche: ' . $visitsCounter() . "\n"; // 3
echo 'Klicks:  ' . $clicksCounter() . "\n"; // 1 – unabhängig!

// static vs. Closure-Fabrik:
//   static          ein einziger, gemeinsamer Zustand für die Funktion
//   Closure-Fabrik  jede erzeugte Closure hat ihren eigenen Zustand
//
// Beide merken sich Werte nur während EINER Skriptausführung.
// Bei der nächsten HTTP-Anfrage beginnt alles wieder bei 0.

// =====================================================
// 4. Dependency Injection mit einer Closure-Fabrik (Folie 41)
// =====================================================

echo "\n--- 4. Dependency Injection ---\n";

// Statt den Zustand in der Closure zu verstecken, steckt er jetzt in
// einem Objekt. Die Klasse stammt von Folie 41.
class Counter
{
    private int $c = 0;

    public function inc(): int
    {
        return ++$this->c;
    }

    public function get(): int
    {
        return $this->c;
    }
}

// Die Fabrik ERZEUGT den Zähler nicht selbst, sondern bekommt ihn als
// Parameter von außen. Genau das ist Dependency Injection:
// "Abhängigkeiten werden von außen hineingereicht."
//
// Objekte sind Handles (siehe 13-oop/01-classes-and-objects.php). use
// ($counter) kopiert nur den Verweis – Closure und Aufrufer arbeiten mit
// demselben Objekt. Deshalb ist hier kein & nötig.
function makeCounterClosure(Counter $counter): Closure
{
    return function () use ($counter): int {
        return $counter->inc();
    };
}

$sharedCounter = new Counter();
$fn = makeCounterClosure($sharedCounter);

echo $fn() . "\n";                    // 1
echo $fn() . "\n";                    // 2
echo $sharedCounter->get() . "\n";    // 2 – derselbe Zähler!

// Zwei Closures mit DEMSELBEN injizierten Objekt teilen sich den Zustand:
$fnA = makeCounterClosure($sharedCounter);
$fnA();
echo 'Nach $fnA(): ' . $sharedCounter->get() . "\n"; // 3

// Wozu ist das gut?
// - Wer die Fabrik aufruft, entscheidet, WELCHER Zähler verwendet wird:
//   ein gemeinsamer, ein neuer oder (in Tests) einer mit bekanntem Zustand.
// - Man kann den Zustand von außen ablesen ($sharedCounter->get()),
//   was bei der reinen Closure-Fabrik nicht geht.
// Größere Anwendungen und Frameworks verwenden dieses Prinzip überall,
// oft mit einem sogenannten DI-Container. Den brauchen wir hier nicht.

// Erwartete Ausgabe (Abschnitt 4):
// 1
// 2
// 2
// Nach $fnA(): 3

// Frage:
// Was gibt $sharedCounter->get() aus, wenn du statt makeCounterClosure(
// $sharedCounter) zweimal makeCounterClosure(new Counter()) verwendest?

// Probiere aus:
// Erzeuge mit makeCounter() drei Zähler. Rufe sie unterschiedlich oft auf
// und gib am Ende alle drei Zählerstände aus.
