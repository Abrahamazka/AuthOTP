<script setup>
import { ref } from 'vue';
import RegisterForm from '../../components/Auth/RegisterForm.vue';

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
        }, 3000);
    }
};
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen flex items-center justify-center py-10 px-4">
        <div class="bg-[#FBF8F2] p-8 rounded-md w-full max-w-md shadow-md">
            <h2 class="text-2xl font-extrabold mb-6 text-center text-gray-900">Buat Akun</h2>

            <RegisterForm @notify="handleNotif" />

            <div v-if="pesanSistem"
                :class="pesanTipe === 'sukses' ? 'text-green-700 ' : 'text-red-700 '"
                class="mt-4 text-center text-sm font-bold">
                <span v-html="pesanSistem"></span>
            </div>
        </div>
    </div>
</template>