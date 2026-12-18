<?php
declare(strict_types=1);

namespace Bungalows;
use PDO;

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

    public static function validerCapacite(
        int $adultes,
        int $enfants,
        int $capacite
    ): array {
        $places = $adultes + intdiv($enfants + 1, 2);

        if ($places > $capacite) {
            return ['La capacité du bungalow est dépassée.'];
        }

        return [];
    }

    public static function validerSejour(
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants
    ): array {
        $erreurs = [];

        if (Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = "Le séjour ne peut pas dépasser 30 nuits.";
        }

        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        if ($enfants < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }

        return $erreurs;
    }

    public static function validerDemande(
        PDO $db,
        array $demande,
        string $jour
    ): array {
        $erreurs = self::validerDates(
            $demande['arrivee'],
            $demande['depart'],
            $jour
        );

        if (!empty($erreurs)) {
            return $erreurs;
        }

        $requete = $db->prepare(
            'SELECT * FROM bungalow WHERE id = :id'
        );

        $requete->execute([
            'id' => $demande['id_bungalow']
        ]);

        $bungalow = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$bungalow) {
            return ['Bungalow inconnu.'];
        }

        $erreurs = array_merge(
            self::validerSejour(
                $demande['arrivee'],
                $demande['depart'],
                $demande['adultes'],
                $demande['enfants']
            ),
            self::validerCapacite(
                $demande['adultes'],
                $demande['enfants'],
                (int) $bungalow['capacite']
            )
        );

        if (!empty($erreurs)) {
            return $erreurs;
        }

        $minimum = Tarification::minimumNuits(
            $demande['arrivee'],
            $demande['depart']
        );

        $nbNuits = Dates::ecartJours(
            $demande['arrivee'],
            $demande['depart']
        );

        if ($nbNuits < $minimum) {
            $erreurs[] = "Le séjour doit durer au moins $minimum nuits.";
        }

        if (!Disponibilite::estDisponible(
            $db,
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart']
        )) {
            $erreurs[] = 'Le bungalow est indisponible pour cette période.';
        }

        return $erreurs;
    }
}