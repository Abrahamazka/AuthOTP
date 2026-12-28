<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { api } from '../../services/api';
import FormWilayah from '../Layout/FormWilayah.vue';
import Swal from 'sweetalert2';
const props = defineProps({ user: { type: Object, required: true } });
const emit = defineEmits(['close', 'user-updated']);
const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';

const isSubmitting = ref(false);

const formEdit = ref({
    id: props.user.id,
    name: props.user.name,
    email: props.user.email,
    role: props.user.role,
    provinsi: props.user.provinsi || '',
    kota: props.user.kota || '',
    kecamatan: props.user.kecamatan || '',
    kelurahan: props.user.kelurahan || ''
});

const cekPerubahan = () => {
    const asli = props.user;
    const ubah = formEdit.value;

    return ubah.name !== asli.name ||
        ubah.email !== asli.email || 
        ubah.role !== asli.role ||
        ubah.provinsi !== (asli.provinsi || '') ||
        ubah.kota !== (asli.kota || '') ||
        ubah.kecamatan !== (asli.kecamatan || '') ||
        ubah.kelurahan !== (asli.kelurahan || '');
}

const simpanPerubahan = async () => {
    if (!formEdit.value.name || !formEdit.value.email) {
        Swal.fire({
            text: `Nama dan Email wajib diisi!`,
            icon: 'error',
            confirmButtonColor: '#FF4747',
            confirmButtonText: 'Ya!',
            background: '#FBF8F2',
            color: '#1F2937'
        });
        return;
    }
    if (!cekPerubahan()) {
        Swal.fire({
            title: `Tidak Ada Perubahan!`,
            text: `'Kamu belum mengubah data apapun.`,
            icon: 'info',
            confirmButtonColor: '#FF4747',
            confirmButtonText: 'Ya!',
            background: '#FBF8F2',
            color: '#1F2937'
        });
        return;
    }
    isSubmitting.value = true;
    const { ok, data } = await api.put(`/admin/users/${formEdit.value.id}`, formEdit.value);

    if (ok) {
        emit('user-updated', formEdit.value); emit('close');
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pengguna telah diperbarui.',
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
        class="fixed z-10 inset-0 bg-[#2B2318]/10 backdrop-blur-sm flex items-center justify-center p-4z-50 transition-all">
        <div class="flex max-w-4xl w-full max-h-[100vh] shadow-2xl relative">
            <div class="bg-[#FBF6EA] border-2 border-[#2B2318] flex-1 flex flex-col min-h-[60vh]">
                <div class="px-6 pt-5 pb-4 border-b-2 border-[#2B2318]">
                    <p class="text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Perbarui data pengguna</p>
                    <h2 class="text-xl font-bold">Edit User: {{ formEdit.name }}</h2>
                </div>
                <div class="overflow-y-auto px-6 py-5 flex-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E]">Data Akun</div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama
                                Lengkap</label>
                            <input type="text" v-model="formEdit.name"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
                            <input type="email" v-model="formEdit.email"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Role
                                Akun</label>
                            <select v-model="formEdit.role"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                                <option value="user">USER</option>
                                <option value="admin">ADMIN</option>
                            </select>
                        </div>
                        <div
                            class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] pt-3 mt-1 border-t border-[#C9BFA0]">
                            Alamat Domisili</div>

                        <FormWilayah v-model:provinsi="formEdit.provinsi" v-model:kota="formEdit.kota"
                            v-model:kecamatan="formEdit.kecamatan" v-model:kelurahan="formEdit.kelurahan" />
                    </div>
                </div>
                <div class="px-6 py-4 border-t-2 border-[#2B2318] flex justify-end gap-3">
                    <button @click="$emit('close')"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase hover:bg-[#EDE0BC]">Batal</button>
                    <button @click="simpanPerubahan" :disabled="isSubmitting"
                        class="px-5 py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase disabled:opacity-50">
                        {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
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