import { createRouter, createWebHistory } from 'vue-router';
import Register from './views/Auth/Register.vue';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Login from './views/Auth/Login.vue';
import Forgotpw from './views/Auth/forgotpw.vue';
import Admin from './views/pages/Admin.vue';
import Index from './views/pages/index.vue';
import Profile from './views/pages/profile.vue';
import Verification from './components/Auth/Verification.vue';
import AfterRegister from './views/Auth/AfterRegister.vue';



const routes = [
    { path: '/register', component: Register, meta: { requiresGuest: true } },
    { path: '/after-register', component: AfterRegister, meta: { requiresGuest: true } },
    { path: '/login', component: Login, meta: { requiresGuest: true } },
    { path: '/verifikasi-email/:id/:hash', name: 'email-verification', component: Verification, meta: { requiresAuth: false } },
    { path: '/forgotpw', component: Forgotpw, meta: { requiresGuest: true } },
    { path: '/admin', component: Admin, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/index', component: Index, meta: { requiresAuth: true, requiresUser: true } },
    { path: '/profile', component: Profile, meta: { requiresAuth: true } }
];

const router = createRouter({
    history: createWebHistory(),
    routes: routes,
});

NProgress.configure({
    showSpinner: false,
    minimum: 0.4,
    speed: 550,
    trickleSpeed: 200
});


router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('JWT_T');
    const userRole = localStorage.getItem('USER_ROLE');
    NProgress.start();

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

router.afterEach(() => {
    NProgress.done();
})

router.onError(() => {
    NProgress.done();
})
export default router;