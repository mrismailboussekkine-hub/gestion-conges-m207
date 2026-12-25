const roles = {
  employe: 'Employé',
  rh: 'Ressources humaines',
  admin: 'Administrateur'
};

export default function Sidebar({ employee, page, onNavigate, onLogout }) {
  const isManager = employee.role === 'employe' && employee.responsable === 'oui';

  return (
    <aside className="sidebar">
      <p className="brand">GestCongés</p>
      <nav>
        {employee.role === 'rh' && (
          <button className={page === 'rh' ? 'active' : ''} onClick={() => onNavigate('rh')}>
            Espace RH
          </button>
        )}
        <button className={page === 'dashboard' ? 'active' : ''} onClick={() => onNavigate('dashboard')}>
          Tableau de bord
        </button>
        <button className={page === 'request' ? 'active' : ''} onClick={() => onNavigate('request')}>
          Demande de congé
        </button>
      </nav>
      <div className="account">
        <p>
          <strong>{employee.prenom} {employee.nom}</strong>
          <span>{isManager ? 'Responsable' : roles[employee.role]}</span>
        </p>
        <button onClick={onLogout}>Déconnexion</button>
      </div>
    </aside>
  );
}
