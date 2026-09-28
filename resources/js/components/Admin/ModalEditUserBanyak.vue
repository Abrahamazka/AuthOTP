<script setup>
import { ref } from 'vue';
import FormWilayah from '../Layout/FormWilayah.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    jumlahUser: {
        type: Number,
        required: true
    }
});

const emit = defineEmits([
    'close',
    'simpan'
]);

const form = ref({
    role: '',
    provinsi: '',
    kota: '',
    kecamatan: '',
    kelurahan: ''
});

const simpanPerubahan = () => {
    const f = form.value;

    if (!form.value.role && !form.value.provinsi && !form.value.kota && !form.value.kecamatan && !form.value.kelurahan) {
        Swal.fire({
            text: `Minimal 1 perubahan yang dilakukan!`,
            icon: 'error',
            confirmButtonColor: '#FF4747',
            confirmButtonText: 'Ya!',
            background: '#FBF8F2',
            color: '#1F2937'
        });
        return;
    }
    const UbahLokasi = f.provinsi || f.kota || f.kecamatan || f.kelurahan;

    if (UbahLokasi) {
        if (!f.provinsi || !f.kota || !f.kecamatan || !f.kelurahan) {
            Swal.fire({
                icon: 'error',
                title: 'Data Wilayah Rumpang!',
                text: 'Jika mengubah alamat, Anda WAJIB mengisi lengkap dari Provinsi sampai Kelurahan!',
                confirmButtonColor: '#FF4747'
            });
            return;
        }
    }

    emit('simpan', form.value);
};
</script>

<template>
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">

        <div class="bg-[#FBF8F2] w-full max-w-lg border-3 border-[#2B2318] p-6 text-center animate-fade-in">
            <h2 class="text-xl font-bold uppercase mb-2">Edit</h2>
            <p class="text-xs mb-6 text-[#6B6045] font-bold tracking-wider">
                MENGEDIT {{ jumlahUser }} DATA SEKALIGUS
            </p>

            <div class="flex flex-col gap-3 mb-8 text-left">
                <label class="text-xs font-bold uppercase text-[#2B2318]">Ubah Role Menjadi:</label>
                <select v-model="form.role"
                    class="p-2 border-2 border-[#2B2318] bg-white text-xs font-bold uppercase cursor-pointer hover:bg-[#EDE0BC] transition-colors focus:outline-none">
                    <option value="">-- BIARKAN TETAP --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>

                <div class="mt-3">
                    <label class="text-xs font-bold uppercase text-[#2B2318] block mb-2">
                        Ubah Lokasi <span class="text-[10px] text-gray-500 normal-case">(Pilih -- BIARKAN TETAP / KOSONG
                            -- jika tidak diubah)</span>
                    </label>

                    <div class="grid grid-cols-2 gap-3">
                        <FormWilayah v-model:provinsi="form.provinsi" v-model:kota="form.kota"
                            v-model:kecamatan="form.kecamatan" v-model:kelurahan="form.kelurahan" />
                    </div>
                </div>
            </div>

            <div class="flex justify-between gap-4">
                <button @click="$emit('close')"
                    class="flex-1 px-4 py-2 border-2 border-[#2B2318] bg-[#E6E1D6] font-bold uppercase text-xs tracking-wider hover:bg-gray-300 transition-colors shadow-sm">
                    Batal
                </button>

                <button @click="simpanPerubahan"
                    class="flex-1 px-4 py-2 border-2 border-[#2B2318] bg-amber-300 font-bold uppercase text-xs tracking-wider hover:bg-amber-400 transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</template>