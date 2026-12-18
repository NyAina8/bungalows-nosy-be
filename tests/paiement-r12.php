<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Paiement;

// Net hors taxe, arrivée, jour simulé, acompte attendu en ariary, description.
$cas = [
    [612000, '2027-02-04', '2026-12-18', 184000, 'TP A'],
    [1198800, '2027-02-08', '2026-12-18', 360000, 'TP B'],
    [1198800, '2027-02-08', '2026-12-18', 360000, 'TP C'],
    [861120, '2027-02-08', '2026-12-18', 259000, 'TP D'],
    [889200, '2027-02-08', '2026-12-18', 267000, 'TP D2'],
    [1350000, '2027-07-13', '2026-12-18', 405000, 'TP E'],
    [3145000, '2027-03-01', '2026-12-18', 944000, 'TP F'],
    [2340000, '2027-03-01', '2027-02-26', 2340000, 'TP G : arrivée proche'],
    [1728000, '2027-12-28', '2026-12-18', 519000, 'TP H'],
    [100000, '2027-01-16', '2027-01-10', 100000, 'Six jours : net entier'],
    [100000, '2027-01-17', '2027-01-10', 30000, 'Exactement sept jours : 30 %'],
    [100000, '2027-01-18', '2027-01-10', 30000, 'Huit jours et millier exact'],
    [100001, '2027-01-18', '2027-01-10', 31000, '30 000,3 Ar : arrondi à 31 000 sans arrondi intermédiaire'],
    [99999, '2027-01-18', '2027-01-10', 30000, '29 999,7 Ar : arrondi à 30 000'],
    [1, '2027-01-18', '2027-01-10', 1, 'Petit net : plafond à 1 Ar'],
    [999, '2027-01-18', '2027-01-10', 999, 'Petit net : plafond à 999 Ar'],
    [0, '2027-01-18', '2027-01-10', 0, 'Net nul'],
    [100000, '2027-01-10', '2027-01-10', 100000, 'Arrivée aujourd’hui : net entier'],
];

$echecs = 0;
foreach ($cas as [$net, $arrivee, $jour, $attendu, $description]) {
    $obtenu = Paiement::acompte($net, $arrivee, $jour);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $description, attendu $attendu Ar, obtenu $obtenu Ar\n";
    } else {
        echo "OK : $description, $obtenu Ar\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
