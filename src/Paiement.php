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

    /** R12 : acompte en ariary, pour un net hors taxe et des dates déjà validées. */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        $arrondi = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($arrondi, $net);
    }
}
