// Données fictives avec les mêmes champs que Contrat_API.md.
// Au Sprint 3, elles seront remplacées par GET /demandes et GET /types-conges.

export const ANNEE = 2027;
export const JOURS_ACQUIS = 22;

export const typesConge = [
  { id_type: 1, libelle_type: 'Annuel' },
  { id_type: 2, libelle_type: 'Maladie' },
  { id_type: 3, libelle_type: 'Exceptionnel' }
];

export const demandesFictives = [
  { id_demande: 4, libelle_type: 'Annuel', date_debut: '2027-08-02', date_fin: '2027-08-13', nbj_dem: 12, statut: 'En attente' },
  { id_demande: 3, libelle_type: 'Annuel', date_debut: '2027-05-10', date_fin: '2027-05-14', nbj_dem: 5, statut: 'En attente' },
  { id_demande: 2, libelle_type: 'Exceptionnel', date_debut: '2027-03-04', date_fin: '2027-03-04', nbj_dem: 1, statut: 'Refusée' },
  { id_demande: 1, libelle_type: 'Annuel', date_debut: '2027-01-11', date_fin: '2027-01-15', nbj_dem: 5, statut: 'Acceptée' }
];

// Classe CSS de chaque statut
export const classesStatut = {
  'En attente': 'pending',
  'Acceptée': 'accepted',
  'Refusée': 'refused'
};
