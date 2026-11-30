<?php
/*
 * Optionaler Ausblick 9a: Klassen und Objekte
 *
 * Ausführen: php 01-classes-and-objects.php
 *
 * Dieser Teil ist NICHT nötig für die Pflichtübungen oder die Hausaufgabe.
 * Er zeigt, wie man zusammengehörige Daten und Funktionen bündelt.
 */

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

class Student
{
    // Statische Eigenschaft: gehört zur KLASSE, nicht zu einem einzelnen Objekt.
    private static int $createdCount = 0;

    // Konstruktor mit "Constructor Property Promotion" (PHP 8):
    // Die Parameter werden automatisch zu Eigenschaften des Objekts.
    public function __construct(
        public readonly string $name, // public: von außen lesbar; readonly: nach dem Erzeugen unveränderlich
        private int $points,          // private: nur innerhalb der Klasse sichtbar
    ) {
        self::$createdCount++;
    }

    // Methode = Funktion, die zu einem Objekt gehört. $this ist das aktuelle Objekt.
    public function hasPassed(): bool
    {
        return $this->points >= 50;
    }

    public function getPoints(): int
    {
        return $this->points;
    }

    public function addBonus(int $bonus): void
    {
        if ($bonus < 0) {
            return; // private Daten schützen: nur gültige Änderungen erlauben
        }
        $this->points += $bonus;
    }

    // Statische Methode: wird über den Klassennamen aufgerufen, ohne Objekt.
    public static function getCreatedCount(): int
    {
        return self::$createdCount;
    }
}

$linus = new Student('Linus', 85);
$max = new Student('Max', 40);

echo $linus->name . ': ' . $linus->getPoints() . " Punkte\n";
var_dump($max->hasPassed());

$max->addBonus(15);
var_dump($max->hasPassed());

echo 'Erzeugte Objekte: ' . Student::getCreatedCount() . "\n";

// Vorhersage: Was passiert bei diesen Zeilen? Entferne jeweils die //.
// echo $max->points;          // private
// $linus->name = 'Anna';      // readonly

// Sichtbarkeit (Visibility):
//   public    → überall erreichbar
//   protected → in der Klasse und in abgeleiteten Klassen (Vererbung)
//   private   → nur in der Klasse selbst

// TODO: Ergänze eine Methode getStatusLabel(): string, die "bestanden" oder
//       "nicht bestanden" zurückgibt, und gib sie für beide Objekte aus.
