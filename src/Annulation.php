<?php

namespace Bungalows;

final class Annulation
{
    public static function tauxPenalite(
        int $joursAvant,
        bool $hauteSaison = false
    ): int {
        $coefficient = $hauteSaison ? 2 : 1;

        if ($joursAvant >= 14 * $coefficient) {
            return 0;
        }

        if ($joursAvant >= 7 * $coefficient) {
            return 30;
        }

        if ($joursAvant >= 2 * $coefficient) {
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
        $hauteSaison = Tarification::pourcentageSaison($arrivee) === 150;
        $taux = self::tauxPenalite($joursAvant, $hauteSaison);

        $penalite = intdiv($net * $taux + 50, 100);

        return [
            'taux' => $taux,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse)
        ];
    }
}