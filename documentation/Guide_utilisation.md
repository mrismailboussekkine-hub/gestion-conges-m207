# Guide d'utilisation

Pour installer l'application, voir le [README](../README.md#installation). Les comptes de test sont dans [backend/README.md](../backend/README.md).

## Se connecter

Ouvrir `http://localhost:5173`, écrire son identifiant et son mot de passe, puis cliquer sur **Se connecter**. Le menu en haut change selon le rôle.

## Employé

**Tableau de bord** : les jours restants, acquis et pris, les congés de l'année et la liste de ses demandes.

![Tableau de bord](captures/1_tableau_de_bord.png)

**Faire une demande**

1. Cliquer sur **Nouvelle demande**.
2. Choisir le type et les dates. Le nombre de jours disponibles est affiché sous le type.
3. Ajouter un motif et un justificatif (PDF, JPG ou PNG, 2 Mo maximum) si besoin.
4. Cliquer sur **Envoyer la demande**. Elle prend le statut « En attente ».

![Demande de congé](captures/2_demande.png)

**Modifier ou supprimer** : possible seulement si la demande est « En attente ». Après la décision du RH, elle est verrouillée.

**La réponse** : le statut devient « Acceptée » ou « Refusée ». La date, le nom du RH et son commentaire sont affichés sous le statut.

## Responsable

**Mon équipe** montre les demandes des employés du même service. Le responsable les consulte, mais c'est le RH qui décide.

![Mon équipe](captures/4_mon_equipe.png)

## RH

**Traiter une demande**

1. Ouvrir **Espace RH**.
2. Cliquer sur **Traiter** : le motif, le solde et le justificatif sont affichés.
3. Écrire un commentaire si besoin, puis cliquer sur **Accepter** ou **Refuser**.

Le solde diminue après une acceptation. Les onglets Acceptées et Refusées servent d'historique. Le RH ne peut pas traiter sa propre demande.

![Espace RH](captures/3_espace_rh.png)

**Statistiques** : nombre de demandes et jours acceptés par mois, par type et par service.

![Statistiques](captures/7_statistiques.png)

## Administrateur

![Administration](captures/5_administration.png)

| Onglet | Utilisation |
|---|---|
| Employés | Ajouter un compte, changer son rôle, son service ou son mot de passe |
| Services | Ajouter, modifier ou supprimer un service |
| Types de congé | Ajouter, modifier ou supprimer un type |
| Types d'employé | Choisir le nombre de jours de congé par mois |
| Soldes | Corriger un solde, ou créer les soldes d'une nouvelle année |

Les soldes de l'année en cours et de l'année suivante sont créés automatiquement : chaque employé reçoit ses jours par mois x 12. Pour une année plus loin, écrire l'année puis cliquer sur **Créer les soldes**.

![Soldes](captures/6_soldes.png)

## Messages fréquents

| Message | Solution |
|---|---|
| Le serveur ne répond pas. | Démarrer Laravel (`php artisan serve`) et MySQL |
| Trop d'essais. Réessayez dans 60 secondes. | Attendre une minute. Mot de passe oublié : l'administrateur en donne un nouveau |
| Solde insuffisant pour 2027. | Choisir moins de jours, ou supprimer une demande en attente |
| Il n'y a pas de solde pour l'année 2030. | L'année est trop loin : l'administrateur peut créer les soldes de cette année |
| Vous avez déjà une demande du ... au ... | Choisir d'autres dates, ou modifier l'ancienne demande |
