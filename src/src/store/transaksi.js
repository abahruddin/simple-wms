import { defineStore } from 'pinia';
import api from '@/api';

export const useTransaksiStore = defineStore('transaksi', {
  state: () => ({ list: [], loading: false }),
  actions: {
    async fetch() {
      this.loading = true;
      try {
        const res = await api.get('/transaksi');
        this.list = res.data;
      } finally { this.loading = false; }
    },
    async create(payload) {
      const res = await api.post('/transaksi', payload);
      this.list.unshift(res.data);
      return res.data;
    }
  }
});
