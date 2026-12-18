<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    public static function validerDates(
        string $arrivee,
        string $depart,
        string $jour
    ): array {
        if (
            Dates::lire($arrivee) === null ||
            Dates::lire($depart) === null ||
            Dates::lire($jour) === null
        ) {
            return ['Date invalide.'];
        }

        $erreurs = [];

        if ($arrivee < $jour) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }

        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être après l'arrivée.";
        }

        return $erreurs;
    }
}