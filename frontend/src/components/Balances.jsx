import { useEffect, useState } from 'react';
import { ajouter, lister, modifier } from '../api.js';
import { ecrireJours, formatDate } from '../dates.js';

const ROUTE = 'soldes-employes';

export default function Balances() {
  const [soldes, setSoldes] = useState([]);
  const [annee, setAnnee] = useState(null);
  const [nouvelleAnnee, setNouvelleAnnee] = useState('');
  const [editing, setEditing] = useState(null);
  const [nbj, setNbj] = useState('');
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');

  useEffect(() => {
    charger().catch(err => setError(err.message));
  }, []);

  // Laravel envoie l'année la plus récente en premier
  async function charger(anneeChoisie) {
    const liste = await lister(ROUTE);
    const derniere = liste.length > 0 ? liste[0].annee : new Date().getFullYear() - 1;
    setSoldes(liste);
    setAnnee(anneeChoisie || derniere);
    setNouvelleAnnee(derniere + 1);
  }

  // Exécute une action, puis affiche le message de Laravel
  async function run(action, anneeChoisie) {
    setMessage('');
    setError('');
    try {
      const data = await action();
      setMessage(data.message);
      setEditing(null);
      await charger(anneeChoisie);
    } catch (err) {
      setError(err.message);
    }
  }

  async function createYear(event) {
    event.preventDefault();
    await run(() => ajouter(ROUTE, { annee: nouvelleAnnee }), Number(nouvelleAnnee));
  }

  const annees = [...new Set(soldes.map(s => s.annee))];

  return (
    <>
      {message && <p className="success" role="status">{message}</p>}
      {error && <p className="error top" role="alert">{error}</p>}

      <div className="toolbar">
        {annees.length > 0 && (
          <div className="year-choice">
            <label htmlFor="annee">Année</label>
            <select id="annee" value={annee} onChange={e => setAnnee(Number(e.target.value))}>
              {annees.map(a => <option key={a} value={a}>{a}</option>)}
            </select>
          </div>
        )}
        <form className="year-choice" onSubmit={createYear} noValidate>
          <label htmlFor="nouvelle">Nouvelle année</label>
          <input id="nouvelle" type="number" value={nouvelleAnnee} onChange={e => setNouvelleAnnee(e.target.value)} />
          <button className="button" type="submit">Créer les soldes</button>
        </form>
      </div>
      <p className="note top">Nouvelle année : chaque employé reçoit ses jours par mois x 12.</p>

      <div className="table-scroll">
        <table>
          <thead>
            <tr><th>Employé</th><th>Type</th><th>Solde</th><th>Mis à jour</th><th>Actions</th></tr>
          </thead>
          <tbody>
            {soldes.filter(s => s.annee === annee).map(s => (
              <tr key={s.id_solde}>
                <td>{s.employe.prenom} {s.employe.nom}</td>
                <td>{s.libelle_type}</td>
                <td>
                  {editing === s.id_solde ? (
                    <input className="small" type="number" step="0.5" min="0" aria-label="Solde en jours" value={nbj} onChange={e => setNbj(e.target.value)} />
                  ) : (
                    ecrireJours(s.nbj)
                  )}
                </td>
                <td>{s.DateDernier_Mise_Jour ? formatDate(s.DateDernier_Mise_Jour) : ''}</td>
                <td className="row-actions">
                  {editing === s.id_solde ? (
                    <>
                      <button className="link" onClick={() => run(() => modifier(ROUTE, s.id_solde, { nbj }), annee)}>Enregistrer</button>
                      <button className="link" onClick={() => setEditing(null)}>Annuler</button>
                    </>
                  ) : (
                    <button className="link" onClick={() => { setEditing(s.id_solde); setNbj(s.nbj); }}>Modifier</button>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </>
  );
}
