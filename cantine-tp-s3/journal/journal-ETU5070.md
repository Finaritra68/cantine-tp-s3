# Journal de travail : ETU 5070

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU 5070.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : Razafindrazaka Tiana Finaritra
- **Numéro d'étudiant** : ETU 5070
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Finaritra68/cantine-tp-s3.git
- **Binôme** : IARITIANA Messi Dinou

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
|18/12/2026 | T1 — Création de la route POST /reserver| | 	T1-01| |
| 18/12/2026| 	T2 — Validation des réservations (R1 et R2)| | T2-04, T2-05, T2-06| |
| 18/12/2026 | T4 — Tests des règles R1 à R4 en binôme |  | T4-01 à T4-09, test de capacité R4 | Relecture du travail de Messi |
| | | | | |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)
J'ai dû comprendre comment vérifier les informations saisies dans le formulaire et contrôler les dates en PHP. J'ai utilisé les fonctions de validation pour éviter l'enregistrement des réservations incorrectes.

Pendant les tests, j'ai rencontré un problème de connexion au serveur local. J'ai compris que le serveur PHP devait rester démarré pendant les tests. Après son redémarrage, j'ai pu continuer les vérifications.

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
J'ai appris à utiliser trim() pour nettoyer les espaces, filter_var() pour vérifier le nombre de couverts et DateTimeImmutable pour contrôler les dates. J'ai également compris l'importance de valider les données avant de les enregistrer dans la base de données.

J'ai appris à tester les différentes règles de validation avec plusieurs données et à vérifier les messages de refus. J'ai également compris l'importance des tests en binôme et de la relecture du code.
