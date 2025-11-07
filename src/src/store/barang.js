import { defineStore } from 'pinia';
import api from '@/api';

export const useBarangStore = defineStore('barang', {
  state: () => ({ list: [], loading: false }),
  actions: {
    async fetch() {
      this.loading = true;
      try {
        const res = await api.get('/barang');
        this.list = res.data;
      } finally { this.loading = false; }
    },
    async create(payload) {
      const res = await api.post('/barang', payload);
      this.list.push(res.data);
      return res.data;
    },
    async update(id, payload) {
      const res = await api.put(`/barang/${id}`, payload);
      // update local list
      this.list = this.list.map(b => b.id === id ? res.data : b);
      return res.data;
    },
    async remove(id) {
      await api.delete(`/barang/${id}`);
      this.list = this.list.filter(b => b.id !== id);
    }
  }
});
