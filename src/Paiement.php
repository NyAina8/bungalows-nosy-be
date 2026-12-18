<?php
declare(strict_types=1);

namespace Bungalows;

final class Paiement
{
    /** R11 : taxe en ariary, sur les sept premières nuits uniquement. */
    public static function taxeSejour(int $adultes, int $nbNuits): int
    {
        return 2000 * $adultes * min($nbNuits, 7);
    }
}
