# Guide Git de l'équipe

- **Jira** : savoir qui fait quoi.
- **GitHub** : mettre le code et les documents.
- **Une tâche = une branche = une Pull Request.**

Le nom de ta branche est dans [Plan_des_Sprints.md](Plan_des_Sprints.md).

## 1. La première fois seulement

Accepter l'invitation GitHub reçue par e-mail, puis :

```bash
git config --global user.name "Prénom Nom"
git config --global user.email "ton-email@example.com"
git clone https://github.com/mrismailboussekkine-hub/gestion-conges-m207.git
cd gestion-conges-m207
```

## 2. Commencer une tâche

Passer la tâche à **In Progress** dans Jira, puis créer sa branche (exemple avec TASK-05) :

```bash
git switch main
git pull
git switch -c feature/authentification
```

## 3. Enregistrer et envoyer son travail

À faire plusieurs fois par jour, pas seulement à la fin :

```bash
git status
git add .
git commit -m "GSCON-45 Ajout de la connexion"
git push -u origin feature/authentification
```

Commencer le message par le numéro Jira, puis dire ce qui a été fait.

## 4. Terminer la tâche

1. Sur GitHub, cliquer sur **Compare & pull request**, puis **Create pull request**.
2. Demander à un autre membre de vérifier.
3. Corriger si besoin : refaire l'étape 3, la Pull Request se met à jour toute seule.
4. Cliquer sur **Merge pull request**, puis **Confirm merge**.
5. Passer la tâche à **Done** dans Jira.

## 5. En cas de problème

**J'ai travaillé dans `main` par erreur, sans faire de commit**

```bash
git switch -c feature/ma-tache
```

Les modifications passent dans la nouvelle branche.

**GitHub dit qu'il y a un conflit**

```bash
git switch feature/ma-tache
git pull origin main
```

Ouvrir le fichier dans VS Code. Le conflit est entre `<<<<<<<` et `>>>>>>>`. Garder la bonne version avec le membre concerné, supprimer ces signes, puis :

```bash
git add .
git commit -m "Correction du conflit"
git push
```

**Une autre erreur** : copier le message complet et le montrer à Ismail avant d'essayer autre chose.

## 6. Interdit

- Travailler ou faire un push directement dans `main`.
- Envoyer le fichier `.env`, un mot de passe ou les dossiers `vendor` et `node_modules`.
- Utiliser `git push --force`.
