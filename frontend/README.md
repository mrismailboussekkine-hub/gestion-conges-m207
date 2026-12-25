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
| `src/api.js` | Appels à Laravel : connexion, demandes, soldes et types |
| `src/statuts.js` | Les statuts et leur couleur |
| `src/dates.js` | Format des dates et calcul de la durée |
| `src/components/Login.jsx` | Page de connexion |
| `src/components/Sidebar.jsx` | Menu et déconnexion |
| `src/components/Dashboard.jsx` | Solde, compteurs et liste des demandes |
| `src/components/YearStrip.jsx` | Les congés placés sur l'année |
| `src/components/LeaveRequest.jsx` | Formulaire pour créer ou modifier une demande |
| `src/components/RhRequests.jsx` | Espace RH, et « Mon équipe » pour le responsable |
| `src/components/Statistics.jsx` | Statistiques du RH |
| `src/components/Administration.jsx` | Onglets de l'administrateur |
| `src/components/AdminList.jsx` | Liste et formulaire pour les employés, les services et les types |
| `src/components/Balances.jsx` | Soldes de tous les employés |

## Règles des demandes

- Une demande « En attente » peut être modifiée ou supprimée par son auteur.
- Une demande acceptée ou refusée est verrouillée.
- Laravel vérifie ces règles à chaque requête. React affiche seulement les bons boutons.

La durée compte tous les jours, samedi et dimanche compris. Pour changer cette règle, modifier `nombreDeJours` dans `src/dates.js` et `valider` dans `DemandeController.php`.

La police Schibsted Grotesk est libre (licence OFL).
