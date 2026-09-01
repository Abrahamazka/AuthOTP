<script setup>
import { ref, onMounted } from 'vue';
import { api } from '../../services/api';

const emit = defineEmits(['close', 'user-added']);
const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';

const isSubmitting = ref(false);
const showPassword = ref(false);
const pesanSistem = ref({ teks: '', tipe: '' });

const formTambah = ref({
    name: '', email: '', password: '', role: 'user',
    provinsi: '', kota: '', kecamatan: '', kelurahan: ''
});

const listProvinsi = ref([]); const listKota = ref([]);
const listKecamatan = ref([]); const listKelurahan = ref([]);

const tarikProvinsi = async () => {
    try { const res = await fetch(`${API_WILAYAH}/provinces.json`); listProvinsi.value = await res.json(); } catch { return; }
};

const onProvinsiChange = async (e) => {
    formTambah.value.kota = ''; formTambah.value.kecamatan = ''; formTambah.value.kelurahan = '';
    listKota.value = []; listKecamatan.value = []; listKelurahan.value = [];
    const idProv = e.target.options[e.target.selectedIndex].dataset.id;
    if (idProv) { const res = await fetch(`${API_WILAYAH}/regencies/${idProv}.json`); listKota.value = await res.json(); }
};
const onKotaChange = async (e) => {
    formTambah.value.kecamatan = ''; formTambah.value.kelurahan = '';
    listKecamatan.value = []; listKelurahan.value = [];
    const idKota = e.target.options[e.target.selectedIndex].dataset.id;
    if (idKota) { const res = await fetch(`${API_WILAYAH}/districts/${idKota}.json`); listKecamatan.value = await res.json(); }
};
const onKecamatanChange = async (e) => {
    formTambah.value.kelurahan = ''; listKelurahan.value = [];
    const idKec = e.target.options[e.target.selectedIndex].dataset?.id;
    if (idKec) { const res = await fetch(`${API_WILAYAH}/villages/${idKec}.json`); listKelurahan.value = await res.json(); }
};

const simpanUserBaru = async () => {
    if (!formTambah.value.name || !formTambah.value.email || !formTambah.value.password) {
        pesanSistem.value = { teks: 'Nama, Email, dan Password wajib diisi!', tipe: 'error' }; return;
    }
    isSubmitting.value = true;
    const { ok, data } = await api.post(`/admin/users`, formTambah.value);

    if (ok) { emit('user-added', data.message || 'User berhasil ditambahkan!'); emit('close'); }
    else { pesanSistem.value = { teks: data.message || 'Gagal menyimpan user', tipe: 'error' }; }
    isSubmitting.value = false;
};

onMounted(() => tarikProvinsi());
</script>

<template>
    <div
        class="fixed inset-0 bg-[#2B2318]/10 backdrop-blur-sm flex items-center justify-center p-4 z-50 transition-all">
        <div class="flex max-w-2xl w-full max-h-[90vh] shadow-2xl relative">
            <div class="bg-[#FBF6EA] border-2 border-[#2B2318] flex-1 flex flex-col min-h-0">
                <div class="px-6 pt-5 pb-4 border-b-2 border-dashed border-[#2B2318]">
                    <p class="text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Isi data pengguna baru</p>
                    <h2 class="text-xl font-bold">Tambah User</h2>
                </div>
                <div class="overflow-y-auto px-6 py-5 flex-1">
                    <div v-if="pesanSistem.teks"
                        class="mb-4 p-2 bg-red-200 text-red-800 text-xs font-bold text-center border-2 border-[#2B2318]">
                        {{ pesanSistem.teks }}
                    </div>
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
                            class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] pt-3 mt-1 border-t border-dashed border-[#C9BFA0]">
                            Alamat Domisili</div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
                            <select v-model="formTambah.provinsi" @change="onProvinsiChange"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Provinsi -</option>
                                <option v-for="prov in listProvinsi" :key="prov.id" :value="prov.name"
                                    :data-id="prov.id">{{ prov.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota /
                                Kabupaten</label>
                            <select v-model="formTambah.kota" @change="onKotaChange"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Kota -</option>
                                <option v-for="kota in listKota" :key="kota.id" :value="kota.name" :data-id="kota.id">{{
                                    kota.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
                            <select v-model="formTambah.kecamatan" @change="onKecamatanChange"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Kecamatan -</option>
                                <option v-for="kec in listKecamatan" :key="kec.id" :value="kec.name" :data-id="kec.id">
                                    {{ kec.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kelurahan</label>
                            <select v-model="formTambah.kelurahan"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Kelurahan -</option>
                                <option v-for="kel in listKelurahan" :key="kel.id" :value="kel.name">{{ kel.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t-2 border-dashed border-[#2B2318] flex justify-end gap-3">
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