<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { api } from '../../services/api';
import FormWilayah from '../Layout/FormWilayah.vue';
import Swal from 'sweetalert2';

const emit = defineEmits(['close', 'user-added']);
const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';

const isSubmitting = ref(false);
const showPassword = ref(false);
const pesanSistem = ref({ teks: '', tipe: '' });

const formTambah = ref({
    name: '', email: '', password: '', role: 'user',
    provinsi: '', kota: '', kecamatan: '', kelurahan: ''
});


const simpanUserBaru = async () => {
    if (!formTambah.value.name || !formTambah.value.email || !formTambah.value.password) {
        Swal.fire({
            text: `Nama, Email, dan Password wajib diisi!`,
            icon: 'error',
            confirmButtonColor: '#FF4747',
            background: '#FBF8F2',
            color: '#1F2937'
        });
        return;
    }
    if (!formTambah.value.provinsi || !formTambah.value.kota || !formTambah.value.kecamatan || !formTambah.value.kelurahan) {
        Swal.fire({
            text: `Lokasi wajib diisi!`,
            icon: 'error',
            confirmButtonColor: '#FF4747',
            background: '#FBF8F2',
            color: '#1F2937'
        });
        return;
    }
    isSubmitting.value = true;
    const { ok, data } = await api.post(`/admin/users`, formTambah.value);

    if (ok) {
        emit('user-added', data.user || data.data); emit('close');
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pengguna baru telah ditambah!',
            showConfirmButton: false,
            timer: 1500,
            background: '#FBF8F2',
            color: '#1F2937'
        });
    }
    else {
        const errDetail = data.errors ? Object.values(data.errors).flat().join(', ') : data.message;
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: errDetail || 'Terjadi kesalahan pada server.',
            confirmButtonColor: '#2B2318',
            background: '#FBF8F2',
            color: '#1F2937'
        });
    }
    isSubmitting.value = false;
};

</script>

<template>
    <div
        class="fixed inset-0 bg-[#2B2318]/10 backdrop-blur-sm flex items-center justify-center p-4 z-50 transition-all">
        <div class="flex max-w-4xl w-full max-h-[90vh] shadow-2xl relative">
            <div class="bg-[#FBF6EA] border-2 border-[#2B2318] flex-1 flex flex-col min-h-0">
                <div class="px-6 pt-5 pb-4 border-b-2 border-[#2B2318]">
                    <p class="text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Isi data pengguna baru</p>
                    <h2 class="text-xl font-bold">Tambah User</h2>
                </div>
                <div class="overflow-y-auto px-6 py-5 flex-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E]">Data Akun</div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama
                                Lengkap</label>
                            <input type="text" v-model="formTambah.name"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
                            <input type="email" v-model="formTambah.email"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Password</label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" v-model="formTambah.password"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white pr-8">
                                <button type="button" @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-2 flex items-center text-gray-500">
                                    <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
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
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Role</label>
                            <select v-model="formTambah.role"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="user">USER</option>
                                <option value="admin">ADMIN</option>
                            </select>
                        </div>
                        <div
                            class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] pt-3 mt-1 border-t border-[#C9BFA0]">
                            Alamat Domisili
                        </div>

                        <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                            <FormWilayah v-model:provinsi="formTambah.provinsi" v-model:kota="formTambah.kota"
                                v-model:kecamatan="formTambah.kecamatan" v-model:kelurahan="formTambah.kelurahan" />
                        </div>

                    </div>
                </div>
                <div class="px-6 py-4 border-t-2 border-[#2B2318] flex justify-end gap-3">
                    <button @click="$emit('close')"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase hover:bg-[#EDE0BC]">Batal</button>
                    <button @click="simpanUserBaru" :disabled="isSubmitting"
                        class="px-5 py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase disabled:opacity-50">
                        {{ isSubmitting ? 'Menyimpan...' : 'Simpan User' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.overflow-y-auto::-webkit-scrollbar {
    width: 10px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #FBF6EA;
    border-left: 2px solid #2B2318;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #eef05e98;
    border: 2px solid #2B2318;
    border-right: none;
}
</style>