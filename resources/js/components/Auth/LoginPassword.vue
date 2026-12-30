<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import PasswordInput from './PasswordInput.vue';
import RecaptchaBox from './RecaptchaBox.vue';
import { toast } from '../../utils/toast';
import { handleUnverifiedAccount } from '../../utils/handleUnverifiedAccount';

const emit = defineEmits(['notify']);
const router = useRouter();

const formEmail = ref('');
const formPassword = ref('');
const isLoading = ref(false);
const captchaRef = ref(null);


const handleLoginPassword = async () => {
    const captchaT = captchaRef.value?.getResponse() || '';

    if (!captchaT) {
        emit('notify', { pesan: 'Mohon centang ReCAPTCHA terlebih dahulu!', tipe: 'error' });
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const payload = {
        email: formEmail.value,
        password: formPassword.value,
        'g-recaptcha-response': captchaT
    };

    const { ok, status, data } = await api.post(`/login`, payload);
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak percobaan! Mohon tunggu beberapa saat sebelum mencoba lagi.', tipe: 'error' });
        isLoading.value = false;
        captchaRef.value?.reset();
        return;
    }

    if (ok) {
        localStorage.setItem('JWT_T', data.token);
        localStorage.setItem('USER_ROLE', data.user.role);

        toast.success('Login sukses! Anda akan dialihkan....', 3000);

        setTimeout(() => {
            router.replace(data.user.role === 'admin' ? '/admin' : '/index');
        }, 1500);
    } else {

        if (data?.unverified) {
            await handleUnverifiedAccount(formEmail.value, data.message);
        } else {
            emit('notify', { pesan: data?.message || 'Email atau password salah', tipe: 'error' });
        }
        captchaRef.value?.reset();
    }
    isLoading.value = false;
};
</script>

<template>
    <form @submit.prevent="handleLoginPassword" class="space-y-4">
        <div>
            <label for="email" class="block text-[13px] font-medium text-ink mb-1.5">Email</label>
            <input type="email" id="email" required v-model="formEmail" autocomplete="email"
                class="h-10 block w-full px-3 bg-white border border-line rounded-ctrl text-[13px] text-ink placeholder:text-ink-muted focus:outline-none focus:border-ink transition-colors"
                placeholder="nama@domain.com">
        </div>

        <PasswordInput id="password" label="password" v-model="formPassword" required>
            <template #label-right>
                <router-link to="/forgotpw"
                    class="text-[12px] text-ink-secondary hover:text-ink underline underline-offset-2">
                    Lupa password?
                </router-link>
            </template>
        </PasswordInput>

        <RecaptchaBox ref="captchaRef" />

        <button type="submit" :disabled="isLoading"
            class="w-full h-10 flex items-center justify-center rounded-ctrl text-[13px] font-medium text-surface bg-accent hover:bg-accent-hover transition-colors disabled:opacity-50 disabled-cursor-not-allowed cursor-pointer">
            {{ isLoading ? 'Memproses...' : 'Masuk' }}
        </button>
    </form>
</template>