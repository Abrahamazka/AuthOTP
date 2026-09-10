<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import nprogress from 'nprogress';
import Swal from 'sweetalert2';

const emit = defineEmits(['notify']);
const router = useRouter();

const tahap = ref(1);
const formEmail = ref('');
const formOtp = ref('');
const formPassword = ref('');
const formPasswordConfirm = ref('');

const showPassword = ref(false);
const showPasswordConfirm = ref(false);
const isLoading = ref(false);
const isResendingOtp = ref(false);

const hitungMundurOtp = ref(60);
let timerOtp = null;
let captchaWidgetId = null;

const mulaiHitungMundur = (detik = 60) => {
    hitungMundurOtp.value = detik;
    if (timerOtp) clearInterval(timerOtp);
    timerOtp = setInterval(() => {
        if (hitungMundurOtp.value > 0) hitungMundurOtp.value--;
        else clearInterval(timerOtp);
    }, 1000);
};

onUnmounted(() => { if (timerOtp) clearInterval(timerOtp); });

const mintaOtp = async () => {
    const captchaT = window.grecaptcha && captchaWidgetId !== null ? window.grecaptcha.getResponse(captchaWidgetId) : '';
    if (!captchaT) {
        emit('notify', { pesan: 'Mohon centang ReCAPTCHA terlebih dahulu!', tipe: 'error' });
        return;
    }

    if (!formEmail.value) {
        emit('notify', { pesan: 'Email wajib diisi!', tipe: 'error' });
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const payload = {
        email: formEmail.value,
        'g-recaptcha-response': captchaT
    };

    const { ok, status, data } = await api.post(`/forgot-password`, payload);
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak permintaan! Mohon tunggu 1 menit.', tipe: 'error' });
        isLoading.value = false;
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
        return;
    }

    if (ok) {
        localStorage.setItem('reset_email', formEmail.value);
        emit('notify', { pesan: 'OTP berhasil dikirim ke email Anda!', tipe: 'sukses' });
        tahap.value = 2;
        mulaiHitungMundur(60);
    } else {
        const errDetail = data?.errors ? Object.values(data.errors).flat().join(', ') : data?.message;
        emit('notify', { pesan: errDetail || 'Gagal mengirim OTP.', tipe: 'error' });
        if (window.grecaptcha) window.grecaptcha.reset(captchaWidgetId);
    }
    isLoading.value = false;
};

const mintaOtpUlang = async () => {
    if (hitungMundurOtp.value > 0 || isResendingOtp.value) return;
    isResendingOtp.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const email = formEmail.value || localStorage.getItem('reset_email');
    const { ok, status, data } = await api.post(`/forgot-password`, { email });
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak request! Tunggu 1 menit.', tipe: 'error' });
        isResendingOtp.value = false;
        return;
    }

    if (ok) {
        emit('notify', { pesan: data?.message || 'Kode OTP baru berhasil dikirim!', tipe: 'sukses' });
        mulaiHitungMundur(60);
    } else {
        emit('notify', { pesan: data?.message || 'Gagal mengirim ulang OTP.', tipe: 'error' });
    }
    isResendingOtp.value = false;
};

const cekOtp = async () => {
    if (!formOtp.value) {
        emit('notify', { pesan: 'Kode OTP wajib diisi!', tipe: 'error' });
        return;
    }

    const email = localStorage.getItem('reset_email');
    if (!email) {
        emit('notify', { pesan: 'Sesi telah habis. Silakan refresh.', tipe: 'error' });
        tahap.value = 1;
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const { ok, status, data } = await api.post(`/verify-otp`, { email, otp: formOtp.value });
    nprogress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak percobaan! Mohon tunggu 1 menit.', tipe: 'error' });
        isLoading.value = false;
        return;
    }

    if (ok) {
        localStorage.setItem('reset_token', data.reset_token);
        emit('notify', { pesan: 'OTP Valid! Silakan buat password baru Anda.', tipe: 'sukses' });
        tahap.value = 3;
        if (timerOtp) clearInterval(timerOtp);
    } else {
        emit('notify', { pesan: data?.message || 'OTP Salah atau kedaluwarsa!', tipe: 'error' });
    }
    isLoading.value = false;
};

const gantiPassword = async () => {
    if (!formPassword.value || !formPasswordConfirm.value) {
        emit('notify', { pesan: 'Password baru dan konfirmasi wajib diisi!', tipe: 'error' });
        return;
    }
    if (formPassword.value !== formPasswordConfirm.value) {
        emit('notify', { pesan: 'Konfirmasi password tidak cocok!', tipe: 'error' });
        return;
    }

    const email = localStorage.getItem('reset_email');
    const token = localStorage.getItem('reset_token');

    if (!email || !token) {
        emit('notify', { pesan: 'Sesi tidak valid. Silakan ulangi dari awal.', tipe: 'error' });
        tahap.value = 1;
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const payload = {
        email,
        reset_token: token,
        password: formPassword.value,
        password_confirmation: formPasswordConfirm.value
    };

    const { ok, status, data } = await api.post(`/password-reset`, payload);
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak percobaan!', tipe: 'error' });
        isLoading.value = false;
        return;
    }

    if (ok) {
        localStorage.removeItem('reset_email');
        localStorage.removeItem('reset_token');
        emit('notify', { pesan: 'Password berhasil diubah! Silahkan login ulang.', tipe: 'sukses' });
        setTimeout(() => { router.replace('/login'); }, 1500);
    } else {
        const errDetail = data?.errors ? Object.values(data.errors).flat().join(', ') : data?.message;
        emit('notify', { pesan: errDetail || 'Gagal mereset password.', tipe: 'error' });
    }
    isLoading.value = false;
};

onMounted(() => {
    nextTick(() => {
        if (window.grecaptcha && window.grecaptcha.render) {
            const captchaEl = document.getElementById('recaptcha-forgot');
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
        <div v-if="tahap === 1">
            <h1 class="font-bold py-2 text-xl">Reset Password</h1>
            <p class="text-sm text-gray-700 mb-4">Masukkan email Anda untuk menerima kode OTP.</p>
            <form @submit.prevent="mintaOtp" class="flex flex-col space-y-4">
                <input type="email" v-model="formEmail" required placeholder="contoh@gmail.com"
                    class="border rounded-md shadow-sm p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">

                <div id="recaptcha-forgot" class="flex justify-center"></div>

                <button type="submit" :disabled="isLoading"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50 transition-colors">
                    {{ isLoading ? 'Mengirim...' : 'Kirim Kode' }}
                </button>
            </form>
        </div>

        <div v-if="tahap === 2">
            <h1 class="font-bold py-2 text-xl">Verifikasi OTP</h1>
            <p class="text-sm text-gray-700 mb-2">Cek email Anda, masukkan 8 digit angka di bawah ini.
                <span class="block text-xs text-red-600 font-semibold mt-1">Kode hanya berlaku selama 1 menit !</span>
            </p>
            <form @submit.prevent="cekOtp" class="py-2 flex flex-col space-y-3">
                <input type="text" v-model="formOtp" maxlength="8" required placeholder="12345678"
                    class="border rounded-md shadow-sm p-2 w-full text-center tracking-widest text-lg font-bold focus:outline-none focus:ring-2 focus:ring-blue-500 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">

                <div class="text-center py-1">
                    <span v-if="hitungMundurOtp > 0" class="text-xs text-gray-500 font-medium">
                        Kirim ulang kode dalam <span class="text-black font-bold">{{ hitungMundurOtp }} detik</span>
                    </span>
                    <div v-else class="space-y-0.5">
                        <p class="text-[11px] text-red-500 font-medium">Kode sebelumnya kedaluwarsa</p>
                        <button type="button" @click="mintaOtpUlang" :disabled="isResendingOtp"
                            class="text-xs font-semibold text-blue-600 hover:text-blue-800 underline focus:outline-none disabled:text-gray-400">
                            {{ isResendingOtp ? 'Mengirim Ulang...' : 'Kirim Ulang Kode OTP' }}
                        </button>
                    </div>
                </div>

                <button type="submit" :disabled="isLoading"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50 transition-colors">
                    {{ isLoading ? 'Memverifikasi...' : 'Verifikasi' }}
                </button>
            </form>
        </div>

        <div v-if="tahap === 3">
            <h1 class="font-bold py-2 text-xl">Buat Password Baru</h1>
            <p class="text-sm text-gray-700 mb-4">Silakan isi password baru Anda.</p>
            <form @submit.prevent="gantiPassword" class="space-y-4">
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'" v-model="formPassword" required
                        placeholder="Password Baru"
                        class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 focus:outline-none">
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

                <div class="relative">
                    <input :type="showPasswordConfirm ? 'text' : 'password'" v-model="formPasswordConfirm" required
                        placeholder="Konfirmasi Password"
                        class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" @click="showPasswordConfirm = !showPasswordConfirm"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg v-if="!showPasswordConfirm" class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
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

                <button type="submit" :disabled="isLoading"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50 transition-colors">
                    {{ isLoading ? 'Menyimpan...' : 'Simpan Password' }}
                </button>
            </form>
        </div>
    </div>
</template>