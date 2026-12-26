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
| POST | `/login` | Connexion | Tous | Prêt |
| POST | `/logout` | Déconnexion | Connecté | Prêt |
| GET | `/user` | Profil connecté | Connecté | Prêt |
| GET | `/types-conges` | Liste des types pour le formulaire | Connecté | Prêt |
| GET | `/demandes` | Liste des demandes autorisées | Connecté | Prêt |
| POST | `/demandes` | Créer une demande | Connecté | Prêt |
| GET | `/demandes/{id}` | Voir une demande | Connecté, selon les droits | Prêt |
| PUT | `/demandes/{id}` | Modifier sa demande « En attente » | Auteur de la demande | Prêt |
| DELETE | `/demandes/{id}` | Supprimer sa demande « En attente » | Auteur de la demande | Prêt |
| GET | `/demandes/{id}/justificatif` | Télécharger le justificatif | Connecté, selon les droits | Prêt |
| PATCH | `/demandes/{id}/decision` | Accepter ou refuser | RH | Prêt |
| GET | `/soldes-conges` | Soldes de l'employé connecté | Connecté | Prêt |
| GET | `/statistiques?annee=2027` | Statistiques d'une année | RH | Prêt |
| GET, POST | `/employes` | Liste, ajout d'un employé | Administrateur | Prêt |
| PUT, DELETE | `/employes/{cin}` | Modifier, supprimer un employé | Administrateur | Prêt |
| GET, POST | `/services` | Liste, ajout d'un service | Administrateur | Prêt |
| PUT, DELETE | `/services/{id}` | Modifier, supprimer un service | Administrateur | Prêt |
| GET, POST | `/types-employes` | Liste, ajout d'un type d'employé | Administrateur | Prêt |
| PUT, DELETE | `/types-employes/{id}` | Modifier, supprimer un type d'employé | Administrateur | Prêt |
| POST | `/types-conges` | Ajout d'un type de congé | Administrateur | Prêt |
| PUT, DELETE | `/types-conges/{id}` | Modifier, supprimer un type de congé | Administrateur | Prêt |
| GET, POST | `/soldes-employes` | Tous les soldes, création d'une année (`annee`) | Administrateur | Prêt |
| PUT | `/soldes-employes/{id}` | Modifier un solde (`nbj`) | Administrateur | Prêt |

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
    "responsable": "non",
    "nom_entite": "Siege",
    "id_service": 1,
    "id_type_emp": 2
  },
  "token": "TOKEN"
}
```

Après 5 mots de passe faux, le compte attend une minute : réponse 429, « Trop d'essais. Réessayez dans 60 secondes. »

Réponse 401 si le login ou le mot de passe est faux :

```json
{
  "message": "Identifiant ou mot de passe incorrect."
}
```

## 4. Les rôles

React lit `employee.role` et `employee.responsable` après la connexion :

| Champ | Compte | Espace à afficher |
|---|---|---|
| `role` = `employe` | Employé | Son solde et ses demandes |
| `responsable` = `oui` | Responsable | Ses demandes et celles de son service |
| `role` = `rh` | RH | Toutes les demandes, avec Accepter et Refuser |
| `role` = `admin` | Administrateur | Gestion des comptes |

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
    "employe": { "cin": "AA111111", "nom": "Hamdach", "prenom": "Oumaima" }
  }
]
```

`statut` a trois valeurs : `En attente`, `Acceptée`, `Refusée`. `commentaire`, `date_decision` et `validateur` sont vides (`null`) avant la décision du RH. `GET /demandes/{id}` ajoute `soldes` : le solde de l'employé pour les années de la demande.

### Modifier ou supprimer

`PUT /demandes/{id}` prend les mêmes champs que la création. Pour envoyer un fichier, React fait un `POST` avec `_method=PUT`.

| Réponse | Cas |
|---|---|
| 200 | Demande modifiée ou supprimée |
| 403 | La demande appartient à un autre employé |
| 404 | La demande n'existe pas |
| 422 | La demande est déjà acceptée ou refusée, un champ est faux, le solde est insuffisant, ou l'employé a déjà une demande pour ces jours |

### Règle du solde

- Un type de congé est limité s'il existe dans la table `solde_conge`. Dans les données de test : Annuel. Maladie et Exceptionnel ne sont pas limités.
- Jours disponibles = solde de l'année moins les jours des autres demandes « En attente ».
- Une demande qui passe d'une année à l'autre est comptée sur les deux années.
- L'année en cours et la suivante ont toujours un solde : Laravel le crée tout seul (`nb_par_mois` x 12). Pour une année plus loin, l'administrateur crée les soldes.
- Le solde diminue quand le RH accepte. Un refus ne le change pas.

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
| 422 | La demande est déjà traitée, ou le solde est insuffisant |

## 9. Soldes

`GET /soldes-conges` renvoie une ligne par type de congé, l'année la plus récente en premier :

```json
[
  {
    "id_type": 1,
    "libelle_type": "Annuel",
    "nbj": 13,
    "en_attente": 5,
    "pris": 5,
    "acquis": 18,
    "annee": 2027,
    "DateDernier_Mise_Jour": "2026-12-24"
  }
]
```

## 10. Règles de l'administration

- Un nouvel employé reçoit un solde pour chaque année déjà ouverte : `nb_par_mois` x 12.
- Mot de passe vide dans une modification : l'ancien est gardé. Le mot de passe n'est jamais renvoyé par l'API.
- L'administrateur ne peut pas supprimer son compte ni enlever son propre rôle.
- Un employé qui a des demandes ou des décisions ne peut pas être supprimé.
- Un service ou un type utilisé ne peut pas être supprimé.
