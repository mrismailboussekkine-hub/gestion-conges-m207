import { useEffect, useState } from 'react';
import { ajouter, lister, modifier, supprimer } from '../api.js';

export default function AdminList({ route, liste }) {
  const [lignes, setLignes] = useState(null);
  const [choix, setChoix] = useState({});
  const [recherche, setRecherche] = useState('');
  const [form, setForm] = useState(null);
  const [toDelete, setToDelete] = useState(null);
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');

  useEffect(() => {
    charger();
  }, []);

  // Charge la liste, et les choix des champs qui viennent d'une autre table (service, type d'employé)
  async function charger() {
    try {
      const sources = {};
      for (const champ of liste.champs) {
        if (champ.source) {
          const resultat = await lister(champ.source);
          sources[champ.nom] = resultat.map(r => [r[champ.valeur], r[champ.texte]]);
        }
      }
      setChoix(sources);
      setLignes(await lister(route));
    } catch (err) {
      setError(err.message);
    }
  }

  function options(champ) {
    return champ.options || choix[champ.nom];
  }

  function openForm(ligne) {
    const valeurs = {};
    for (const champ of liste.champs) {
      const premier = options(champ)?.[0]?.[0] ?? '';
      valeurs[champ.nom] = ligne ? (ligne[champ.nom] ?? '') : (champ.defaut ?? premier);
    }
    setMessage('');
    setError('');
    setToDelete(null);
    setForm({ id: ligne ? ligne[liste.cle] : null, titre: ligne ? 'Modifier : ' + liste.nom(ligne) : liste.ajout, valeurs });
  }

  async function save(event) {
    event.preventDefault();
    setError('');
    try {
      const data = form.id === null ? await ajouter(route, form.valeurs) : await modifier(route, form.id, form.valeurs);
      setForm(null);
      setMessage(data.message);
      charger();
    } catch (err) {
      setError(err.message);
    }
  }

  async function remove(ligne) {
    setMessage('');
    setError('');
    setToDelete(null);
    try {
      const data = await supprimer(route, ligne[liste.cle]);
      setMessage(data.message);
      charger();
    } catch (err) {
      setError(err.message);
    }
  }

  function changeValue(nom, valeur) {
    setForm({ ...form, valeurs: { ...form.valeurs, [nom]: valeur } });
  }

  if (form) {
    return (
      <form className="admin-form" onSubmit={save} noValidate>
        <h2>{form.titre}</h2>
        <div className="fields">
          {liste.champs.filter(c => form.id === null || !c.creation).map(champ => (
            <div key={champ.nom}>
              <label htmlFor={champ.nom}>{champ.label}</label>
              {options(champ) ? (
                <select id={champ.nom} value={form.valeurs[champ.nom]} onChange={e => changeValue(champ.nom, e.target.value)}>
                  {options(champ).map(([valeur, texte]) => <option key={valeur} value={valeur}>{texte}</option>)}
                </select>
              ) : (
                <input
                  id={champ.nom}
                  type={champ.type || 'text'}
                  step={champ.pas}
                  min={champ.type === 'number' ? 0 : undefined}
                  autoComplete={champ.type === 'password' ? 'new-password' : 'off'}
                  value={form.valeurs[champ.nom]}
                  onChange={e => changeValue(champ.nom, e.target.value)}
                />
              )}
              {champ.aide && form.id !== null && <p className="note">{champ.aide}</p>}
            </div>
          ))}
        </div>
        {error && <p className="error" role="alert">{error}</p>}
        <div className="actions">
          <button className="button" type="submit">Enregistrer</button>
          <button className="button secondary" type="button" onClick={() => { setForm(null); setError(''); }}>Annuler</button>
        </div>
      </form>
    );
  }

  const texte = recherche.trim().toLowerCase();
  const visibles = (lignes || []).filter(l => liste.colonnes.some(([, valeur]) => String(valeur(l)).toLowerCase().includes(texte)));

  return (
    <>
      {message && <p className="success" role="status">{message}</p>}
      {error && <p className="error top" role="alert">{error}</p>}

      <div className="toolbar">
        <input type="search" aria-label="Rechercher" placeholder="Rechercher" value={recherche} onChange={e => setRecherche(e.target.value)} />
        <button className="button" onClick={() => openForm(null)} disabled={!lignes}>{liste.ajout}</button>
      </div>

      {lignes && visibles.length === 0 && <p>Aucun résultat.</p>}

      {visibles.length > 0 && (
        <div className="table-scroll">
          <table>
            <thead>
              <tr>{liste.colonnes.map(([titre]) => <th key={titre}>{titre}</th>)}<th>Actions</th></tr>
            </thead>
            <tbody>
              {visibles.map(ligne => (
                <tr key={ligne[liste.cle]}>
                  {liste.colonnes.map(([titre, valeur]) => <td key={titre}>{valeur(ligne)}</td>)}
                  <td className="row-actions">
                    {toDelete === ligne[liste.cle] ? (
                      <>
                        <button className="link danger" onClick={() => remove(ligne)}>Oui, supprimer</button>
                        <button className="link" onClick={() => setToDelete(null)}>Annuler</button>
                      </>
                    ) : (
                      <>
                        <button className="link" onClick={() => openForm(ligne)}>Modifier</button>
                        <button className="link danger" onClick={() => setToDelete(ligne[liste.cle])}>Supprimer</button>
                      </>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </>
  );
}
