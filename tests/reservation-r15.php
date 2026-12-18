<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Remises;
use Bungalows\Reservation;

function baseTest(): PDO
{
    $db = Base::enMemoire();
    $db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
    return $db;
}

function demandeTest(array $changements = []): array
{
    return array_replace([
        'id_bungalow' => 2,
        'nom_client' => "Client d'essai",
        'email' => 'test@exemple.mg',
        'arrivee' => '2027-02-04',
        'depart' => '2027-02-07',
        'adultes' => 2,
        'enfants' => 0,
    ], $changements);
}

function egal($obtenu, $attendu): void
{
    if ($obtenu !== $attendu) {
        throw new RuntimeException('Attendu : ' . var_export($attendu, true)
            . ' ; obtenu : ' . var_export($obtenu, true));
    }
}

function transactionFermee(PDO $db): void
{
    // Une nouvelle transaction doit être possible après chaque sortie.
    $db->exec('BEGIN IMMEDIATE');
    $db->exec('ROLLBACK');
}

$nombre = 0;
$echecs = 0;
function tester(string $cas, callable $verification): void
{
    global $nombre, $echecs;
    $nombre++;
    try {
        $verification();
        echo "OK : $cas\n";
    } catch (Throwable $erreur) {
        $echecs++;
        echo "ECHEC : $cas — " . $erreur->getMessage() . "\n";
    }
}

// Neuf scénarios du TP : montants attendus indépendants du calcul testé.
$scenarios = [
    ['A', 2, '2027-02-04', '2027-02-07', 'inconnu@exemple.mg', 2, 0, '2026-12-18', 612000, 12000, 184000],
    ['B', 2, '2027-02-08', '2027-02-15', 'inconnu@exemple.mg', 2, 0, '2026-12-18', 1198800, 28000, 360000],
    ['C', 2, '2027-02-08', '2027-02-15', 'faly@exemple.mg', 2, 0, '2026-12-18', 1198800, 28000, 360000],
    ['D', 2, '2027-02-08', '2027-02-13', 'faly@exemple.mg', 3, 1, '2026-12-18', 861120, 30000, 259000],
    ['D2', 2, '2027-02-08', '2027-02-13', 'rakoto@exemple.mg', 2, 0, '2026-12-18', 889200, 20000, 267000],
    ['E', 2, '2027-07-13', '2027-07-18', 'faly@exemple.mg', 2, 0, '2026-12-18', 1350000, 20000, 405000],
    ['F', 3, '2027-03-01', '2027-03-15', 'inconnu@exemple.mg', 2, 0, '2026-12-18', 3145000, 28000, 944000],
    ['G', 3, '2027-03-01', '2027-03-11', 'inconnu@exemple.mg', 2, 0, '2027-02-26', 2340000, 28000, 2340000],
    ['H', 2, '2027-12-28', '2028-01-03', 'inconnu@exemple.mg', 2, 2, '2026-12-18', 1728000, 24000, 519000],
];
foreach ($scenarios as [$cas, $bungalow, $arrivee, $depart, $email, $adultes, $enfants, $jour, $net, $taxe, $verse]) {
    tester("TP $cas : enregistrement et recalcul des montants", function () use ($bungalow, $arrivee, $depart, $email, $adultes, $enfants, $jour, $net, $taxe, $verse) {
        $db = baseTest();
        $demande = demandeTest([
            'id_bungalow' => $bungalow, 'arrivee' => $arrivee, 'depart' => $depart,
            'email' => $email, 'adultes' => $adultes, 'enfants' => $enfants,
            // Des montants éventuellement fournis par le client sont ignorés.
            'net' => 1, 'taxe' => 1, 'verse' => 1, 'acompte' => 1,
        ]);
        $resultat = Reservation::reserver($db, $demande, $jour);
        egal($resultat['erreurs'], []);
        $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute(['id' => $resultat['id']]);
        $ligne = $requete->fetch();
        egal([$ligne['net'], $ligne['taxe'], $ligne['verse']], [$net, $taxe, $verse]);
        foreach (['id_bungalow', 'nom_client', 'email', 'arrivee', 'depart', 'adultes', 'enfants'] as $champ) {
            egal($ligne[$champ], $demande[$champ]);
        }
        egal($ligne['statut'], 'CONFIRMEE');
        egal($ligne['cree_le'], $jour);
        egal($ligne['annulee_le'], null);
        egal((int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn(), 11);
        transactionFermee($db);
    });
}

$refus = [
    ['Date impossible prioritaire', ['arrivee' => '2027-02-30', 'adultes' => 0], '2026-12-18', ['Date invalide.']],
    ['Jour simulé invalide', [], 'invalide', ['Date invalide.']],
    ['Arrivée passée', ['arrivee' => '2026-12-10', 'depart' => '2026-12-12'], '2026-12-18', ["L'arrivée ne peut pas être dans le passé."]],
    ['Départ identique', ['depart' => '2027-02-04'], '2026-12-18', ["Le départ doit être après l'arrivée."]],
    ['Capacité', ['adultes' => 5], '2026-12-18', ['La capacité du bungalow est dépassée.']],
    ['Adulte absent', ['adultes' => 0], '2026-12-18', ['Il faut au moins un adulte.']],
    ['Erreurs cumulées', ['depart' => '2027-03-08', 'adultes' => 0, 'enfants' => 10], '2026-12-18', ['Le séjour ne peut pas dépasser 30 nuits.', 'Il faut au moins un adulte.', 'La capacité du bungalow est dépassée.']],
    ['Enfants négatifs', ['enfants' => -1], '2026-12-18', ["Le nombre d'enfants ne peut pas être négatif."]],
    ['Bungalow inconnu', ['id_bungalow' => 999], '2026-12-18', ['Bungalow inconnu.']],
    ['Minimum de séjour', ['arrivee' => '2027-12-24', 'depart' => '2027-12-27'], '2026-12-18', ['Le séjour doit durer au moins 5 nuits.']],
    ['Fermeture', ['arrivee' => '2027-03-02', 'depart' => '2027-03-04'], '2026-12-18', ['Le bungalow est indisponible pour cette période.']],
];
foreach ($refus as [$cas, $changements, $jour, $attendu]) {
    tester("Refus : $cas, sans insertion ni transaction restante", function () use ($changements, $jour, $attendu) {
        $db = baseTest();
        egal(Reservation::reserver($db, demandeTest($changements), $jour), ['erreurs' => $attendu, 'id' => null]);
        egal((int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn(), 10);
        transactionFermee($db);
    });
}

tester('Double réservation refusée ; première réservation conservée', function () {
    $db = baseTest();
    egal(Reservation::reserver($db, demandeTest(), '2026-12-18')['erreurs'], []);
    egal(Reservation::reserver($db, demandeTest(), '2026-12-18')['erreurs'], ['Le bungalow est indisponible pour cette période.']);
    egal((int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn(), 11);
    transactionFermee($db);
});

tester('Arrivée le jour du départ autorisée', function () {
    $db = baseTest();
    egal(Reservation::reserver($db, demandeTest(['id_bungalow' => 1, 'arrivee' => '2027-01-16', 'depart' => '2027-01-18']), '2026-12-18')['erreurs'], []);
    transactionFermee($db);
});

tester('Autre bungalow autorisé aux mêmes dates', function () {
    $db = baseTest();
    egal(Reservation::reserver($db, demandeTest(), '2026-12-18')['erreurs'], []);
    egal(Reservation::reserver($db, demandeTest(['id_bungalow' => 1]), '2026-12-18')['erreurs'], []);
});

tester('Annulation puis nouvelle réservation identique ; historique conservé', function () {
    $db = baseTest();
    $premiere = Reservation::reserver($db, demandeTest(), '2026-12-18');
    egal(Annulation::annuler($db, $premiere['id'], '2026-12-18')['type'], 'ok');
    $seconde = Reservation::reserver($db, demandeTest(), '2026-12-18');
    egal($seconde['erreurs'], []);
    egal($seconde['id'] > $premiere['id'], true);
    egal((int) $db->query("SELECT COUNT(*) FROM reservation WHERE email = 'test@exemple.mg' AND statut = 'ANNULEE'")->fetchColumn(), 1);
    transactionFermee($db);
});

tester('Fidélité : nouvelle réservation future et réservation annulée exclues', function () {
    $db = baseTest();
    $demande = demandeTest(['email' => 'rakoto@exemple.mg']);
    egal(Remises::tauxFidelite($db, $demande['email'], '2026-12-18', false), 5);
    egal(Reservation::reserver($db, $demande, '2026-12-18')['erreurs'], []);
    egal(Remises::tauxFidelite($db, $demande['email'], '2026-12-18', false), 5);
    $id = (int) $db->query("SELECT id FROM reservation WHERE email = 'rakoto@exemple.mg' AND depart = '2026-06-13'")->fetchColumn();
    egal(Annulation::annuler($db, $id, '2026-06-01')['type'], 'ok');
    egal(Remises::tauxFidelite($db, $demande['email'], '2026-12-18', false), 0);
});

tester('Disponibilité revérifiée après un devis devenu périmé', function () {
    $db = baseTest();
    $demande = demandeTest();
    egal(Devis::calculer($db, $demande, '2026-12-18')['net'], 612000);
    egal(Reservation::reserver($db, $demande, '2026-12-18')['erreurs'], []);
    egal(Reservation::reserver($db, $demande, '2026-12-18')['erreurs'], ['Le bungalow est indisponible pour cette période.']);
});

tester('Exception d’insertion : annulation des effets SQL et transaction fermée', function () {
    $db = baseTest();
    // RAISE(FAIL) conserve l'UPDATE du trigger si la transaction n'est pas annulée.
    $db->exec("CREATE TRIGGER echec_insertion BEFORE INSERT ON reservation BEGIN
        UPDATE bungalow SET nom = 'EFFET A ANNULER' WHERE id = 2;
        SELECT RAISE(FAIL, 'ECHEC_TEST'); END");
    $exception = false;
    try {
        Reservation::reserver($db, demandeTest(), '2026-12-18');
    } catch (PDOException $erreur) {
        $exception = str_contains($erreur->getMessage(), 'ECHEC_TEST');
    }
    egal($exception, true);
    egal($db->query('SELECT nom FROM bungalow WHERE id = 2')->fetchColumn(), 'Vanille');
    egal((int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn(), 10);
    transactionFermee($db);
});

tester('RAISE(ROLLBACK) : exception initiale conservée et connexion réutilisable', function () {
    $db = baseTest();
    $db->exec("CREATE TRIGGER annulation_auto BEFORE INSERT ON reservation BEGIN
        UPDATE bungalow SET nom = 'EFFET A ANNULER' WHERE id = 2;
        SELECT RAISE(ROLLBACK, 'ANNULATION_AUTO_TEST'); END");
    $exception = null;
    try {
        Reservation::reserver($db, demandeTest(), '2026-12-18');
    } catch (PDOException $erreur) {
        $exception = $erreur;
    }
    egal($exception?->errorInfo[2], 'ANNULATION_AUTO_TEST');
    egal($db->query('SELECT nom FROM bungalow WHERE id = 2')->fetchColumn(), 'Vanille');
    egal((int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn(), 10);
    transactionFermee($db);
    $db->exec('DROP TRIGGER annulation_auto');
    egal(Reservation::reserver($db, demandeTest(), '2026-12-18')['erreurs'], []);
});

// Instrumentation de la même connexion pour simuler les exceptions et vérifier
// que les lectures de validation, de devis et de disponibilité sont sous verrou.
final class PdoTestReservation extends PDO
{
    public array $trace = [];
    public ?string $echec = null;
    public ?PDOException $erreurRollback = null;

    public function exec(string $statement): int|false
    {
        $this->trace[] = $statement;
        if ($statement === 'ROLLBACK' && $this->erreurRollback !== null) {
            throw $this->erreurRollback;
        }
        if ($this->echec === 'COMMIT' && $statement === 'COMMIT') {
            throw new RuntimeException('ECHEC_COMMIT_TEST');
        }
        return parent::exec($statement);
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        $this->trace[] = $query;
        if ($this->echec !== null && str_contains($query, $this->echec)) {
            throw new RuntimeException('ECHEC_LECTURE_TEST');
        }
        return parent::prepare($query, $options);
    }
}

function baseInstrumentee(): PdoTestReservation
{
    $db = new PdoTestReservation('sqlite::memory:');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec(file_get_contents(__DIR__ . '/../schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
    $db->trace = [];
    return $db;
}

tester('Une véritable erreur de nettoyage reste visible', function () {
    $db = baseInstrumentee();
    $db->echec = 'SELECT prix_base';
    $nettoyage = new PDOException('ECHEC_NETTOYAGE_TEST');
    $nettoyage->errorInfo = ['HY000', 1, 'ECHEC_NETTOYAGE_TEST'];
    $db->erreurRollback = $nettoyage;
    $exception = null;
    try {
        Reservation::reserver($db, demandeTest(), '2026-12-18');
    } catch (PDOException $erreur) {
        $exception = $erreur;
    } finally {
        $db->erreurRollback = null;
        $db->exec('ROLLBACK');
    }
    egal($exception, $nettoyage);
    transactionFermee($db);
});

foreach (['SELECT * FROM bungalow', 'SELECT prix_base', 'COMMIT'] as $point) {
    tester("Exception pendant $point : rollback et connexion réutilisable", function () use ($point) {
        $db = baseInstrumentee();
        $db->echec = $point;
        $exception = false;
        try {
            Reservation::reserver($db, demandeTest(), '2026-12-18');
        } catch (RuntimeException $erreur) {
            $exception = str_starts_with($erreur->getMessage(), 'ECHEC_');
        }
        egal($exception, true);
        egal((int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn(), 10);
        $db->echec = null;
        transactionFermee($db);
        egal(Reservation::reserver($db, demandeTest(), '2026-12-18')['erreurs'], []);
    });
}

tester('Même connexion : verrou avant toutes les lectures, commit après insertion', function () {
    $db = baseInstrumentee();
    egal(Reservation::reserver($db, demandeTest(), '2026-12-18')['erreurs'], []);
    egal($db->trace[0], 'BEGIN IMMEDIATE');
    egal($db->trace[array_key_last($db->trace)], 'COMMIT');
    foreach (['SELECT * FROM bungalow', 'FROM reservation', 'SELECT prix_base', 'INSERT INTO reservation'] as $fragment) {
        egal(count(array_filter($db->trace, fn ($sql) => str_contains($sql, $fragment))) > 0, true);
    }
    transactionFermee($db);
});

tester('Échec de BEGIN : la transaction de l’appelant n’est pas annulée', function () {
    $db = baseTest();
    $db->exec('BEGIN IMMEDIATE');
    $db->exec("UPDATE bungalow SET nom = 'Transaction appelante' WHERE id = 2");
    $exception = false;
    try {
        Reservation::reserver($db, demandeTest(), '2026-12-18');
    } catch (PDOException $erreur) {
        $exception = true;
    }
    egal($exception, true);
    egal($db->query('SELECT nom FROM bungalow WHERE id = 2')->fetchColumn(), 'Transaction appelante');
    $db->exec('ROLLBACK');
    egal($db->query('SELECT nom FROM bungalow WHERE id = 2')->fetchColumn(), 'Vanille');
});

tester('Base verrouillée : refus lisible, puis nouvelle tentative possible', function () {
    $chemin = tempnam(sys_get_temp_dir(), 'bungalows-r15-');
    $a = $b = null;
    try {
        $a = new PDO('sqlite:' . $chemin);
        $b = new PDO('sqlite:' . $chemin);
        foreach ([$a, $b] as $db) {
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->exec('PRAGMA busy_timeout = 0');
        }
        $a->exec(file_get_contents(__DIR__ . '/../schema.sql'));
        $a->exec(file_get_contents(__DIR__ . '/../seed.sql'));
        $a->exec('BEGIN IMMEDIATE');
        $refus = Reservation::reserver($b, demandeTest(), '2026-12-18');
        egal($refus, ['erreurs' => ['Une réservation est en cours. Veuillez réessayer.'], 'id' => null]);
        $a->exec('ROLLBACK');
        egal(Reservation::reserver($b, demandeTest(), '2026-12-18')['erreurs'], []);
        transactionFermee($b);
    } finally {
        $a = $b = null;
        foreach (['', '-journal', '-wal', '-shm'] as $suffixe) {
            if (file_exists($chemin . $suffixe)) {
                unlink($chemin . $suffixe);
            }
        }
    }
});

echo "\n$nombre tests, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
