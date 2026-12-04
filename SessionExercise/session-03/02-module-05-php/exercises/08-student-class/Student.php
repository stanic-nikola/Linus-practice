<?php

// =====================================================
// Übung 08: Die Klasse Student
// =====================================================
//
// Eine Klasse ist ein Bauplan. Mit "new Student('Linus', 85)" entsteht
// daraus ein Objekt (eine Instanz) mit eigenen Werten.
//
// Tests: php 02-module-05-php/exercises/tests/run-tests.php 08
//
// Die Methoden unten liefern vorerst Platzhalter, damit nichts abstürzt.
// Ersetze sie Schritt für Schritt.

class Student
{
    // TODO 1: Deklariere zwei PRIVATE Eigenschaften mit Typ:
    //         - $name   (string)
    //         - $points (int)
    //
    //         private bedeutet: Von außen kann niemand $student->points
    //         direkt lesen oder ändern. Der Zugriff geht nur über Methoden.

    // TODO 2: Eine Klassenkonstante für die Bestehensgrenze, z. B.
    //         public const PASSING_THRESHOLD = 50;
    //         Innerhalb der Klasse greifst du mit self::PASSING_THRESHOLD darauf zu.

    /**
     * Der Konstruktor wird bei "new Student(...)" automatisch aufgerufen.
     */
    public function __construct(string $name, int $points)
    {
        // TODO 3: Speichere die Parameter in den Eigenschaften.
        //         Innerhalb der Klasse heißt das aktuelle Objekt $this:
        //         $this->name = $name;
    }

    /**
     * Getter: liefert den Namen.
     */
    public function getName(): string
    {
        // TODO 4
        return '';
    }

    /**
     * Getter: liefert die Punkte.
     */
    public function getPoints(): int
    {
        // TODO 5
        return -1;
    }

    /**
     * true ab 50 Punkten, sonst false.
     */
    public function hasPassed(): bool
    {
        // TODO 6: Verwende $this->points und die Konstante aus TODO 2.
        return false;
    }

    /**
     * Eine lesbare Beschreibung, z. B.:
     *   "Linus: 85 Punkte (bestanden)"
     *   "Max: 40 Punkte (nicht bestanden)"
     */
    public function getDescription(): string
    {
        // TODO 7: Verwende hasPassed() wieder: $this->hasPassed()
        return '';
    }
}
