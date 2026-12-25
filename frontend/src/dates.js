const UN_JOUR = 24 * 60 * 60 * 1000;

// '2027-01-04' devient '04/01/2027'
export function formatDate(date) {
  const [annee, mois, jour] = date.split('-');
  return jour + '/' + mois + '/' + annee;
}

// Compte tous les jours, du premier au dernier (samedi et dimanche compris)
export function nombreDeJours(debut, fin) {
  return Math.round((new Date(fin) - new Date(debut)) / UN_JOUR) + 1;
}

export function ecrireJours(nombre) {
  return nombre.toLocaleString('fr-FR') + (nombre >= 2 ? ' jours' : ' jour');
}
