<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /**
     * Vérifie les réservations confirmées, pour un bungalow et des dates déjà validés.
     * L'arrivée est incluse et le départ est exclu.
     */
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart
    ): bool {
        $requete = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE id_bungalow = :id_bungalow
               AND statut = 'CONFIRMEE'
               AND arrivee < :depart
               AND depart > :arrivee"
        );
        $requete->execute([
            'id_bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }
}
