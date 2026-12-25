import { useState } from 'react';
import AdminList from './AdminList.jsx';
import Balances from './Balances.jsx';
import { ecrireJours } from '../dates.js';

const roles = { employe: 'Employé', rh: 'RH', admin: 'Administrateur' };

// Chaque liste utilise le même composant AdminList. Ici on décrit seulement ses colonnes et ses champs.
const listes = {
  employes: {
    titre: 'Employés',
    ajout: 'Ajouter un employé',
    cle: 'cin',
    nom: e => e.prenom + ' ' + e.nom,
    colonnes: [
      ['Employé', e => e.prenom + ' ' + e.nom],
      ['Identifiant', e => e.login],
      ['Rôle', e => roles[e.role]],
      ['Responsable', e => (e.responsable === 'oui' ? 'Oui' : 'Non')],
      ['Service', e => e.service.nom_service]
    ],
    champs: [
      { nom: 'cin', label: 'CIN', creation: true },
      { nom: 'login', label: 'Identifiant' },
      { nom: 'prenom', label: 'Prénom' },
      { nom: 'nom', label: 'Nom' },
      { nom: 'password', label: 'Mot de passe', type: 'password', aide: 'Laissez vide pour garder le mot de passe actuel.' },
      { nom: 'role', label: 'Rôle', options: Object.entries(roles), defaut: 'employe' },
      { nom: 'responsable', label: 'Responsable du service', options: [['non', 'Non'], ['oui', 'Oui']], defaut: 'non' },
      { nom: 'id_service', label: 'Service', source: 'services', valeur: 'id_service', texte: 'nom_service' },
      { nom: 'id_type_emp', label: "Type d'employé", source: 'types-employes', valeur: 'id_type_emp', texte: 'type_emp' },
      { nom: 'nom_entite', label: 'Entité' },
      { nom: 'date_naiss', label: 'Date de naissance', type: 'date' },
      { nom: 'date_deb', label: 'Date de début', type: 'date' },
      { nom: 'adresse', label: 'Adresse' }
    ]
  },
  services: {
    titre: 'Services',
    ajout: 'Ajouter un service',
    cle: 'id_service',
    nom: s => s.nom_service,
    colonnes: [['Service', s => s.nom_service], ['Fonctionnalité', s => s.fonctionnalite || '']],
    champs: [{ nom: 'nom_service', label: 'Nom du service' }, { nom: 'fonctionnalite', label: 'Fonctionnalité' }]
  },
  'types-conges': {
    titre: 'Types de congé',
    ajout: 'Ajouter un type de congé',
    cle: 'id_type',
    nom: t => t.libelle_type,
    colonnes: [
      ['Type', t => t.libelle_type],
      ['Description', t => t.description || ''],
      ['Prix', t => (t.prix_type === null ? '' : t.prix_type.toLocaleString('fr-FR'))]
    ],
    champs: [
      { nom: 'libelle_type', label: 'Nom du type' },
      { nom: 'prix_type', label: 'Prix (facultatif)', type: 'number', pas: '0.01' },
      { nom: 'description', label: 'Description' }
    ]
  },
  'types-employes': {
    titre: "Types d'employé",
    ajout: "Ajouter un type d'employé",
    cle: 'id_type_emp',
    nom: t => t.type_emp,
    colonnes: [['Type', t => t.type_emp], ['Congé par mois', t => ecrireJours(t.nb_par_mois)]],
    champs: [
      { nom: 'type_emp', label: 'Nom du type' },
      { nom: 'nb_par_mois', label: 'Jours de congé par mois', type: 'number', pas: '0.1' }
    ]
  }
};

export default function Administration() {
  const [onglet, setOnglet] = useState('employes');

  return (
    <>
      <header className="page-header">
        <h1>Administration</h1>
      </header>

      <div className="filters">
        {Object.entries(listes).map(([route, liste]) => (
          <button key={route} className={onglet === route ? 'active' : ''} onClick={() => setOnglet(route)}>
            {liste.titre}
          </button>
        ))}
        <button className={onglet === 'soldes' ? 'active' : ''} onClick={() => setOnglet('soldes')}>Soldes</button>
      </div>

      {onglet === 'soldes' ? <Balances /> : <AdminList key={onglet} route={onglet} liste={listes[onglet]} />}
    </>
  );
}
