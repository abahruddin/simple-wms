<template>
    <div class="login">
        <div class="pt-5 d-flex justify-content-center align-items-center">
            <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
                <div class="bg-overlay"></div>
            </div>

            <div class="auth-page-content">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="card mt-4">
                                <div class="card-body p-4">
                                    <div class="text-center mt-2">
                                        <h5 class="text-primary">Selamat Datang Kembali!</h5>
                                        <p class="text-muted">Masuk untuk melanjutkan ke WMS App.</p>
                                    </div>
                                    <div class="p-2 mt-4">
                                        <form @submit.prevent="handleLogin">
                                            
                                            <div v-if="errorMsg" class="alert alert-danger text-center">
                                                {{ errorMsg }}
                                            </div>

                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="text" class="form-control" id="email" 
                                                    placeholder="Masukkan email" required
                                                    v-model="credentials.email">
                                            </div>
            
                                            <div class="mb-3">
                                                <label class="form-label" for="password-input">Password</label>
                                                <input type="password" class="form-control pe-5" id="password-input" 
                                                    placeholder="Masukkan password" required
                                                    v-model="credentials.password">
                                            </div>
            
                                            <div class="mt-4">
                                                <button class="btn btn-primary w-100" type="submit" :disabled="isLoading">
                                                    <span v-if="isLoading" class="spinner-border spinner-border-sm me-2"></span>
                                                    Login
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/store/auth';

const router = useRouter();
const authStore = useAuthStore();

// State Form
const credentials = ref({
    email: '',
    password: ''
});

// State UI
const isLoading = ref(false);
const errorMsg = ref('');

const handleLogin = async () => {
    isLoading.value = true;
    errorMsg.value = '';

    try {
        await authStore.login(credentials.value.email, credentials.value.password);
        
        router.push({ name: 'dashboard' });

    } catch (error) {
        if (error.response && error.response.status === 401) {
            errorMsg.value = 'Email atau password salah. Silakan coba lagi.';
        } else if (error.response && error.response.data && error.response.data.message) {
            errorMsg.value = error.response.data.message;
        } else {
            errorMsg.value = 'Terjadi kesalahan saat menghubungi server.';
        }
        console.error("Login Gagal:", error);

    } finally {
        isLoading.value = false;
    }
};
</script>

<style scoped>
    .login{
        top: 0; 
        left: 0;
        position: fixed; 
        width: 100%; 
        height: 100vh; 
        padding-top: 20px;
    }
</style>