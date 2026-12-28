import { createRouter, createWebHistory } from 'vue-router';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';

const APP_NAME = 'Portal Aplikasi';

const getDefaultRoute = () => {
    const token = localStorage.getItem('JWT_T');
    const userRole = localStorage.getItem('USER_ROLE');
    if (!token) return '/login';
    return userRole === 'admin' ? '/admin' : '/index';
};

const routes = [
    { path: '/', redirect: getDefaultRoute },
    {
        path: '/register',
        component: () => import('./views/Auth/Register.vue'),
        meta: { requiresGuest: true, title: 'Daftar' }
    },
    {
        path: '/after-register',
        component: () => import('./views/Auth/AfterRegister.vue'),
        meta: { requiresGuest: true, title: 'Verifikasi Email' }
    },
    {
        path: '/login',
        component: () => import('./views/Auth/Login.vue'),
        meta: { requiresGuest: true, title: 'Masuk' }
    },
    {
        path: '/verifikasi-email/:id/:hash',
        name: 'email-verification',
        component: () => import('./components/Auth/Verification.vue'),
        meta: { requiresAuth: false, title: 'Aktivasi Akun' }
    },
    {
        path: '/forgotpw',
        component: () => import('./views/Auth/forgotpw.vue'),
        meta: { requiresGuest: true, title: 'Lupa Kata Sandi' }
    },
    {
        path: '/admin',
        component: () => import('./views/pages/Admin.vue'),
        meta: { requiresAuth: true, requiresAdmin: true, title: 'Panel Admin' }
    },
    {
        path: '/index',
        component: () => import('./views/pages/index.vue'),
        meta: { requiresAuth: true, requiresUser: true, title: 'Beranda' }
    },
    {
        path: '/profile',
        component: () => import('./views/pages/profile.vue'),
        meta: { requiresAuth: true, title: 'Profil & Keamanan' }
    },
    { path: '/:pathMatch(.*)*', redirect: getDefaultRoute }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

NProgress.configure({
    showSpinner: false,
    minimum: 0.4,
    speed: 550,
    trickleSpeed: 200
});

router.beforeEach((to) => {
    const token = localStorage.getItem('JWT_T');
    const userRole = localStorage.getItem('USER_ROLE');
    NProgress.start();

    if (to.meta.requiresAuth && !token) return '/login';
    if (to.meta.requiresGuest && token) return userRole === 'admin' ? '/admin' : '/index';
    if (to.meta.requiresAdmin && userRole !== 'admin') return '/index';
    if (to.meta.requiresUser && userRole === 'admin') return '/admin';
});

router.afterEach((to) => {
    document.title = to.meta.title ? `${to.meta.title} — ${APP_NAME}` : APP_NAME;
    NProgress.done();
});

router.onError(() => {
    NProgress.done();
});

export default router;
