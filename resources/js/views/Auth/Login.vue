<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';

const API_URL = '/api';

const countdown = ref(0);
let timer = null;

const startCountdown = (seconds = 60) => {
    countdown.value = seconds;
    if (timer) clearInterval(timer);

    timer = setInterval(() => {
        if (countdown.value > 0) {
            countdown.value--;
        } else {
            clearInterval(timer);
        }
    }, 1000);
};

onUnmounted(() => {
    if (timer) clearInterval(timer);
});

const pakaiOTP = ref(false);
const tahap = ref(1);
const showPassword = ref(false);
const formEmail = ref('');
const formPassword = ref('');
const formOtp = ref('');
const pesanSistem = ref('');
const pesanTipe = ref('');
const router = useRouter();
const isLoading = ref(false);

const handleLoginPassword = async () => {
    const captchaT = window.grecaptcha ? window.grecaptcha.getResponse() : '';
    if (!captchaT) {
        pesanSistem.value = 'Mohon centang ReCAPTCHA terlebih dahulu!';
        pesanTipe.value = 'error';
        return;
    }
    isLoading.value = true;

    try {
        const res = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: formEmail.value,
                password: formPassword.value,
                'g-recaptcha-response': captchaT
            })
        });

        const data = await res.json();

        if (res.ok) {
            localStorage.setItem('JWT_T', data.token);
            localStorage.setItem('USER_ROLE', data.user.role);
            pesanSistem.value = 'Login sukses! anda akan segera dialihkan';
            pesanTipe.value = 'sukses';

            setTimeout(() => {
                const roleUser = data.user.role;
                router.push(roleUser === 'admin' ? '/admin' : '/index');
            }, 1500);
        } else {
            let pesanerror = data.message || 'Login gagal, coba kembali!';
            if (data.errors) {
                pesanerror = Object.values(data.errors).flat().join(', ');
            }
            pesanSistem.value = pesanerror;
            pesanTipe.value = 'error';
            if (window.grecaptcha) window.grecaptcha.reset();
        }
    } catch (err) {
        pesanSistem.value = 'Terjadi error pada sistem!';
        pesanTipe.value = 'error';
        if (window.grecaptcha) window.grecaptcha.reset();
    } finally {
        isLoading.value = false;
    }
};

const handleRequestOtp = async () => {
    const captchaT = window.grecaptcha ? window.grecaptcha.getResponse() : '';
    if (!captchaT) {
        pesanSistem.value = 'Mohon centang ReCAPTCHA terlebih dahulu!';
        pesanTipe.value = 'error';
        return;
    }
    isLoading.value = true;

    try {
        const res = await fetch(`${API_URL}/login/request-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: formEmail.value,
                'g-recaptcha-response': captchaT
            })
        });
        const data = await res.json();

        if (res.ok) {
            tahap.value = 2;
            pesanSistem.value = 'Kode OTP berhasil dikirim!';
            pesanTipe.value = 'sukses';
            startCountdown(60);
        } else {
            let pesanerror = data.message || 'Login gagal! kode otp gagal dikirim.';
            if (data.errors) {
                pesanerror = Object.values(data.errors).flat().join(', ');
            }
            pesanSistem.value = pesanerror;
            pesanTipe.value = 'error';
            if (window.grecaptcha) window.grecaptcha.reset();
        }
    } catch (err) {
        pesanSistem.value = 'Terjadi error pada sistem!';
        pesanTipe.value = 'error';
        if (window.grecaptcha) window.grecaptcha.reset();
    } finally {
        isLoading.value = false;
    }
};

const handleResendOtp = async () => {
    if (countdown.value > 0 || isLoading.true) return;

    isLoading.value = true;
    pesanSistem.value = '';

    try {
        const res = await fetch(`${API_URL}/login/resend-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: formEmail.value
            })
        });

        const data = await res.json();

        if (res.ok) {
            pesanSistem.value = 'Kode OTP baru berhasil dikirim!';
            pesanTipe.value = 'sukses';
            startCountdown(60);
        } else {
            pesanSistem.value = data.message || 'Gagal mengirim ulang OTP';
            pesanTipe.value = 'error';
        }
    } catch (err) {
        pesanSistem.value = 'Gagal menghubungi server!';
        pesanTipe.value = 'error';
    } finally {
        isLoading.value = false;
    }
};

const handleVerifyOtp = async () => {
    isLoading.value = true;
    pesanSistem.value = '';

    try {
        const res = await fetch(`${API_URL}/login/verify-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: formEmail.value,
                otp: formOtp.value
            })
        });
        if (res.status === 429) {
            pesanSistem.value = 'Terlalu banyak percobaan! mohon tunggu lagi selama 5 menit.';
            pesanTipe.value = 'error';
            return;
        }
        const data = await res.json();

        if (res.ok) {
            localStorage.setItem('JWT_T', data.token);
            localStorage.setItem('USER_ROLE', data.user.role);
            pesanSistem.value = 'Verifikasi OTP berhasil! akan dialihkan ke halaman utama...';
            pesanTipe.value = 'sukses';

            setTimeout(() => {
                const roleUser = data.user.role;
                router.push(roleUser === 'admin' ? '/admin' : '/index');
            }, 1500);
        } else {
            pesanSistem.value = data.message || 'Kode OTP tidak valid!';
            pesanTipe.value = 'error';
        }
    } catch (err) {
        pesanSistem.value = 'Terjadi kesalahan pada server.';
        pesanTipe.value = 'error';
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    nextTick(() => {
        if (window.grecaptcha && window.grecaptcha.render) {
            const captchaEl = document.querySelector('.g-recaptcha');
            if (captchaEl && !captchaEl.hasChildNodes()) {
                window.grecaptcha.render(captchaEl, {
                    sitekey: '6LdkeHYtAAAAAAhlwlAwnsdTdAOs4N6GTu1kiyCJ'
                });
            }
        }
    });
});
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-[#E6E1D6]">

        <div class="bg-[#FBF8F2] p-8 rounded-md w-96 shadow-lg">
            <h2 id="formTitle" class="text-2xl font-extrabold mb-6 text-center">Masuk ke Akun</h2>

            <form v-if="tahap === 1" @submit.prevent class="space-y-4">
                <div class="flex border-b border-gray-200 mb-4">
                    <button type="button" @click="pakaiOTP = false"
                        :class="!pakaiOTP ? 'text-black border-b-2 border-black' : 'text-gray-500 hover:text-gray-700'"
                        class="flex-1 py-2 text-sm font-bold">Pakai Password</button>
                    <button type="button" @click="pakaiOTP = true"
                        :class="pakaiOTP ? 'text-black border-b-2 border-black' : 'text-gray-500 hover:text-gray-700'"
                        class="flex-1 py-2 text-sm font-medium">Pakai OTP</button>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-800">Email</label>
                    <input type="email" id="email" required v-model="formEmail"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="contoh@gmail.com">
                </div>

                <div v-if="!pakaiOTP" id="wadahPassword">
                    <label for="password" class="block text-sm font-medium text-gray-800">Password</label>
                    <div class="relative mt-1">
                        <input :type="showPassword ? 'text' : 'password'" v-model="formPassword"
                            class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">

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
                    <p class="text-sm font-small text-gray-500 mt-1">lupa password? <router-link to="/forgotpw"
                            class="text-blue-500 hover:text-blue-800">klik disini</router-link></p>
                </div>

                <div class="g-recaptcha flex justify-center" data-sitekey="6LdkeHYtAAAAAAhlwlAwnsdTdAOs4N6GTu1kiyCJ">
                </div>

                <div class="mt-4">
                    <button v-if="!pakaiOTP" type="button" @click="handleLoginPassword" :disabled="isLoading"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33] hover:bg-gray-800 transition-colors duration-200">
                        {{ isLoading ? 'Memproses...' : 'Login dengan Password' }}
                    </button>
                    <button v-else type="button" @click="handleRequestOtp" :disabled="isLoading"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33] hover:bg-gray-800 transition-colors duration-200">
                        {{ isLoading ? 'Mengirim...' : 'Login dengan OTP' }}
                    </button>
                </div>

                <p class="text-center text-sm font-semibold">Belum ada akun? <router-link to="/register"
                        class="text-blue-500 hover:text-blue-800">register disini</router-link></p>
            </form>
            <form v-if="tahap === 2" @submit.prevent="handleVerifyOtp" class="space-y-4">
                <div>
                    <label for="otp" class="block text-sm font-medium text-gray-800">Kode OTP</label>
                    <input type="text" id="otp" v-model="formOtp" required
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                        placeholder="123456">
                </div>
                <button type="submit" :disabled="isLoading"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#171A33]">
                    {{ isLoading ? 'Memverifikasi...' : 'Verifikasi & Masuk' }}
                </button>
                <div class="text-center text-sm text-gray-600 mt-3">
                    <span>Belum dapat kode? </span>
                    <button type="button" @click="handleResendOtp" :disabled="countdown > 0 || isLoading"
                        :class="countdown > 0 ? 'text-gray-400 cursor-not-allowed' : 'text-blue-600 hover:underline font-semibold'">
                        {{ countdown > 0 ? `Kirim ulang (${countdown}d)` : 'Kirim Ulang OTP' }}
                    </button>
                </div>
                <p class="text-center text-xs text-gray-500 mt-2">
                    Salah email?
                    <button type="button" @click="tahap = 1"
                        class="text-gray-700 underline font-medium hover:text-black">
                        Kembali ke login
                    </button>
                </p>
            </form>

            <div v-if="pesanSistem" :class="pesanTipe === 'sukses' ? 'text-green-600' : 'text-red-700'"
                class="mt-4 text-center text-sm font-bold">
                {{ pesanSistem }}
            </div>
        </div>
    </div>
</template>