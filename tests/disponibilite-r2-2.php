<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

// La base de l'application reste intacte : schéma et données du TP en mémoire.
$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$cas = [
    [2, '2027-03-02', '2027-03-04', false, 'Vanille : séjour inclus dans la fermeture'],
    [2, '2027-02-27', '2027-03-01', true, 'Vanille : départ le jour de la fermeture'],
    [2, '2027-03-08', '2027-03-10', true, 'Vanille : arrivée le jour de la réouverture'],
    [2, '2027-02-28', '2027-03-02', false, 'Chevauchement du début de fermeture'],
    [2, '2027-03-07', '2027-03-09', false, 'Chevauchement de la fin de fermeture'],
    [2, '2027-02-28', '2027-03-09', false, 'Séjour englobant la fermeture'],
    [2, '2027-03-01', '2027-03-08', false, 'Séjour identique à la fermeture'],
    [2, '2027-02-25', '2027-02-27', true, 'Séjour entièrement avant la fermeture'],
    [2, '2027-03-10', '2027-03-12', true, 'Séjour entièrement après la fermeture'],
    [1, '2027-03-02', '2027-03-04', true, 'La fermeture de Vanille ne bloque pas Ylang'],
];

$echecs = 0;
foreach ($cas as [$bungalow, $arrivee, $depart, $attendu, $description]) {
    $obtenu = Disponibilite::estDisponible($db, $bungalow, $arrivee, $depart);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $description\n";
    } else {
        echo "OK : $description — " . ($obtenu ? 'accepté' : 'refusé') . "\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
