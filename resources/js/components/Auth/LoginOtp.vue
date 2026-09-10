<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Swal from 'sweetalert2';

const emit = defineEmits(['notify']);
const router = useRouter();

const tahap = ref(1);
const formEmail = ref('');
const formOtp = ref('');
const isLoading = ref(false);
const isLoadingre = ref(false);
const countdown = ref(0);
let timer = null;
let captchaWidgetId = null;

const startCountdown = (seconds = 60) => {
    countdown.value = seconds;
    if (timer) clearInterval(timer);
    timer = setInterval(() => {
        if (countdown.value > 0) countdown.value--;
        else clearInterval(timer);
    }, 1000);
};

onUnmounted(() => { if (timer) clearInterval(timer); });

const handleRequestOtp = async () => {
    const captchaT = window.grecaptcha && captchaWidgetId !== null ? window.grecaptcha.getResponse(captchaWidgetId) : '';
    if (!captchaT) {
        emit('notify', { pesan: 'Mohon centang ReCAPTCHA terlebih dahulu!', tipe: 'error' });
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const { ok, status, data } = await api.post(`/login/request-otp`, {
        email: formEmail.value,
        'g-recaptcha-response': captchaT
    });
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak percobaan! Mohon tunggu selama lima menit untuk bisa mencoba lagi.', tipe: 'error' });
        isLoading.value = false;
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
        return;
    }

    if (ok) {
        tahap.value = 2;
        emit('notify', { pesan: 'Kode OTP berhasil dikirim!', tipe: 'sukses' });
        startCountdown(60);
    } else if (status === 403 && data?.unverified) {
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
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
    } else {
        const errDetail = data?.errors ? Object.values(data.errors).flat().join(', ') : data?.message;
        emit('notify', { pesan: errDetail || 'Gagal mengirim OTP.', tipe: 'error' });
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
    }
    isLoading.value = false;
};

const handleResendOtp = async () => {
    if (countdown.value > 0 || isLoadingre.value) return;
    isLoadingre.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const { ok, status, data } = await api.post(`/login/resend-otp`, { email: formEmail.value });
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak request! Mohon tunggu selama lima menit untuk bisa mencoba lagi.', tipe: 'error' });
        isLoadingre.value = false;
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
        return;
    }

    if (ok) {
        emit('notify', { pesan: 'Kode OTP baru berhasil dikirim!', tipe: 'sukses' });
        startCountdown(60);
    } else {
        emit('notify', { pesan: data?.message || 'Gagal mengirim ulang OTP.', tipe: 'error' });

    }
    isLoadingre.value = false;
};

const handleVerifyOtp = async () => {
    if (!formOtp.value || formOtp.value.length !== 8) {
        emit('notify', { pesan: 'Masukkan 8 digit kode OTP yang valid!', tipe: 'error' });
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const { ok, status, data } = await api.post('/login/verify-otp', {
        email: formEmail.value,
        otp: formOtp.value
    });
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak percobaan! Tunggu 5 menit.', tipe: 'error' });
        isLoading.value = false;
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
        let pesanError = data?.message || 'Kode OTP tidak valid atau sudah kedaluwarsa.';

        if (data?.errors) {
            pesanError = Object.values(data.errors).flat().join('<br>');
        }
        emit('notify', { pesan: pesanError, tipe: 'error' });
    }

    isLoading.value = false;
};

onMounted(() => {
    nextTick(() => {
        if (window.grecaptcha && window.grecaptcha.render) {
            const captchaEl = document.getElementById('recaptcha-otp');
            if (captchaEl && !captchaEl.hasChildNodes()) {
                captchaWidgetId = window.grecaptcha.render(captchaEl, {
                    sitekey: '6LdkeHYtAAAAAAhlwlAwnsdTdAOs4N6GTu1kiyCJ'
                });
            }
        }
    });
});

</script>

<template>
    <div>
        <form v-if="tahap === 1" @submit.prevent class="space-y-4">
            <div>
                <label for="email-otp" class="block text-sm font-medium text-gray-800">Email</label>
                <input type="email" id="email-otp" required v-model="formEmail"
                    class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="contoh@gmail.com">
            </div>

            <div id="recaptcha-otp" class="flex justify-center"></div>

            <div class="mt-4">
                <button type="button" @click="handleRequestOtp" :disabled="isLoading"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33] hover:bg-gray-800 transition-colors">
                    {{ isLoading ? 'Mengirim...' : 'Kirim Kode OTP' }}
                </button>
            </div>

            <p class="text-center text-sm font-semibold">Belum ada akun? <router-link to="/register"
                    class="text-blue-500 hover:text-blue-800">Register disini</router-link></p>
        </form>

        <form v-if="tahap === 2" @submit.prevent="handleVerifyOtp" class="space-y-4">
            <div class="border p-2 rounded-md text-center">
                <p class="text-xs text-gray-700 font-medium">Kode OTP telah dikirim ke email Anda.</p>
                <p class="text-[10px] text-red-600 uppercase mt-1 tracking-wider font-bold">
                    Kode hanya berlaku selama 1 menit!
                </p>
            </div>

            <div>
                <label for="otp" class="block text-sm font-medium text-gray-800 text-center mb-1">Masukkan 8 Digit Kode
                    OTP</label>
                <input type="text" id="otp" v-model="formOtp" required maxlength="8" inputmode="numeric"
                    @input="formOtp = formOtp.replace(/[^0-9]/g, '')"
                    class="mt-1 mx-auto block w-3/4 text-center tracking-[0.5em] text-lg font-bold px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                    placeholder="12345678">
            </div>

            <button type="submit" :disabled="isLoading || isLoadingre"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33] cursor-pointer disabled:cursor-not-allowed hover:bg-gray-800 transition-colors">
                {{ isLoading ? 'Memverifikasi...' : 'Verifikasi & Masuk' }}
            </button>

            <div class="text-center text-sm text-gray-600 mt-3">
                <span>Belum dapat kode? </span>
                <button type="button" @click="handleResendOtp" :disabled="countdown > 0 || isLoadingre"
                    :class="countdown > 0 ? 'text-gray-400 cursor-not-allowed' : 'text-blue-600 hover:underline font-semibold'">
                    {{ isLoadingre ? 'Mengirim Ulang...' : (countdown > 0 ? `Kirim ulang (${countdown}s)` : 'Kirim Ulang OTP')}}
                </button>
            </div>

            <p class="text-center text-xs text-gray-500 mt-2">
                Salah email?
                <button type="button" @click="tahap = 1" class="text-gray-700 underline font-medium hover:text-black">
                    Kembali
                </button>
            </p>
        </form>
    </div>
</template>