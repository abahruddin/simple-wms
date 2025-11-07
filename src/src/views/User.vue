<template>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Daftar User</h4>
                <div class="page-title-right">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUser" @click="openAddItemModal">Tambah User</button>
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
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in items" :key="item.id">
                                <td>{{ item.name }}</td>
                                <td>{{ item.email }}</td>
                                <td>{{ item.role }}</td>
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

    <div id="modalUser" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">{{ isEdit ? 'Edit User' : 'Tambah User' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" class="form-control" v-model="form.name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" class="form-control" v-model="form.email">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" class="form-control" v-model="form.password">
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" class="form-control" v-model="form.role">
                            <option value="" hidden>-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" @click="simpanUser">Simpan</button>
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
        name: '',
        email: '',
        password: '',
        role: ''
    });

    const isEdit = ref(false);
    const editId = ref(null);


    onMounted(() => {
        fetchItems();
    });

    const fetchItems = async () => {
        try {
            const response = await axios.get('http://localhost:8000/api/user', {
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
            alert("Gagal memuat data user: "+ error.response.data.message);
        }
    };

    const openAddItemModal = () => {
        isEdit.value = false;
        form.value = { name: '', email: '', password: '', role: '' };
        const modal = new bootstrap.Modal(document.getElementById('modalUser'));
        modal.show();
    };

    const openEditItemModal = (item) => {
        isEdit.value = true;
        editId.value = item.id;
        form.value = { ...item };
        const modal = new bootstrap.Modal(document.getElementById('modalUser'));
        modal.show();
    };

    const simpanUser = async () => {
        try {
            if (!form.value.name || !form.value.email || !form.value.role || (!isEdit.value && !form.value.password)) {
                alert("Harap isi semua field! (Password hanya wajib saat menambah user baru)");
                return;
            }

            if (isEdit.value) {
                const payload = {
                    name: form.value.name,
                    email: form.value.email,
                    role: form.value.role
                };
                if (form.value.password) {
                    payload.password = form.value.password;
                }

                const response = await axios.put(
                    `http://localhost:8000/api/user/${editId.value}`,
                    payload,
                    {
                        headers: {
                            Accept: 'application/json',
                            Authorization: `Bearer ${token}`,
                        },
                    }
                );

                const updated = response.data?.data ?? { id: editId.value, ...payload };
                const index = items.value.findIndex((i) => i.id === editId.value);
                if (index !== -1) items.value[index] = updated;
                alert('User berhasil diperbarui!');
            } else {
                const response = await axios.post('http://localhost:8000/api/user', {
                    name: form.value.name,
                    email: form.value.email,
                    password: form.value.password,
                    role: form.value.role
                }, {
                    headers: {
                        Accept: 'application/json',
                        Authorization: `Bearer ${token}`,
                    },
                });

                const newItem = response.data?.data ?? {
                    id: Date.now(),
                    name: form.value.name,
                    email: form.value.email,
                    role: form.value.role
                };
                items.value.push(newItem);
                alert('User berhasil ditambahkan!');
            }

            if ($.fn.DataTable.isDataTable('.table')) {
                $('.table').DataTable().destroy();
            }
            await nextTick();
            $('.table').DataTable();

            const modalEl = document.getElementById('modalUser');
            const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            bsModal.hide();

            form.value = {
                name: '',
                email: '',
                password: '',
                role: ''
            };
            isEdit.value = false;
            editId.value = null;
        } catch (error) {
            alert("Gagal menyimpan data user: " + (error?.response?.data?.message ?? error?.message ?? 'Terjadi kesalahan'));
        }
    };

    const editItem = (id) => {
        console.log("Edit item:", id);
    };

    const deleteItem = async (id) => {
        if (confirm("Yakin ingin menghapus user ini?")) {
            try {
                await axios.delete(`http://localhost:8000/api/user/${id}`, {
                    headers: { 
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}` 
                    } 
                });

                items.value = items.value.filter(i => i.id !== id);

                if ($.fn.DataTable.isDataTable('.table')) {
                    $('.table').DataTable().destroy();
                }
                await nextTick();
                $('.table').DataTable({
                    responsive: true,
                    pageLength: 10,
                    order: [[0, 'asc']]
                });


            } catch (error) {
                console.error("Gagal menghapus:", error);
                alert("Gagal menghapus user: " + (error?.response?.data?.message ?? error?.message));
            }
        }
    };
</script>
