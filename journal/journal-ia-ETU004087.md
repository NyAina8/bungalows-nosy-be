# Journal d'usage de l'IA individuel

**Nom et prénom :** Ramaherison Ikoriantsoa Fitahiana Tsiferana 
**Numéro étudiant :** ETU004087
**Binôme avec :** Herimanantsoa Ny Aina  Rianala  (ETU003897)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h58 | Codex | Analyser le TP et implémenter uniquement R2.1 | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 17 tests en SQLite mémoire réussis sur les réservations confirmées, les bornes et les annulations | `5d3b6de` |
| 2 | 12h09 | Codex | Ajouter uniquement le contrôle des fermetures R2.2 | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 10 tests de fermeture et 17 tests R2.1 réussis | `ec500e3` |
| 3 | 12h16 | Codex | Ajouter la réservation optionnelle à ignorer R2.3 | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 8 tests R2.3, 17 tests R2.1 et 10 tests R2.2 réussis ; les fermetures restent bloquantes | `77af5c8` |
| 4 | 12h56 | Codex | Relire R1, R3, R4 et leur intégration avec R2 au niveau 1 | Gardée | Corrections de transcription du journal | Codex : 15 cas HTTP du TP, 9 cas limites et 35 tests R2 réussis ; proposition de conserver les tests de route | `c8121f9` |
| 5 | 13h47 | Codex | Implémenter uniquement R8 et tester les seuils de durée | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Résultats transmis par l’étudiant : 8 tests réussis sur les seuils de 7 et 14 nuits | `52a57d3` |
| 6 | 14h08 | Codex | Implémenter R9 avec comptage SQL paramétré des séjours terminés | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 15 tests R9 et 8 tests R8 réussis ; courriel normalisé, haute saison et date simulée vérifiés | `45f66ec` |
| 7 | 14h19 | Codex | Implémenter R10 : choisir une seule remise et arrondir en entiers | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 12 tests R10 réussis ; absence de cumul, égalité et arrondis vérifiés | `c8b47ff` |
| 8 | 14h30 | Codex | Implémenter uniquement la taxe de séjour R11 | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 10 tests R11 réussis sur les adultes et le plafond de sept nuits | `79c04b9` |
| 9 | 14h42 | Codex | Implémenter uniquement l’acompte R12 avec calculs entiers | Gardée | Aucune adaptation personnelle déclarée dans les échanges | Codex : 18 tests R12 et 10 tests R11 réussis ; exemples du TP, seuil de sept jours et plafond au net vérifiés | `3153029` |
| 10 | 15h01 | Codex | Corriger les journaux et terminer la relecture croisée du niveau 2 | Gardée | Corrections documentaires demandées ; aucun changement de code | Codex : lecture des commits R5, R6, R7 et intégration ; 98 tests du dépôt, 37 vérifications R5–R7 et 9 scénarios Devis réussis | `09659cd`, `be71730`, `4fa634f`, `7b6ccdc` (commits relus) |
| 11 | 18/12, heure non consignée | Codex | Effectuer une relecture approfondie de R5, R6, R7 et de l’intégration selon tp-etudiant.md, sans modifier les fichiers | Gardée | Aucune modification de fichier pendant cette relecture | 205 exécutions de cas réussies : 98 tests existants, 77 cas temporaires PHP et 30 POST HTTP ; saisons, arrondis, minima, neuf devis, refus et régressions du niveau 1 vérifiés ; certains scénarios contrôlés en PHP et HTTP | `09659cd`, `be71730`, `4fa634f`, `7b6ccdc` (commits relus) |
| 12 | 18/12 15h18 | Codex | Récupérer et vérifier la correction documentaire de A, puis mettre à jour uniquement les deux journaux de B | Gardée | Mise à jour documentaire demandée ; aucun changement de code ni de fichier de A | git pull réussi ; lecture du diff de e526a41 : seule l’heure d’intégration passe de 17h51 à 14h51 ; fuseau des heures encore à préciser et journal IA de A toujours vide. Les 205 vérifications sont celles de la relecture précédente, sans nouvelle exécution pour ce suivi documentaire | `e526a41` (correction de A vérifiée ; mise à jour B non commitée) |
| 13 | 18/12 16h06 (+03:00, heure du commit) | Codex | Implémenter uniquement R15 avec la même connexion PDO et tester la route, les montants et les transactions | Gardée | Aucune adaptation personnelle déclarée ; commit et push explicitement autorisés | 33 tests R15, 98 tests existants et 12 tests HTTP sur copie complète isolée réussis ; exceptions et verrous vérifiés. Premier montage HTTP mal isolé : une ligne d’essai a été créée dans la base principale, puis supprimée ; toutes les tables et la séquence ont été comparées aux données initiales du TP avant la nouvelle exécution isolée | `06afda4` |
| 14 | 18/12 16h09 (+03:00, heure du commit) | Codex | Démontrer les doubles réservations sans protection puis le blocage et le refus avec BEGIN IMMEDIATE | Gardée | Script validé par l’étudiant puis commit et push autorisés | php concurrence.php exécuté avec succès : deux connexions, deux réservations sans protection, refus R15 pendant le verrou puis après COMMIT ; une seule réservation protégée ; base temporaire supprimée et empreintes de la base principale inchangées | `43f29eb` |
| 15 | 18/12 16h19 (+03:00, heure du commit) | Codex | Corriger le finally de R15 après un rollback automatique SQLite sans masquer les véritables erreurs de nettoyage | Gardée | Correction ciblée autorisée après validation de la relecture | Test réel RAISE(ROLLBACK) ajouté : échec reproduit avant correction ; erreur initiale conservée après correction. Second test : erreur de nettoyage propagée. Bilan final : 35 tests R15 et 98 autres tests réussis ; concurrence.php réussi avec base principale inchangée | `9d058e8` |

Journal complété rétrospectivement le 18/12/2026 à partir des échanges avec Codex et de l’historique Git. Pour les lignes 1 à 9, les heures sont celles des commits de référence, utilisées comme repères : les heures exactes des échanges ne sont pas toutes conservées. Le modèle exact de Codex n’est pas confirmé dans les échanges. L’aide a également porté sur les explications, les commandes de test, de commit et de push et la rédaction des lignes des journaux ; ces usages sont regroupés avec chaque tâche. La correction documentaire finale est traçable dans l’historique de ce fichier.

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
