# Rapport de tests

| Élément | Valeur |
|---|---|
| Date | 25/12/2026 |
| Version | `main`, avant la version 1.0.0 |
| Tests Laravel | 56 tests, tous réussis |
| Tests React | 5 tests, tous réussis |
| Intégration continue | GitHub Actions, Pull Request #17 : Laravel et React réussis |
| Tests dans le navigateur | Chrome, avec Laravel et MySQL (MariaDB) |

Ces résultats viennent de tests automatiques. La vérification à la main est à faire par l'équipe : remplir la dernière colonne avec le prénom et la date.

## Scénarios du sujet

| ID | Action | Données | Résultat attendu | Résultat obtenu | Statut | Vérifié à la main |
|---|---|---|---|---|---|---|
| T01 | Connexion avec identifiants valides | `oumaima.hamdach` | Accès autorisé | Le tableau de bord s'ouvre | Réussi | |
| T02 | Connexion avec mot de passe incorrect | mauvais mot de passe | Accès refusé | « Identifiant ou mot de passe incorrect. » | Réussi | |
| T03 | Dépôt avec dates valides | Annuel, du 01/10/2027 au 08/10/2027 | Demande enregistrée | Demande « En attente », 8 jours | Réussi | |
| T04 | Date de fin antérieure à la date de début | du 04/10/2027 au 01/10/2027 | Erreur de validation | « La date de fin ne peut pas être avant la date de début. » | Réussi | |
| T05 | Consultation des demandes d'un autre employé | Oumaima ouvre `/api/demandes/4` (Aya) | Accès refusé | Erreur 403, « Accès refusé. » | Réussi | |
| T06 | Validation par RH autorisé | Meryem accepte la demande 3 | Décision enregistrée | « Acceptée », solde de 13 à 8 jours, ligne dans l'historique | Réussi | |
| T07 | Validation d'une demande déjà traitée | deuxième décision sur la demande 3 | Opération refusée | « Cette demande est déjà traitée. » | Réussi | |
| T08 | Consultation du solde | Oumaima | Solde affiché correctement | 13 jours, dont 5 en attente | Réussi | |

## Autres scénarios

| ID | Action | Résultat obtenu | Statut |
|---|---|---|---|
| T09 | Demander plus de jours que le solde disponible | « Solde insuffisant pour 2027. » | Réussi |
| T10 | Modifier ou supprimer une demande acceptée | Refusé, la demande est verrouillée | Réussi |
| T11 | Demander deux fois les mêmes jours | « Vous avez déjà une demande du 10/05/2027 au 14/05/2027. » | Réussi |
| T12 | Le RH traite sa propre demande | Refusé | Réussi |
| T13 | Un employé ou un responsable essaie de décider | Erreur 403 | Réussi |
| T14 | Un employé ouvre une route de l'administrateur | Erreur 403 | Réussi |
| T15 | Ajouter un employé, puis se connecter avec son compte | Compte créé, solde créé, connexion réussie | Réussi |
| T16 | L'administrateur enlève son propre rôle | Refusé | Réussi |
| T17 | Joindre un fichier `.exe` | Refusé | Réussi |
| T18 | Écrire cinq fois un mot de passe faux | « Trop d'essais », le compte attend une minute | Réussi |
| T19 | L'administrateur ajoute un employé, un responsable et un RH, puis change un rôle | Chaque compte se connecte et voit ses pages | Réussi |

## Types de tests

| Type | Où |
|---|---|
| Unitaire | `backend/tests/Unit/CongeTest.php`, `frontend/tests/dates.test.js` (calcul du nombre de jours) |
| Intégration | `backend/tests/Feature/` (API et base de données) |
| Sécurité | T05, T13, T14 |
| Validation | Parcours complet : demande, décision du RH, réponse affichée |

## Anomalies trouvées et corrigées

| Anomalie | Correction |
|---|---|
| Installation impossible avec Wamp : « Specified key was too long » | Tables en InnoDB |
| Un congé du 31/12/2026 au 05/01/2027 n'était pas affiché sur l'année 2027 | Le calendrier coupe le congé au début de l'année |
| On pouvait demander plus de jours que le solde | Contrôle dans Laravel, demandes en attente comprises |
| On pouvait demander deux fois les mêmes jours | Contrôle des dates dans Laravel |
| Avec Xdebug, l'envoi d'une demande donnait une erreur 500 (trouvé par la CI) | Comparaison directe des deux dates |
| Après la création des soldes 2028, le tableau de bord affichait 2028 | L'année en cours ou la prochaine est affichée, avec un choix d'année |
| Une demande pour décembre 2026 était refusée : « Il n'y a pas de solde pour l'année 2026. » | Laravel crée le solde de l'année en cours et de la suivante |
| On pouvait essayer des mots de passe sans limite | Cinq erreurs au maximum, puis une minute d'attente |

## Relancer les tests

```bash
cd backend
php artisan test
cd ../frontend
npm test
```

GitHub Actions lance aussi ces tests à chaque Pull Request (`.github/workflows/ci.yml`).
