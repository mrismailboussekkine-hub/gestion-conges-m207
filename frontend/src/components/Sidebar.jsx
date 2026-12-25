const roles = {
  employe: 'Employé',
  responsable: 'Responsable',
  rh: 'Ressources humaines',
  admin: 'Administrateur'
};

export default function Sidebar({ employee, page, onNavigate, onLogout }) {
  return (
    <aside className="sidebar">
      <p className="brand">GestCongés</p>
      <nav>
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
          <span>{roles[employee.role]}</span>
        </p>
        <button onClick={onLogout}>Déconnexion</button>
      </div>
    </aside>
  );
}
