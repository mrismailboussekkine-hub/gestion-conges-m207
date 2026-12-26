import { useState } from 'react';
import YearStrip from './YearStrip.jsx';
import { EN_ATTENTE, classesStatut } from '../statuts.js';
import { choisirAnnee, ecrireJours, formatDate } from '../dates.js';

export default function Dashboard({ employee, requests, soldes, message, error, onNew, onEdit, onDelete }) {
  const [toDelete, setToDelete] = useState(null);

  const anneeEnCours = new Date().getFullYear();
  const anneesDemandes = requests.map(r => Number(r.date_debut.slice(0, 4)));
  const annees = [...new Set([...soldes.map(s => s.annee), ...anneesDemandes])].sort((a, b) => b - a);

  // Au départ : l'année de la prochaine demande, sinon l'année en cours
  const [annee, setAnnee] = useState(choisirAnnee(anneesDemandes.filter(a => a >= anneeEnCours), anneeEnCours));

  function count(statut) {
    return requests.filter(r => r.statut === statut).length;
  }

  function confirmDelete(request) {
    setToDelete(null);
    onDelete(request);
  }

  return (
    <>
      {message && <p className="success" role="status">{message}</p>}
      {error && <p className="error top" role="alert">{error}</p>}

      <header className="page-header">
        <div>
          <h1>Bonjour {employee.prenom}</h1>
          {soldes.filter(s => s.annee === annee).map(s => (
            <div key={s.id_type}>
              <p className="balance">
                {s.libelle_type} {annee} : il vous reste <strong>{ecrireJours(s.nbj)}</strong>
                {s.en_attente > 0 && <>, dont {s.en_attente} en attente de réponse</>}.
              </p>
              <p className="balance-detail">{ecrireJours(s.acquis)} acquis, {ecrireJours(s.pris)} pris.</p>
            </div>
          ))}
        </div>
        <button className="button" onClick={onNew}>Nouvelle demande</button>
      </header>

      {annees.length > 1 && (
        <div className="year-choice above">
          <label htmlFor="annee">Année</label>
          <select id="annee" value={annee} onChange={e => setAnnee(Number(e.target.value))}>
            {annees.map(a => <option key={a} value={a}>{a}</option>)}
          </select>
        </div>
      )}
      <YearStrip requests={requests} annee={annee} />

      <dl className="counts legend">
        <div><dt>Demandes déposées</dt><dd>{requests.length}</dd></div>
        <div className="pending"><dt>En attente</dt><dd>{count(EN_ATTENTE)}</dd></div>
        <div className="accepted"><dt>Acceptées</dt><dd>{count('Acceptée')}</dd></div>
        <div className="refused"><dt>Refusées</dt><dd>{count('Refusée')}</dd></div>
      </dl>

      <section>
        <h2>Mes demandes</h2>
        {requests.length === 0 ? (
          <p>Aucune demande pour l'instant. Cliquez sur « Nouvelle demande » pour en envoyer une.</p>
        ) : (
          <>
            <div className="table-scroll">
              <table className="my-requests">
                <thead>
                  <tr><th>Type</th><th>Du</th><th>Au</th><th>Durée</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                  {requests.map(r => (
                    <tr key={r.id_demande}>
                      <td>{r.libelle_type}</td>
                      <td data-label="Du">{formatDate(r.date_debut)}</td>
                      <td data-label="Au">{formatDate(r.date_fin)}</td>
                      <td data-label="Durée">{ecrireJours(r.nbj_dem)}</td>
                      <td>
                        <span className={'status ' + classesStatut[r.statut]}>{r.statut}</span>
                        {r.date_decision && (
                          <p className="comment">
                            Le {formatDate(r.date_decision.slice(0, 10))}
                            {r.validateur && <>, par {r.validateur.prenom} {r.validateur.nom}</>}
                            {r.commentaire && <> : {r.commentaire}</>}
                          </p>
                        )}
                      </td>
                      <td className="row-actions">
                        {r.statut !== EN_ATTENTE && <span className="locked">Verrouillée</span>}
                        {r.statut === EN_ATTENTE && toDelete !== r.id_demande && (
                          <>
                            <button className="link" onClick={() => onEdit(r)}>Modifier</button>
                            <button className="link danger" onClick={() => setToDelete(r.id_demande)}>Supprimer</button>
                          </>
                        )}
                        {r.statut === EN_ATTENTE && toDelete === r.id_demande && (
                          <>
                            <button className="link danger" onClick={() => confirmDelete(r)}>Oui, supprimer</button>
                            <button className="link" onClick={() => setToDelete(null)}>Annuler</button>
                          </>
                        )}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
            <p className="note">Une demande acceptée ou refusée ne peut plus être modifiée ni supprimée.</p>
          </>
        )}
      </section>
    </>
  );
}
