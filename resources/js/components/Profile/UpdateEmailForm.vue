<script setup>
import { ref, onUnmounted } from 'vue';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Swal from 'sweetalert2';

const emit = defineEmits(['email-berubah']);
const tahapEmail = ref(1);
const isSendingOtp = ref(false);
const isVerifyingOtp = ref(false);
const hitungMundurOtp = ref(0);
let timerOtp = null;

const formEmail = ref({
    current_password: '',
    new_email: '',
    otp: ''
});

const showPwEmail = ref(false);
const pesanEmail = ref({ teks: '', tipe: '' });

const mulaiHitungMundur = (detik = 60) => {
    hitungMundurOtp.value = detik;
    if (timerOtp) clearInterval(timerOtp);
    timerOtp = setInterval(() => {
        if (hitungMundurOtp.value > 0) hitungMundurOtp.value--;
        else clearInterval(timerOtp);
    }, 1000);
};

onUnmounted(() => { if (timerOtp) clearInterval(timerOtp); });

const handleKirimOtpEmail = async () => {
    if (isSendingOtp.value) return;
    pesanEmail.value = { teks: '', tipe: '' };
    NProgress.start();

    if (!formEmail.value.current_password || !formEmail.value.new_email) {
        pesanEmail.value = { teks: 'Password saat ini dan email baru wajib diisi!', tipe: 'error' };
        return;
    }

    isSendingOtp.value = true;
    const { ok, status, data } = await api.post(`/profil/email/request-otp`, {
        current_password: formEmail.value.current_password,
        new_email: formEmail.value.new_email
    });
    NProgress.done();

    if (status === 429) {
        pesanEmail.value = { teks: 'Terlalu banyak request! Tolong tunggu sebentar.', tipe: 'error' };
        isSendingOtp.value = false;
        return;
    }

    if (ok) {
        pesanEmail.value = { teks: data?.message || 'Kode OTP telah dikirim!', tipe: 'sukses' };
        tahapEmail.value = 2;
        mulaiHitungMundur(60);
    } else {
        let errorMsg = data?.message || 'Gagal mengirim OTP.';
        if (data?.errors) errorMsg = Object.values(data.errors).flat().join(', ');
        pesanEmail.value = { teks: errorMsg, tipe: 'error' };
    }
    isSendingOtp.value = false;
};

const handleKirimUlangOtp = async () => {
    if (hitungMundurOtp.value > 0 || isSendingOtp.value) return;
    await handleKirimOtpEmail();
    if (tahapEmail.value === 2) mulaiHitungMundur(60);
};

const handleVerifikasiOtpEmail = async () => {
    if (isVerifyingOtp.value) return;
    pesanEmail.value = { teks: '', tipe: '' };

    if (!formEmail.value.otp || formEmail.value.otp.trim().length !== 8) {
        pesanEmail.value = { teks: 'Masukkan 8 digit kode OTP yang valid!', tipe: 'error' };
        return;
    }

    isVerifyingOtp.value = true;
    const { ok, status, data } = await api.post(`/profil/email/verify-otp`, {
        new_email: formEmail.value.new_email,
        otp: formEmail.value.otp.trim()
    });

    if (status === 429) {
        pesanEmail.value = { teks: 'Terlalu banyak request! Tunggu sebentar.', tipe: 'error' };
        isSendingOtp.value = false;
        return;
    }

    if (ok) {
        Swal.fire({
            title: "Berhasil!",
            text: "Email telah berhasil diubah!",
            icon: "success",
            background: '#FBF8F2',
            color: '#1F2937'
        });
        formEmail.value = { current_password: '', new_email: '', otp: '' };
        tahapEmail.value = 1;
        emit('email-berubah');
    } else {
        pesanEmail.value = { teks: data?.message || 'Kode OTP salah atau kedaluwarsa.', tipe: 'error' };
    }
    isVerifyingOtp.value = false;
};
</script>

<template>
    <div class="mt-8 pt-6 border-t-2 border-[#2B2318]">
        <h3 class="text-[12px] font-bold text-black uppercase tracking-widest mb-4">Ganti Email Akun</h3>

        <div v-if="tahapEmail === 1" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                        Password Saat Ini
                    </label>
                    <div class="relative flex items-center">
                        <input :type="showPwEmail ? 'text' : 'password'" v-model="formEmail.current_password"
                            class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]"
                            placeholder="••••••••">
                        <button type="button" @click="showPwEmail = !showPwEmail"
                            class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                            <svg v-if="!showPwEmail" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                        Email Baru
                    </label>
                    <input type="email" v-model="formEmail.new_email"
                        class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]"
                        placeholder="emailbaru@gmail.com">
                </div>
            </div>

            <div class="flex justify-end">
                <button @click="handleKirimOtpEmail" type="button" :disabled="isSendingOtp"
                    class="px-6 py-2 border-2 border-[#2B2318] bg-yellow-400 text-black text-xs font-bold uppercase hover:bg-yellow-500 transition-colors disabled:opacity-50">
                    {{ isSendingOtp ? 'Mengirim...' : 'Kirim kode OTP' }}
                </button>
            </div>
        </div>

        <div v-else class="space-y-4">
            <div class="bg-[#EDE0BC] border-2 border-[#2B2318] p-3 text-center text-xs font-bold text-gray-800">
                Kode OTP telah dikirim ke: <span class="text-blue-700 underline font-extrabold">{{ formEmail.new_email
                }}</span>
                <div class="text-[10px] text-red-600 uppercase mt-1 tracking-wider font-extrabold">
                    Kode hanya berlaku selama 1 menit !
                </div>
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1 text-center">
                    Masukkan 8 Digit Kode OTP
                </label>
                <input type="text" v-model="formEmail.otp" maxlength="8"
                    class="w-48 mx-auto block text-center tracking-[0.5em] text-lg font-extrabold border-2 border-[#2B2318] p-2 bg-white outline-none focus:bg-[#EDE0BC]"
                    placeholder="12345678">
                <div class="text-center mt-2">
                    <span v-if="hitungMundurOtp > 0" class="text-[11px] font-bold text-gray-500 uppercase">
                        Kirim ulang kode dalam <span class="text-black font-extrabold">{{ hitungMundurOtp }}s</span>
                    </span>
                    <button v-else type="button" @click="handleKirimUlangOtp" :disabled="isSendingOtp"
                        class="text-[11px] font-bold text-blue-700 hover:text-blue-900 underline uppercase cursor-pointer">
                        {{ isSendingOtp ? 'Mengirim Ulang...' : 'Kirim Ulang Kode OTP' }}
                    </button>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <button @click="tahapEmail = 1" type="button"
                    class="px-6 py-2 border-2 border-[#2B2318] bg-red-400 text-xs font-bold hover:bg-red-500 uppercase">
                    Batal
                </button>
                <button @click="handleVerifikasiOtpEmail" type="button" :disabled="isVerifyingOtp"
                    class="px-6 py-2 border-2 border-[#2B2318] bg-green-400 text-black text-xs font-bold uppercase hover:bg-green-500 transition-colors disabled:opacity-50">
                    {{ isVerifyingOtp ? 'Memverifikasi...' : 'Verifikasi & Simpan' }}
                </button>
            </div>
        </div>

        <div v-if="pesanEmail.teks"
            :class="pesanEmail.tipe === 'sukses' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
            class="mt-4 text-xs font-bold text-center uppercase p-2 border-2 border-[#2B2318]">
            {{ pesanEmail.teks }}
        </div>
    </div>
</template>