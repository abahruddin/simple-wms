<template>
  <div class="row">
    <div class="col-6 col-xl-6">
      <div class="card">
        <div class="card-header d-flex align-items-start justify-content-between flex-column flex-sm-row">
          <div class="w-100">
            <h4 class="card-title mb-1">Grafik barang masuk dan keluar</h4>

            <div class="d-flex gap-2 align-items-center flex-wrap">
              <div class="form-group mb-0">
                <input v-model="startDate" type="date" class="form-control date-filter" />
              </div>
              <div class="form-group mb-0">
                <input v-model="endDate" type="date" class="form-control date-filter" />
              </div>
              <button class="btn btn-primary btn-sm" @click="applyFilter">Terapkan</button>
              <button class="btn btn-outline-secondary btn-sm" @click="resetFilter">Reset</button>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div v-if="isLoading" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-primary">Memuat data...</p>
          </div>

          <div v-else-if="error" class="alert alert-danger text-center">
            Gagal memuat data: {{ error }}
          </div>

          <div v-else style="position:relative; height:320px;">
            <canvas ref="chartCanvas"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import Chart from 'chart.js/auto';
import api from '@/api';

const isLoading = ref(true);
const error = ref(null);
const chartCanvas = ref(null);
let chartInstance = null;

// default dates: end = today, start = 7 hari sebelum
const makeIsoDate = (d) => {
  const yyyy = d.getFullYear();
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const dd = String(d.getDate()).padStart(2, '0');
  return `${yyyy}-${mm}-${dd}`;
};
const today = new Date();
const defaultEnd = makeIsoDate(today);
const prev7 = new Date();
prev7.setDate(today.getDate() - 7);
const defaultStart = makeIsoDate(prev7);

const startDate = ref(defaultStart); // yyyy-mm-dd
const endDate = ref(defaultEnd);

const normalizeAndAggregate = (raw, filterStart, filterEnd) => {
  if (!raw) return [];

  const d = raw ?? {};

  if (Array.isArray(d.nama_barang) && Array.isArray(d.tipe) && Array.isArray(d.counts)) {
    const map = {};
    const len = Math.min(d.nama_barang.length, d.tipe.length, d.counts.length);
    for (let i = 0; i < len; i++) {
      const name = String(d.nama_barang[i] ?? 'Unknown').trim();
      const tipe = String(d.tipe[i] ?? '').toLowerCase();
      const cnt = Number(d.counts[i] ?? 0);
      if (!map[name]) map[name] = { masuk: 0, keluar: 0 };
      if (tipe.includes('masuk')) map[name].masuk += cnt;
      else if (tipe.includes('keluar')) map[name].keluar += cnt;
      else map[name].masuk += cnt;
    }
    return Object.keys(map).map(name => ({ name, masuk: map[name].masuk, keluar: map[name].keluar }));
  }

  let arr = null;
  if (Array.isArray(d)) arr = d;
  else if (Array.isArray(d.items)) arr = d.items;
  else if (Array.isArray(d.data?.items)) arr = d.data.items;
  else {
    const maybe = d.items ?? d.data ?? d;
    if (Array.isArray(maybe)) arr = maybe;
  }
  if (!arr) return [];

  const map = {};
  const s = filterStart ? new Date(filterStart) : null;
  const e = filterEnd ? new Date(filterEnd) : null;
  if (e) { e.setHours(23,59,59,999); }
  if (s) { s.setHours(0,0,0,0); }

  arr.forEach(it => {
    const name = String(it.nama_barang ?? it.name ?? it.product ?? it.product_name ?? it.nama ?? 'Unknown').trim();
    const tipeRaw = String(it.tipe ?? it.type ?? '').toLowerCase();
    const cnt = Number(it.count ?? it.jumlah ?? it.qty ?? it.jumlah_masuk ?? it.jumlah_keluar ?? 0);
    const created = it.created_at ?? it.createdAt ?? it.timestamp ?? null;

    if (s || e) {
      if (!created) return;
      const cd = new Date(created);
      if (Number.isNaN(cd.getTime())) return;
      if (s && cd < s) return;
      if (e && cd > e) return;
    }

    if (!map[name]) map[name] = { masuk: 0, keluar: 0 };
    if (tipeRaw.includes('masuk')) map[name].masuk += cnt;
    else if (tipeRaw.includes('keluar')) map[name].keluar += cnt;
    else map[name].masuk += cnt;
  });

  return Object.keys(map).map(name => ({ name, masuk: map[name].masuk, keluar: map[name].keluar }));
};

const createChart = (ctx, fullLabels, masukData, keluarData) => {
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }

  const displayLabels = fullLabels.map(l => {
    const s = String(l ?? '');
    return s.length > 10 ? s.slice(0, 10) + '…' : s;
  });

  chartInstance = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: displayLabels,
      datasets: [
        {
          label: 'Barang Masuk',
          data: masukData,
          backgroundColor: 'rgba(41, 181, 125, 0.9)',
          borderColor: 'rgba(41, 181, 125, 1)',
          borderWidth: 1
        },
        {
          label: 'Barang Keluar',
          data: keluarData,
          backgroundColor: 'rgba(255, 99, 132, 0.9)',
          borderColor: 'rgba(255, 99, 132, 1)',
          borderWidth: 1
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'top' },
        tooltip: {
          mode: 'index',
          intersect: false,
          callbacks: {
            title: (items) => {
              if (!items || !items.length) return '';
              const idx = items[0].dataIndex;
              return fullLabels[idx] ?? '';
            }
          }
        }
      },
      interaction: { mode: 'index', intersect: false },
      scales: {
        x: {
          ticks: {
            autoSkip: false,
            maxRotation: 90,
            minRotation: 90
          },
          grid: { display: false }
        },
        y: {
          beginAtZero: true,
          title: { display: true, text: 'Jumlah' }
        }
      }
    }
  });
};

const fetchAndRender = async (opts = {}) => {
  isLoading.value = true;
  error.value = null;

  try {
    const params = {};
    if (opts.start) params.start = opts.start;
    if (opts.end) params.end = opts.end;

    const res = await api.get('/transaksi/summary', { params });
    const items = normalizeAndAggregate(res.data, opts.start, opts.end);

    if (!items.length) {
      throw new Error('Data kosong atau format tidak dikenali dari endpoint /transaksi/summary');
    }

    const labels = items.map(i => String(i.name));
    const masukData = items.map(i => i.masuk);
    const keluarData = items.map(i => i.keluar);

    isLoading.value = false;
    await nextTick();

    const canvasEl = chartCanvas.value;
    if (!canvasEl) throw new Error('Canvas chart tidak ditemukan');
    const ctx = canvasEl.getContext('2d');

    createChart(ctx, labels, masukData, keluarData);
  } catch (e) {
    console.error(e);
    error.value = e.message ?? 'Terjadi kesalahan';
    isLoading.value = false;
  }
};

const applyFilter = () => {
  const s = startDate.value || defaultStart;
  const e = endDate.value || defaultEnd;
  fetchAndRender({ start: s, end: e });
};

const resetFilter = () => {
  startDate.value = defaultStart;
  endDate.value = defaultEnd;
  fetchAndRender({ start: defaultStart, end: defaultEnd });
};

onMounted(() => {
  fetchAndRender({ start: defaultStart, end: defaultEnd });
});

onUnmounted(() => {
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }
});
</script>

<style scoped>
.card-body { padding: 1rem; }
canvas { width: 100% !important; height: 100% !important; }

.date-filter {
  width: 100px;
  height: 30px;    
  padding: 4px 6px;
  font-size: 12px; 
  line-height: 1.2;
  border-radius: 4px;
}

.card-header .form-group input[type="date"] { width: auto; }
</style>