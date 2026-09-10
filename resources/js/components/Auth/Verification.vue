<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Swal from 'sweetalert2';

const route = useRoute();

const isLoading = ref(false);
const isSuccess = ref(false);
const message = ref('');

onMounted(async () => {
    NProgress.start();

    const { id, hash } = route.params;
    const { expires, signature } = route.query;

    const verifyEndpoint = `/email/verify/${id}/${hash}?expires=${expires}&signature=${signature}`;

    const { ok, data } = await api.get(verifyEndpoint);

    NProgress.done();
    isLoading.value = false;

    if (ok) {
        isSuccess.value = true;
        message.value = data?.message || 'Email berhasil diverifikasi!';

        const signal = new BroadcastChannel('auth_channel');

        signal.postMessage('success');

        signal.close();
    } else {
        isSuccess.value = false;
        message.value = data?.message || 'Link verifikasi tidak valid atau sudah kedaluwarsa.';
    }
});

</script>
<template>
    <div
        class="min-h-screen flex flex-col items-center justify-center p-6 text-center selection:bg-white selection:text-[#171A33]">

        <div v-if="isLoading" class="animate-pulse space-y-4">
            <h1 class="text-3xl md:text-3xl font-black text-gray-400 tracking-tighter uppercase">
                Mengecek...
            </h1>
            <p class="text-gray-400 font-medium tracking-wide">
                Memvalidasi token keamanan Anda.
            </p>
        </div>

        <div v-else-if="isSuccess" class="space-y-6">
            <h1 class="text-3xl md:text-3xl font-black text-gray-400 tracking-tighter uppercase">
                Akun Anda Sudah Aktif.
            </h1>
            <p class="text-gray-400 font-medium text-lg md:text-xl tracking-wide max-w-md mx-auto">
                Email Anda telah berhasil divalidasi. Anda sudah bisa menutup tab ini dan login ke akun anda.
            </p>
        </div>

        <div v-else class="space-y-6">
            <h1 class="text-3xl md:text-3xl font-black text-gray-400 tracking-tighter uppercase">
                Kedaluwarsa.
            </h1>
            <p class="text-gray-400 font-medium text-lg tracking-wide max-w-md mx-auto">
                {{ message }}
            </p>
        </div>

    </div>
</template>