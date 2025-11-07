import { createApp } from "vue";
import App from "./App.vue";
import router from "./router";
import { createPinia } from 'pinia';
import api from '@/api';
import { useAuthStore } from '@/store/auth';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);

const init = async () => {
  const authStore = useAuthStore();
  if (typeof authStore.initialize === 'function') {
    await authStore.initialize();
  }
  app.use(router);
  app.mount('#app');
};

init();
