import { useState } from 'react';
import { ecrireJours, nombreDeJours } from '../dates.js';

// Sans "request" : nouvelle demande. Avec "request" : modification.
export default function LeaveRequest({ request, types, soldes, onSubmit, onCancel }) {
  const [type, setType] = useState(request ? request.id_type : types[0]?.id_type);
  const [start, setStart] = useState(request ? request.date_debut : '');
  const [end, setEnd] = useState(request ? request.date_fin : '');
  const [reason, setReason] = useState(request?.motif || '');
  const [file, setFile] = useState(null);
  const [error, setError] = useState('');
  const [sending, setSending] = useState(false);

  const datesValides = start && end && end >= start;

  // On affiche le solde des années choisies. Sans date : l'année en cours.
  const anneeDebut = start ? Number(start.slice(0, 4)) : new Date().getFullYear();
  const anneeFin = datesValides ? Number(end.slice(0, 4)) : anneeDebut;
  const soldesDuType = soldes.filter(s => s.id_type === Number(type));
  const soldesChoisis = soldesDuType.filter(s => s.annee >= anneeDebut && s.annee <= anneeFin);

  async function handleSubmit(event) {
    event.preventDefault();
    if (!start || !end) {
      setError('Choisissez la date de début et la date de fin.');
      return;
    }
    if (end < start) {
      setError('La date de fin ne peut pas être avant la date de début.');
      return;
    }
    if (file && file.size > 2 * 1024 * 1024) {
      setError('Le justificatif ne doit pas dépasser 2 Mo.');
      return;
    }

    const formData = new FormData();
    formData.append('id_type', type);
    formData.append('date_debut', start);
    formData.append('date_fin', end);
    formData.append('motif', reason);
    if (file) {
      formData.append('piece_justificative', file);
    }

    setError('');
    setSending(true);
    try {
      await onSubmit(formData);
    } catch (err) {
      setError(err.message);
      setSending(false);
    }
  }

  return (
    <>
      <header className="page-header">
        <h1>{request ? 'Modifier la demande' : 'Demande de congé'}</h1>
      </header>

      <form className="request-form" onSubmit={handleSubmit} noValidate>
        <label htmlFor="type">Type de congé</label>
        <select id="type" value={type} onChange={e => setType(e.target.value)}>
          {types.map(t => <option key={t.id_type} value={t.id_type}>{t.libelle_type}</option>)}
        </select>
        {soldesChoisis.map(s => (
          <p key={s.annee} className="note">
            Solde {s.annee} : {ecrireJours(s.nbj)}
            {s.en_attente > 0 && <>, dont {s.en_attente} en attente{request && ' (avec cette demande)'}</>}.
            {!request && <> Vous pouvez demander {ecrireJours(Math.max(s.nbj - s.en_attente, 0))}.</>}
          </p>
        ))}
        {soldesDuType.length > 0 && soldesChoisis.length === 0 && (
          <p className="note">Pas de solde pour {anneeDebut}. L'administrateur peut le créer.</p>
        )}

        <div className="dates">
          <div>
            <label htmlFor="start">Date de début</label>
            <input id="start" type="date" value={start} onChange={e => setStart(e.target.value)} />
          </div>
          <div>
            <label htmlFor="end">Date de fin</label>
            <input id="end" type="date" value={end} min={start} onChange={e => setEnd(e.target.value)} />
          </div>
          {datesValides && <p className="duration">{ecrireJours(nombreDeJours(start, end))}</p>}
        </div>

        <label htmlFor="reason">Motif</label>
        <textarea id="reason" rows="4" maxLength="500" value={reason} onChange={e => setReason(e.target.value)} />

        <label htmlFor="file">Justificatif (facultatif, PDF ou image)</label>
        <input id="file" type="file" accept=".pdf,.jpg,.jpeg,.png" onChange={e => setFile(e.target.files[0])} />
        {request?.piece_justificative && (
          <p className="note">Un justificatif est déjà joint. Choisissez un fichier seulement pour le remplacer.</p>
        )}

        {error && <p className="error" role="alert">{error}</p>}

        <div className="actions">
          <button className="button" type="submit" disabled={sending}>
            {request ? 'Enregistrer' : 'Envoyer la demande'}
          </button>
          <button className="button secondary" type="button" onClick={onCancel}>Annuler</button>
        </div>
      </form>
    </>
  );
}
