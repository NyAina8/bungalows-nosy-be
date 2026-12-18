<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Remises;

$cas = [
    [1, 0],
    [6, 0],
    [7, 10],
    [8, 10],
    [13, 10],
    [14, 15],
    [15, 15],
    [30, 15],
];

$echecs = 0;
foreach ($cas as [$nbNuits, $attendu]) {
    $obtenu = Remises::tauxDuree($nbNuits);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC : $nbNuits nuit(s), attendu $attendu %, obtenu $obtenu %\n";
    } else {
        echo "OK : $nbNuits nuit(s), $obtenu %\n";
    }
}

echo "\n" . count($cas) . " tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
