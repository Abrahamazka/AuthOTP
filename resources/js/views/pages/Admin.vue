<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const API_URL = '/api';
const router = useRouter();
const isLoggingOut = ref(false);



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
</script>

<template>
    <Div class="text-3xl font-bold">
        <h1>Admin</h1>
    </Div>
    <button @click="handleLogout" :disabled="isLoggingOut"
        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition-all duration-150 bg-red-600 rounded-lg shadow-sm hover:bg-red-700 active:scale-95 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:active:scale-100">
        <svg v-if="isLoggingOut" class="w-4 h-4 mr-2 animate-spin text-white" xmlns="http://www.w3.org/2000/svg"
            fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
            </path>
        </svg>
        <span>{{ isLoggingOut ? 'Sedang Keluar...' : 'Logout' }}</span>
    </button>
</template>