# Notes du binôme

**Binôme :** HERIMANANTSOA Ny Aina Rianala (A) et RAMAHERISON IKORIANTSOA Fitahiana Tsiferana (B)

**Groupe / classe :** Groupe A - P18-S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1 : validation des dates, R3 : capacité, R4 : durée et adultes, intégration du devis | R2 : disponibilité, chevauchements, fermetures et exclusion d'une réservation |
| 2 | R5 : saisons, R6 : supplément week-end, R7 : durée minimale, intégration du calcul du devis | R8 : remise longue durée, R9 : fidélité, R10 : non-cumul des remises, R11 : taxe de séjour, R12 : acompte |
| 3 | R13 : pénalités d'annulation, R14 : seuils en haute saison, intégration de l'annulation | R9 : vérification de la fidélité, R15 : réservation sécurisée et script de concurrence |

## Architecture choisie

Nous avons séparé la logique métier, l'accès aux données, les routes et l'affichage afin de faciliter les tests et la maintenance.

- `Base.php` : gestion de la connexion à la base de données SQLite.
- `Dates.php` : validation, manipulation et calcul des écarts entre les dates.
- `Validation.php` : validation des dates, de la capacité et des conditions du séjour.
- `Disponibilite.php` : vérification des chevauchements et des périodes de fermeture.
- `Tarification.php` : calcul des tarifs selon la saison, le week-end et la durée minimale.
- `Remises.php` : calcul des remises de durée et de fidélité, puis sélection de la meilleure remise.
- `Paiement.php` : calcul de la taxe de séjour et de l'acompte.
- `Devis.php` : regroupement des calculs nécessaires à la construction du devis.
- `Annulation.php` : calcul des pénalités, des remboursements et gestion de l'annulation logique.
- `Reservation.php` : gestion des réservations sécurisées, revalidation des demandes, recalcul des montants et protection contre les doubles réservations.
- `concurrence.php` : démonstration des problèmes de concurrence et de leur prévention avec deux connexions SQLite.

Les routes sont regroupées dans `public/index.php` et l'affichage est assuré par `app/views/accueil.php`.

## Cas limites repérés

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date inexistante : 30 février | Refuser la demande | Test HTTP |
| 2 | R2 | Arrivée le jour du départ d'un autre client | Autoriser la réservation | Tests de disponibilité |
| 3 | R2 | Séjour pendant une fermeture | Refuser la réservation | Tests SQL et HTTP |
| 4 | R3 | Nombre impair d'enfants | Arrondir le nombre de places occupées par les enfants à l'entier supérieur | Tests de capacité |
| 5 | R4 | Séjour de plus de 30 nuits | Refuser la demande | Test HTTP |
| 6 | R5 | Nuit du 15 juillet | Appliquer le tarif haute saison | Tests de tarification |
| 7 | R6 | Vendredi en haute saison | Multiplier le coefficient saisonnier par le coefficient week-end | Tests de calcul |
| 8 | R7 | Séjour comprenant une nuit du 24 décembre | Imposer un minimum de 5 nuits | Tests PHP et HTTP |
| 9 | R9 | Email contenant des majuscules ou des espaces | Normaliser l'email pour la fidélité | Tests de remise |
| 10 | R10 | Deux remises de même taux | Privilégier la remise longue durée | Tests unitaires |
| 11 | R11 | Séjour de plus de 7 nuits | Limiter la taxe aux 7 premières nuits | Tests de paiement |
| 12 | R12 | Arrivée dans moins de 7 jours | Exiger la totalité du net hors taxe | Tests de paiement |
| 13 | R13 | Annulation exactement 14 jours avant l'arrivée hors haute saison | Appliquer une pénalité de 0 % | Tests PHP et HTTP |
| 14 | R14 | Annulation 13 jours avant une arrivée en haute saison | Appliquer une pénalité de 70 % | Tests PHP |
| 15 | Annulation | Réservation déjà annulée | Refuser une seconde annulation | Test HTTP |
| 16 | Annulation | Annulation le jour du départ | Refuser l'annulation | Test HTTP |
| 17 | Annulation | Disponibilité après annulation | Ne plus bloquer la période annulée | Nouveau devis accepté |
| 18 | R15 | Deux clients réservent simultanément le même bungalow | Autoriser une seule réservation | Script de concurrence et 10 essais HTTP simultanés |
| 19 | R15 | Devis devenu obsolète avant la réservation | Revérifier la disponibilité avant insertion | Tests R15 |
| 20 | R15 | Montants modifiés dans la requête client | Recalculer les montants côté serveur | Tests PHP et HTTP |
| 21 | R15 | Transaction déjà annulée automatiquement par SQLite | Préserver l'exception initiale | Tests de reproduction avec RAISE(ROLLBACK) |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 28 jours ou plus | 0 % | 0 % |
| 14 à 27 jours | 0 % | 30 % |
| 7 à 13 jours | 30 % | 70 % |
| 4 à 6 jours | 70 % | 70 % |
| 2 à 3 jours | 70 % | 100 % |
| 1 jour ou moins | 100 % | 100 % |

## Réponses aux questions

### 1. Condition de chevauchement

Deux périodes se chevauchent lorsque :

`arrivee1 < depart2 AND arrivee2 < depart1`

Cette condition couvre les chevauchements partiels, les périodes identiques et les périodes incluses dans une autre.

### 2. Arrivée le jour du départ

Le jour du départ ne correspond pas à une nuit occupée. Un client peut donc quitter un bungalow le 14 janvier et un autre peut arriver le même jour sans chevauchement.

### 3. Non-cumul et non-applicabilité des remises

Dans le scénario C, le client Faly bénéficie potentiellement d'une remise de fidélité de 8 % et d'une remise longue durée de 10 %. Seule la remise de 10 % est retenue, car les remises ne sont pas cumulables.

Dans le scénario E, le séjour comprend des nuits en haute saison. La remise de fidélité n'est donc pas applicable, même si le client remplit les conditions de fidélité.

### 4. Limitation de la taxe de séjour

La taxe de séjour est calculée uniquement sur les sept premières nuits, conformément à R11.

Par exemple, pour deux adultes séjournant 14 nuits :

`2 × 7 × 2 000 = 28 000 Ar`

La taxe n'est pas soumise aux remises et elle est payée sur place.

### 5. Influence de la saison sur l'annulation

Pour une annulation effectuée 13 jours avant l'arrivée :

- Arrivée le 14 juillet : moyenne saison, pénalité de 30 %.
- Arrivée le 15 juillet : haute saison, pénalité de 70 %.

La saison de la date d'arrivée détermine les seuils d'annulation.

### 6. Annulation logique

Nous utilisons le statut `ANNULEE` au lieu de supprimer la réservation avec DELETE.

Une suppression ferait perdre :

- L'historique de la réservation et les informations du client.
- Les informations financières relatives à la pénalité et au remboursement.

L'annulation logique permet également de libérer le bungalow tout en conservant une trace de l'opération.

### 7. Gestion des réservations concurrentes

Sans transaction sécurisée, deux clients peuvent vérifier simultanément la disponibilité d'un bungalow. Les deux vérifications peuvent réussir avant que l'une des réservations soit enregistrée, entraînant une double réservation.

Avec `BEGIN IMMEDIATE`, SQLite réserve l'accès en écriture dès le début de la transaction. La vérification de disponibilité et l'insertion sont ainsi protégées dans une même transaction.

La seconde connexion doit attendre ou recevoir une erreur de verrouillage. Si elle reprend après la première transaction, elle doit vérifier à nouveau la disponibilité avant toute insertion.

Le script `concurrence.php` démontre ce comportement avec deux connexions SQLite :

- Sans protection : deux réservations identiques sont enregistrées.
- Avec BEGIN IMMEDIATE : la seconde connexion reçoit une erreur de verrouillage.
- Après COMMIT de la première connexion : la seconde réservation est refusée pour indisponibilité.

Une seule réservation est finalement enregistrée avec la protection transactionnelle.

La relecture croisée a également confirmé ce comportement lors de 10 essais HTTP simultanés, sans aucune double réservation.

## Bogue le plus instructif

Lors de la relecture croisée du niveau 3, nous avons identifié un problème dans la gestion des transactions de `Reservation.php`.

Lorsqu'une erreur SQLite provoquait automatiquement un ROLLBACK, le bloc finally tentait d'annuler une transaction déjà fermée. Cette seconde erreur masquait l'exception initiale et rendait le diagnostic plus difficile.

Nous avons reproduit le problème avec un déclencheur SQLite utilisant RAISE(ROLLBACK).

Le correctif consiste à ignorer uniquement l'erreur indiquant que la transaction est déjà fermée, tout en laissant les véritables erreurs de nettoyage se propager.

Deux tests supplémentaires ont été ajoutés pour vérifier ce comportement.

Après correction, les 133 tests automatisés passent et le script de concurrence fonctionne toujours.

Ce bogue nous a permis de mieux comprendre la gestion des transactions, des exceptions et des annulations automatiques dans SQLite.

Commit du correctif : `9d058e8`.

