import YearStrip from './YearStrip.jsx';
import { ANNEE, JOURS_ACQUIS, classesStatut } from '../data.js';
import { ecrireJours, formatDate } from '../dates.js';

export default function Dashboard({ employee, requests, message, onNew }) {
  const pending = requests.filter(r => r.statut === 'En attente').length;
  const accepted = requests.filter(r => r.statut === 'Acceptée');
  const refused = requests.filter(r => r.statut === 'Refusée').length;
  const solde = JOURS_ACQUIS - accepted.reduce((total, r) => total + r.nbj_dem, 0);

  return (
    <>
      {message && <p className="success" role="status">{message}</p>}

      <header className="page-header">
        <div>
          <h1>Bonjour {employee.prenom}</h1>
          <p className="balance">Solde restant : <strong>{ecrireJours(solde)}</strong> sur {JOURS_ACQUIS} pour {ANNEE}</p>
        </div>
        <button className="button" onClick={onNew}>Nouvelle demande</button>
      </header>

      <YearStrip requests={requests} />

      <dl className="counts">
        <div><dt>Demandes déposées</dt><dd>{requests.length}</dd></div>
        <div><dt>En attente</dt><dd>{pending}</dd></div>
        <div><dt>Acceptées</dt><dd>{accepted.length}</dd></div>
        <div><dt>Refusées</dt><dd>{refused}</dd></div>
      </dl>

      <section>
        <h2>Mes demandes</h2>
        <div className="table-scroll">
          <table>
            <thead>
              <tr><th>Type</th><th>Du</th><th>Au</th><th>Durée</th><th>Statut</th></tr>
            </thead>
            <tbody>
              {requests.map(r => (
                <tr key={r.id_demande}>
                  <td>{r.libelle_type}</td>
                  <td>{formatDate(r.date_debut)}</td>
                  <td>{formatDate(r.date_fin)}</td>
                  <td>{ecrireJours(r.nbj_dem)}</td>
                  <td><span className={'status ' + classesStatut[r.statut]}>{r.statut}</span></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        <p className="note">Demandes et solde de démonstration, en attendant l'API du Sprint 3.</p>
      </section>
    </>
  );
}
