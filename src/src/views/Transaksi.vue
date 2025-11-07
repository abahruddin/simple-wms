<template>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Daftar Transaksi</h4>
                <div class="page-title-right">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBarang" @click="openAddModal">Tambah Transaksi</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <table class="tableTransaksi table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>User</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in items" :key="item.id">
                                <td>{{ item.barang.nama_barang }}</td>
                                <td>{{ item.user.name }}</td>
                                <td>{{ item.tipe == "masuk" ? "Barang Masuk" : "Barang Keluar" }}</td>
                                <td>{{ item.jumlah }}</td>
                                <td>{{ formatDateTimeDayjs(item.created_at) }}
                                </td>
                            </tr>
                            <tr v-if="items.length === 0">
                                <td colspan="5" class="text-center">Memuat data atau data kosong...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modalTransaksi" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Tambah Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <select id="nama_barang" class="form-control" v-model="form.barang_id">
                          <option value="" hidden>-- Pilih Barang --</option>
                          <option v-for="barang in barangList" :key="barang.id" :value="barang.id">
                              {{ barang.nama_barang + ' (stok : ' + barang.stok +')' }}
                          </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tipe">Tipe</label>
                        <select id="tipe" class="form-control" v-model="form.tipe">
                          <option value="" hidden>-- Pilih Tipe --</option>
                          <option value="masuk">Barang Masuk</option>
                          <option value="keluar">Barang Keluar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" id="jumlah" class="form-control" v-model="form.jumlah">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" @click="simpanTransaksi">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref, onMounted, nextTick } from 'vue';
    import axios from 'axios'; 
    import dayjs from 'dayjs';

    const items = ref([]);
    const barangList = ref([]);
    const token = localStorage.getItem('token');

    const form = ref({
        barang_id: '',
        tipe: '',
        jumlah: ''
    });

    let dataTable = null;

    onMounted(() => {
        fetchItems();
        fetchBarang();
    });

    const fetchItems = async () => {
        try {
            const response = await axios.get('http://localhost:8000/api/transaksi', {
                headers: { 
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}` 
                } 
            });
            
            items.value = Array.isArray(response.data)? response.data : response.data.data;
            
            await nextTick();

            if ($.fn.DataTable.isDataTable('.tableTransaksi')) {
                $('.tableTransaksi').DataTable().destroy();
                dataTable = null;
            }

            dataTable = $('.tableTransaksi').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[4, 'desc']]
            });
        } catch (error) {
            alert("Gagal memuat data transaksi: "+ (error?.response?.data?.message ?? error.message));
        }
    };

    const fetchBarang = async () => {
        try {
          const response = await axios.get('http://localhost:8000/api/barang', {
            headers: {
              'Accept': 'application/json',
              'Authorization': `Bearer ${token}`
            }
          });

          barangList.value = Array.isArray(response.data) ? response.data : response.data.data;
        } catch (error) {
          alert("Gagal memuat daftar barang: "+ (error?.response?.data?.message ?? error.message));
        }
    };

    const openAddModal = () => {
        const modal = new bootstrap.Modal(document.getElementById('modalTransaksi'));
        modal.show();
    };

    const simpanTransaksi = async () => {
        try {
            if (!form.value.barang_id || !form.value.tipe || !form.value.jumlah) {
                alert("Harap isi semua field!");
                return;
            }

            const response = await axios.post('http://localhost:8000/api/transaksi', form.value, {
                headers: {
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`,
                },
            });

            const raw = response.data?.data ?? response.data ?? {};
            const created = {
                id: raw.id ?? Date.now(),
                barang_id: raw.barang_id ?? form.value.barang_id,
                tipe: raw.tipe ?? form.value.tipe,
                jumlah: raw.jumlah ?? form.value.jumlah,
                created_at: raw.created_at ?? raw.timestamp ?? new Date().toISOString(),
                barang: raw.barang ?? null,
                user: raw.user ?? null
            };

            const barangObj = created.barang ?? barangList.value.find(b => String(b.id) === String(created.barang_id));
            const namaBarang = barangObj?.nama_barang ?? ('Barang #' + (created.barang_id ?? created.id));

            let userName = created.user?.name ?? null;
            if (!userName) {
                try {
                    const stored = localStorage.getItem('user');
                    const parsed = stored ? JSON.parse(stored) : null;
                    userName = parsed?.name ?? parsed?.username ?? null;
                } catch (e) { userName = null; }
            }
            userName = userName ?? 'N/A';

            const tipeLabel = (created.tipe === "masuk") ? "Barang Masuk" : "Barang Keluar";
            const tanggal = created.created_at;

            if (dataTable) {
                dataTable.row.add([
                    namaBarang,
                    userName,
                    tipeLabel,
                    created.jumlah,
                    formatDateTimeDayjs(tanggal)
                ]).draw(false);
            } else {
                const pushed = {
                    id: created.id,
                    jumlah: created.jumlah,
                    tipe: created.tipe,
                    created_at: created.created_at,
                    barang: { nama_barang: namaBarang },
                    user: { name: userName }
                };
                items.value.push(pushed);
                if ($.fn.DataTable.isDataTable('.tableTransaksi')) {
                    $('.tableTransaksi').DataTable().destroy();
                }
                await nextTick();
                dataTable = $('.tableTransaksi').DataTable({
                    responsive: true,
                    pageLength: 10,
                    order: [[0, 'asc']]
                });
            }

            const modalEl = document.getElementById('modalTransaksi');
            const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            bsModal.hide();

            form.value = {
                barang_id: '',
                tipe: '',
                jumlah: ''
            };

            alert('Transaksi berhasil ditambahkan!');
        } catch (error) {
            alert("Gagal menyimpan data transaksi: " + (error?.response?.data?.message ?? error.message));
        }
    };

    const formatDateTimeDayjs = (dateTimeString) => {
        return dayjs(dateTimeString).format('DD/MM/YYYY HH:mm:ss');
    };
</script>
