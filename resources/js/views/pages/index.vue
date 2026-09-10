<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import Navbar from '../../components/Layout/Navbar.vue';
import Swal from 'sweetalert2';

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
    const result = await Swal.fire({
        title: 'Yakin mau keluar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#FF4747',
        cancelButtonColor: '#171A33',
        confirmButtonText: 'Ya, Keluar!',
        cancelButtonText: 'Batal',
        background: '#FBF8F2',
        color: '#1F2937'
    })

    if (!result.isConfirmed) return;

    isLoggingOut.value = true;

    try {
        await api.post('/logout');
    } catch (e) {
    } finally {
        localStorage.removeItem('JWT_T');
        localStorage.removeItem('USER_ROLE');

        await Swal.fire({
            title: 'Berhasil keluar',
            background: '#FBF8F2',
            color: '#1F2937',
            icon: 'success'
        });
        router.replace('/login');
    }
};

const cekRole = async () => {
    const { ok, data } = await api.get('/profil');
    
    if (ok) {
        const user = data?.user || data?.data || data;
        const roleBrowser = localStorage.getItem('USER_ROLE');
        
        if (user.role === 'admin' && roleBrowser !== 'admin') {
            localStorage.setItem('USER_ROLE', 'admin');
            
            await Swal.fire({
                title: 'Role Akun anda berubah!',
                html: 'Akun Anda telah diangkat menjadi <b>ADMIN</b>.',
                icon: 'success',
                background: '#ffffff',
                color: '#2B2318',
                timer: 3000,
                showConfirmButton: false,
            });

            window.location.replace= '/admin';
        }
    }
};  


onMounted(() => {
    if (!localStorage.getItem('JWT_T')) {
        router.replace('/login');
    } else {
        fetchProfile();
    }
    cekRole();
});
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen">

        <Navbar :user-data="userData" :is-logging-out="isLoggingOut" @logout="handleLogout" />

        <main class="max-w-5xl mx-auto p-6">
        </main>

    </div>
</template>