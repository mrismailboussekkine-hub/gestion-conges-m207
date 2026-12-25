import { useEffect, useState } from 'react';
import Login from './components/Login.jsx';
import Sidebar from './components/Sidebar.jsx';
import Dashboard from './components/Dashboard.jsx';
import LeaveRequest from './components/LeaveRequest.jsx';
import { getUser, logout } from './api.js';
import { demandesFictives } from './data.js';
import { formatDate } from './dates.js';

export default function App() {
  const [employee, setEmployee] = useState(null);
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState('dashboard');
  const [requests, setRequests] = useState(demandesFictives);
  const [message, setMessage] = useState('');

  // Si un token existe déjà, on récupère le profil sans redemander le mot de passe
  useEffect(() => {
    if (!localStorage.getItem('token')) {
      setLoading(false);
      return;
    }
    getUser()
      .then(setEmployee)
      .catch(() => localStorage.removeItem('token'))
      .finally(() => setLoading(false));
  }, []);

  function goTo(newPage) {
    setMessage('');
    setPage(newPage);
  }

  function addRequest(request) {
    setRequests([{ ...request, id_demande: Date.now(), statut: 'En attente' }, ...requests]);
    setMessage(
      'Demande envoyée : du ' + formatDate(request.date_debut) + ' au ' + formatDate(request.date_fin) +
      '. Le service RH va la traiter.'
    );
    setPage('dashboard');
  }

  async function handleLogout() {
    try {
      await logout();
    } catch {
      // Le token est supprimé du navigateur même si le serveur ne répond pas
    }
    setEmployee(null);
    goTo('dashboard');
  }

  if (loading) {
    return null;
  }

  if (!employee) {
    return <Login onLogin={setEmployee} />;
  }

  return (
    <div className="layout">
      <Sidebar employee={employee} page={page} onNavigate={goTo} onLogout={handleLogout} />
      <main className="content">
        {page === 'dashboard' && (
          <Dashboard employee={employee} requests={requests} message={message} onNew={() => goTo('request')} />
        )}
        {page === 'request' && (
          <LeaveRequest onSubmit={addRequest} onCancel={() => goTo('dashboard')} />
        )}
      </main>
    </div>
  );
}
