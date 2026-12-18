<?php

namespace Bungalows;
use PDO;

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


    public static function annuler(
        PDO $db,
        int $id,
        string $jour
    ): array {
        if (Dates::lire($jour) === null) {
            return ['type' => 'erreur', 'texte' => 'Date invalide.'];
        }

        $requete = $db->prepare(
            'SELECT * FROM reservation WHERE id = :id'
        );
        $requete->execute(['id' => $id]);

        $reservation = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$reservation) {
            return [
                'type' => 'erreur',
                'texte' => 'Réservation inconnue.'
            ];
        }

        if ($reservation['statut'] === 'ANNULEE') {
            return [
                'type' => 'erreur',
                'texte' => 'Réservation déjà annulée.'
            ];
        }

        if ($jour >= $reservation['depart']) {
            return [
                'type' => 'erreur',
                'texte' => 'Impossible d’annuler un séjour terminé.'
            ];
        }

        $calcul = self::calculer(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            $reservation['arrivee'],
            $jour
        );

        $requete = $db->prepare(
            "UPDATE reservation
            SET statut = 'ANNULEE',
                penalite = :penalite,
                remboursement = :remboursement,
                annulee_le = :jour
            WHERE id = :id AND statut = 'CONFIRMEE'"
        );

        $requete->execute([
            'penalite' => $calcul['penalite'],
            'remboursement' => $calcul['remboursement'],
            'jour' => $jour,
            'id' => $id
        ]);

        if ($requete->rowCount() !== 1) {
            return [
                'type' => 'erreur',
                'texte' => 'La réservation ne peut plus être annulée.'
            ];
        }

        return [
            'type' => 'ok',
            'texte' => 'Réservation annulée. '
                . 'Pénalité : ' . $calcul['penalite'] . ' Ar. '
                . 'Remboursement : ' . $calcul['remboursement'] . ' Ar. '
                . 'Reste à payer : ' . $calcul['reste_du'] . ' Ar.'
        ];
    }
}