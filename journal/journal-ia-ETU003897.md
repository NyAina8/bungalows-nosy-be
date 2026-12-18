# Journal d'usage de l'IA individuel

**Nom et prénom :** HERIMANANTSOA Ny Aina Rianala  
**Numéro étudiant :** ETU003897  
**Binôme avec :** RAMAHERISON IKORIANTSOA Fitahiana Tsiferana (ETU004087)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h26–12h33 | ChatGPT | Validation des contraintes du séjour et intégration du devis | Gardée | Intégration dans FlightPHP | Tests PHP et HTTP | `57ca368`, `223ac93`, `a79daba`, `27aa38f` |
| 2 | 13h08–13h31 | ChatGPT | Calcul des tarifs saisonniers, coefficients multiplicatifs, arrondis et durée minimale | Gardée | Intégration dans Tarification et Validation | 37 tests réussis | `09659cd`, `be71730`, `4fa634f` |
| 3 | 14h51 | ChatGPT | Construction du devis avec les remises, la taxe et l'acompte | Gardée | Adaptation des données transmises à la vue | Tests des scénarios du niveau 2 | `7b6ccdc` |
| 4 | 15h28–15h33 | ChatGPT | Construction de la table de décision, calcul des pénalités et doublement des seuils en haute saison | Gardée | Réutilisation des méthodes de tarification | 29 tests réussis | `be67798`, `afff87a` |
| 5 | 15h46 | ChatGPT | Annulation logique des réservations et gestion des refus | Gardée | Intégration de la route d'annulation | 5 tests réussis | `9add80a` |
| 6 | 11h26–16h27 (plage approximative) | ChatGPT et Codex (modèles non relevés) | Analyse du sujet, organisation, conception des tests, relectures techniques et documentation | Gardée | Adaptation au projet et vérification des propositions | Tests et relectures croisées des trois niveaux | `ae26bf9`, `e63d6ae`, `e63f57c`, `6f827ab` |

## Bilan personnel

1. Aucun bogue majeur provenant directement du code proposé par l'IA n'a été identifié à ce stade. Les propositions ont été vérifiées à l'aide de tests.
2. J'ai mieux compris la séparation entre la logique métier et les routes, ainsi que l'utilisation des requêtes préparées.
3. Je sais expliquer R13 et R14, notamment le calcul des pénalités et le doublement des seuils d'annulation en haute saison.
4. J'ai également compris l'importance des tests aux valeurs limites pour vérifier les règles métier.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.