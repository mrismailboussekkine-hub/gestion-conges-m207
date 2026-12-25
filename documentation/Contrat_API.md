# Contrat API – Gestion des congés

Ce fichier est l'accord entre Anas (Laravel) et Aya (React). Les deux utilisent exactement ces routes et ces champs. Pour changer quelque chose, prévenir Ismail d'abord.

## 1. Règles générales

- Adresse en local : `http://127.0.0.1:8000/api`
- Dans React, fichier `.env` : `VITE_API_URL=http://127.0.0.1:8000/api`
- Header pour toutes les requêtes : `Accept: application/json`
- Header pour les routes protégées : `Authorization: Bearer TOKEN`
- Dates au format `AAAA-MM-JJ`, par exemple `2027-01-04`

L'adresse `http://10.231.0.125:8000/api` marche seulement si Aya et Anas sont sur le même réseau Wi-Fi et si Anas lance Laravel avec `php artisan serve --host=0.0.0.0`.

## 2. Liste des routes

| Méthode | Route | Fonction | Qui | État |
|---|---|---|---|---|
| POST | `/login` | Connexion | Tous | Sprint 2, prêt |
| POST | `/logout` | Déconnexion | Connecté | Sprint 2, prêt |
| GET | `/user` | Profil connecté | Connecté | Sprint 2, prêt |
| GET | `/types-conges` | Liste des types pour le formulaire | Connecté | Sprint 3 |
| GET | `/demandes` | Liste des demandes autorisées | Connecté | Sprint 3 |
| POST | `/demandes` | Créer une demande | Connecté | Sprint 3 |
| GET | `/demandes/{id}` | Voir une demande | Connecté, selon les droits | Sprint 3 |
| PUT | `/demandes/{id}` | Modifier sa demande « En attente » | Employé | Sprint 3 |
| PATCH | `/demandes/{id}/decision` | Accepter ou refuser | RH | Sprint 4 |
| GET | `/soldes-conges` | Solde de l'employé connecté | Connecté | Sprint 4 |

On utilise `/demandes` et pas `/conges`, comme dans le sujet. On utilise une seule route `/decision`, pas `/accepter` et `/refuser`.

## 3. Connexion

`POST /login`

```json
{
  "login": "oumaima.hamdach",
  "password": "123456"
}
```

Réponse 200 :

```json
{
  "message": "Connexion réussie.",
  "employee": {
    "cin": "AA111111",
    "nom": "Hamdach",
    "prenom": "Oumaima",
    "login": "oumaima.hamdach",
    "role": "employe",
    "nom_entite": "Siege",
    "id_service": 1,
    "id_type_emp": 2
  },
  "token": "TOKEN"
}
```

Réponse 401 si le login ou le mot de passe est faux :

```json
{
  "message": "Identifiant ou mot de passe incorrect."
}
```

## 4. Les rôles

React lit `employee.role` après la connexion :

| Valeur | Compte | Espace à afficher |
|---|---|---|
| `employe` | Employé | Son solde et ses demandes |
| `responsable` | Responsable | Ses demandes et celles de son équipe |
| `rh` | RH | Toutes les demandes, avec Accepter et Refuser |
| `admin` | Administrateur | Gestion des comptes |

React cache ou affiche les pages. Laravel vérifie quand même les droits à chaque requête.

## 5. Types de congé

`GET /types-conges`

```json
[
  { "id_type": 1, "libelle_type": "Annuel", "description": "Congé annuel" },
  { "id_type": 2, "libelle_type": "Maladie", "description": "Congé maladie avec justificatif" }
]
```

## 6. Créer une demande

`POST /demandes`

| Champ | Obligatoire | Exemple |
|---|---|---|
| `id_type` | Oui | `1` |
| `date_debut` | Oui | `2027-01-04` |
| `date_fin` | Oui, égale ou après `date_debut` | `2027-01-08` |
| `motif` | Non | `Congé annuel` |
| `piece_justificative` | Non (fichier) | `certificat.pdf` |

- Sans fichier : envoyer du JSON. Avec un fichier : envoyer un `FormData`.
- React n'envoie pas `cin_employe`, `nbj_dem` ni `statut`. Laravel prend l'employé connecté, calcule le nombre de jours et met « En attente ».

Réponse 201 : `message` et `demande`, avec les mêmes champs que dans la partie 7.

Réponse 422 si un champ est faux :

```json
{
  "message": "La date de fin ne peut pas être avant la date de début.",
  "errors": {
    "date_fin": ["La date de fin ne peut pas être avant la date de début."]
  }
}
```

## 7. Liste des demandes

`GET /demandes`

- Employé : seulement ses demandes
- Responsable : les demandes de son service
- RH : toutes les demandes

```json
[
  {
    "id_demande": 1,
    "id_type": 1,
    "libelle_type": "Annuel",
    "date_debut": "2027-01-04",
    "date_fin": "2027-01-08",
    "nbj_dem": 5,
    "motif": "Congé annuel",
    "piece_justificative": null,
    "statut": "En attente",
    "commentaire": null,
    "date_decision": null,
    "employe": { "cin": "AA111111", "nom": "Hamdach", "prenom": "Oumaima" }
  }
]
```

`statut` a trois valeurs : `En attente`, `Acceptée`, `Refusée`.

## 8. Accepter ou refuser

`PATCH /demandes/{id}/decision`

```json
{
  "decision": "Acceptée",
  "commentaire": "Bon congé"
}
```

`decision` vaut `Acceptée` ou `Refusée`. Le commentaire est facultatif.

| Réponse | Cas |
|---|---|
| 200 | Décision enregistrée |
| 403 | L'utilisateur n'est pas RH, ou c'est sa propre demande |
| 422 | La demande est déjà traitée |

## 9. Solde

`GET /soldes-conges`

```json
{
  "annee": 2027,
  "nbj": 22,
  "date_dernier_mise_a_jour": "2026-12-24"
}
```
