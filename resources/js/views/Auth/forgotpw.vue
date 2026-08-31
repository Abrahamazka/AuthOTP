<script setup>
import { ref } from 'vue';
import ForgotPwForm from '../../components/Auth/ForgotPwForm.vue';

const pesanSistem = ref('');
const pesanTipe = ref('');
let notifTimer = null;

const handleNotif = (data) => {
    pesanSistem.value = data.pesan;
    pesanTipe.value = data.tipe;

    if (notifTimer) clearTimeout(notifTimer);

    if (data.pesan) {
        notifTimer = setTimeout(() => {
            pesanSistem.value = '';
            pesanTipe.value = '';
        }, 5000);
    }
};
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen flex items-center justify-center py-10 px-4">
        <div class="bg-[#FBF8F2] p-8 rounded-md w-full max-w-md shadow-md">

            <ForgotPwForm @notify="handleNotif" />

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