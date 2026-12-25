# Backend – Gestion des congés

API Laravel 12 avec Sanctum et MySQL.

## Installation

1. Démarrer MySQL et créer une base vide `gestion_conges`.
2. Dans le dossier `backend` :

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

L'API répond sur `http://127.0.0.1:8000/api`.

Si MySQL a un mot de passe, l'écrire dans `.env` (`DB_PASSWORD`). Ne jamais envoyer `.env` sur GitHub.

Pour recommencer avec une base propre : `php artisan migrate:fresh --seed`

## Comptes de test

Mot de passe de tous les comptes : `123456`

| Login | Rôle |
|---|---|
| `oumaima.hamdach` | employe |
| `ismail.bouskine` | employe, avec responsable = oui |
| `meryem.arjaoui` | rh |
| `anas.rhazali` | admin |

## Routes

La liste complète est dans `documentation/Contrat_API.md`.

| Méthode | Route | Fonction |
|---|---|---|
| POST | `/api/login` | Se connecter |
| POST | `/api/logout` | Se déconnecter |
| GET | `/api/user` | Profil connecté |
| GET | `/api/types-conges` | Types de congé |
| GET | `/api/soldes-conges` | Soldes de l'employé connecté |
| GET, POST | `/api/demandes` | Voir la liste, créer une demande |
| GET, PUT, DELETE | `/api/demandes/{id}` | Voir, modifier ou supprimer une demande |

Exemple pour `POST /api/login` :

```json
{
  "login": "oumaima.hamdach",
  "password": "123456"
}
```

Pour les routes avec token, ajouter dans Postman : `Authorization` → `Bearer Token`.

## Les rôles

Le rôle est dans `employe.role` : `employe`, `rh` ou `admin`. Un responsable a `employe.responsable` = `oui`. Pour protéger une route : `->middleware('role:rh')`.

## Tests

```bash
php artisan test
```
