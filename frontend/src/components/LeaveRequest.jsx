import { useState } from 'react';
import { typesConge } from '../data.js';
import { ecrireJours, nombreDeJours } from '../dates.js';

export default function LeaveRequest({ onSubmit, onCancel }) {
  const [type, setType] = useState('Annuel');
  const [start, setStart] = useState('');
  const [end, setEnd] = useState('');
  const [reason, setReason] = useState('');
  const [file, setFile] = useState(null);
  const [error, setError] = useState('');

  const datesValides = start && end && end >= start;

  function handleSubmit(event) {
    event.preventDefault();
    if (!start || !end) {
      setError('Choisissez la date de début et la date de fin.');
      return;
    }
    if (end < start) {
      setError('La date de fin ne peut pas être avant la date de début.');
      return;
    }
    onSubmit({
      libelle_type: type,
      date_debut: start,
      date_fin: end,
      nbj_dem: nombreDeJours(start, end),
      motif: reason,
      piece_justificative: file ? file.name : null
    });
  }

  return (
    <>
      <header className="page-header">
        <h1>Demande de congé</h1>
      </header>

      <form className="request-form" onSubmit={handleSubmit} noValidate>
        <label htmlFor="type">Type de congé</label>
        <select id="type" value={type} onChange={e => setType(e.target.value)}>
          {typesConge.map(t => <option key={t.id_type}>{t.libelle_type}</option>)}
        </select>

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
        <textarea id="reason" rows="4" value={reason} onChange={e => setReason(e.target.value)} />

        <label htmlFor="file">Justificatif (facultatif)</label>
        <input id="file" type="file" accept=".pdf,.jpg,.jpeg,.png" onChange={e => setFile(e.target.files[0])} />

        {error && <p className="error" role="alert">{error}</p>}

        <div className="actions">
          <button className="button" type="submit">Envoyer la demande</button>
          <button className="button secondary" type="button" onClick={onCancel}>Annuler</button>
        </div>
      </form>
    </>
  );
}
