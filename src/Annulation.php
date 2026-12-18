<?php

namespace Bungalows;

final class Annulation
{
    public static function tauxPenalite(int $joursAvant): int
    {
        if ($joursAvant >= 14) {
            return 0;
        }

        if ($joursAvant >= 7) {
            return 30;
        }

        if ($joursAvant >= 2) {
            return 70;
        }

        return 100;
    }

    public static function calculer(
        int $net,
        int $verse,
        string $arrivee,
        string $jour
    ): array {
        $joursAvant = Dates::ecartJours($jour, $arrivee);
        $taux = self::tauxPenalite($joursAvant);

        $penalite = intdiv($net * $taux + 50, 100);

        return [
            'taux' => $taux,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse)
        ];
    }
}