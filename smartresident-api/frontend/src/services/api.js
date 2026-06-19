const BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1'
  ? 'http://localhost:8000/api'
  : '/api';

export const loginAPI = async (email, password) => {
  try {
    const response = await fetch(`${BASE_URL}/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ email, password })
    });
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error connecting to API", error);
    throw error;
  }
};

export const registerAPI = async (nama, email, password, phone) => {
  try {
    const response = await fetch(`${BASE_URL}/auth/register`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ nama, email, password, phone })
    });
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error registering user", error);
    throw error;
  }
};

export const fetchUsersAPI = async () => {
  try {
    const response = await fetch(`${BASE_URL}/user`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error fetching users", error);
    throw error;
  }
};

export const fetchProfileAPI = async (userId) => {
  try {
    const response = await fetch(`${BASE_URL}/user/${userId}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error fetching user profile", error);
    throw error;
  }
};

export const updateProfileAPI = async (userId, nama, phone) => {
  try {
    const response = await fetch(`${BASE_URL}/user/${userId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      },
      body: JSON.stringify({ nama, phone })
    });
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error updating user profile", error);
    throw error;
  }
};

export const fetchFasilitasAPI = async () => {
  try {
    const response = await fetch(`${BASE_URL}/fasilitas`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error fetching facilities", error);
    throw error;
  }
};
