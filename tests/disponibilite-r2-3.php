<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

// Identifiants explicites pour vérifier l'exclusion sans dépendre de seed.sql.
$db = Base::enMemoire();
$db->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES
    (1, 'Test', 2, 120000), (2, 'Autre', 4, 180000)");
$db->exec("INSERT INTO reservation
    (id, id_bungalow, nom_client, email, arrivee, depart, adultes, net, taxe, verse, cree_le)
    VALUES
    (1, 1, 'Client fictif', 'test@exemple.mg', '2027-01-10', '2027-01-14', 2, 0, 0, 0, '2026-12-18'),
    (2, 1, 'Autre client', 'autre@exemple.mg', '2027-01-14', '2027-01-16', 2, 0, 0, 0, '2026-12-18')");
// La fermeture et la réservation à ignorer ont volontairement le même id.
$db->exec("INSERT INTO fermeture (id, id_bungalow, debut, fin)
    VALUES (1, 1, '2027-03-01', '2027-03-08')");

$cas = [
    [null, '2027-01-10', '2027-01-14', false, 'Sans exclusion : réservation bloquante'],
    [1, '2027-01-10', '2027-01-14', true, 'Réservation concernée ignorée : libre'],
    [2, '2027-01-10', '2027-01-14', false, 'Autre identifiant ignoré : toujours occupé'],
    [999, '2027-01-10', '2027-01-14', false, 'Identifiant inconnu : toujours occupé'],
    [1, '2027-01-13', '2027-01-15', false, 'Une autre réservation reste bloquante'],
    [1, '2027-03-02', '2027-03-04', false, 'Fermeture bloquante malgré le même id ignoré'],
    [1, '2027-02-27', '2027-03-01', true, 'Départ au début de fermeture : libre'],
    [1, '2027-03-08', '2027-03-10', true, 'Arrivée à la réouverture : libre'],
];

$echecs = 0;
foreach ($cas as [$idIgnore, $arrivee, $depart, $attendu, $description]) {
    $obtenu = Disponibilite::estDisponible($db, 1, $arrivee, $depart, $idIgnore);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $description\n";
    } else {
        echo "OK : $description\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
