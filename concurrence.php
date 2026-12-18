<?php
declare(strict_types=1);

// Lancer depuis le projet : php concurrence.php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Devis;
use Bungalows\Reservation;
use Bungalows\Validation;

function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "OK : $message\n";
}

/** Lecture seule des empreintes : ne crée ni n'ouvre la base principale via PDO. */
function empreintesBasePrincipale(): array
{
    $empreintes = [];
    foreach (['', '-journal', '-wal', '-shm'] as $suffixe) {
        $chemin = __DIR__ . '/data/bungalows.sqlite' . $suffixe;
        $empreintes[$suffixe] = is_file($chemin) ? hash_file('sha256', $chemin) : null;
    }
    return $empreintes;
}

/** Insertion volontairement sans verrou propre, pour montrer l'entrelacement. */
function insererDemonstration(PDO $db, array $demande, string $jour): void
{
    $devis = Devis::calculer($db, $demande, $jour);
    $requete = $db->prepare(
        "INSERT INTO reservation
         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
          statut, net, taxe, verse, cree_le)
         VALUES (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes,
                 :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
    );
    $requete->execute($demande + [
        'net' => $devis['net'],
        'taxe' => $devis['taxe'],
        'verse' => $devis['acompte'],
        'cree_le' => $jour,
    ]);
}

function nombreReservations(PDO $db, array $demande): int
{
    $requete = $db->prepare(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = :bungalow AND arrivee = :arrivee
           AND depart = :depart AND statut = 'CONFIRMEE'"
    );
    $requete->execute([
        'bungalow' => $demande['id_bungalow'],
        'arrivee' => $demande['arrivee'],
        'depart' => $demande['depart'],
    ]);
    return (int) $requete->fetchColumn();
}

$avant = empreintesBasePrincipale();
$cheminTemporaire = null;
$a = $b = null;
$transactionA = false;
$codeSortie = 0;

try {
    $cheminTemporaire = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
    if ($cheminTemporaire === false) {
        throw new RuntimeException('Impossible de créer la base temporaire.');
    }

    // Deux connexions distinctes vers le même fichier temporaire, jamais Base::ouvrir().
    $a = new PDO('sqlite:' . $cheminTemporaire);
    $b = new PDO('sqlite:' . $cheminTemporaire);
    foreach ([$a, $b] as $connexion) {
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $connexion->exec('PRAGMA foreign_keys = ON');
        // Échec immédiat pour rendre le verrou visible sans attendre le timeout PDO.
        $connexion->exec('PRAGMA busy_timeout = 0');
    }
    unset($connexion);
    $a->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $a->exec(file_get_contents(__DIR__ . '/seed.sql'));

    $jour = '2026-12-18';
    $demande = [
        'id_bungalow' => 2,
        'nom_client' => 'Client fictif de démonstration',
        'email' => 'demo@exemple.mg',
        'arrivee' => '2027-04-10',
        'depart' => '2027-04-13',
        'adultes' => 2,
        'enfants' => 0,
    ];

    echo "1. Sans protection : A vérifie, B vérifie, A insère, B insère.\n";
    // Entrelacement déterministe : les deux contrôles précèdent les deux écritures.
    verifier(Validation::validerDemande($a, $demande, $jour) === [], 'A trouve le séjour disponible');
    verifier(Validation::validerDemande($b, $demande, $jour) === [], 'B trouve aussi le séjour disponible');
    insererDemonstration($a, $demande, $jour);
    insererDemonstration($b, $demande, $jour);
    verifier(nombreReservations($a, $demande) === 2, 'Deux réservations confirmées identiques sans protection');

    // Autres dates libres : aucune suppression n'est nécessaire entre les scénarios.
    $demande['arrivee'] = '2027-04-20';
    $demande['depart'] = '2027-04-23';
    echo "\n2. Avec BEGIN IMMEDIATE : A garde sa transaction ouverte.\n";
    // On suspend explicitement le même déroulement que R15 avant COMMIT,
    // pour appeler la véritable méthode de réservation sur B pendant le verrou.
    $a->exec('BEGIN IMMEDIATE');
    $transactionA = true;
    verifier(Validation::validerDemande($a, $demande, $jour) === [], 'A valide sous verrou');
    insererDemonstration($a, $demande, $jour);
    $seconde = Reservation::reserver($b, $demande, $jour);
    verifier($seconde === [
        'erreurs' => ['Une réservation est en cours. Veuillez réessayer.'],
        'id' => null,
    ], 'La méthode R15 refuse B pendant le verrou de A');
    verifier(nombreReservations($b, $demande) === 0, 'B ne voit aucune insertion validée et n’a rien ajouté');
    $a->exec('COMMIT');
    $transactionA = false;

    echo "\n3. Après le COMMIT de A, B retente sa réservation.\n";
    $seconde = Reservation::reserver($b, $demande, $jour);
    verifier($seconde === [
        'erreurs' => ['Le bungalow est indisponible pour cette période.'],
        'id' => null,
    ], 'B est refusée après le nouveau contrôle de disponibilité');
    verifier(nombreReservations($b, $demande) === 1, 'Une seule réservation confirmée avec protection');
    $b->exec('BEGIN IMMEDIATE');
    $b->exec('ROLLBACK');
    verifier(true, 'La connexion B reste réutilisable après les deux refus');
} catch (Throwable $erreur) {
    $codeSortie = 1;
    fwrite(STDERR, 'ECHEC : ' . $erreur->getMessage() . "\n");
} finally {
    if ($transactionA && $a !== null) {
        try {
            $a->exec('ROLLBACK');
        } catch (Throwable $erreur) {
            $codeSortie = 1;
            fwrite(STDERR, 'ECHEC du nettoyage transactionnel : ' . $erreur->getMessage() . "\n");
        }
    }
    $a = $b = null;
    if (is_string($cheminTemporaire)) {
        foreach (['', '-journal', '-wal', '-shm'] as $suffixe) {
            $fichier = $cheminTemporaire . $suffixe;
            if (is_file($fichier) && !unlink($fichier)) {
                $codeSortie = 1;
                fwrite(STDERR, "ECHEC : suppression du fichier temporaire.\n");
            }
        }
    }
    if (empreintesBasePrincipale() !== $avant) {
        $codeSortie = 1;
        fwrite(STDERR, "ECHEC : la base principale ou ses fichiers annexes ont changé.\n");
    } else {
        echo "\nOK : base principale inchangée (empreintes SHA-256 et présence des fichiers).\n";
    }
}

if ($codeSortie === 0) {
    echo "Démonstration réussie ; base temporaire supprimée.\n";
}
exit($codeSortie);
