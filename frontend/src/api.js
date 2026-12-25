const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

// Envoie une requête à Laravel et renvoie la réponse JSON
async function request(method, route, body) {
  const headers = { Accept: 'application/json', 'Content-Type': 'application/json' };
  const token = localStorage.getItem('token');
  if (token) {
    headers.Authorization = 'Bearer ' + token;
  }

  let response;
  try {
    response = await fetch(API_URL + route, { method, headers, body: body && JSON.stringify(body) });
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
