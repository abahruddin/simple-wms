import { defineStore } from 'pinia';
import api from '@/api';
import router from '@/router';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    isInitialized: false, 
  }),
  getters: {
    isAuthenticated: state => !!state.token,
    role: state => state.user?.role || null,
  },
  actions: {
    async login(email, password) {
      const res = await api.post('/login', { email, password });
      const token = res.data.token ?? res.data.data?.token ?? res.data?.token;
      const user = res.data.user ?? res.data.data?.user ?? null;
      this.token = token;
      this.user = user;
      localStorage.setItem('token', token);
      localStorage.setItem('user', JSON.stringify(user));
      return user;
    },
    loadFromStorage() {
      const t = localStorage.getItem('token');
      const u = localStorage.getItem('user');
      if (t) this.token = t;
      if (u) this.user = JSON.parse(u);
    },
    logoutLocal() {
      this.token = null;
      this.user = null;
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      router.push({ name: 'login' });
    },
    async initialize() {
        this.loadFromStorage();

        // jika ada token tapi user belum ada, coba ambil dari API
        if (this.token && !this.user) {
            try {
                const response = await api.get('/user'); // sesuaikan endpoint
                this.user = response.data.user ?? response.data.data?.user ?? this.user;
                if (this.user) localStorage.setItem('user', JSON.stringify(this.user));
            } catch (error) {
                // token invalid -> bersihkan
                this.logoutLocal();
            }
        }
        this.isInitialized = true;
    },
    async logout() {
      try {
        await api.post('/logout');
      } catch (e) {
        
      }
      this.logoutLocal();
    }
  }
});