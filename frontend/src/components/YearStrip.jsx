import { ANNEE, classesStatut } from '../data.js';
import { nombreDeJours } from '../dates.js';

const mois = ['Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];

// Position d'une demande dans l'année, en pourcentage
function position(request) {
  const joursAvant = nombreDeJours(ANNEE + '-01-01', request.date_debut) - 1;
  return {
    left: (joursAvant / 365) * 100 + '%',
    width: (request.nbj_dem / 365) * 100 + '%'
  };
}

export default function YearStrip({ requests }) {
  const visibles = requests.filter(r => r.date_debut.startsWith(String(ANNEE)));

  return (
    <div className="year" role="img" aria-label={'Vos demandes de congé placées sur l\'année ' + ANNEE}>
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
