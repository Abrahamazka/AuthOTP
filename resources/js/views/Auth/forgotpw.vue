<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const API_URL = '/api';
const router = useRouter();
const tahap = ref(1);
const formEmail = ref('');
const formOtp = ref('');
const formPassword = ref('');
const formPasswordConfirm = ref('');
const isLoading = ref(false);
const pesanSistem = ref('');
const pesanTipe = ref('');

const mintaOtp = async () => {
    if (!formEmail.value) {
        pesanSistem.value = 'Email wajib diisi!';
        pesanTipe.value = 'error';
        return;
    }

    isLoading.value = true;
    pesanSistem.value = '';

    try {
        const res = await fetch(`${API_URL}/forgot-password`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: formEmail.value
            })
        });

        if (res.status === 429) {
            pesanSistem.value = 'Terlalu banyak permintaan! Mohon tunggu 1 menit.';
            pesanTipe.value = 'error';
            return;
        }

        const data = await res.json();

        if (res.ok) {
            localStorage.setItem('reset_email', formEmail.value);
            pesanSistem.value = 'OTP berhasil dikirim ke email Anda!';
            pesanTipe.value = 'sukses';
            tahap.value = 2;
        } else {
            let pesanError = data.message || 'Gagal mengirim Otp.';
            if (data.errors) {
                pesanError = Object.values(data.errors).flat().join(', ');
            }
            pesanSistem.value = pesanError;
            pesanTipe.value = 'error';
        }
    } catch (err) {
        pesanSistem.value = 'Terjadi kesalahan jaringan atau server mati.';
        pesanTipe.value = 'error';
    } finally {
        isLoading.value = false;
    }
};

const cekOtp = async () => {
    if (!formOtp.value) {
        pesanSistem.value = 'Kode OTP wajib diisi!';
        pesanTipe.value = 'error';
        return;
    }

    const email = localStorage.getItem('reset_email');
    if (!email) {
        pesanSistem.value = 'Sesi telah habis. Silakan refresh dan ulangi dari awal.';
        pesanTipe.value = 'error';
        tahap.value = 1;
        return;
    }

    isLoading.value = true;
    pesanSistem.value = '';

    try {
        const res = await fetch(`${API_URL}/verify-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                otp: formOtp.value
            })
        });
        const data = await res.json();

        if (res.ok) {
            localStorage.setItem('reset_token', data.reset_token);

            pesanSistem.value = 'OTP Valid! Silakan buat password baru Anda.';
            pesanTipe.value = 'sukses';
            tahap.value = 3;
        } else {
            pesanSistem.value = data.message || 'OTP Salah atau sudah kedaluwarsa!';
            pesanTipe.value = 'error';
        }
    } catch (err) {
        pesanSistem.value = 'Terjadi kesalahan jaringan atau server mati.';
        pesanTipe.value = 'error';
    } finally {
        isLoading.value = false;
    }
}

const gantiPassword = async () => {
    if (!formPassword.value || !formPasswordConfirm.value) {
        pesanSistem.value = 'Password baru dan konfirmasi wajib diisi!';
        pesanTipe.value = 'error';
        return;
    }
    if (formPassword.value !== formPasswordConfirm.value) {
        pesanSistem.value = 'Konfirmasi password tidak cocok!';
        pesanTipe.value = 'error';
        return;
    }

    const email = localStorage.getItem('reset_email');
    const token = localStorage.getItem('reset_token');

    if (!email || !token) {
        pesanSistem.value = 'Sesi tidak valid atau sudah habis. Silakan ulangi dari awal.';
        pesanTipe.value = 'error';
        tahap.value = 1;
        return;
    }
    isLoading.value = true;
    pesanSistem.value = '';

    try {
        const res = await fetch(`${API_URL}/password-reset`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                reset_token: token,
                password: formPassword.value,
                password_confirmation: formPasswordConfirm.value
            })
        });

        const data = await res.json();

        if (res.ok) {
            localStorage.removeItem('reset_email');
            localStorage.removeItem('reset_token');

            pesanSistem.value = 'Password berhasil diubah! silahkan login ulang.';
            pesanTipe.value = 'sukses';

            setTimeout(() => {
                router.replace('/login');
            }, 1500);
        } else {
            let pesanError = data.message || 'Gagal mereset password.';
            if (data.errors) {
                pesanError = Object.values(data.errors).flat().join(', ');
            }
            pesanSistem.value = pesanError;
            pesanTipe.value = 'error';
        }
    } catch (err) {
        pesanSistem.value = 'Terjadi kesalahan jaringan atau server mati.';
        pesanTipe.value = 'error';
    } finally {
        isLoading.value = false;
    }
}






</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen flex items-center justify-center">
        <div class="bg-[#FBF8F2] p-8 rounded-md w-96 shadow-md">

            <div v-if="tahap === 1">
                <h1 class="font-bold py-2 text-xl">Reset Password</h1>
                <p class="text-sm text-gray-700 mb-2">Masukkan email Anda untuk menerima kode OTP.</p>
                <form @submit.prevent="mintaOtp" class="py-2 flex flex-col space-y-3">
                    <input type="email" v-model="formEmail" required placeholder="contoh@gmail.com"
                        class="border rounded-md shadow-sm p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" :disabled="isLoading"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50">
                        {{ isLoading ? 'Mengirim...' : 'Kirim' }}
                    </button>
                </form>
            </div>

            <div v-if="tahap === 2">
                <h1 class="font-bold py-2 text-xl">Verifikasi OTP</h1>
                <p class="text-sm text-gray-700 mb-2">Cek email Anda, masukkan 8 digit angka di bawah ini.</p>
                <form @submit.prevent="cekOtp" class="py-2 flex flex-col space-y-3">
                    <input type="text" v-model="formOtp" required placeholder="12345678"
                        class="border rounded-md shadow-sm p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    <button type="submit" :disabled="isLoading"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50">
                        {{ isLoading ? 'Memverifikasi...' : 'Verifikasi' }}
                    </button>
                </form>
            </div>

            <div v-if="tahap === 3">
                <h1 class="font-bold py-2 text-xl">Buat Password Baru</h1>
                <p class="text-sm text-gray-700 mb-2">Silakan isi password baru Anda.</p>
                <form @submit.prevent="gantiPassword" class="py-2 space-y-3">
                    <input type="password" v-model="formPassword" required placeholder="Password Baru"
                        class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input type="password" v-model="formPasswordConfirm" required placeholder="Konfirmasi Password"
                        class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" :disabled="isLoading"
                        class="w-full mt-2 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50">
                        {{ isLoading ? 'Menyimpan...' : 'Simpan Password' }}
                    </button>
                </form>
            </div>

            <div v-if="pesanSistem"
                :class="pesanTipe === 'sukses' ? 'text-green-700 bg-green-50 border-green-200' : 'text-red-700 bg-red-50 border-red-200'"
                class="mt-4 p-3 border rounded text-center text-sm font-bold">
                <span v-html="pesanSistem"></span>
            </div>

            <div class="mt-4 text-center">
                <router-link to="/login" class="text-sm text-blue-500 hover:text-blue-800 font-medium underline">
                    Kembali ke Login
                </router-link>
            </div>

        </div>
    </div>
</template>