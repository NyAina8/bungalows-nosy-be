<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarification
{
    public static function pourcentageSaison(string $date): int
    {
        $moisJour = substr($date, 5, 5);

        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15') ||
            $moisJour >= '12-15' ||
            $moisJour <= '01-05'
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14') ||
            ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }
}