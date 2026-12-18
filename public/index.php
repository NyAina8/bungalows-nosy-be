<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Devis;
use Bungalows\Annulation;
use Bungalows\Reservation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::route('POST /devis', function () {
    $db = Base::ouvrir();
    $saisie = demande();
    $jour = jourDuFormulaire();

    $erreurs = Validation::validerDemande(
        $db, $saisie, $jour
    );

    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => [],
        'detail' => [],
        'reservable' => false
    ];

    if (empty($erreurs)) {
        $devis = Devis::calculer($db, $saisie, $jour);

        $resultat['lignes'] = [
            ['Nombre de nuits', (string) $devis['nbNuits']],
            ['Sous-total', $devis['sousTotal']],
            ['Type de remise', $devis['remise']['type']],
            ['Taux de remise', $devis['remise']['taux'] . ' %'],
            ['Montant de la remise', $devis['remise']['montant']],
            ['Net hors taxe', $devis['net']],
            ['Taxe de séjour (sur place)', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte', $devis['acompte']]
        ];

        $resultat['detail'] = $devis['detail'];
        $resultat['reservable'] = true;
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $resultat
    ]);
});

Flight::route('POST /reserver', function () {
    $saisie = demande();
    $jour = jourDuFormulaire();

    try {
        $reservation = Reservation::reserver(Base::ouvrir(), $saisie, $jour);
    } catch (Throwable $erreur) {
        error_log((string) $erreur);
        $reservation = [
            'erreurs' => ['La réservation a échoué. Veuillez réessayer.'],
            'id' => null,
        ];
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'message' => $reservation['erreurs'] === []
            ? ['type' => 'ok', 'texte' => 'Réservation confirmée n° ' . $reservation['id'] . '.']
            : null,
        'resultat' => [
            'erreurs' => $reservation['erreurs'],
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ],
    ]);
});

Flight::route('POST /annuler/@id', function ($id) {
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();

    $message = Annulation::annuler(
        $db,
        (int) $id,
        $jour
    );

    page([
        'jour' => $jour,
        'message' => $message
    ]);
});


Flight::start();
