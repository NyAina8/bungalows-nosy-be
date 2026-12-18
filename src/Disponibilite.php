<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /**
     * Vérifie les réservations confirmées et les fermetures,
     * pour un bungalow et des dates déjà validés.
     * L'arrivée est incluse et le départ est exclu.
     * L'identifiant optionnel exclut uniquement une réservation, jamais une fermeture.
     */
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool {
        $requete = $db->prepare(
            "SELECT COUNT(*) FROM (
                 SELECT id_bungalow, arrivee, depart
                 FROM reservation
                 WHERE statut = 'CONFIRMEE'
                   AND (:id_a_ignorer IS NULL OR id <> :id_a_ignorer)
                 UNION ALL
                 SELECT id_bungalow, debut AS arrivee, fin AS depart
                 FROM fermeture
             ) AS periodes
             WHERE id_bungalow = :id_bungalow
               AND arrivee < :depart
               AND depart > :arrivee"
        );
        $requete->execute([
            'id_bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
            'id_a_ignorer' => $idReservationIgnoree,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }
}
