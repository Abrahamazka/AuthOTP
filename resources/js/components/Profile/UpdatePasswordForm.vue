<script setup>
import { ref } from 'vue';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Swal from 'sweetalert2';

const isSavingPw = ref(false);
const pesanPassword = ref({ teks: '', tipe: '' });

const formPassword = ref({
    current_password: '',
    new_password: '',
    new_password_confirmation: ''
});

const showPw = ref({
    current: false,
    new: false,
    confirm: false
});

const handleGantiPassword = async () => {
    if (isSavingPw.value) return;
    
    if (!formPassword.value.current_password || !formPassword.value.new_password || !formPassword.value.new_password_confirmation) {
        pesanPassword.value = { teks: 'Semua kolom password wajib diisi!', tipe: 'error' };
    }
    if (formPassword.value.new_password !== formPassword.value.new_password_confirmation) {
        pesanPassword.value = { teks: 'Konfirmasi password baru tidak cocok!', tipe: 'error' };
    }
    if (formPassword.value.new_password.length < 12) {
        pesanPassword.value = { teks: 'Password baru minimal 12 karakter!', tipe: 'error' };
    }

    pesanPassword.value = { teks: '', tipe: '' };
    NProgress.start();
    isSavingPw.value = true;

    const payload = {
        current_password: formPassword.value.current_password,
        new_password: formPassword.value.new_password,
        new_password_confirmation: formPassword.value.new_password_confirmation
    };

    const { ok, status, data } = await api.put(`/profil/password`, payload);
    NProgress.done();

    if (status === 429) {
        pesanPassword.value = { teks: 'Terlalu banyak request! Tunggu sebentar.', tipe: 'error' };
        isSavingPw.value = false;
        return;
    }


    if (ok) {
        Swal.fire({
            title: "Berhasil!",
            text: "Password telah berhasil diperbarui!",
            icon: "success",
            background: '#FBF8F2',
            color: '#1F2937'
        });
        formPassword.value = { current_password: '', new_password: '', new_password_confirmation: '' };

    } else {
        let errorMsg = data?.message || 'Gagal mengubah password';
        if (data?.errors) {
            errorMsg = Object.values(data.errors).flat().join(', ');
        }
        pesanPassword.value = { teks: errorMsg, tipe: 'error' };
    }

    isSavingPw.value = false;
};
</script>

<template>
    <div class="mt-8 pt-6 border-t-2 border-[#2B2318]">
        <h3 class="text-[12px] font-bold text-black uppercase tracking-widest mb-4">Ganti Password</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
            <div class="sm:col-span-2">
                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                    Password Saat Ini
                </label>
                <div class="relative flex items-center">
                    <input :type="showPw.current ? 'text' : 'password'" v-model="formPassword.current_password"
                        class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                    <button type="button" @click="showPw.current = !showPw.current"
                        class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                        <svg v-if="!showPw.current" class="w-4 h-4" fill="none" stroke="currentColor"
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
                    Password Baru
                </label>
                <div class="relative flex items-center">
                    <input :type="showPw.new ? 'text' : 'password'" v-model="formPassword.new_password"
                        class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                    <button type="button" @click="showPw.new = !showPw.new"
                        class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                        <svg v-if="!showPw.new" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    Konfirmasi Password Baru
                </label>
                <div class="relative flex items-center">
                    <input :type="showPw.confirm ? 'text' : 'password'" v-model="formPassword.new_password_confirmation"
                        class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                    <button type="button" @click="showPw.confirm = !showPw.confirm"
                        class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                        <svg v-if="!showPw.confirm" class="w-4 h-4" fill="none" stroke="currentColor"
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
        </div>

        <div v-if="pesanPassword.teks"
            :class="pesanPassword.tipe === 'sukses' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
            class="mt-4 text-xs font-bold text-center uppercase p-2 border-2 border-[#2B2318]">
            {{ pesanPassword.teks }}
        </div>

        <div class="mt-4 flex justify-end">
            <button @click="handleGantiPassword" type="button" :disabled="isSavingPw"
                class="px-6 py-2 z-10 border-2 border-[#2B2318] bg-blue-400 text-black text-xs font-bold uppercase hover:bg-blue-500 transition-colors">
                {{ isSavingPw ? 'Menyimpan...' : 'Simpan Password' }}
            </button>
        </div>
    </div>
</template>