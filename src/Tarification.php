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

    public static function pourcentageWeekend(string $date): int
    {
        $jour = (int) Dates::lire($date)->format('N');

        return in_array($jour, [5, 6], true) ? 120 : 100;
    }

    public static function prixNuit(int $prixBase, string $date): int
    {
        return intdiv(
            $prixBase
            * self::pourcentageSaison($date)
            * self::pourcentageWeekend($date)
            + 5000,
            10000
        );
    }

    public static function detailNuits(
        int $prixBase,
        string $arrivee,
        string $depart
    ): array {
        $detail = [];

        foreach (Dates::nuits($arrivee, $depart) as $date) {
            $detail[] = [$date, self::prixNuit($prixBase, $date)];
        }

        return $detail;
    }
}