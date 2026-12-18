<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

$nombre = 0;
$echecs = 0;

function verifier(PDO $db, int $bungalow, string $arrivee, string $depart, bool $attendu, string $cas): void
{
    global $nombre, $echecs;

    $nombre++;
    $obtenu = Disponibilite::estDisponible($db, $bungalow, $arrivee, $depart);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $cas (attendu : " . ($attendu ? 'libre' : 'occupé') . ")\n";
        return;
    }

    echo "OK : $cas\n";
}

// Base isolée : une seule réservation confirmée du 10 au 14 janvier.
$db = Base::enMemoire();
$db->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES
    (1, 'Test', 2, 120000), (2, 'Autre', 4, 180000)");
$db->exec("INSERT INTO reservation
    (id_bungalow, nom_client, email, arrivee, depart, adultes, statut, net, taxe, verse, cree_le)
    VALUES (1, 'Client fictif', 'test@exemple.mg', '2027-01-10', '2027-01-14',
            2, 'CONFIRMEE', 480000, 16000, 144000, '2026-12-18')");

verifier($db, 1, '2027-01-14', '2027-01-16', true, 'Arrivée le jour du départ');
verifier($db, 1, '2027-01-13', '2027-01-15', false, 'Chevauchement à droite');
verifier($db, 1, '2027-01-09', '2027-01-11', false, 'Chevauchement à gauche');
verifier($db, 1, '2027-01-11', '2027-01-13', false, 'Demande incluse dans la réservation');
verifier($db, 1, '2027-01-09', '2027-01-15', false, 'Demande englobant la réservation');
verifier($db, 1, '2027-01-10', '2027-01-14', false, 'Séjours identiques');
verifier($db, 1, '2027-01-08', '2027-01-10', true, 'Départ le jour de l’arrivée existante');
verifier($db, 1, '2027-01-01', '2027-01-03', true, 'Séjour entièrement avant');
verifier($db, 1, '2027-01-20', '2027-01-22', true, 'Séjour entièrement après');
verifier($db, 2, '2027-01-10', '2027-01-14', true, 'Autre bungalow aux mêmes dates');

$db->exec("UPDATE reservation SET statut = 'ANNULEE'");
verifier($db, 1, '2027-01-10', '2027-01-14', true, 'Réservation annulée non bloquante');

$db->exec('DELETE FROM reservation');
verifier($db, 1, '2027-01-10', '2027-01-14', true, 'Aucune réservation');

// Jeux d’essai du TP, sans toucher au fichier SQLite de l’application.
$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
verifier($db, 1, '2027-01-14', '2027-01-16', false, 'TP : séjour de Rasoa occupé');
verifier($db, 1, '2027-01-13', '2027-01-15', false, 'TP : chevauchement de deux réservations');
verifier($db, 1, '2027-01-12', '2027-01-16', false, 'TP : séjour du 12 au 16 occupé');
verifier($db, 1, '2027-01-16', '2027-01-18', true, 'TP : Ylang libre à partir du 16');
verifier($db, 2, '2027-01-14', '2027-01-16', true, 'TP : Vanille libre aux mêmes dates');

echo "\n$nombre tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
