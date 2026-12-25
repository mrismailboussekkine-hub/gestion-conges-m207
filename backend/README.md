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
| `ismail.bouskine` | responsable |
| `meryem.arjaoui` | rh |
| `anas.rhazali` | admin |

## Routes du Sprint 2

| Méthode | Route | Token | Réponse |
|---|---|---|---|
| POST | `/api/login` | Non | 200 : `employee` et `token`. 401 : identifiant ou mot de passe incorrect. 422 : champ vide |
| GET | `/api/user` | Oui | 200 : `employee`. 401 : pas de token |
| POST | `/api/logout` | Oui | 200 : le token est supprimé |

Exemple pour `POST /api/login` :

```json
{
  "login": "oumaima.hamdach",
  "password": "123456"
}
```

Pour les routes avec token, ajouter dans Postman : `Authorization` → `Bearer Token`.

## Les rôles

Le rôle est dans `employe.role`. Pour protéger une route : `->middleware('role:rh')`.

## Tests

```bash
php artisan test
```
