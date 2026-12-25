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

  const data = await response.json();
  if (!response.ok) {
    throw new Error(data.message);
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
