# Frontend – Gestion des congés

Interface React (Vite) de l'application.

## Lancer le projet

1. Démarrer d'abord Laravel (voir `backend/README.md`).
2. Dans le dossier `frontend` :

```bash
npm install
cp .env.example .env
npm run dev
```

3. Ouvrir `http://localhost:5173`.

Compte de test : `oumaima.hamdach` avec le mot de passe `123456`.

## Organisation

| Fichier | Rôle |
|---|---|
| `src/App.jsx` | Choisit la page à afficher et garde l'employé connecté |
| `src/api.js` | Appels à Laravel : connexion, profil, déconnexion |
| `src/data.js` | Données fictives des demandes, avec les champs de `Contrat_API.md` |
| `src/dates.js` | Format des dates et calcul de la durée |
| `src/components/Login.jsx` | Page de connexion |
| `src/components/Sidebar.jsx` | Menu et déconnexion |
| `src/components/Dashboard.jsx` | Solde, compteurs et liste des demandes |
| `src/components/YearStrip.jsx` | Les congés placés sur l'année |
| `src/components/LeaveRequest.jsx` | Formulaire de demande |

## Ce qui est réel et ce qui est fictif

- **Réel :** connexion, message d'erreur, rôle, profil et déconnexion. Tout passe par Laravel.
- **Fictif jusqu'au Sprint 3 :** les demandes et le solde. Une demande ajoutée disparaît quand on recharge la page.

La durée compte tous les jours, samedi et dimanche compris. Pour changer cette règle, modifier `nombreDeJours` dans `src/dates.js`.

La police Schibsted Grotesk est libre (licence OFL).
