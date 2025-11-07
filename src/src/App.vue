<template>
  <div id="layout-wrapper">
    <template v-if="!$route.meta.fullPage">
        <Header />

        <Sidebar />
    </template>

    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">
          
          <router-view />

        </div> 
      </div>
      <footer class="footer" v-if="!$route.meta.fullPage">
        <div class="container-fluid">
          Task-in Full Stack Developer PT Mitra Kreasi Natural By Ahmad Bahruddin
        </div>
      </footer>
    </div>

  </div>
</template>

<script setup>
  import Header from '@/components/Header.vue';
  import Sidebar from '@/components/Sidebar.vue';
</script>
