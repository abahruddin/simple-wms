<template>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Daftar Barang</h4>
                <div class="page-title-right">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBarang" @click="openAddItemModal">Tambah Barang</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <table class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>SKU</th>
                                <th>Stok</th>
                                <th>Lokasi Rak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in items" :key="item.id">
                                <td>{{ item.nama_barang }}</td>
                                <td>{{ item.sku }}</td>
                                <td>{{ item.stok }}</td>
                                <td>{{ item.lokasi_rak }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info me-2" @click="openEditItemModal(item)">Edit</button>
                                    <button class="btn btn-sm btn-danger" @click="deleteItem(item.id)">Hapus</button>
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

    <div id="modalBarang" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">{{ isEdit ? 'Edit Barang' : 'Tambah Barang' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" id="nama_barang" class="form-control" v-model="form.nama_barang">
                    </div>
                    <div class="form-group">
                        <label for="sku">SKU</label>
                        <input type="text" id="sku" class="form-control" v-model="form.sku">
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" class="form-control" v-model="form.stok">
                    </div>
                    <div class="form-group">
                        <label for="lokasi_rak">Lokasi Rak</label>
                        <input type="text" id="lokasi_rak" class="form-control" v-model="form.lokasi_rak">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" @click="simpanBarang">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref, onMounted, nextTick } from 'vue';
    import axios from 'axios'; 

    const items = ref([]);
    const token = localStorage.getItem('token');

    const form = ref({
        nama_barang: '',
        sku: '',
        stok: 0,
        lokasi_rak: ''
    });

    const isEdit = ref(false);
    const editId = ref(null);


    onMounted(() => {
        fetchItems();
    });

    const fetchItems = async () => {
        try {
            const response = await axios.get('http://localhost:8000/api/barang', {
                headers: { 
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}` 
                } 
            });
            
            items.value = Array.isArray(response.data)? response.data : response.data.data;
            
            await nextTick();

            if ($.fn.DataTable.isDataTable('.table')) {
                $('.table').DataTable().destroy()
            }

            $('.table').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[0, 'asc']]
            })
        } catch (error) {
            alert("Gagal memuat data barang: "+ error.response.data.message);
        }
    };

    const openAddItemModal = () => {
        isEdit.value = false;
        form.value = { nama_barang: '', sku: '', stok: 0, lokasi_rak: '' };
        const modal = new bootstrap.Modal(document.getElementById('modalBarang'));
        modal.show();
    };

    const openEditItemModal = (item) => {
        isEdit.value = true;
        editId.value = item.id;
        form.value = { ...item };
        const modal = new bootstrap.Modal(document.getElementById('modalBarang'));
        modal.show();
    };

    const simpanBarang = async () => {
        try {
            if (!form.value.nama_barang || !form.value.sku || !form.value.lokasi_rak) {
                alert("Harap isi semua field!");
                return;
            }

            if (isEdit.value) {
                const response = await axios.put(
                    `http://localhost:8000/api/barang/${editId.value}`,
                    form.value,
                    {
                        headers: {
                            Accept: 'application/json',
                            Authorization: `Bearer ${token}`,
                        },
                    }
                );
                const index = items.value.findIndex((i) => i.id === editId.value);
                if (index !== -1) items.value[index] = response.data.data ?? { id: Date.now(), ...form.value};
                alert('Barang berhasil diperbarui!');
            } else {
                const response = await axios.post('http://localhost:8000/api/barang', form.value, {
                    headers: {
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`,
                    },
                });
                const newItem = response.data.data ?? form.value;
                items.value.push(newItem);
                alert('Barang berhasil ditambahkan!');
            }

            $('.table').DataTable().destroy();
            await nextTick();
            $('.table').DataTable();
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalBarang'));
            modal.hide();

            form.value = {
                nama_barang: '',
                sku: '',
                stok: '',
                lokasi_rak: ''
            };
        } catch (error) {
            alert("Gagal menyimpan data barang: " + error.response.data.message);
        }
    };

    const editItem = (id) => {
        console.log("Edit item:", id);
    };

    const deleteItem = async (id) => {
        if (confirm("Yakin ingin menghapus barang ini?")) {
            try {
                await axios.delete(`http://localhost:8000/api/barang/${id}`, {
                    headers: { 
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}` 
                    } 
                });
                fetchItems();
            } catch (error) {
                console.error("Gagal menghapus:", error);
            }
        }
    };
</script>
