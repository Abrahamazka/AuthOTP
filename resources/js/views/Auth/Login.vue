<script setup>
import { ref } from 'vue';
import AuthLayout from '../../components/Auth/AuthLayout.vue';
import LoginPassword from '../../components/Auth/LoginPassword.vue';
import LoginOtp from '../../components/Auth/LoginOtp.vue';
import { useAuthNotify } from '../../composables/useAuthNotify';

const pakaiOTP = ref(false);
const { pesanList, pesanTipe, handleNotif, clearNotif } = useAuthNotify(5000);
</script>

<template>
    <AuthLayout eyebrow="AUTENTIKASI" title="Masuk ke Akun"
        subtitle="Pilih metode masuk dengan kata sandi atau kode OTP" :message="pesanList" :message-type="pesanTipe">
        <div class="flex gap-1 p-1 bg-surface-alt border border-line rounded-ctrl mb-5">
            <button type="button" @click="pakaiOTP = false; clearNotif()"
                :class="!pakaiOTP ? 'bg-accent text-surface font-semibold' : 'text-ink-secondary hover:text-ink font-medium'"
                class="flex-1 h-8 text-[12px] rounded-[4px] transition-colors cursor-pointer">
                Password
            </button>
            <button type="button" @click="pakaiOTP = true; clearNotif()"
                :class="pakaiOTP ? 'bg-accent text-surface font-semibold' : 'text-ink-secondary hover:text-ink font-medium'"
                class="flex-1 h-8 text-[12px] rounded-[4px] transition-colors cursor-pointer">
                Kode OTP
            </button>
        </div>

        <LoginPassword v-if="!pakaiOTP" @notify="handleNotif" />
        <LoginOtp v-else @notify="handleNotif" />

        <template #footer>
            Belum punya Akun?
            <router-link to="/register"
                class="text-ink font-semibold underline underline-offset-2 hover:text-ink-secondary">
                Daftar di sini
            </router-link>
        </template>
    </AuthLayout>
</template>