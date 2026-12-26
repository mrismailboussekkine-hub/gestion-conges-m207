# Plan de déploiement

Version prévue : `gestion-conges-v1.0.0`

## 1. Les environnements

| Environnement | Utilisé par | Pour |
|---|---|---|
| Développement | L'équipe | Écrire et tester le code, avec des données de test |
| Préproduction | Testeurs, RH | Vérifier la version avant la livraison |
| Production | Employés, RH | Utiliser l'application |

On ne teste jamais directement en production : une erreur bloquerait les employés et pourrait abîmer les vraies données. Les mots de passe et les clés restent dans le fichier `.env` de chaque serveur, jamais dans GitHub.

## 2. Avant la livraison

- [ ] Toutes les Pull Requests sont fusionnées dans `main`
- [ ] La CI est verte sur `main`
- [ ] Les scénarios T01 à T08 sont vérifiés à la main
- [ ] La base de production est sauvegardée
- [ ] Mme BAKHT SAIDA a validé la version

**Le serveur doit avoir :** PHP 8.3 ou plus, Composer, Node.js, MySQL avec InnoDB, et un serveur web (Apache ou Nginx).

**Variables à préparer :**

| Fichier | Variable | Valeur en production |
|---|---|---|
| `backend/.env` | `APP_ENV` | `production` |
| `backend/.env` | `APP_DEBUG` | `false` |
| `backend/.env` | `APP_KEY` | générée par `php artisan key:generate` |
| `backend/.env` | `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | base de production |
| `backend/.env` | `COMPTES_PASSWORD`, `ISMAIL_PASSWORD` | mots de passe des comptes, obligatoires en production |
| `frontend/.env` | `VITE_API_URL` | adresse de l'API en production |

## 3. Les étapes

| Étape | Action | Responsable |
|---|---|---|
| 1 | Vérifier le code et la CI | Développeur |
| 2 | Sauvegarder la base | Administrateur |
| 3 | Déployer la version | Responsable technique |
| 4 | Vérifier la connexion | Testeur |
| 5 | Vérifier les demandes | RH |
| 6 | Valider la livraison | Chef de projet |

**Créer la version :**

```bash
git switch main
git pull
git tag gestion-conges-v1.0.0
git push origin gestion-conges-v1.0.0
```

**Sauvegarder la base :**

```bash
mysqldump -u UTILISATEUR -p --single-transaction gestion_conges > sauvegarde_v1.0.0.sql
```

**Laravel :**

```bash
cd backend
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
```

Le site doit ouvrir le dossier `backend/public`. Ne jamais lancer `migrate:fresh` ni `--seed` en production : le premier efface la base, le deuxième ajoute les comptes de test. À la première installation, créer un service, un type d'employé et le compte administrateur avec `php artisan tinker`.

**React :**

```bash
cd frontend
npm ci
npm run build
```

Copier ensuite le contenu de `frontend/dist` sur le serveur web.

## 4. Retour arrière

Exemple : après la version 1.1.0, les utilisateurs ne voient plus leurs demandes.

1. Prévenir les utilisateurs et arrêter la livraison.
2. Lire `backend/storage/logs/laravel.log` pour trouver l'origine.
3. Revenir à la version précédente : `git tag` pour la trouver, puis `git checkout gestion-conges-v1.0.0`. Refaire les commandes de Laravel et de React, sans la migration.
4. Restaurer la base seulement si ses données ou ses tables sont abîmées. Les demandes faites après la sauvegarde seront perdues : les noter avant.
5. Vérifier la connexion, la liste des demandes et une décision du RH.
6. Écrire l'incident : date, problème, cause, correction.

## 5. Fiche de livraison

| Information | Valeur |
|---|---|
| Nom du projet | Gestion des congés |
| Version | 1.0.0 |
| Date de livraison | À compléter |
| Environnement | Préproduction |
| Responsable | Ismail |
| Tests automatiques | Réussis le 25/12/2026 |
| Tests à la main | À compléter |
| Sauvegarde | À compléter |
| Statut de livraison | À compléter : Validée ou Non validée |
