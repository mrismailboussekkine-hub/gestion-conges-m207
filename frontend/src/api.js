const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

// Envoie une requête à Laravel et renvoie la réponse JSON
async function request(method, route, body) {
  const headers = { Accept: 'application/json' };
  const token = localStorage.getItem('token');
  if (token) {
    headers.Authorization = 'Bearer ' + token;
  }
  // Un FormData (avec fichier) est envoyé tel quel, le reste en JSON
  if (body && !(body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
    body = JSON.stringify(body);
  }

  let response;
  try {
    response = await fetch(API_URL + route, { method, headers, body });
  } catch {
    throw new Error('Le serveur ne répond pas. Vérifiez que Laravel est démarré.');
  }

  // Session coupée, par exemple après un changement de mot de passe
  if (response.status === 401 && token) {
    localStorage.removeItem('token');
    throw new Error('Votre session est terminée. Actualisez la page pour vous reconnecter.');
  }

  // Si le serveur n'envoie pas du JSON, on affiche un message clair
  const data = await response.json().catch(() => null);
  if (!data) {
    throw new Error('Le serveur a répondu avec une erreur. Réessayez plus tard.');
  }
  if (!response.ok) {
    // Si plusieurs champs sont faux, Laravel envoie un message pour chacun dans "errors"
    const messages = data.errors ? Object.values(data.errors).flat() : [data.message];
    throw new Error(messages.join(' '));
  }
  return data;
}

export async function login(login, password) {
  const data = await request('POST', '/login', { login, password });
  localStorage.setItem('token', data.token);
  return data.employee;
}

export async function getUser() {
  const data = await request('GET', '/user');
  return data.employee;
}

export async function logout() {
  try {
    await request('POST', '/logout');
  } finally {
    localStorage.removeItem('token');
  }
}

export function getTypes() {
  return request('GET', '/types-conges');
}

export function getSoldes() {
  return request('GET', '/soldes-conges');
}

export function getDemandes() {
  return request('GET', '/demandes');
}

export function getDemande(id) {
  return request('GET', '/demandes/' + id);
}

export function createDemande(formData) {
  return request('POST', '/demandes', formData);
}

export function updateDemande(id, formData) {
  // PHP ne lit pas les fichiers avec PUT : on envoie un POST avec _method=PUT
  formData.append('_method', 'PUT');
  return request('POST', '/demandes/' + id, formData);
}

export function deleteDemande(id) {
  return request('DELETE', '/demandes/' + id);
}

export function getStatistiques(annee) {
  return request('GET', '/statistiques' + (annee ? '?annee=' + annee : ''));
}

// Administration : les mêmes fonctions pour les employés, les services, les types et les soldes
export function lister(route) {
  return request('GET', '/' + route);
}

export function ajouter(route, data) {
  return request('POST', '/' + route, data);
}

export function modifier(route, id, data) {
  return request('PUT', '/' + route + '/' + id, data);
}

export function supprimer(route, id) {
  return request('DELETE', '/' + route + '/' + id);
}

export function envoyerDecision(id, decision, commentaire) {
  return request('PATCH', '/demandes/' + id + '/decision', { decision, commentaire });
}

// Le fichier est protégé : on le demande avec le token, puis le navigateur le télécharge
export async function telechargerJustificatif(demande) {
  const response = await fetch(API_URL + '/demandes/' + demande.id_demande + '/justificatif', {
    headers: { Accept: 'application/json', Authorization: 'Bearer ' + localStorage.getItem('token') }
  });
  if (!response.ok) {
    throw new Error('Le justificatif est introuvable.');
  }

  const url = URL.createObjectURL(await response.blob());
  const lien = document.createElement('a');
  lien.href = url;
  lien.download = 'justificatif_' + demande.id_demande + '.' + demande.piece_justificative.split('.').pop();
  lien.click();
  URL.revokeObjectURL(url);
}
