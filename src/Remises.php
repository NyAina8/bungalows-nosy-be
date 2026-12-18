<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remises
{
    /** R8 : taux de remise en pourcentage selon le nombre de nuits. */
    public static function tauxDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }

        if ($nbNuits >= 7) {
            return 10;
        }

        return 0;
    }

    /** R9 : seuls les séjours confirmés et terminés comptent, hors haute saison. */
    public static function tauxFidelite(
        PDO $db,
        string $email,
        string $jour,
        bool $hauteSaison
    ): int {
        if ($hauteSaison) {
            return 0;
        }

        $requete = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE LOWER(TRIM(email)) = :email
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );
        $requete->execute([
            'email' => strtolower(trim($email)),
            'jour' => $jour,
        ]);
        $nbSejours = (int) $requete->fetchColumn();

        if ($nbSejours >= 5) {
            return 8;
        }

        if ($nbSejours >= 2) {
            return 5;
        }

        return 0;
    }

    /**
     * R10 : retient une seule remise, avec priorité à la durée en cas d'égalité.
     * @return array{type: string, taux: int, montant: int}
     */
    public static function choisir(int $tauxDuree, int $tauxFidelite, int $sousTotal): array
    {
        if ($tauxDuree === 0 && $tauxFidelite === 0) {
            return ['type' => 'aucune', 'taux' => 0, 'montant' => 0];
        }

        $dureeRetenue = $tauxDuree >= $tauxFidelite;
        $taux = $dureeRetenue ? $tauxDuree : $tauxFidelite;

        return [
            'type' => $dureeRetenue ? 'longue durée' : 'fidélité',
            'taux' => $taux,
            'montant' => intdiv($sousTotal * $taux + 50, 100),
        ];
    }
}
