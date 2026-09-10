<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Swal from 'sweetalert2';

const emit = defineEmits(['notify']);
const router = useRouter();

const formEmail = ref('');
const formPassword = ref('');
const showPassword = ref(false);
const isLoading = ref(false);
let captchaWidgetId = null;

const handleLoginPassword = async () => {
    const captchaT = window.grecaptcha && captchaWidgetId !== null ? window.grecaptcha.getResponse(captchaWidgetId) : '';

    if (!captchaT) {
        emit('notify', { pesan: 'Mohon centang ReCAPTCHA terlebih dahulu!', tipe: 'error' });
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });[]
    NProgress.start();

    const payload = {
        email: formEmail.value,
        password: formPassword.value,
        'g-recaptcha-response': captchaT
    };

    const { ok, status, data } = await api.post(`/login`, payload);
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak percobaan! Mohon tunggu selama satu menit untuk bisa mencoba lagi.', tipe: 'error' });
        isLoading.value = false;
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
        return;
    }

    const result = Swal.mixin({
        toast: true,
        position: "top-right",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    if (ok) {
        localStorage.setItem('JWT_T', data.token);
        localStorage.setItem('USER_ROLE', data.user.role);

        result.fire({
            icon: "success",
            title: 'Login sukses! Anda akan dialihkan...'
        });

        setTimeout(() => {
            router.replace(data.user.role === 'admin' ? '/admin' : '/index');
        }, 1500);
    } else {

        if (data?.unverified) {
            Swal.fire({
                icon: 'warning',
                title: 'Akun belum aktif',
                text: data.message,
                showCancelButton: true,
                confirmButtonText: 'Kirim ulang email verifikasi',
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#171A33',
                cancelButtonColor: '#6B7280'
            }).then(async (res) => {
                if (res.isConfirmed) {
                    NProgress.start();
                    const resend = await api.post('/email/resend-verification', { email: formEmail.value });
                    NProgress.done();

                    if (resend.status === 429) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Mohon Tunggu',
                            text: 'Anda terlalu sering meminta link verifikasi. Silakan tunggu beberapa menit sebelum mencoba lagi.',
                            confirmButtonColor: '#171A33'
                        });
                    } else if (resend.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: resend.data?.message || 'Berhasil mengirim ulang Link ke email!',
                            confirmButtonColor: '#171A33'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: resend.data?.message || 'Gagal mengirim ulang email.',
                            confirmButtonColor: '#171A33'
                        });
                    }
                }
            });
        } else {
            emit('notify', { pesan: data?.message || 'Email atau password salah', tipe: 'error' });
        }
        if (window.grecaptcha && captchaWidgetId !== null) {
            window.grecaptcha.reset(captchaWidgetId);
        }
    }
    isLoading.value = false;
};

const loadCaptcha = () => {
    if (window.grecaptcha && window.grecaptcha.render) {
        const captchaEl = document.getElementById('recaptcha-pw');
        if (captchaEl && !captchaEl.hasChildNodes()) {
            captchaWidgetId = window.grecaptcha.render(captchaEl, {
                sitekey: '6LdkeHYtAAAAAAhlwlAwnsdTdAOs4N6GTu1kiyCJ'
            });
        }
    } else {
        setTimeout(loadCaptcha, 150);
    }
}

onMounted(() => {
    nextTick(() => {
        loadCaptcha();
    });
});
</script>

<template>
    <form @submit.prevent class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-gray-800">Email</label>
            <input type="email" id="email" required v-model="formEmail"
                class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                placeholder="contoh@gmail.com">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-800">Password</label>
            <div class="relative mt-1">
                <input :type="showPassword ? 'text' : 'password'" v-model="formPassword"
                    class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700">
                    <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <p class="text-sm font-small text-gray-500 mt-1">Lupa password? <router-link to="/forgotpw"
                    class="text-blue-500 hover:text-blue-800">Klik disini</router-link></p>
        </div>

        <div id="recaptcha-pw" class="flex justify-center"></div>

        <div class="mt-4">
            <button type="button" @click="handleLoginPassword" :disabled="isLoading"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33] hover:bg-gray-800 transition-colors">
                {{ isLoading ? 'Memproses...' : 'Login dengan Password' }}
            </button>
        </div>

        <p class="text-center text-sm font-semibold">Belum ada akun? <router-link to="/register"
                class="text-blue-500 hover:text-blue-800">Register disini</router-link></p>
    </form>
</template>