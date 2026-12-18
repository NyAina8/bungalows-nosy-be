<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    public static function calculer(
        PDO $db,
        array $demande,
        string $jour
    ): array {
        $requete = $db->prepare(
            'SELECT prix_base FROM bungalow WHERE id = :id'
        );

        $requete->execute([
            'id' => $demande['id_bungalow']
        ]);

        $prixBase = (int) $requete->fetchColumn();

        $arrivee = $demande['arrivee'];
        $depart = $demande['depart'];

        $detail = Tarification::detailNuits(
            $prixBase, $arrivee, $depart
        );

        $nbNuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));

        $hauteSaison = false;

        foreach ($detail as [$date, $prix]) {
            if (Tarification::pourcentageSaison($date) === 150) {
                $hauteSaison = true;
                break;
            }
        }

        $tauxDuree = Remises::tauxDuree($nbNuits);

        $tauxFidelite = Remises::tauxFidelite(
            $db,
            $demande['email'],
            $jour,
            $hauteSaison
        );

        $remise = Remises::choisir(
            $tauxDuree,
            $tauxFidelite,
            $sousTotal
        );

        $net = $sousTotal - $remise['montant'];

        $taxe = Paiement::taxeSejour(
            $demande['adultes'],
            $nbNuits
        );

        $total = $net + $taxe;

        $acompte = Paiement::acompte(
            $net, $arrivee, $jour
        );

        return [
            'nbNuits' => $nbNuits,
            'detail' => $detail,
            'sousTotal' => $sousTotal,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte
        ];
    }
}