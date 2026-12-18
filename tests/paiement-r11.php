<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Paiement;

// Adultes, nuits, taxe attendue en ariary, description.
$cas = [
    [1, 1, 2000, 'Un adulte, une nuit'],
    [2, 3, 12000, 'TP A : deux adultes, trois nuits'],
    [2, 6, 24000, 'Six nuits : avant le plafond'],
    [2, 7, 28000, 'TP B/C : sept nuits'],
    [2, 8, 28000, 'Huit nuits : plafond de sept nuits'],
    [2, 14, 28000, 'TP F : quatorze nuits, taxe plafonnée'],
    [2, 30, 28000, 'Trente nuits : plafond conservé'],
    [3, 5, 30000, 'TP D : trois adultes, cinq nuits'],
    [2, 5, 20000, 'TP D2 : deux adultes, cinq nuits'],
    [1, 7, 14000, 'Un adulte, sept nuits'],
];

$echecs = 0;
foreach ($cas as [$adultes, $nbNuits, $attendu, $description]) {
    $obtenu = Paiement::taxeSejour($adultes, $nbNuits);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $description, attendu $attendu Ar, obtenu $obtenu Ar\n";
    } else {
        echo "OK : $description, $obtenu Ar\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
