<template>
    <div class="vertical-menu">
        <div data-simplebar class="h-100">
            <div id="sidebar-menu">
                <ul class="metismenu list-unstyled" id="side-menu">
                    <li class="menu-title" data-key="t-menu">Menu</li>

                    <li>
                        <router-link to="/">
                            <i data-feather="home"></i>
                            <span data-key="t-dashboard">Dashboard</span>
                        </router-link>
                    </li>

                    <li v-if="isAdmin">
                        <router-link to="/barang">
                            <i data-feather="box"></i>
                            <span data-key="t-barang">Barang</span>
                        </router-link>
                    </li>

                    <li>
                        <router-link to="/transaksi">
                            <i data-feather="file-text"></i>
                            <span data-key="t-transaksi">Transaksi</span>
                        </router-link>
                    </li>
                    
                    <li v-if="isAdmin">
                        <router-link to="/user">
                            <i data-feather="users"></i>
                            <span data-key="t-user">User</span>
                        </router-link>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { onMounted, computed } from 'vue';
    import { useAuthStore } from '@/store/auth';

    const authStore = useAuthStore();
    const userRole = computed(() => authStore.role);
    const isAdmin = computed(() => userRole.value === 'admin');

    onMounted(() => {
        if (window.feather) {
            window.feather.replace();
        }
    });
</script>