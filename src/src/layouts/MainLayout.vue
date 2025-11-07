<template>
  <div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg p-4">
      <h1 class="text-xl font-bold text-blue-600 mb-6 flex items-center">
        📦 WMS System
      </h1>
      <nav class="space-y-2">
        <RouterLink to="/dashboard" class="block px-3 py-2 rounded hover:bg-blue-100" active-class="bg-blue-500 text-white">Dashboard</RouterLink>
        <RouterLink to="/barang" class="block px-3 py-2 rounded hover:bg-blue-100" active-class="bg-blue-500 text-white">Barang</RouterLink>
        <RouterLink to="/transaksi" class="block px-3 py-2 rounded hover:bg-blue-100" active-class="bg-blue-500 text-white">Transaksi</RouterLink>
      </nav>
      <button @click="logout" class="mt-8 w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded">Logout</button>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-6">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
const router = useRouter()
function logout() {
  localStorage.removeItem('token')
  router.push('/login')
}
</script>
