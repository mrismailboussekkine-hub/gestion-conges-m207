import { useEffect, useState } from 'react';
import Login from './components/Login.jsx';
import Sidebar from './components/Sidebar.jsx';
import Dashboard from './components/Dashboard.jsx';
import LeaveRequest from './components/LeaveRequest.jsx';
import RhRequests from './components/RhRequests.jsx';
import Statistics from './components/Statistics.jsx';
import Administration from './components/Administration.jsx';
import { createDemande, deleteDemande, getDemandes, getSoldes, getTypes, getUser, logout, updateDemande } from './api.js';
import { formatDate } from './dates.js';

// Première page affichée après la connexion
const premieresPages = { employe: 'dashboard', rh: 'rh', admin: 'admin' };

export default function App() {
  const [employee, setEmployee] = useState(null);
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState('dashboard');
  const [requests, setRequests] = useState([]);
  const [soldes, setSoldes] = useState([]);
  const [types, setTypes] = useState([]);
  const [editing, setEditing] = useState(null);
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');

  // Au démarrage : si un token existe, on récupère le profil
  useEffect(() => {
    if (!localStorage.getItem('token')) {
      setLoading(false);
      return;
    }
    getUser()
      .then(openSession)
      .catch(() => localStorage.removeItem('token'))
      .finally(() => setLoading(false));
  }, []);

  async function openSession(user) {
    try {
      setTypes(await getTypes());
      await loadRequests(user);
    } catch (err) {
      setError(err.message);
    }
    setPage(premieresPages[user.role]);
    setEmployee(user);
  }

  // Le RH et le responsable reçoivent aussi les demandes des autres : ici on garde les siennes
  async function loadRequests(user) {
    const [liste, mesSoldes] = await Promise.all([getDemandes(), getSoldes()]);
    setRequests(liste.filter(r => r.employe.cin === user.cin));
    setSoldes(mesSoldes);
  }

  function goTo(newPage, request = null) {
    setMessage('');
    setError('');
    setEditing(request);
    setPage(newPage);
  }

  // Appelée par le formulaire, pour une nouvelle demande ou une modification
  async function saveRequest(formData) {
    const data = editing ? await updateDemande(editing.id_demande, formData) : await createDemande(formData);
    await loadRequests(employee);
    goTo('dashboard');
    setMessage(
      data.message + ' Du ' + formatDate(data.demande.date_debut) + ' au ' + formatDate(data.demande.date_fin) + '.'
    );
  }

  async function removeRequest(request) {
    setMessage('');
    setError('');
    try {
      const data = await deleteDemande(request.id_demande);
      setMessage(data.message);
    } catch (err) {
      setError(err.message);
    }
    await loadRequests(employee).catch(() => {});
  }

  async function handleLogout() {
    try {
      await logout();
    } catch {
      // Le token est supprimé du navigateur même si le serveur ne répond pas
    }
    setEmployee(null);
    setRequests([]);
    goTo('dashboard');
  }

  if (loading) {
    return null;
  }

  if (!employee) {
    return <Login onLogin={openSession} />;
  }

  return (
    <div className="layout">
      <Sidebar employee={employee} page={page} onNavigate={goTo} onLogout={handleLogout} />
      <main className="content">
        {page === 'dashboard' && (
          <Dashboard
            employee={employee}
            requests={requests}
            soldes={soldes}
            message={message}
            error={error}
            onNew={() => goTo('request')}
            onEdit={request => goTo('request', request)}
            onDelete={removeRequest}
          />
        )}
        {page === 'request' && (
          <LeaveRequest
            key={editing ? editing.id_demande : 'nouvelle'}
            request={editing}
            types={types}
            soldes={soldes}
            onSubmit={saveRequest}
            onCancel={() => goTo('dashboard')}
          />
        )}
        {page === 'rh' && <RhRequests key="rh" employee={employee} canDecide />}
        {page === 'equipe' && <RhRequests key="equipe" employee={employee} />}
        {page === 'stats' && <Statistics />}
        {page === 'admin' && <Administration />}
      </main>
    </div>
  );
}
