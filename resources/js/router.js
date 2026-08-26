import { createRouter, createWebHistory } from 'vue-router';
import Register from './views/Auth/Register.vue';
import Login from './views/Auth/Login.vue';
import Forgotpw from './views/Auth/forgotpw.vue';
import Admin from './views/pages/Admin.vue';
import Index from './views/pages/index.vue';
import Profile from './views/pages/profile.vue';

const routes = [
    { path: '/register', component: Register, meta: { requiresGuest: true } },
    { path: '/login', component: Login, meta: { requiresGuest: true } },
    { path: '/forgotpw', component: Forgotpw, meta: { requiresGuest: true } },
    { path: '/admin', component: Admin, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/index', component: Index, meta: { requiresAuth: true, requiresUser: true } },
    { path: '/profile', component: Profile, meta: { requiresAuth: true } }
];

const router = createRouter({
    history: createWebHistory(),
    routes: routes,
});

router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('JWT_T');
    const userRole = localStorage.getItem('USER_ROLE');

    if (to.meta.requiresAuth && !token) {
        return next('/login');
    }
    if (to.meta.requiresGuest && token) {
        return next(userRole === 'admin' ? '/admin' : '/index');
    }
    if (to.meta.requiresAdmin && userRole !== 'admin') {
        return next('/index');
    }
    if (to.meta.requiresUser && userRole === 'admin') {
        return next('/admin');
    }
    next();
});

export default router;