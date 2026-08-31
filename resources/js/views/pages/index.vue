<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import Navbar from '../../components/Layout/Navbar.vue';

const router = useRouter();
const isLoggingOut = ref(false);

const userData = ref({
    name: '',
    foto: null,
    role: ''
});

const fetchProfile = async () => {
    const { ok, status, data } = await api.get('/profil');

    if (status === 401) {
        localStorage.removeItem('JWT_T');
        localStorage.removeItem('USER_ROLE');
        router.replace('/login');
        return;
    }

    if (ok) {
        const user = data?.user || data?.data || data;
        userData.value = {
            name: user.name,
            foto: user.foto,
            role: user.role
        };
    }
};

const handleLogout = async () => {
    isLoggingOut.value = true;
    
    await api.post('/logout'); 

    localStorage.removeItem('JWT_T');
    localStorage.removeItem('USER_ROLE');
    router.replace('/login');
};

onMounted(() => {
    if (!localStorage.getItem('JWT_T')) {
        router.replace('/login');
    } else {
        fetchProfile();
    }
});
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen">
        
        <Navbar 
            :user-data="userData" 
            :is-logging-out="isLoggingOut" 
            @logout="handleLogout" 
        />

        <main class="max-w-5xl mx-auto p-6">
        </main>

    </div>
</template>