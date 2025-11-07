import axios from 'axios';
import { useAuthStore } from '@/store/auth';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api',
  headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
  timeout: 15000,
});

api.interceptors.request.use((config) => {
  const auth = useAuthStore();
  if (auth.token) {
    config.headers.Authorization = `Bearer ${auth.token}`;
  }
  return config;
}, (error) => Promise.reject(error));

api.interceptors.response.use(res => res, err => {
  if (err.response && err.response.status === 401) {
    const auth = useAuthStore();
    auth.logoutLocal();
  }
  return Promise.reject(err);
});

export default api;
