import { useState } from 'react';
import { login } from '../api.js';

// Janvier 2027 commence un vendredi : 4 cases vides avant le 1er
const casesVides = [1, 2, 3, 4];
const jours = Array.from({ length: 31 }, (_, i) => i + 1);

export default function Login({ onLogin }) {
  const [identifiant, setIdentifiant] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [sending, setSending] = useState(false);

  async function handleSubmit(event) {
    event.preventDefault();
    if (!identifiant.trim() || !password) {
      setError('Remplissez l\'identifiant et le mot de passe.');
      return;
    }
    setError('');
    setSending(true);
    try {
      const employee = await login(identifiant.trim(), password);
      await onLogin(employee);
    } catch (err) {
      setError(err.message);
      setSending(false);
    }
  }

  return (
    <div className="login">
      <div className="login-calendar" aria-hidden="true">
        <p>Janvier 2027</p>
        <div className="month">
          {['L', 'M', 'M', 'J', 'V', 'S', 'D'].map((lettre, i) => <span key={i} className="day-name">{lettre}</span>)}
          {casesVides.map(n => <span key={'vide' + n} />)}
          {jours.map(jour => (
            <span key={jour} className={jour >= 11 && jour <= 15 ? 'day off' : 'day'}>{jour}</span>
          ))}
        </div>
      </div>

      <div className="login-side">
        <form className="login-form" onSubmit={handleSubmit} noValidate>
          <h1>GestCongés</h1>
          <p className="lead">Connectez-vous pour demander un congé ou suivre vos demandes.</p>

          <label htmlFor="identifiant">Identifiant</label>
          <input
            id="identifiant"
            type="text"
            autoComplete="username"
            placeholder="prenom.nom"
            value={identifiant}
            onChange={e => setIdentifiant(e.target.value)}
          />

          <label htmlFor="password">Mot de passe</label>
          <input
            id="password"
            type="password"
            autoComplete="current-password"
            value={password}
            onChange={e => setPassword(e.target.value)}
          />

          {error && <p className="error" role="alert">{error}</p>}

          <button className="button" type="submit" disabled={sending}>
            {sending ? 'Connexion en cours' : 'Se connecter'}
          </button>
        </form>
      </div>
    </div>
  );
}
