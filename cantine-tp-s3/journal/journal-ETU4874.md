# Journal de travail : ETU 4874

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU 4874.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : IARITIANA Messi Dinou
- **Numéro d'étudiant** : ETU 4874
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Finaritra68/cantine-tp-s3.git
- **Binôme** : Razafindrazaka Tiana Finaritra

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
|18/12/2026 |  T3 — Validation des règles R3 et R4| | T3-01, T3-02, T3-03, test capacité R4 | |
| 18/12/2026 | T4 — Tests des règles R1 à R4 en binôme |  | T4-01 à T4-09, test de capacité R4 | Relecture du travail de Finaritra |
| 18/12/2026 | T5 — Calcul du montant de la réservation (R5, R6 et R7) | | Tests du montant de base, de la majoration, de la réduction et de l'arrondi | |
| | | | | |
| | | | | |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)
J'ai rencontré quelques difficultés pour comprendre comment calculer le délai minimum de réservation et vérifier la capacité maximale de la cantine pour chaque jour. J'ai dû faire attention à ignorer les réservations annulées.

Les tests ont demandé de vérifier plusieurs situations différentes, notamment les limites de couverts et la capacité maximale de la cantine. Il fallait aussi vérifier que les réservations refusées n'étaient pas enregistrées.
## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
J'ai appris à utiliser DateTimeImmutable pour comparer les dates et parcourir une période jour par jour. J'ai également appris à utiliser une requête SQL avec SUM(couverts) pour calculer le nombre total de couverts des réservations confirmées.

J'ai appris à vérifier le comportement de plusieurs règles ensemble et à contrôler les résultats des tests. J'ai également compris l'intérêt de travailler en binôme pour repérer les erreurs et améliorer le projet.