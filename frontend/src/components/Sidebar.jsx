const roles = {
  employe: 'Employé',
  rh: 'Ressources humaines',
  admin: 'Administrateur'
};

// Chaque rôle a ses pages, puis tout le monde a son tableau de bord
function pagesDe(employee) {
  const pages = [];
  if (employee.role === 'admin') {
    pages.push(['admin', 'Administration']);
  }
  if (employee.role === 'rh') {
    pages.push(['rh', 'Espace RH'], ['stats', 'Statistiques']);
  } else if (employee.responsable === 'oui') {
    pages.push(['equipe', 'Mon équipe']);
  }
  pages.push(['dashboard', 'Tableau de bord'], ['request', 'Demande de congé']);
  return pages;
}

export default function Sidebar({ employee, page, onNavigate, onLogout }) {
  const isManager = employee.role === 'employe' && employee.responsable === 'oui';

  return (
    <aside className="sidebar">
      <p className="brand">GestCongés</p>
      <nav>
        {pagesDe(employee).map(([nom, texte]) => (
          <button key={nom} className={page === nom ? 'active' : ''} onClick={() => onNavigate(nom)}>
            {texte}
          </button>
        ))}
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
