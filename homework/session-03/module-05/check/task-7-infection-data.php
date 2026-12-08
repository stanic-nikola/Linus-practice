<?php
/*
 * Probeklausur Modul 5, Aufgabe 7: Klasse implementieren
 *
 * Schritt 2: Übertrage zuerst deine Papierlösung UNVERÄNDERT, committe sie
 * (siehe README) und teste erst dann.
 *
 * Ausführen (im Ordner homework/session-03):
 *   php module-05/check/task-7-infection-data.php
 * Test:
 *   php module-05/tests/run-tests.php 7
 */

class InfektionsDaten
{
    // (I)


    public function addData(string $region, string $datum, int $neuinfiziert, int $genesen, int $verstorben): int
    {
        // (II)

    }

    public function getDataById(int $id): ?array
    {
        // (III)

    }

    public function getDataByRegionAndDate(string $region, string $datum): ?array
    {
        // (IV)

    }
}

$infektionsdaten = new InfektionsDaten();
$id = $infektionsdaten->addData("juelich", "11.01.2021", 305, 99, 5);   // $id ist 1
print_r($infektionsdaten->getDataByRegionAndDate("juelich", "11.01.2021"));
