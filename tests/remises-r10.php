<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Remises;

// Taux durée, taux fidélité, sous-total, résultat attendu, description.
$cas = [
    [0, 0, 612000, ['type' => 'aucune', 'taux' => 0, 'montant' => 0], 'TP A : aucune remise'],
    [10, 0, 1332000, ['type' => 'longue durée', 'taux' => 10, 'montant' => 133200], 'TP B : durée seule'],
    [10, 8, 1332000, ['type' => 'longue durée', 'taux' => 10, 'montant' => 133200], 'TP C : durée supérieure, sans cumul'],
    [0, 8, 936000, ['type' => 'fidélité', 'taux' => 8, 'montant' => 74880], 'TP D : fidélité à 8 %'],
    [0, 5, 936000, ['type' => 'fidélité', 'taux' => 5, 'montant' => 46800], 'TP D2 : fidélité à 5 %'],
    [15, 8, 3700000, ['type' => 'longue durée', 'taux' => 15, 'montant' => 555000], 'TP F : durée à 15 %'],
    [5, 8, 1000, ['type' => 'fidélité', 'taux' => 8, 'montant' => 80], 'Fidélité supérieure, sans cumul'],
    [5, 5, 1000, ['type' => 'longue durée', 'taux' => 5, 'montant' => 50], 'Égalité : priorité à la durée'],
    [10, 0, 104, ['type' => 'longue durée', 'taux' => 10, 'montant' => 10], 'Arrondi de 10,4 vers 10'],
    [10, 0, 105, ['type' => 'longue durée', 'taux' => 10, 'montant' => 11], 'Arrondi de 10,5 vers 11'],
    [0, 8, 107, ['type' => 'fidélité', 'taux' => 8, 'montant' => 9], 'Arrondi de 8,56 vers 9'],
    [15, 8, 0, ['type' => 'longue durée', 'taux' => 15, 'montant' => 0], 'Sous-total nul'],
];

$echecs = 0;
foreach ($cas as [$tauxDuree, $tauxFidelite, $sousTotal, $attendu, $description]) {
    $obtenu = Remises::choisir($tauxDuree, $tauxFidelite, $sousTotal);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $description\n";
        echo 'Attendu : ' . json_encode($attendu, JSON_UNESCAPED_UNICODE) . "\n";
        echo 'Obtenu : ' . json_encode($obtenu, JSON_UNESCAPED_UNICODE) . "\n";
    } else {
        echo "OK : $description\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
