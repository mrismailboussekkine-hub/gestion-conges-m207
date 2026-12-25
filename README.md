# Gestion des demandes de congé

Projet de synthèse M207 – Développement Full Stack, OFPPT.

Application Web qui permet aux employés de déposer et suivre leurs demandes de congé, et au service RH de les accepter ou de les refuser.

## Technologies

- Frontend : React
- Backend : Laravel (API)
- Base de données : MySQL
- Gestion de projet : Scrum avec Jira

## Fonctionnalités

| Acteur | Ce qu'il peut faire |
|---|---|
| Tous | Se connecter, déposer une demande, la modifier ou la supprimer si elle est « En attente », voir son solde et les réponses |
| Responsable | Consulter les demandes de son service |
| RH | Accepter ou refuser les demandes, voir l'historique et les statistiques |
| Administrateur | Gérer les employés, les rôles, les services, les types et les soldes |

## Organisation du dépôt

| Dossier | Contenu |
|---|---|
| `frontend/` | Application React |
| `backend/` | API Laravel |
| `database/` | Script SQL des 7 tables et données de test |
| `documentation/` | Conception, contrat API, guide, tests et déploiement |
| `.github/workflows/` | Intégration continue : tests à chaque modification |
| `1_installer.bat`, `2_lancer.bat` | Installer et lancer l'application sur Windows |

## Documentation

- [Plan des Sprints](documentation/Plan_des_Sprints.md) : qui fait quoi et dans quelle branche
- [Guide Git](documentation/Guide_Git.md) : comment envoyer son travail
- [Guide d'utilisation](documentation/Guide_utilisation.md)
- [Contrat API](documentation/Contrat_API.md)
- [Rapport de tests](documentation/Rapport_de_tests.md)
- [Plan de déploiement](documentation/Plan_de_deploiement.md)
- [Cahier des charges](documentation/Cahier_des_charges_Gestion_Conges.pdf)
- [Maquettes](documentation/Maquettes_Gestion_Conges.pdf)

## Équipe

| Membre | Rôle |
|---|---|
| Ismail | Scrum Master |
| Anas | Backend |
| Aya | Frontend |
| Omaima | Base de données |
| Meriem | Analyse, documentation et tests |
| Youssra | Interfaces, tests et guide utilisateur |

## Règles de travail

1. Une branche par tâche, par exemple `feature/authentification`.
2. Pas de push direct dans `main` : chaque modification passe par une Pull Request.
3. Un autre membre vérifie le code avant la fusion.
4. Ne jamais envoyer le fichier `.env` ni un mot de passe.

## Installation

Il faut PHP 8.2 ou plus, Composer, Node.js et MySQL (Wamp). MySQL doit être démarré.

**Avec Windows et Wamp** : double-cliquer sur `1_installer.bat` (la première fois), puis sur `2_lancer.bat`. Attention : `1_installer.bat` efface la base `gestion_conges` et la recrée.

**À la main :**

**Laravel**, dans un premier terminal :

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

**React**, dans un deuxième terminal :

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

Ouvrir `http://localhost:5173`. Les comptes de test sont dans [backend/README.md](backend/README.md).

Après une mise à jour des tables : `php artisan migrate:fresh --seed`. Cette commande efface les données de la base.
