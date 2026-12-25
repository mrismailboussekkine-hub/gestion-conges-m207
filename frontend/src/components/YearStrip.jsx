import { nombreDeJours } from '../dates.js';
import { classesStatut } from '../statuts.js';

const mois = ['Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];

export default function YearStrip({ requests, annee }) {
  const premierJour = annee + '-01-01';
  const dernierJour = annee + '-12-31';
  const joursDansAnnee = nombreDeJours(premierJour, dernierJour);

  // On garde les demandes qui touchent cette année, même si elles commencent avant ou finissent après
  const visibles = requests.filter(r => r.date_debut <= dernierJour && r.date_fin >= premierJour);

  // Position d'une demande dans l'année, en pourcentage
  function position(request) {
    const debut = request.date_debut < premierJour ? premierJour : request.date_debut;
    const fin = request.date_fin > dernierJour ? dernierJour : request.date_fin;
    const joursAvant = nombreDeJours(premierJour, debut) - 1;
    return {
      left: (joursAvant / joursDansAnnee) * 100 + '%',
      width: (nombreDeJours(debut, fin) / joursDansAnnee) * 100 + '%'
    };
  }

  return (
    <div className="year" role="img" aria-label={'Vos demandes de congé placées sur l\'année ' + annee}>
      <div className="year-months">
        {mois.map(nom => <span key={nom}>{nom}</span>)}
      </div>
      <div className="year-track">
        {visibles.map(r => (
          <span
            key={r.id_demande}
            className={'leave ' + classesStatut[r.statut]}
            style={position(r)}
            title={r.libelle_type + ' : ' + r.statut}
          />
        ))}
      </div>
    </div>
  );
}
