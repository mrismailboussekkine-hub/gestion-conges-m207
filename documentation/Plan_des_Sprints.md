# Plan des Sprints

Ce fichier montre qui fait quoi, dans quelle branche et dans quel dossier.
Le suivi des tâches (To Do, In Progress, Done) se fait dans **Jira**, pas ici.

Les dates sont provisoires, à confirmer avec Mme BAKHT SAIDA.

## Sprint 1 – Analyse et conception (23 au 25 décembre)

**But :** comprendre le besoin. Pas de code.

| Tâche | Jira | Membre | Travail | Où |
|---|---|---|---|---|
| TASK-01 | GSCON-41 | Ismail | Product Backlog | Jira |
| TASK-02 | GSCON-42 | Aya | Maquettes des 3 écrans | `documentation/` |
| TASK-03 | GSCON-43 | Meriem | Cahier des charges | `documentation/` |
| TASK-04 | GSCON-44 | Mme BAKHT SAIDA | Validation des besoins | Jira |
| TASK-21 | GSCON-8 | Ismail | Dépôt GitHub | GitHub |

## Sprint 2 – Base de données et authentification (25 au 27 décembre)

**But :** un utilisateur peut se connecter.

| Ordre | Tâche | Jira | Membre | Branche | Où |
|---|---|---|---|---|---|
| 1 | TASK-07 – MCD, MLD, script SQL | GSCON-47 | Omaima | `feature/base-de-donnees` | `documentation/` et `database/` |
| 1 | TASK-22 – Diagramme de cas d'utilisation | GSCON-65 | Omaima | `feature/diagramme-uml` | `documentation/` |
| 2 | TASK-05 – Laravel et connexion | GSCON-45 | Anas | `feature/authentification` | `backend/` |
| 2 | TASK-06 – React, pages Connexion et Tableau de bord | GSCON-46 | Aya | `feature/pages-react` | `frontend/` |

Anas attend les noms des tables de TASK-07 avant de créer les tables dans Laravel.

## Sprint 3 – Gestion des demandes (27 au 29 décembre)

**But :** un employé dépose une demande et voit ses demandes.

| Ordre | Tâche | Jira | Membre | Branche | Où |
|---|---|---|---|---|---|
| 1 | TASK-08 – Modèles, migrations et API | GSCON-48 | Anas | `feature/api-demandes` | `backend/` |
| 1 | TASK-09 – Formulaire de demande | GSCON-49 | Aya | `feature/formulaire-demande` | `frontend/` |
| 1 | TASK-10 – Scénarios de test | GSCON-50 | Meriem | `feature/scenarios-tests` | `documentation/` |
| 2 | TASK-11 – Liste des demandes | GSCON-51 | Youssra | `feature/liste-demandes` | `frontend/` |
| 2 | TASK-23 – Intégration continue (CI) | GSCON-66 | Ismail | `feature/ci` | `.github/workflows/` |

## Sprint 4 – Validation et interfaces (29 au 30 décembre)

**But :** le RH accepte ou refuse, et l'employé voit la réponse.

| Ordre | Tâche | Jira | Membre | Branche | Où |
|---|---|---|---|---|---|
| 1 | TASK-12 – API accepter ou refuser | GSCON-52 | Anas | `feature/api-decision` | `backend/` |
| 1 | TASK-15 – Interface RH | GSCON-55 | Youssra | `feature/interface-rh` | `frontend/` |
| 1 | TASK-16 – Solde de congé | GSCON-56 | Omaima | `feature/solde-conge` | `backend/` et `database/` |
| 2 | TASK-13 – Relier React aux API | GSCON-53 | Aya | `feature/connexion-api` | `frontend/` |
| 2 | TASK-14 – Historique des décisions | GSCON-54 | Meriem | `feature/historique` | `frontend/` |

## Sprint 5 – Tests et livraison (30 au 31 décembre)

**But :** application testée, documentée et prête pour la démonstration.

| Ordre | Tâche | Jira | Membre | Branche | Où |
|---|---|---|---|---|---|
| 1 | TASK-19 – Tests fonctionnels | GSCON-59 | Meriem | `feature/rapport-tests` | `documentation/` |
| 1 | TASK-20 – Guide d'installation et d'utilisation | GSCON-60 | Youssra | `feature/guide-utilisation` | `documentation/` |
| 1 | TASK-24 – Plan de déploiement et fiche de livraison | GSCON-67 | Ismail | `feature/plan-deploiement` | `documentation/` |
| 2 | TASK-18 – Corrections du backend | GSCON-58 | Anas | `feature/corrections-backend` | `backend/` |
| 3 | TASK-17 – Démonstration finale | GSCON-57 | Ismail | `feature/demonstration` | `documentation/` |

**Ordre 1** : à commencer au début du Sprint. **Ordre 2 et 3** : après les tâches précédentes.
