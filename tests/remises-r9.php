<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Remises;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$cas = [
    ['rakoto@exemple.mg', '2026-12-18', false, 5, 'TP : Rakoto, deux séjours terminés'],
    ['faly@exemple.mg', '2026-12-18', false, 8, 'TP : Faly, cinq séjours terminés'],
    ['inconnu@exemple.mg', '2026-12-18', false, 0, 'Client inconnu'],
    ['RAKOTO@EXEMPLE.MG', '2026-12-18', false, 5, 'Majuscules ignorées'],
    ['  rakoto@exemple.mg  ', '2026-12-18', false, 5, 'Espaces autour ignorés'],
    ['faly@exemple.mg', '2026-12-18', true, 0, 'Haute saison : aucune remise de fidélité'],
];

$inserer = $db->prepare(
    "INSERT INTO reservation
     (id_bungalow, nom_client, email, arrivee, depart, adultes, statut, net, taxe, verse, cree_le)
     VALUES (2, 'Client fictif', :email, :arrivee, :depart, 2, :statut, 0, 0, 0, '2026-01-01')"
);

// Chaque adresse possède exactement le nombre indiqué de séjours terminés.
foreach ([0, 1, 2, 4, 5, 6] as $nombre) {
    $email = "client$nombre@exemple.mg";
    for ($i = 0; $i < $nombre; $i++) {
        $inserer->execute([
            'email' => $email,
            'arrivee' => '2026-02-01',
            'depart' => '2026-02-02',
            'statut' => 'CONFIRMEE',
        ]);
    }
    $attendu = $nombre >= 5 ? 8 : ($nombre >= 2 ? 5 : 0);
    $cas[] = [$email, '2026-12-18', false, $attendu, "Seuil : $nombre séjour(s) terminé(s)"];
}

// Une adresse stockée avec espaces et majuscules doit aussi être reconnue.
foreach (['2026-12-17', '2026-12-18'] as $depart) {
    $inserer->execute([
        'email' => '  LIMITE@EXEMPLE.MG  ',
        'arrivee' => '2026-12-16',
        'depart' => $depart,
        'statut' => 'CONFIRMEE',
    ]);
}
$cas[] = ['limite@exemple.mg', '2026-12-18', false, 5, 'Adresse normalisée en base et départ aujourd’hui inclus'];
$cas[] = ['limite@exemple.mg', '2026-12-17', false, 0, 'Date simulée : un seul séjour terminé la veille'];

// Un séjour terminé, un annulé et un séjour en cours ne donnent pas droit à 5 %.
foreach ([
    ['2026-02-01', '2026-02-02', 'CONFIRMEE'],
    ['2026-03-01', '2026-03-02', 'ANNULEE'],
    ['2026-12-17', '2026-12-19', 'CONFIRMEE'],
    ['2027-02-01', '2027-02-02', 'CONFIRMEE'],
] as [$arrivee, $depart, $statut]) {
    $inserer->execute([
        'email' => 'filtre@exemple.mg',
        'arrivee' => $arrivee,
        'depart' => $depart,
        'statut' => $statut,
    ]);
}
$cas[] = ['filtre@exemple.mg', '2026-12-18', false, 0, 'Séjours annulés, en cours et futurs exclus'];

$echecs = 0;
foreach ($cas as [$email, $jour, $hauteSaison, $attendu, $description]) {
    $obtenu = Remises::tauxFidelite($db, $email, $jour, $hauteSaison);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $description, attendu $attendu %, obtenu $obtenu %\n";
    } else {
        echo "OK : $description, $obtenu %\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
