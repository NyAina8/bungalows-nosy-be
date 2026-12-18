# Journal de bord individuel

**Nom et prénom :** HERIMANANTSOA Ny Aina Rianala 
**Numéro étudiant :** ETU003897
**Binôme avec :** RAMAHERISON IKORIANTSOA Fitahiana Tsiferana (ETU004087)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h26 | 1 | Validation des dates (R1) | `57ca368` | 6 tests réussis : dates invalides, arrivée passée, départ égal à l'arrivée et séjours valides | Réutilisation de Dates::lire() |
| 2 | 18/12 11h36 | 1 | Contrôle de capacité (R3) | `223ac93` | 3 tests réussis : Ylang 2/1 refusé, Vanille 2/4 accepté, Vanille 2/5 refusé | Arrondi supérieur avec intdiv() |
| 3 | 18/12 11h41 | 1 | Contrôle de durée et du nombre d'adultes (R4) | `a79daba` | 5 tests réussis : durée, adultes, erreurs cumulées et enfants négatifs | Réutilisation de Dates::ecartJours() |
| 4 | 18/12 12h33 | 1 | Intégration des validations dans POST /devis | `27aa38f` | 15/15 tests HTTP réussis avec curl | Intégration de R1, R2, R3 et R4 |
| 5 | 18/12 13h08 | 2 | Tarification selon les saisons (R5) | `09659cd` | 14/14 tests réussis sur les bornes des saisons | Pourcentages entiers et gestion du changement d'année |
| 6 | 18/12 13h19 | 2 | Majoration du week-end et arrondi tarifaire (R6) | `be71730` | 8/8 tests réussis | Cumul des coefficients et arrondi entier |
| 7 | 18/12 13h31 | 2 | Validation de la durée minimale du séjour (R7) | `4fa634f` | 10 tests PHP et 5 tests HTTP réussis | Priorité à la période de Noël et cumul des erreurs |
| 8 | 18/12 14h51 | 2 | Intégration des calculs du devis (R5 à R12) | `7b6ccdc` | 9/9 scénarios du TP réussis | Centralisation des calculs dans Devis.php pour réutilisation au niveau 3 |
| 9 | 18/12 15h28 | 3 | Calcul des pénalités d'annulation (R13) | `be67798` | 13/13 tests réussis | Table de décision, pénalité, remboursement et reste à payer |
| 10 | 18/12 15h33 | 3 | Doublement des seuils d'annulation en haute saison (R14) | `afff87a` | 16/16 tests réussis | Réutilisation de R5 pour déterminer la saison d'arrivée |
| 11 | 18/12 15h46 | 3 | Intégration de la route d'annulation des réservations | `9add80a` | 5/5 tests réussis | Annulation logique, gestion des refus et libération du bungalow |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `5d3b6de` | Chevauchements correctement gérés. 17 tests réussis. | Aucun correctif nécessaire |
| 1 | `ec500e3` | Fermetures et bornes correctement gérées avec UNION ALL. 10 tests réussis. | Aucun correctif nécessaire |
| 1 | `77af5c8` | Exclusion de réservation correcte. 8 tests réussis. Erreur de transcription dans le journal B signalée. | `c8121f9` |
| 2 | `52a57d3` | R8 : seuils corrects. 8/8 tests réussis. | Aucun correctif nécessaire |
| 2 | `45f66ec` | R9 : fidélité conforme. 15/15 tests réussis. Heure du journal à corriger. | `9013f5b` |
| 2 | `c8b47ff` | R10 : non-cumul et arrondis corrects. 12/12 tests réussis. | Aucun correctif nécessaire |
| 2 | `79c04b9` | R11 : taxe conforme. 10/10 tests réussis. Heure du journal à corriger. | `9013f5b` |
| 2 | `3153029` | R12 : acompte conforme. 18/18 tests réussis. | Aucun correctif nécessaire |
| 3 | `06afda4` | R15 conforme. Transaction sécurisée, revalidation et recalcul des montants. 33 tests réussis. Problème de masquage de l'exception initiale lors d'un rollback automatique signalé. Après correction, 35/35 tests R15 réussis selon B. | `9d058e8` |
| 3 | `43f29eb` | Script de concurrence conforme. Double réservation démontrée sans protection et empêchée avec BEGIN IMMEDIATE. 10/10 essais HTTP simultanés réussis. Base principale inchangée. | Aucun correctif nécessaire |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `ae26bf9` |
| 2 | `niveau-2` | `e526a41` |
| 3 | `niveau-3` | `3155897` |
