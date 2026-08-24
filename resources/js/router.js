import { createRouter, createWebHistory } from 'vue-router';
import Register from './views/Register.vue';
import Login from './views/Login.vue';
import Admin from './views/Admin.vue';
import Index from './views/index.vue';

const routes = [
    { path: '/register', component: Register },
    { path: '/login', component: Login },
    { path: '/admin', component: Admin },
    { path: '/index', component: Index }
];

const router = createRouter({
    history: createWebHistory(),
    routes: routes,
});

export default router;