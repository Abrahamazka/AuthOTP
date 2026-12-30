<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import RecaptchaBox from './RecaptchaBox.vue';
import { useCountdown } from '../../composables/useCountdown';
import { toast } from '../../utils/toast';
import { handleUnverifiedAccount } from '../../utils/handleUnverifiedAccount';

const emit = defineEmits(['notify']);
const router = useRouter();

const tahap = ref(1);
const formEmail = ref('');
const formOtp = ref('');
const isLoading = ref(false);
const isLoadingre = ref(false);

const captchaRef = ref(null);
const { countdown, start: startCountdown } = useCountdown();

const handleRequestOtp = async () => {
    const captchaT = captchaRef.value?.getResponse() || '';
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
        emit('notify', { pesan: 'Terlalu banyak percobaan!  Mohon tunggu beberapa saat sebelum mencoba lagi.', tipe: 'error' });
        isLoading.value = false;
        captchaRef.value?.reset();
        return;
    }

    if (ok) {
        tahap.value = 2;
        emit('notify', { pesan: 'Kode OTP berhasil dikirim!', tipe: 'sukses' });
        startCountdown(60);
    } else if (status === 403 && data?.unverified) {
        await handleUnverifiedAccount(formEmail.value, data.message);
        captchaRef.value?.reset();
    } else {
        const errDetail = data?.errors ? Object.values(data.errors).flat() : data?.message;
        emit('notify', { pesan: errDetail || 'Gagal mengirim OTP.', tipe: 'error' });
        captchaRef.value?.reset();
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
        emit('notify', { pesan: 'Terlalu banyak percobaan! Mohon tunggu beberapa saat sebelum mencoba lagi.', tipe: 'error' });
        isLoadingre.value = false;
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
        emit('notify', { pesan: 'Terlalu banyak percobaan! Mohon tunggu beberapa saat sebelum mencoba lagi.', tipe: 'error' });
        isLoading.value = false;
        return;
    }

    if (ok) {
        localStorage.setItem('JWT_T', data.token);
        localStorage.setItem('USER_ROLE', data.user.role);

        toast.success('Login sukses! Anda akan dialihkan...', 3000);

        setTimeout(() => {
            router.replace(data.user.role === 'admin' ? '/admin' : '/index');
        }, 1500);

    } else {
        let pesanError = data?.message || 'Kode OTP tidak valid atau sudah kedaluwarsa.';

        if (data?.errors) {
            pesanError = Object.values(data.errors).flat();
        }
        emit('notify', { pesan: pesanError, tipe: 'error' });
    }

    isLoading.value = false;
};
</script>

<template>
    <div>
        <form v-if="tahap === 1" @submit.prevent="handleRequestOtp" class="space-y-4">
            <div>
                <label for="email-otp" class="block text-[13px] font-medium text-ink mb-1.5">Email</label>
                <input type="email" id="email-otp" required v-model="formEmail" autocomplete="email"
                    class="h-10 block w-full px-3 bg-white border border-line rounded-ctrl text-[13px] text-ink placeholder:text-ink-muted focus:outline-none focus:border-ink transition-colors"
                    placeholder="nama@domain.com">
            </div>

            <RecaptchaBox ref="captchaRef" />
            <button type="submit" :disabled="isLoading"
                class="w-full h-10 flex items-center justify-center rounded-ctrl text-[13px] font-medium text-surface bg-accent hover:bg-accent-hover transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                {{ isLoading ? 'Mengirim...' : 'Kirim kode OTP' }}
            </button>
        </form>

        <form v-if="tahap === 2" @submit.prevent="handleVerifyOtp" class="space-y-4">
            <div class="bg-surface-alt border border-line rounded-ctrl px-3 py-2.5 text-center">
                <p class="text-[12px] text-ink-secondary">
                    Kode 8 Digit dikirim ke <span class="text-ink font-medium">{{ formEmail }}</span>
                </p>
                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-danger mt-1">
                    Berlaku 1 menit
                </p>
            </div>

            <div>
                <label for="otp"
                    class="block font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted text-center mb-1.5">
                    Kode OTP (8 Digit)</label>
                <input type="text" id="otp" v-model="formOtp" required maxlength="8" inputmode="numeric"
                    @input="formOtp = formOtp.replace(/[^0-9]/g, '')" autocomplete="one-time-code"
                    class="w-full h-12 text-center font-mono text-xl font-sembold tabular-nums tracking-[0.35em] px-3 bg-white border border-line rounded-ctrl text-ink placeholder:text-ink-muted/60 focus:outline-none focus:border-ink transition-colors"
                    placeholder="00000000">
            </div>

            <button type="submit" :disabled="isLoading || isLoadingre"
                class="w-full h-10 flex items-center justify-center rounded-ctrl text-[13px] font-medium text-surface bg-accent hover:bg-accent-hover transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                {{ isLoading ? 'Memverifikasi...' : 'Verifikasi & Masuk' }}
            </button>

            <div class="flex items-center justify-between text-[12px] text-ink-secondary pt-1">
                <button type="button" @click="tahap = 1; formOtp = ''"
                    class="text-ink-secondary hover:text-ink underline underline-offset-2 cursor-pointer">
                    Ubah Email
                </button>
                <button type="button" @click="handleResendOtp" :disabled="countdown > 0 || isLoadingre"
                    :class="countdown > 0 || isLoadingre ? 'text-ink-muted cursor-not-allowed' : 'text-ink font-semibold hover:underline cursor-pointer'"
                    class="font-mono text-[11px] tabular-nums">
                    {{ isLoadingre ? 'Mengirim...' : (countdown > 0 ? `Kirim ulang (${countdown}s)` : 'Kirim ulang OTP') }}
                </button>
            </div>
        </form>
    </div>
</template>