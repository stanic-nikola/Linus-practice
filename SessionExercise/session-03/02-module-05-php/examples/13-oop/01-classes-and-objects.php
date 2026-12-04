<?php

// =====================================================
// Thema: Klassen und Objekte
// Folien: Modul 5, Folien 29–30
// =====================================================
//
// Ausführen (im Ordner sessionExercise/session-03):
//   php 02-module-05-php/examples/13-oop/01-classes-and-objects.php
//
// Klassen kennst du aus Java. Das Konzept ist gleich: Eine Klasse ist ein
// Bauplan, ein Objekt ist ein konkretes Exemplar (Instanz) davon.
// Neu ist vor allem die Schreibweise:
//
//   Java                         PHP
//   ----------------------       ------------------------------
//   new Student("Linus")         new Student('Linus')
//   student.getName()            $student->getName()
//   this.name                    $this->name
//   Student.count (static)       Student::$count
//   public Student(...) { }      public function __construct(...) { }

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

// =====================================================
// 1. Eine Klasse definieren
// =====================================================

class Student
{
    // Eigenschaften (Properties) mit Sichtbarkeit und Typ.
    // private: nur innerhalb dieser Klasse zugreifbar.
    // Typangaben bei Properties gibt es seit PHP 7.4. Auf Folie 29 fehlen
    // sie noch (private $ps;). Mit Typ erkennt PHP falsche Werte sofort.
    private string $name;
    private int $points;
    private string $course = 'Web Engineering'; // Standardwert

    // Der Konstruktor heißt in PHP immer __construct (zwei Unterstriche).
    // Er wird automatisch bei "new" aufgerufen.
    public function __construct(string $name, int $points = 0)
    {
        // $this ist das aktuelle Objekt. Mit -> greift man auf seine
        // Eigenschaften und Methoden zu. Achtung: $this->name, NICHT $this->$name.
        $this->name = $name;
        $this->points = $points;
    }

    // Methoden sind Funktionen innerhalb einer Klasse.
    // public: von außen aufrufbar.
    public function getName(): string
    {
        return $this->name;
    }

    public function getPoints(): int
    {
        return $this->points;
    }

    public function getCourse(): string
    {
        return $this->course;
    }

    public function hasPassed(): bool
    {
        return $this->points >= 50;
    }

    // Methoden dürfen andere Methoden desselben Objekts aufrufen.
    public function describe(): string
    {
        $status = $this->hasPassed() ? 'bestanden' : 'nicht bestanden';
        return "{$this->name} ({$this->course}): {$this->points} Punkte, $status";
    }

    // Eine "Setter"-Methode kann Werte prüfen, bevor sie gespeichert werden.
    // Das ist der Grund für private Properties: Niemand kann von außen
    // ungültige Werte hineinschreiben.
    public function addPoints(int $extra): void
    {
        if ($extra < 0) {
            return; // negative Zusatzpunkte ignorieren wir hier einfach
        }
        $this->points = min(100, $this->points + $extra);
    }
}

// =====================================================
// 2. Objekte erzeugen und verwenden
// =====================================================

echo "--- 1. Objekte ---\n";

// new erzeugt ein Objekt und ruft den Konstruktor auf.
$linus = new Student('Linus', 85);
$max = new Student('Max', 40);

echo $linus->getName() . "\n";   // Linus
echo $linus->describe() . "\n";
echo $max->describe() . "\n";

// Jedes Objekt hat seine EIGENEN Werte:
$max->addPoints(15);
echo $max->describe() . "\n";
echo $linus->describe() . "\n";  // unverändert

// Erwartete Ausgabe:
// Linus
// Linus (Web Engineering): 85 Punkte, bestanden
// Max (Web Engineering): 40 Punkte, nicht bestanden
// Max (Web Engineering): 55 Punkte, bestanden
// Linus (Web Engineering): 85 Punkte, bestanden

// Zugriff auf private Eigenschaften von außen ist verboten:
//   echo $linus->points;
//   → Error: Cannot access private property Student::$points

// var_dump() zeigt ein Objekt mit Klasse und allen Eigenschaften:
var_dump($linus);

// =====================================================
// 3. Destruktor
// =====================================================

echo "\n--- 2. Destruktor ---\n";

class TemporaryNote
{
    public function __construct(private string $text)
    {
        // Kurzschreibweise "Constructor Property Promotion" (seit PHP 8.0):
        // private string $text im Konstruktor legt die Eigenschaft an UND
        // weist den Wert zu. Spart die Zeile $this->text = $text;
        echo "Notiz '{$this->text}' erstellt\n";
    }

    // __destruct wird aufgerufen, wenn das Objekt nicht mehr gebraucht
    // wird: wenn keine Variable mehr darauf zeigt, spätestens am Ende des
    // Skripts. In Webanwendungen braucht man das selten (z. B. um eine
    // Datei zu schließen).
    public function __destruct()
    {
        echo "Notiz '{$this->text}' wird entfernt\n";
    }
}

$note = new TemporaryNote('Einkaufen');
$note = null; // keine Variable zeigt mehr auf das Objekt → Destruktor läuft
echo "Nach dem Entfernen\n";

// Erwartete Ausgabe:
// Notiz 'Einkaufen' erstellt
// Notiz 'Einkaufen' wird entfernt
// Nach dem Entfernen

// =====================================================
// 4. Objekte sind "Handles"
// =====================================================

echo "\n--- 3. Zuweisung von Objekten ---\n";

// Wie in Java: Eine Variable enthält nicht das Objekt selbst, sondern
// einen Verweis darauf. Zwei Variablen können auf DASSELBE Objekt zeigen.
$anna = new Student('Anna', 80);
$sameAnna = $anna;
$sameAnna->addPoints(10);
echo $anna->getPoints() . "\n"; // 90 – dasselbe Objekt!

// Eine echte Kopie erzeugt clone:
$copy = clone $anna;
$copy->addPoints(5);
echo $anna->getPoints() . ' / ' . $copy->getPoints() . "\n"; // 90 / 95

// Frage:
// Was passiert bei new Student('Tom', '70')? Und bei new Student('Tom', 'viel')?
// (Tipp: Typdeklarationen, siehe 09-functions.php)

// Probiere aus:
// 1. Ergänze eine Methode getStatusLabel(), die 'Bestanden' oder
//    'Nicht bestanden' liefert, und verwende sie in describe().
// 2. Versuche, von außen $linus->name = 'X'; zu setzen. Lies die Fehlermeldung.
