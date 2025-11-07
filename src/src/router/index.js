import { createRouter, createWebHistory } from "vue-router";
import Dashboard from "@/views/Dashboard.vue";
import Barang from "@/views/Barang.vue";
import Transaksi from "@/views/Transaksi.vue";
import Login from "@/views/Login.vue";
import User from "@/views/User.vue";
import { useAuthStore } from '@/store/auth';

const routes = [
    { 
        path: "/", 
        name: "dashboard", 
        component: Dashboard,
        meta: { requiresAuth: true, roles: ['admin', 'staff'] } 
    },
    { 
        path: "/barang", 
        name: "barang", 
        component: Barang,
        meta: { requiresAuth: true, roles: ['admin'] }
    },
    { 
        path: "/transaksi", 
        name: "transaksi", 
        component: Transaksi,
        meta: { requiresAuth: true, roles: ['admin', 'staff'] }
    },
    { 
        path: "/user", 
        name: "user", 
        component: User,
        meta: { requiresAuth: true, roles: ['admin'] } 
    },
    { 
        path: "/login", 
        name: "login", 
        component: Login,
        meta: { requiresAuth: false, fullPage: true }
    },
    { 
        path: "/logout", 
        name: "logout", 
        component: { template: '<div></div>' }, 
        beforeEnter: async (to, from, next) => {
            const authStore = useAuthStore();
            await authStore.logout();
            next({ name: 'login' });
        }
    },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore(); 

    if (!authStore.isInitialized && typeof authStore.initialize === 'function') {
        try { await authStore.initialize(); } catch (e) { console.error(e); }
    }

    const isAuthenticated = authStore.isAuthenticated;
    const userRole = authStore.role;
    
    const requiresAuth = to.meta.requiresAuth;
    const requiredRoles = to.meta.roles;
    
    if (requiresAuth && !isAuthenticated) {
        next({ name: 'login' });
        return;
    }

    if (requiresAuth && isAuthenticated) {
        if (requiredRoles && !requiredRoles.includes(userRole)) {
            if (!userRole) {
                next(false);
                return;
            }
            if (to.name !== 'dashboard') {
                next({ name: 'dashboard' }); 
            } else {
                next(false);
            }
            return;
        }
    }

    if (to.name === 'login' && isAuthenticated) {
        next({ name: 'dashboard' }); 
        return;
    }

    next();
});

export default router;
