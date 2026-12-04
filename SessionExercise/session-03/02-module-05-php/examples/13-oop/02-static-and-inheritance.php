<?php

// =====================================================
// Thema: Statische Eigenschaften/Methoden, ::, self, parent, Vererbung
// Folien: Modul 5, Folien 29–30
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/13-oop/02-static-and-inheritance.php

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Statische Eigenschaften und Methoden
// =====================================================

// Normale (Instanz-)Eigenschaften gehören zu EINEM Objekt.
// Statische Eigenschaften gehören zur KLASSE und sind für alle Objekte
// gleich – wie static in Java.
//
// Zugriff:
//   von außen:          Klassenname::$eigenschaft, Klassenname::methode()
//   in der Klasse:      self::$eigenschaft,        self::methode()
// :: heißt "Scope Resolution Operator" (Gültigkeitsbereichsoperator).

class Course
{
    // Zählt, wie viele Kurse insgesamt angelegt wurden.
    private static int $createdCount = 0;

    // Klassenkonstante: auch über :: erreichbar, ohne $.
    public const MAX_PARTICIPANTS = 30;

    // protected: sichtbar in dieser Klasse UND in Unterklassen,
    // aber nicht von außen. Ideal für Vererbung.
    protected string $title;
    protected int $participants = 0;

    public function __construct(string $title)
    {
        $this->title = $title;
        self::$createdCount++; // self:: statt $this-> für statische Dinge
    }

    public static function getCreatedCount(): int
    {
        // In einer statischen Methode gibt es KEIN $this, weil sie ohne
        // Objekt aufgerufen wird.
        return self::$createdCount;
    }

    public function enroll(): bool
    {
        if ($this->participants >= self::MAX_PARTICIPANTS) {
            return false;
        }
        $this->participants++;
        return true;
    }

    public function describe(): string
    {
        return "{$this->title}: {$this->participants} Teilnehmende";
    }
}

echo "--- 1. static ---\n";

echo 'Kurse vorher: ' . Course::getCreatedCount() . "\n"; // 0

$web = new Course('Web Engineering');
$db = new Course('Datenbanken');
$web->enroll();
$web->enroll();
$db->enroll();

echo $web->describe() . "\n";  // Web Engineering: 2 Teilnehmende
echo $db->describe() . "\n";   // Datenbanken: 1 Teilnehmende
echo 'Kurse nachher: ' . Course::getCreatedCount() . "\n"; // 2
echo 'Maximal: ' . Course::MAX_PARTICIPANTS . "\n";        // 30

// Beispiel von Folie 30 (öffentliche statische Eigenschaft):
class Example
{
    public static int $staticVariable = 10;
}
echo Example::$staticVariable . "\n"; // 10

// Hinweis zu Folie 30: Dort steht self::name und parent::name.
// Für statische Eigenschaften braucht man das $: self::$name.
// Ohne $ meint self::NAME eine Klassenkonstante.

// =====================================================
// 2. Vererbung mit extends und parent::
// =====================================================

echo "\n--- 2. Vererbung ---\n";

// OnlineCourse ist ein Course mit einer zusätzlichen Eigenschaft.
// Wie in Java: extends, genau eine Oberklasse.
class OnlineCourse extends Course
{
    private string $platform;

    public function __construct(string $title, string $platform)
    {
        // parent:: ruft die Methode der Oberklasse auf.
        // Der Konstruktor der Oberklasse läuft in PHP NICHT automatisch –
        // anders als in Java muss man ihn selbst aufrufen.
        parent::__construct($title);
        $this->platform = $platform;
    }

    // Methode überschreiben und die Version der Oberklasse wiederverwenden.
    public function describe(): string
    {
        return parent::describe() . " (online über {$this->platform})";
    }

    public function rename(string $newTitle): void
    {
        // $this->title ist protected und deshalb hier erreichbar.
        // Wäre es private, gäbe es einen Fehler.
        $this->title = $newTitle;
    }
}

$online = new OnlineCourse('PHP-Grundlagen', 'Moodle');
$online->enroll(); // geerbte Methode
echo $online->describe() . "\n";
$online->rename('PHP für Einsteiger');
echo $online->describe() . "\n";

// Auch OnlineCourse ruft den Konstruktor von Course auf → Zähler steigt.
echo 'Kurse insgesamt: ' . Course::getCreatedCount() . "\n"; // 3

// instanceof prüft, ob ein Objekt zu einer Klasse (oder Unterklasse) gehört.
var_dump($online instanceof Course);  // true
var_dump($web instanceof OnlineCourse); // false

// Erwartete Ausgabe (Ausschnitt):
// PHP-Grundlagen: 1 Teilnehmende (online über Moodle)
// PHP für Einsteiger: 1 Teilnehmende (online über Moodle)
// Kurse insgesamt: 3

// Sichtbarkeit im Überblick:
//   public     überall
//   protected  in der Klasse und in Unterklassen
//   private    nur in der Klasse selbst

// Frage:
// Was würde passieren, wenn OnlineCourse parent::__construct($title)
// vergisst? Welchen Wert hätte dann $this->title?

// Probiere aus:
// Ändere in Course "protected string $title" zu "private string $title".
// Welcher Titel wird nach rename() angezeigt, und warum hat die Umbenennung
// nicht mehr funktioniert? (Ab PHP 8.2 gibt PHP dazu auch einen Hinweis
// "Creation of dynamic property" aus.) Stelle es danach wieder her.
