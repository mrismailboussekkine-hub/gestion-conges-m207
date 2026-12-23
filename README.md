# Gestion des demandes de congé

Projet de synthèse M207 – Développement Full Stack, OFPPT.

Application Web qui permet aux employés de déposer et suivre leurs demandes de congé, et au service RH de les accepter ou de les refuser.

## Technologies

- Frontend : React
- Backend : Laravel (API)
- Base de données : MySQL
- Gestion de projet : Scrum avec Jira

## Fonctionnalités

- Connexion selon le rôle : employé, responsable, RH, administrateur
- Dépôt d'une demande de congé
- Suivi des demandes : En attente, Acceptée, Refusée
- Consultation du solde et de l'historique
- Traitement des demandes par le RH

## Organisation du dépôt

| Dossier | Contenu |
|---|---|
| `frontend/` | Application React (ajoutée au Sprint 2) |
| `backend/` | API Laravel (ajoutée au Sprint 2) |
| `database/` | Script SQL de création des tables |
| `documentation/` | Cahier des charges, maquettes, MCD et MLD |

## Documentation

- [Plan des Sprints](documentation/Plan_des_Sprints.md) : qui fait quoi et dans quelle branche
- [Guide Git](documentation/Guide_Git.md) : comment envoyer son travail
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

À compléter au Sprint 2, après l'installation de Laravel et de React.
