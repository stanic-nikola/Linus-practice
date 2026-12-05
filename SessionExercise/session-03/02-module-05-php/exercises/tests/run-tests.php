<?php
/*
 * Tests für die Übungen aus Modul 5.
 *
 * Ausführen (im Ordner sessionExercise/session-03):
 *
 *   php 02-module-05-php/exercises/tests/run-tests.php        → alle Übungen
 *   php 02-module-05-php/exercises/tests/run-tests.php 05     → nur Übung 05
 *
 * Die Tests zeigen nur, WELCHES Ergebnis erwartet wird, nicht WIE du es
 * berechnest. Ändere diese Datei nicht, um Tests "grün" zu machen.
 *
 * Solange die TODOs offen sind, schlagen die Tests fehl. Das ist gewollt.
 * Eine Meldung wie "Parse error" oder "Fatal error" bedeutet dagegen, dass
 * in deinem Code ein Syntaxfehler steckt.
 *
 * Für die Übungen 01 und 02 gibt es keine Tests: Dort vergleichst du die
 * Ausgabe selbst mit der README.
 */

require_once __DIR__ . '/../../../tests/test-helpers.php';

$exercisesDir = dirname(__DIR__);
$groups = ['03', '04', '05', '06', '07', '08', '09', '10', '11'];

// ---------------------------------------------------------------------------
// Ohne Argument: jede Übung in einem EIGENEN PHP-Prozess testen.
// Grund: Mehrere Übungen verwenden dieselben Funktionsnamen (z. B.
// calculateAverage()). In einem einzigen Prozess wäre das ein Fehler
// ("Cannot redeclare function").
// ---------------------------------------------------------------------------
if (!isset($argv[1])) {
    $failedGroups = [];
    foreach ($groups as $group) {
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . $group;
        passthru($command, $exitCode);
        if ($exitCode !== 0) {
            $failedGroups[] = $group;
        }
    }
    echo "\n==========================================\n";
    echo $failedGroups === []
        ? "Alle Übungen bestanden.\n"
        : 'Noch offen oder fehlerhaft: Übung ' . implode(', ', $failedGroups) . "\n";
    exit($failedGroups === [] ? 0 : 1);
}

if (!in_array($argv[1], $groups, true)) {
    echo "Unbekannte Übung '{$argv[1]}'. Möglich: " . implode(', ', $groups) . "\n";
    exit(1);
}

echo "\n==========================================\n";
echo "Übung {$argv[1]}\n";
echo "==========================================";

$students = [
    ['name' => 'Linus', 'points' => 85],
    ['name' => 'Anna', 'points' => 92],
    ['name' => 'Max', 'points' => 40],
    ['name' => 'Sarah', 'points' => 65],
    ['name' => 'Tom', 'points' => 50],
];

// ===========================================================================
// Übung 03: Strings
// ===========================================================================
if (shouldRun('03')) {
    require_once $exercisesDir . '/03-string-processing/functions.php';

    printSection('cleanInput() und formatName()');
    check('cleanInput entfernt äußere Leerzeichen', fn() => cleanInput('   Linus  '), 'Linus');
    check('cleanInput lässt innere Leerzeichen stehen', fn() => cleanInput('  Web Engineering '), 'Web Engineering');
    check('formatName("  lINUS ")', fn() => formatName('  lINUS '), 'Linus');
    check('formatName("ANNA")', fn() => formatName('ANNA'), 'Anna');
    check('formatName("") bleibt leer', fn() => formatName(''), '');

    printSection('createEmail()');
    check('Standard-Domain', fn() => createEmail(' Linus ', 'MEYER'), 'linus.meyer@example.org');
    check('eigene Domain', fn() => createEmail('Anna', 'Schmidt', 'uni.test'), 'anna.schmidt@uni.test');

    printSection('containsWord() – strikter Vergleich mit false');
    check('Wort an Position 0 wird gefunden', fn() => containsWord('PHP ist toll', 'PHP'), true);
    check('Wort in der Mitte wird gefunden', fn() => containsWord('Ich lerne PHP', 'lerne'), true);
    check('fehlendes Wort', fn() => containsWord('PHP ist toll', 'Java'), false);
    check('Groß-/Kleinschreibung zählt', fn() => containsWord('PHP ist toll', 'php'), false);

    printSection('createSlug() und describeLength()');
    check('createSlug', fn() => createSlug('  Web Engineering Kurs '), 'web-engineering-kurs');
    check('describeLength zählt ohne äußere Leerzeichen', fn() => describeLength('  Linus '), 'Linus hat 5 Zeichen.');
    check('describeLength bei leerem Text', fn() => describeLength(''), 'Der Text ist leer.');
    check('describeLength bei nur Leerzeichen', fn() => describeLength('   '), 'Der Text ist leer.');
}

// ===========================================================================
// Übung 04: Warenkorb
// ===========================================================================
if (shouldRun('04')) {
    require_once $exercisesDir . '/04-shopping-cart/functions.php';
    $cart = [12.99, 4.50, 24.00, 8.51];

    printSection('Anzahl und Summe');
    check('4 Produkte', fn() => countProducts($cart), 4);
    check('leerer Warenkorb: 0 Produkte', fn() => countProducts([]), 0);
    check('Summe 50.0', fn() => calculateTotal($cart), 50.0);
    check('Summe ist ein float', fn() => is_float(calculateTotal([1.5, 2.5])), true);
    check('leerer Warenkorb: Summe 0.0', fn() => calculateTotal([]), 0.0);

    printSection('Durchschnitt und Maximum');
    check('Durchschnitt 12.5', fn() => calculateAverage($cart), 12.5);
    check('Durchschnitt von [10.0, 20.0] ist 15.0', fn() => calculateAverage([10.0, 20.0]), 15.0);
    check('leerer Warenkorb: Durchschnitt 0.0 (keine Division durch 0)', fn() => calculateAverage([]), 0.0);
    check('teuerstes Produkt 24.0', fn() => findMostExpensive($cart), 24.0);
    check('teuerstes Produkt steht am Anfang', fn() => findMostExpensive([30.0, 5.0]), 30.0);
    check('leerer Warenkorb: kein teuerstes Produkt (null)', fn() => findMostExpensive([]), null);
}

// ===========================================================================
// Übung 05: Prüfungsergebnisse (alle Grenzwerte)
// ===========================================================================
if (shouldRun('05')) {
    require_once $exercisesDir . '/05-exam-results/functions.php';

    printSection('Grenzwerte der Bewertung');
    $expectedGrades = [
        -1 => 'Ungültige Punktzahl',
        0 => 'Nicht bestanden',
        49 => 'Nicht bestanden',
        50 => 'Bestanden',
        74 => 'Bestanden',
        75 => 'Gut',
        89 => 'Gut',
        90 => 'Sehr gut',
        100 => 'Sehr gut',
        101 => 'Ungültige Punktzahl',
    ];
    foreach ($expectedGrades as $points => $grade) {
        check("$points Punkte → $grade", fn() => getGrade($points), $grade);
    }
    check('-100 Punkte → Ungültige Punktzahl', fn() => getGrade(-100), 'Ungültige Punktzahl');
}

// ===========================================================================
// Übung 06: Studierendenstatistik
// ===========================================================================
if (shouldRun('06')) {
    require_once $exercisesDir . '/06-student-statistics/functions.php';

    printSection('Statistik');
    check('5 Studierende', fn() => countStudents($students), 5);
    check('4 bestanden (Tom mit genau 50 zählt mit)', fn() => countPassed($students), 4);
    check('höchste Punktzahl 92', fn() => findHighestScore($students), 92);
    check('höchste Punktzahl steht am Anfang', fn() => findHighestScore([
        ['name' => 'A', 'points' => 99],
        ['name' => 'B', 'points' => 10],
    ]), 99);
    check('Durchschnitt 66.4', fn() => calculateAverage($students), 66.4);
    check('Grenzfall 49 und 50 → 1 bestanden', fn() => countPassed([
        ['name' => 'A', 'points' => 49],
        ['name' => 'B', 'points' => 50],
    ]), 1);
    check('0 Punkte zählen als Wert (höchste Punktzahl 0, nicht null)', fn() => findHighestScore([
        ['name' => 'A', 'points' => 0],
    ]), 0);

    printSection('Leeres Array');
    check('0 Studierende', fn() => countStudents([]), 0);
    check('0 bestanden', fn() => countPassed([]), 0);
    check('keine höchste Punktzahl (null)', fn() => findHighestScore([]), null);
    check('Durchschnitt 0.0 (keine Division durch 0)', fn() => calculateAverage([]), 0.0);

    printSection('Ausgabezeile');
    check('bestanden', fn() => formatStudentLine(['name' => 'Linus', 'points' => 85]), 'Linus: 85 Punkte (bestanden)');
    check('nicht bestanden', fn() => formatStudentLine(['name' => 'Max', 'points' => 40]), 'Max: 40 Punkte (nicht bestanden)');
    check('genau 50 Punkte', fn() => formatStudentLine(['name' => 'Tom', 'points' => 50]), 'Tom: 50 Punkte (bestanden)');
}

// ===========================================================================
// Übung 07: Refactoring
// ===========================================================================
if (shouldRun('07')) {
    $file = $exercisesDir . '/07-refactoring/grade-functions.php';

    if (!file_exists($file)) {
        printSection('grade-functions.php');
        check('grade-functions.php existiert (siehe README, Schritt 2)', fn() => file_exists($file), true);
    } else {
        require_once $file;

        printSection('Funktionen aus grade-functions.php');
        check('Durchschnitt [85, 92, 40, 65] = 70.5', fn() => calculateAverage([85, 92, 40, 65]), 70.5);
        check('Durchschnitt [55, 48, 77] = 60.0', fn() => calculateAverage([55, 48, 77]), 60.0);
        check('Durchschnitt ist immer ein float', fn() => is_float(calculateAverage([55, 48, 77])), true);
        check('Durchschnitt leeres Array = 0.0', fn() => calculateAverage([]), 0.0);
        check('3 bestanden', fn() => countPassed([85, 92, 40, 65]), 3);
        check('Grenzfall 49 und 50 → 1 bestanden', fn() => countPassed([49, 50]), 1);
        check('leeres Array → 0 bestanden', fn() => countPassed([]), 0);
        check(
            'Zusammenfassung Web Engineering',
            fn() => formatCourseSummary('Web Engineering', [85, 92, 40, 65]),
            'Web Engineering: 4 Teilnehmende, Durchschnitt 70.5 Punkte, 3 bestanden'
        );
        check(
            'Zusammenfassung ohne Ergebnisse',
            fn() => formatCourseSummary('Mathematik', []),
            'Mathematik: 0 Teilnehmende, Durchschnitt 0.0 Punkte, 0 bestanden'
        );

        printSection('Ausgabe von exercise.php bleibt gleich');
        checkTrue('exercise.php erzeugt genau die erwarteten drei Zeilen', function () use ($exercisesDir): bool {
            ob_start();
            try {
                include $exercisesDir . '/07-refactoring/exercise.php';
            } finally {
                $output = ob_get_clean();
            }
            $expected = "Web Engineering: 4 Teilnehmende, Durchschnitt 70.5 Punkte, 3 bestanden\n"
                . "Datenbanken: 3 Teilnehmende, Durchschnitt 60.0 Punkte, 2 bestanden\n"
                . "Mathematik: 0 Teilnehmende, Durchschnitt 0.0 Punkte, 0 bestanden\n";
            return str_replace("\r\n", "\n", $output) === $expected;
        });
    }
}

// ===========================================================================
// Übung 08: Klasse Student
// ===========================================================================
if (shouldRun('08')) {
    require_once $exercisesDir . '/08-student-class/Student.php';

    printSection('Konstruktor und Getter');
    check('getName()', fn() => (new Student('Linus', 85))->getName(), 'Linus');
    check('getPoints()', fn() => (new Student('Linus', 85))->getPoints(), 85);
    check('getPoints() bei 0 Punkten', fn() => (new Student('Max', 0))->getPoints(), 0);

    printSection('hasPassed() und getDescription()');
    check('49 Punkte: nicht bestanden', fn() => (new Student('A', 49))->hasPassed(), false);
    check('50 Punkte: bestanden', fn() => (new Student('B', 50))->hasPassed(), true);
    check('Beschreibung bestanden', fn() => (new Student('Linus', 85))->getDescription(), 'Linus: 85 Punkte (bestanden)');
    check('Beschreibung nicht bestanden', fn() => (new Student('Max', 40))->getDescription(), 'Max: 40 Punkte (nicht bestanden)');

    printSection('Kapselung');
    checkTrue('Eigenschaft name ist private', function (): bool {
        $class = new ReflectionClass('Student');
        return $class->hasProperty('name') && $class->getProperty('name')->isPrivate();
    });
    checkTrue('Eigenschaft points ist private und hat den Typ int', function (): bool {
        $class = new ReflectionClass('Student');
        if (!$class->hasProperty('points')) {
            return false;
        }
        $property = $class->getProperty('points');
        return $property->isPrivate() && (string) $property->getType() === 'int';
    });
    checkTrue('zwei Objekte sind unabhängig voneinander', function (): bool {
        $first = new Student('Linus', 85);
        $second = new Student('Anna', 92);
        return $first->getName() === 'Linus' && $second->getName() === 'Anna';
    });
}

// ===========================================================================
// Übung 09: Sortieren und Filtern
// ===========================================================================
if (shouldRun('09')) {
    require_once $exercisesDir . '/09-sorting-and-filtering/functions.php';

    printSection('Sortieren mit usort()');
    check('nach Punkten absteigend', fn() => array_column(sortByPointsDescending($students), 'name'), ['Anna', 'Linus', 'Sarah', 'Tom', 'Max']);
    check('nach Namen', fn() => array_column(sortByName($students), 'name'), ['Anna', 'Linus', 'Max', 'Sarah', 'Tom']);
    check('leeres Array sortieren', fn() => sortByPointsDescending([]), []);
    checkTrue('Original bleibt unverändert', function () use ($students): bool {
        $copy = $students;
        sortByPointsDescending($copy);
        sortByName($copy);
        return $copy === $students;
    });

    printSection('Filtern mit Callbacks');
    check(
        'Callback: bestanden',
        fn() => array_column(filterStudents($students, function (array $student): bool {
            return $student['points'] >= 50;
        }), 'name'),
        ['Linus', 'Anna', 'Sarah', 'Tom']
    );
    check(
        'anderer Callback: mindestens 80',
        fn() => array_column(filterStudents($students, fn(array $student): bool => $student['points'] >= 80), 'name'),
        ['Linus', 'Anna']
    );
    check(
        'Schlüssel werden neu nummeriert (0, 1, 2, …)',
        fn() => array_keys(filterStudents($students, fn(array $student): bool => $student['points'] < 70)),
        [0, 1, 2]
    );
    check('Callback, der nie zutrifft → leeres Array', fn() => filterStudents($students, fn(array $student): bool => false), []);
    check('leeres Array filtern', fn() => filterStudents([], fn(array $student): bool => true), []);

    printSection('Namen');
    check('getNames()', fn() => getNames($students), ['Linus', 'Anna', 'Max', 'Sarah', 'Tom']);
    check('getNames() bei leerem Array', fn() => getNames([]), []);
}

// ===========================================================================
// Übung 10: Unabhängige Zähler
// ===========================================================================
if (shouldRun('10')) {
    require_once $exercisesDir . '/10-independent-counters/functions.php';

    printSection('static');
    check('erster Aufruf → 1', fn() => countWithStatic(), 1);
    check('zweiter Aufruf → 2 (Wert bleibt erhalten)', fn() => countWithStatic(), 2);

    printSection('Closure-Fabrik');
    check('neuer Zähler beginnt bei 1', fn() => makeCounter()(), 1);
    check('Startwert 10 → erster Aufruf 11', fn() => makeCounter(10)(), 11);
    checkTrue('ein Zähler zählt weiter: 1, 2, 3', function (): bool {
        $counter = makeCounter();
        return [$counter(), $counter(), $counter()] === [1, 2, 3];
    });
    checkTrue('zwei Zähler sind unabhängig', function (): bool {
        $first = makeCounter();
        $second = makeCounter();
        $first();
        $first();
        return $second() === 1 && $first() === 3;
    });
    check('makeCounter() liefert eine Closure', fn() => makeCounter() instanceof Closure, true);
}

// ===========================================================================
// Übung 11: Exceptions
// ===========================================================================
if (shouldRun('11')) {
    require_once $exercisesDir . '/11-exceptions/functions.php';

    printSection('Gültige Werte');
    check('85 bleibt 85', fn() => validateExamPoints(85), 85);
    check('0 ist gültig (untere Grenze)', fn() => validateExamPoints(0), 0);
    check('100 ist gültig (obere Grenze)', fn() => validateExamPoints(100), 100);

    printSection('Ungültige Werte');
    checkThrows('-1 → InvalidArgumentException', fn() => validateExamPoints(-1), InvalidArgumentException::class);
    checkThrows('101 → InvalidArgumentException', fn() => validateExamPoints(101), InvalidArgumentException::class);
    check('Fehlermeldung', function (): string {
        try {
            validateExamPoints(120);
        } catch (InvalidArgumentException $exception) {
            return $exception->getMessage();
        }
        return 'keine Exception';
    }, 'Ungültige Punktzahl: 120. Erlaubt sind 0 bis 100.');

    printSection('describeExamPoints() fängt Fehler ab');
    check('gültig', fn() => describeExamPoints(85), 'Gültige Punktzahl: 85');
    check('0 ist gültig', fn() => describeExamPoints(0), 'Gültige Punktzahl: 0');
    check('ungültig, ohne Absturz', fn() => describeExamPoints(-5), 'Fehler: Ungültige Punktzahl: -5. Erlaubt sind 0 bis 100.');

    printSection('Bonus');
    if (class_exists('InvalidPointsException')) {
        check('InvalidPointsException erbt von InvalidArgumentException', fn() => is_subclass_of('InvalidPointsException', InvalidArgumentException::class), true);
        checkThrows('101 → InvalidPointsException', fn() => validateExamPoints(101), 'InvalidPointsException');
    } else {
        skip('Klasse InvalidPointsException existiert noch nicht');
    }
    if (function_exists('parseExamPoints')) {
        check('"85" → 85', fn() => parseExamPoints('85'), 85);
        check('"0" → 0 (strikter Vergleich!)', fn() => parseExamPoints('0'), 0);
        checkThrows('"abc" → InvalidArgumentException', fn() => parseExamPoints('abc'), InvalidArgumentException::class);
        checkThrows('"8.5" → InvalidArgumentException', fn() => parseExamPoints('8.5'), InvalidArgumentException::class);
        checkThrows('"150" → InvalidArgumentException', fn() => parseExamPoints('150'), InvalidArgumentException::class);
    } else {
        skip('Funktion parseExamPoints() existiert noch nicht');
    }
}

printSummary();
