<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api } from '../../services/api';
import Swal from 'sweetalert2';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';

const route = useRoute();
const router = useRouter();
const userEmail = ref('');
const countdown = ref(0);
const isResending = ref(false);
let timerInterval = null;
let authChannel = null;

const checkTimer = () => {
    const expired = localStorage.getItem('resend');
    if (expired) {
        const now = Date.now();
        const remaining = Math.floor((expired - now) / 1000);

        if (remaining > 0) {
            countdown.value = remaining;
            runCountdown();
        } else {
            localStorage.removeItem('resend');
        }
    }
};

const startTimer = () => {
    const expired = Date.now() + 60000;
    localStorage.getItem('resend', expired);
    countdown.value = 60;
    runCountdown();
};

const runCountdown = () => {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        countdown.value--;
        if (countdown.value <= 0) {
            clearInterval(timerInterval);
            localStorage.removeItem('resend');
        }
    }, 1000);
};

const handleResend = async () => {
    if (countdown.value > 0 || isResending.value) return;

    isResending.value = true;
    NProgress.start();

    const alert = Swal.mixin({
        toast: true,
        position: "top-right",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    alert.fire({
        icon: 'info',
        title: 'Mengirim ulang email...'
    });

    const { ok, status, data } = await api.post('/email/resend-verification', {
        email: userEmail.value
    });

    NProgress.done();

    if (status === 429) {
        alert.fire({
            icon: 'error',
            title: 'Terlalu banyak permintaan! Mohon tunggu beberapa saat.'
        });
        isResending.value = false;
        return;
    }

    if (ok) {
        alert.fire({
            icon: 'success',
            title: data?.message || 'Email verifikasi baru berhasil dikirim!'
        });
        startTimer();
    } else {
        alert.fire({
            icon: 'error',
            title: data?.message || 'Gagal mengirim email.'
        });
    }
    isResending.value = false;
};

onMounted(() => {
    const savedEmail = window.history.state?.email;

    if (!savedEmail) {
        router.replace('/login');
        return;
    }
    userEmail.value = savedEmail;
    checkTimer();

    authChannel = new BroadcastChannel('auth_channel');

    authChannel.onmessage = (event) => {
        if (event.data === 'success') {
            clearInterval(timerInterval);
            authChannel.close();

            Swal.fire({
                icon: 'success',
                title: 'Verifikasi Berhasil!',
                text: 'Email anda berhasil diverifikasi, silahkan login untuk masuk ke akun anda.',
            }).then(() => {
                router.replace('/login');
            });
        }
    }
});

onUnmounted(() => {
    clearInterval(timerInterval);

    if (authChannel) {
        authChannel.close();
    }
});
</script>

<template>
    <div class="text-center space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Pendaftaran Berhasil!</h2>
            <p class="text-sm font-medium text-gray-800 mt-4">
                Kami telah mengirimkan tautan verifikasi ke: <br>
                <strong class="text-gray-900 font-bold">"{{ userEmail }}"</strong>
            </p>
            <p class="text-sm text-gray-500 mt-2">
                Silakan periksa Kotak Masuk atau folder Spam Anda, lalu klik tautan tersebut untuk mengaktifkan akun.
            </p>
        </div>

        <div class="pt-2">
            <button type="button" @click="handleResend"
                :disabled="countdown > 0 || isResending || userEmail === 'Email tidak ditemukan'"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33] hover:bg-gray-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                {{ countdown > 0 ? `Kirim ulang dalam ${countdown}s` : 'Tidak mendapat email? Kirim Ulang' }}
            </button>
        </div>

        <p class="text-center text-sm font-semibold text-gray-800">
            Sudah verifikasi?
            <router-link to="/login" class="text-blue-500 hover:text-blue-800">
                Login disini
            </router-link>
        </p>

    </div>
</template>