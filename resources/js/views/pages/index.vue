<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const API_URL = '/api';
const router = useRouter();
const isLoggingOut = ref(false);

const userData = ref({
    name: '',
    foto: null,
    role: ''
});

const getRetroColor = (name) => {
    const colors = [
        'bg-[#B4F0C3]',
        'bg-[#D4C4FA]',
        'bg-[#FCA5A5]',
        'bg-[#FCD34D]',
        'bg-[#93C5FD]',
        'bg-[#F9A8D4]'
    ];
    const charCode = (name || 'U').toUpperCase().charCodeAt(0);
    return colors[charCode % colors.length];
};

const fetchProfile = async () => {
    const token = localStorage.getItem('JWT_T');
    if (!token) return;

    try {
        const res = await fetch(`${API_URL}/profil`, {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (res.status === 401) {
            localStorage.removeItem('JWT_T');
            localStorage.removeItem('USER_ROLE');
            router.replace('/login');
            return;
        }
        if (res.ok) {
            const response = await res.json();

            const data = response.user || response.data || response;

            userData.value = {
                name: data.name,
                foto: data.foto,
                role: data.role
            };
        }
    } catch (err) {
        console.error('Koneksi ke server gagal:', err);
    }
}

const handleLogout = async () => {
    isLoggingOut.value = true;
    const token = localStorage.getItem('JWT_T');

    try {
        if (token) {
            await fetch(`${API_URL}/logout`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });
        }
    } catch (err) {
        console.error('Terjadi kesalahan ketika proses logout'), err;
    } finally {
        localStorage.removeItem('JWT_T');
        localStorage.removeItem('USER_ROLE');
        router.replace('/login');
        isLoggingOut.value = false;
    }
}
onMounted(() => {
    fetchProfile();
});
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen">

        <header
            class="flex items-center justify-between bg-[#FBF8F2] px-6 py-4 border-b border-gray-200/80 shadow-sm sticky top-0 z-40">
            <div class="flex items-center space-x-3">

                <div class="w-11 h-11 rounded-full border border-gray-300 flex items-center justify-center overflow-hidden shadow-sm relative transition-all text-black"
                    :class="userData.foto ? 'bg-white' : getRetroColor(userData.name)">
                    <span v-if="!userData.foto" class="font-bold text-base text-gray-800">
                        {{ (userData.name || 'U').charAt(0).toUpperCase() }}
                    </span>

                    <img v-else :src="'http://127.0.0.1:8000/storage/' + userData.foto" alt="Foto Profil"
                        class="w-full h-full object-cover">
                </div>

                <span class="text-gray-800 font-mono text-sm font-medium">
                    Selamat datang, <span class="text-[#0B5D44] font-bold">{{ userData.name || 'User' }}!</span>
                </span>
            </div>

            <div class="flex items-center gap-3">
                <router-link to="/profile"
                    class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-lg text-sm transition-all shadow-sm">
                    Profil
                </router-link>

                <button @click="handleLogout" :disabled="isLoggingOut"
                    class="px-3.5 py-2 border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-medium rounded-lg text-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ isLoggingOut ? 'KELUAR...' : 'Keluar' }}
                </button>
            </div>
        </header>

        <main class="max-w-5xl mx-auto p-6">
        </main>

    </div>
</template>

<style scoped>
.font-mono {
    font-family: 'IBM Plex Mono', monospace;
}
</style>