import { useEffect, useState } from 'react';
import { getStatistiques } from '../api.js';
import { ecrireJours } from '../dates.js';

const mois = ['Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];

export default function Statistics() {
  const [stats, setStats] = useState(null);
  const [error, setError] = useState('');

  function charger(annee) {
    getStatistiques(annee)
      .then(setStats)
      .catch(err => setError(err.message));
  }

  useEffect(() => charger(), []);

  if (error) {
    return <p className="error top" role="alert">{error}</p>;
  }
  if (!stats) {
    return null;
  }

  const maximum = Math.max(...stats.par_mois, 1);

  return (
    <>
      <header className="page-header">
        <h1>Statistiques {stats.annee}</h1>
        {stats.annees.length > 1 && (
          <div className="year-choice">
            <label htmlFor="annee">Année</label>
            <select id="annee" value={stats.annee} onChange={e => charger(e.target.value)}>
              {stats.annees.map(a => <option key={a}>{a}</option>)}
            </select>
          </div>
        )}
      </header>

      <dl className="counts first">
        <div><dt>Demandes</dt><dd>{stats.total.demandes}</dd></div>
        <div><dt>En attente</dt><dd>{stats.total.en_attente}</dd></div>
        <div><dt>Acceptées</dt><dd>{stats.total.acceptees}</dd></div>
        <div><dt>Refusées</dt><dd>{stats.total.refusees}</dd></div>
        <div><dt>Jours acceptés</dt><dd>{stats.total.jours}</dd></div>
      </dl>

      <section>
        <h2>Jours acceptés par mois</h2>
        <ol className="bars">
          {stats.par_mois.map((jours, i) => (
            <li key={mois[i]} title={mois[i] + ' : ' + ecrireJours(jours)}>
              <div className="bar-space">
                <span className="bar-value">{jours > 0 && jours}</span>
                <div className="bar" style={{ height: (jours / maximum) * 85 + '%' }} />
              </div>
              <span className="bar-month">{mois[i]}</span>
            </li>
          ))}
        </ol>
      </section>

      <Groupe titre="Par type de congé" colonne="Type" lignes={stats.par_type} />
      <Groupe titre="Par service" colonne="Service" lignes={stats.par_service} />
    </>
  );
}

function Groupe({ titre, colonne, lignes }) {
  return (
    <section className="group">
      <h2>{titre}</h2>
      <div className="table-scroll">
        <table>
          <thead>
            <tr><th>{colonne}</th><th>Demandes</th><th>En attente</th><th>Acceptées</th><th>Refusées</th><th>Jours acceptés</th></tr>
          </thead>
          <tbody>
            {lignes.map(l => (
              <tr key={l.nom}>
                <td>{l.nom}</td><td>{l.demandes}</td><td>{l.en_attente}</td><td>{l.acceptees}</td><td>{l.refusees}</td><td>{l.jours}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {lignes.length === 0 && <p>Aucune demande pour cette année.</p>}
    </section>
  );
}
