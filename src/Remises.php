<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{
    /** R8 : taux de remise en pourcentage selon le nombre de nuits. */
    public static function tauxDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }

        if ($nbNuits >= 7) {
            return 10;
        }

        return 0;
    }
}
