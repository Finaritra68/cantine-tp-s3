# Journal IA : ETU 5070

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU 5070.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : Razafindrazaka Tiana Finaritra
- **Numéro d'étudiant** : ETU 5070

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 |  18/12/2026|  ChatGPT|J'ai demandé à ChatGPT de m'accompagner dans la création de la route POST /reserver avec FlightPHP|Gardée comme base de travail pour créer la route de réservation.| Vérification de la syntaxe avec php -l public/index.php et test du formulaire dans le navigateur.| |
| 2 |	18/12/2026 |	ChatGPT |J'ai demandé à ChatGPT de m'aider à ajouter les validations R1 et R2 dans la route POST /reserver. |Gardée comme base de travail pour implémenter les validations des informations et des dates. | Vérification de la syntaxe PHP et tests des cas valides et invalides dans le navigateur.| |
| 3 | 18/12/2026 | ChatGPT | J'ai demandé de l'aide pour organiser les tests T4 des règles R1 à R4 et résoudre une erreur ERR_CONNECTION_REFUSED. | Les explications m'ont aidé à redémarrer le serveur PHP et à réaliser les tests. | Vérification du fonctionnement du formulaire et tests des règles R1 à R4. |  |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :La réponse proposée ne contenait pas encore les règles de validation des réservations. J'ai compris que ces contrôles devront être ajoutés dans les prochaines tâches.
Le code proposé ne prend pas encore en compte les règles R3 et R4. J'ai compris qu'elles seront ajoutées dans la prochaine tâche.

- Une partie de mon code que je sais expliquer sans l'aide de l'IA :e sais expliquer comment la route POST /reserver récupère les données du formulaire, prépare une requête SQL et enregistre une réservation dans la base de données SQLite.Je sais expliquer comment vérifier le nom du client, le menu, le nombre de couverts et les dates avant d'enregistrer une réservation.
