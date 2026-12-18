# Journal de bord individuel

**Nom et prénom :** Ramaherison Ikoriantsoa Fitahiana Tsiferana
**Numéro étudiant :** ETU004087
**Binôme avec :** Herimanantsoa Ny Aian Rianala (ETU003897)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12/2026 11h58 | 1 | R2.1 : contrôle du chevauchement des réservations confirmées dans Disponibilite.php | `5d3b6de` | 17 tests réussis : chevauchements, séjours identiques ou inclus, bornes communes, autre bungalow, réservation annulée et base vide | Requête SQL paramétrée ; arrivée incluse et départ exclu |
| 2 | 18/12/2026 12:10 | 1 | R2.2 : contrôle des périodes de fermeture | `ec500e3` | 10 tests de fermeture réussis, dont les 3 cas Vanille demandés ; 17 tests R2.1 toujours réussis | Requête SQL paramétrée ; début inclus et fin exclue |
| 3 | 18/12/2026 12:17 | 1 | R2.3 : possibilité d’ignorer une réservation par son identifiant | `77af5c8` | 8 tests R2.3 réussis ; 17 tests R2.1 et 10 tests R2.2 toujours réussis | Paramètre optionnel ; requête SQL paramétrée ; fermetures toujours contrôlées |
| 4 | 18/12/2026 13h47 | 2 | R8 : remise selon la durée du séjour | `52a57d3` | 8 tests réussis, aucun échec : 1 et 6 nuits → 0 % ; 7, 8 et 13 nuits → 10 % ; 14, 15 et 30 nuits → 15 % | Ajout de Remises::tauxDuree ; seuil de 14 nuits vérifié en premier |
| 5 | 18/12/2026 14h08 | 2 | R9 : calcul de la remise de fidélité | `45f66ec` | 15 tests R9 et 8 tests R8 réussis, aucun échec | Séjours confirmés terminés uniquement ; courriel normalisé ; fidélité exclue en haute saison |
| 6 | 18/12/2026 14h19 | 2 | R10 : choix de la remise sans cumul | `c8b47ff` | 12 tests R10 réussis, aucun échec : exemples du TP, égalité des taux et arrondis | Taux le plus fort retenu ; priorité à la durée en cas d’égalité ; calcul en entiers |
| 7 | 18/12/2026 14h30 | 2 | R11 : calcul de la taxe de séjour | `79c04b9` | 10 tests réussis, aucun échec : nombre d’adultes, durées de 1 à 30 nuits et plafond de 7 nuits | 2 000 Ar par adulte et par nuit ; enfants exonérés ; taxe indépendante des remises |
| 8 | 18/12/2026 14h42 | 2 | R12 : calcul de l’acompte | `3153029` | 18 tests R12 et 10 tests R11 réussis, aucun échec | 30 % du net hors taxe, arrondi au millier supérieur et plafonné au net ; net entier si arrivée dans moins de 7 jours |
| 9 | 18/12/2026 16h06 (+03:00, heure du commit) | 3 | R15 : réservation sécurisée et route POST /reserver | `06afda4` | 33 tests R15, 98 tests existants et 12 tests HTTP isolés réussis, aucun échec final | Même PDO pour BEGIN IMMEDIATE, validation, devis et insertion ; COMMIT/ROLLBACK SQL ; montants recalculés ; bouton activé sur devis valide |
| 10 | 18/12/2026 16h09 (+03:00, heure du commit) | 3 | Démonstration de concurrence avec deux connexions SQLite | `43f29eb` | Script exécuté avec succès : deux réservations sans protection ; seconde connexion refusée sous verrou ; après COMMIT, refus pour indisponibilité et une seule réservation protégée | Base temporaire dédiée supprimée ; empreintes SHA-256 et présence des fichiers de la base principale inchangées ; connexion B réutilisable |
| 11 | 18/12/2026 16h19 (+03:00, heure du commit) | 3 | R15 : préserver l’exception initiale après un rollback automatique SQLite | `9d058e8` | Reproduction avant correctif : 35 tests R15, 1 échec attendu ; après correctif : 35 tests R15 et 98 tests existants réussis, ainsi que concurrence.php | Seule l’erreur SQLite 1 « cannot rollback - no transaction is active » du nettoyage est ignorée ; une véritable erreur de nettoyage reste propagée ; base principale inchangée pendant la démonstration |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | ​ 57ca368 ⁠ | Validation des dates correcte, format strict et arrivée aujourd'hui autorisée. | Aucun correctif nécessaire |
| 1 | ​ 223ac93 ⁠ | Calcul de capacité et arrondi supérieur corrects. | Aucun correctif nécessaire |
| 1 | ​ a79daba ⁠ | Durée maximale et nombre minimal d'adultes correctement contrôlés. | Aucun correctif nécessaire |
| 1 | ​ 27aa38f ⁠ | Intégration correcte des validations et de R2. 15 tests HTTP, 9 cas supplémentaires et 35 tests R2 réussis. | Aucun correctif nécessaire |
| 2 | `09659cd` | R5 relu selon tp-etudiant.md : 17 vérifications réussies sur les bornes des saisons, le changement d’année et le 29 février. Aucun défaut fonctionnel constaté. Heure du journal A : 13h08, contre 16h08 +03:00 dans Git. | Fuseau du journal A à préciser ; ce point n’est pas explicitement résolu par `e526a41` |
| 2 | `be71730` | R6 relu : 17 vérifications réussies sur les sept jours de la semaine, les coefficients multiplicatifs, les arrondis et le détail des nuits. Heure du journal A : 13h19, contre 16h19 +03:00 dans Git. | Fuseau du journal A à préciser ; ce point n’est pas explicitement résolu par `e526a41` |
| 2 | `4fa634f` | R7 relu : 14 cas de minimum et 5 cas de refus/priorité réussis ; saisons traversées, Noël, deux années et départ exclu corrects. Cumul R7/R2 vérifié en mémoire. Heure du journal A : 13h31, contre 16h31 +03:00 dans Git. | Fuseau du journal A à préciser ; ce point n’est pas explicitement résolu par `e526a41` |
| 2 | `7b6ccdc` | Intégration R5 à R12 relue : les 9 scénarios du TP passent en PHP et en HTTP, avec montants, remises et détails conformes. Les 15 cas du niveau 1 passent aussi en PHP et HTTP. Aucun correctif fonctionnel nécessaire. | `e526a41` : heure d’intégration corrigée de 17h51 à 14h51 ; fuseau non précisé. Journal IA de A toujours vide |
| 3 | | | |

Bilan de la relecture approfondie du niveau 2 : **205 exécutions de cas réussies, aucun échec** — 98 tests existants, 77 cas temporaires PHP (17 R5, 17 R6, 14 R7, 5 refus/priorités, 15 niveau 1, 9 devis) et 30 requêtes POST /devis (9 devis, 15 cas du niveau 1, 3 cas R7 du sujet et 3 cas d’erreurs/bungalow inconnu). Certains scénarios sont vérifiés à la fois en PHP et en HTTP ; ce total ne désigne pas 205 scénarios distincts. Vérifications temporaires exécutées sans créer de fichier ; base SQLite inchangée.

Suivi documentaire après récupération de `e526a41` le 18/12/2026 : ce commit ne modifie que l’heure d’intégration dans le journal de A. Les quatre heures du niveau 2 présentent maintenant un écart uniforme de trois heures avec les horodatages Git en +03:00, compatible avec des heures de journal en UTC ; cette convention reste à expliciter par A. Le journal IA de A demeure vide : A doit y déclarer ses usages réels ou l’absence d’usage d’IA. Ces points restent ouverts ; aucune modification des fichiers de A n’a été effectuée par B lors de ce suivi.

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
