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

Mot de passe : `123456`, sauf pour `ismail.boussekkine` : `12345678`. Ces comptes servent seulement sur nos PC. En production, les mots de passe sont dans `COMPTES_PASSWORD` et `ISMAIL_PASSWORD`.

| Login | Rôle |
|---|---|
| `oumaima.hamdach` | employe |
| `ismail.boussekkine` | admin, avec responsable = oui |
| `meryem.arjaoui` | rh |
| `anas.rhazali` | admin |

## Routes

La liste complète est dans `documentation/Contrat_API.md`.

- Pour tous : connexion, profil, demandes, soldes, types de congé
- RH : décision et statistiques
- Administrateur : employés, services, types, soldes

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
