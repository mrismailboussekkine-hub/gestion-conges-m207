import { Fragment, useEffect, useState } from 'react';
import { envoyerDecision, getDemande, getDemandes, telechargerJustificatif } from '../api.js';
import { EN_ATTENTE, classesStatut } from '../statuts.js';
import { ecrireJours, formatDate } from '../dates.js';

const filtres = [
  { statut: EN_ATTENTE, texte: 'En attente' },
  { statut: 'Acceptée', texte: 'Acceptées' },
  { statut: 'Refusée', texte: 'Refusées' },
  { statut: '', texte: 'Toutes' }
];

// Avec canDecide : Espace RH. Sans canDecide : le responsable consulte son équipe.
export default function RhRequests({ employee, canDecide = false }) {
  const [requests, setRequests] = useState([]);
  const [loading, setLoading] = useState(true);
  const [filtre, setFiltre] = useState(EN_ATTENTE);
  const [detail, setDetail] = useState(null);
  const [comment, setComment] = useState('');
  const [sending, setSending] = useState(false);
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');

  useEffect(() => {
    chargerDemandes()
      .catch(err => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  async function chargerDemandes() {
    const toutes = await getDemandes();
    setRequests(canDecide ? toutes : toutes.filter(r => r.employe.cin !== employee.cin));
  }

  const liste = requests.filter(r => filtre === '' || r.statut === filtre);

  function count(statut) {
    return requests.filter(r => statut === '' || r.statut === statut).length;
  }

  function changeFilter(statut) {
    setFiltre(statut);
    setDetail(null);
    setMessage('');
    setError('');
  }

  async function open(request) {
    setMessage('');
    setError('');
    setComment('');
    if (detail?.id_demande === request.id_demande) {
      setDetail(null);
      return;
    }
    try {
      setDetail(await getDemande(request.id_demande));
    } catch (err) {
      setError(err.message);
    }
  }

  async function decide(decision) {
    setMessage('');
    setError('');
    setSending(true);
    try {
      const data = await envoyerDecision(detail.id_demande, decision, comment);
      setMessage(data.message + ' ' + detail.employe.prenom + ' ' + detail.employe.nom + ' voit la réponse dans son tableau de bord.');
      setDetail(null);
    } catch (err) {
      setError(err.message);
    }
    setSending(false);
    chargerDemandes().catch(() => {});
  }

  return (
    <>
      {message && <p className="success" role="status">{message}</p>}
      {error && <p className="error top" role="alert">{error}</p>}

      <header className="page-header">
        <div>
          <h1>{canDecide ? 'Demandes des employés' : 'Demandes de mon équipe'}</h1>
          {!canDecide && <p className="balance">Vous consultez les demandes. Le RH prend la décision.</p>}
        </div>
      </header>

      <div className="filters">
        {filtres.map(f => (
          <button key={f.texte} className={filtre === f.statut ? 'active' : ''} onClick={() => changeFilter(f.statut)}>
            {f.texte} ({count(f.statut)})
          </button>
        ))}
      </div>

      {!loading && liste.length === 0 && <p>Aucune demande dans cette liste.</p>}

      {liste.length > 0 && (
        <div className="table-scroll">
          <table>
            <thead>
              <tr><th>Employé</th><th>Type</th><th>Du</th><th>Au</th><th>Durée</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
              {liste.map(r => (
                <Fragment key={r.id_demande}>
                  <tr>
                    <td>{r.employe.prenom} {r.employe.nom}</td>
                    <td>{r.libelle_type}</td>
                    <td>{formatDate(r.date_debut)}</td>
                    <td>{formatDate(r.date_fin)}</td>
                    <td>{ecrireJours(r.nbj_dem)}</td>
                    <td><span className={'status ' + classesStatut[r.statut]}>{r.statut}</span></td>
                    <td>
                      <button className="link" onClick={() => open(r)}>
                        {detail?.id_demande === r.id_demande ? 'Fermer' : canDecide && r.statut === EN_ATTENTE ? 'Traiter' : 'Voir'}
                      </button>
                    </td>
                  </tr>
                  {detail?.id_demande === r.id_demande && (
                    <tr className="detail">
                      <td colSpan="7">
                        <div className="detail-content">
                          <Detail request={detail} onError={setError} />
                          {canDecide && detail.statut === EN_ATTENTE && detail.employe.cin === employee.cin && (
                            <p className="note">C'est votre demande. Un autre RH doit la traiter.</p>
                          )}
                          {canDecide && detail.statut === EN_ATTENTE && detail.employe.cin !== employee.cin && (
                            <>
                              <label htmlFor="comment">Commentaire (facultatif)</label>
                              <textarea id="comment" rows="2" maxLength="500" value={comment} onChange={e => setComment(e.target.value)} />
                              <div className="actions">
                                <button className="button accept" disabled={sending} onClick={() => decide('Acceptée')}>Accepter</button>
                                <button className="button refuse" disabled={sending} onClick={() => decide('Refusée')}>Refuser</button>
                              </div>
                            </>
                          )}
                        </div>
                      </td>
                    </tr>
                  )}
                </Fragment>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </>
  );
}

function Detail({ request, onError }) {
  return (
    <dl>
      <dt>Employé</dt>
      <dd>{request.employe.prenom} {request.employe.nom}</dd>
      <dt>Dates</dt>
      <dd>Du {formatDate(request.date_debut)} au {formatDate(request.date_fin)}, {ecrireJours(request.nbj_dem)}</dd>
      <dt>Motif</dt>
      <dd>{request.motif || 'Aucun motif'}</dd>
      {request.soldes.map(s => (
        <Fragment key={s.annee}>
          <dt>Solde {s.annee}</dt>
          <dd>{ecrireJours(s.nbj)}</dd>
        </Fragment>
      ))}
      <dt>Justificatif</dt>
      <dd>
        {request.piece_justificative ? (
          <button className="link" onClick={() => telechargerJustificatif(request).catch(err => onError(err.message))}>
            Télécharger
          </button>
        ) : (
          'Aucun fichier'
        )}
      </dd>
      {request.date_decision && (
        <>
          <dt>Décision</dt>
          <dd>
            {request.statut} le {formatDate(request.date_decision.slice(0, 10))}
            {request.validateur && <>, par {request.validateur.prenom} {request.validateur.nom}</>}
          </dd>
          <dt>Commentaire</dt>
          <dd>{request.commentaire || 'Aucun commentaire'}</dd>
        </>
      )}
    </dl>
  );
}
