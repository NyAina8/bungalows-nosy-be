<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;

final class Reservation
{
    /**
     * La connexion fournie doit être hors transaction et lever les erreurs PDO.
     * @return array{erreurs: list<string>, id: ?int}
     */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        $transactionOuverte = false;

        try {
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $erreurs = Validation::validerDemande($db, $demande, $jour);
            if ($erreurs !== []) {
                return ['erreurs' => $erreurs, 'id' => null];
            }

            $devis = Devis::calculer($db, $demande, $jour);
            $requete = $db->prepare(
                "INSERT INTO reservation
                 (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                  statut, net, taxe, verse, cree_le)
                 VALUES
                 (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                  'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $requete->execute([
                'id_bungalow' => $demande['id_bungalow'],
                'nom_client' => $demande['nom_client'],
                'email' => $demande['email'],
                'arrivee' => $demande['arrivee'],
                'depart' => $demande['depart'],
                'adultes' => $demande['adultes'],
                'enfants' => $demande['enfants'],
                'net' => $devis['net'],
                'taxe' => $devis['taxe'],
                'verse' => $devis['acompte'],
                'cree_le' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            $transactionOuverte = false;

            return ['erreurs' => [], 'id' => $id];
        } catch (PDOException $erreur) {
            // SQLite : SQLITE_BUSY (5) ou SQLITE_LOCKED (6).
            $codeSqlite = (int) ($erreur->errorInfo[1] ?? 0) & 0xff;
            if (in_array($codeSqlite, [5, 6], true)) {
                return [
                    'erreurs' => ['Une réservation est en cours. Veuillez réessayer.'],
                    'id' => null,
                ];
            }

            throw $erreur;
        } finally {
            // Exécuté aussi lors d'un refus ou d'une exception de calcul/insertion.
            if ($transactionOuverte) {
                try {
                    $db->exec('ROLLBACK');
                } catch (PDOException $nettoyage) {
                    // RAISE(ROLLBACK) peut avoir déjà annulé la transaction SQLite.
                    // Seule cette absence de transaction est sans effet à nettoyer.
                    if (($nettoyage->errorInfo[1] ?? null) !== 1
                        || ($nettoyage->errorInfo[2] ?? null) !== 'cannot rollback - no transaction is active') {
                        throw $nettoyage;
                    }
                }
            }
        }
    }
}
