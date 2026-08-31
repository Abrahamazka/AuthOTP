<script setup>
import { ref } from 'vue';
import LoginPassword from '../../components/Auth/LoginPassword.vue';
import LoginOtp from '../../components/Auth/LoginOtp.vue';

const pakaiOTP = ref(false);
const pesanSistem = ref('');
const pesanTipe = ref('');
let notifTimer = null;

const handleNotif = (data) => {
    pesanSistem.value = data.pesan;
    pesanTipe.value = data.tipe;

    if(notifTimer) clearTimeout(notifTimer);

    if (data.pesan) {
        notifTimer = setTimeout(() => {
            pesanSistem.value = '';
            pesanTipe.value = '';
        }, 5000);
    }
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-[#E6E1D6]">
        <div class="bg-[#FBF8F2] p-8 rounded-md w-96 shadow-lg">
            <h2 id="formTitle" class="text-2xl font-extrabold mb-6 text-center">Masuk ke Akun</h2>

            <div class="flex border-b border-gray-200 mb-4">
                <button type="button" @click="pakaiOTP = false; pesanSistem = ''"
                    :class="!pakaiOTP ? 'text-black border-b-2 border-black' : 'text-gray-500 hover:text-gray-700'"
                    class="flex-1 py-2 text-sm font-bold">Pakai Password</button>
                <button type="button" @click="pakaiOTP = true; pesanSistem = ''"
                    :class="pakaiOTP ? 'text-black border-b-2 border-black' : 'text-gray-500 hover:text-gray-700'"
                    class="flex-1 py-2 text-sm font-medium">Pakai OTP</button>
            </div>

            <LoginPassword v-if="!pakaiOTP" @notify="handleNotif" />
            <LoginOtp v-else @notify="handleNotif" />

            <div v-if="pesanSistem" :class="pesanTipe === 'sukses' ? 'text-green-600' : 'text-red-700'"
                class="mt-4 text-center text-sm font-bold">
                {{ pesanSistem }}
            </div>
        </div>
    </div>
</template>