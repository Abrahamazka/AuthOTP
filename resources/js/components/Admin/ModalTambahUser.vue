<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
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

const isProvinsiOpen = ref(false); const cariProvinsi = ref('');
const isKotaOpen = ref(false); const cariKota = ref('');
const isKecamatanOpen = ref(false); const cariKecamatan = ref('');
const isKelurahanOpen = ref(false); const cariKelurahan = ref('');

const filteredProvinsi = computed(() => !cariProvinsi.value.trim() ? listProvinsi.value : listProvinsi.value.filter(p => p.name.toLowerCase().includes(cariProvinsi.value.toLowerCase())));
const filteredKota = computed(() => !cariKota.value.trim() ? listKota.value : listKota.value.filter(k => k.name.toLowerCase().includes(cariKota.value.toLowerCase())));
const filteredKecamatan = computed(() => !cariKecamatan.value.trim() ? listKecamatan.value : listKecamatan.value.filter(k => k.name.toLowerCase().includes(cariKecamatan.value.toLowerCase())));
const filteredKelurahan = computed(() => !cariKelurahan.value.trim() ? listKelurahan.value : listKelurahan.value.filter(k => k.name.toLowerCase().includes(cariKelurahan.value.toLowerCase())));

const provinsiRef = ref(null);
const kotaRef = ref(null);
const kecamatanRef = ref(null);
const kelurahanRef = ref(null);

const handleClickOutside = (e) => {
    if (provinsiRef.value && !provinsiRef.value.contains(e.target)) isProvinsiOpen.value = false;
    if (kotaRef.value && !kotaRef.value.contains(e.target)) isKotaOpen.value = false;
    if (kecamatanRef.value && !kecamatanRef.value.contains(e.target)) isKecamatanOpen.value = false;
    if (kelurahanRef.value && !kelurahanRef.value.contains(e.target)) isKelurahanOpen.value = false;
};

const tarikProvinsi = async () => {
    try { const res = await fetch(`${API_WILAYAH}/provinces.json`); listProvinsi.value = await res.json(); } catch { return; }
};

const pilihProvinsi = async ([prov]) => {
    formTambah.value.provinsi = prov.name;
    isProvinsiOpen.value = false;
    cariProvinsi.value = '';

    formTambah.value.kota = ''; formTambah.value.kecamatan = ''; formTambah.value.kelurahan = '';
    listKota.value = []; listKecamatan.value = []; listKelurahan.value = [];

    try {
        const res = await fetch(`${API_WILAYAH}/regencies/${prov.id}.json`);
        listKota.value = await res.json();
    } catch (e) { console.error(e) }
}

const pilihKota = async (kota) => {
    formTambah.value.kota = kota.name;
    isKotaOpen.value = false;
    cariKota.value = '';

    formTambah.value.kecamatan = ''; formTambah.value.kelurahan = '';
    listKecamatan.value = []; listKelurahan.value = [];

    try {
        const res = await fetch(`${API_WILAYAH}/districts/${kota.id}.json`);
        listKecamatan.value = await res.json();
    } catch (e) { console.error(e) }
}

const pilihKecamatan = async (kec) => {
    formTambah.value.kecamatan = kec.name;
    isKecamatanOpen.value = false;
    cariKecamatan.value = '';

    formTambah.value.kelurahan = '';
    listKelurahan.value = [];

    try {
        const res = await fetch(`${API_WILAYAH}/villages/${kecamatan.id}.json`);
        listKelurahan.value = await res.json();
    } catch (e) { console.error(e) }
}

const pilihKelurahan = async (kel) => {
    formTambah.value.kelurahan = kel.name;
    isKelurahanOpen.value = false;
    cariKelurahan.value = '';
}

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

onMounted(() => {
    tarikProvinsi();
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
})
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
                     <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] pt-3 mt-1 border-t border-[#C9BFA0]">
                            Alamat Domisili
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
                            <div class="relative" ref="provinsiRef">
                                <button type="button" @click="isProvinsiOpen = !isProvinsiOpen"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left">
                                    <span :class="!formTambah.provinsi ? 'text-gray-400' : 'text-black'" class="truncate pr-2">{{
                                        formTambah.provinsi || '-- Pilih Provinsi --' }}</span>
                                    <span class="text-[10px] shrink-0">{{ isProvinsiOpen ? '▲' : '▼' }}</span>
                                </button>
                                <div v-if="isProvinsiOpen"
                                    class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">
                                    <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                        <input type="text" v-model="cariProvinsi" placeholder="CARI PROVINSI..."
                                            class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                            autofocus>
                                    </div>
                                    <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                        <li v-for="prov in filteredProvinsi" :key="prov.id" @click="pilihProvinsi(prov)"
                                            class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                            {{ prov.name }}</li>
                                        <li v-if="!filteredProvinsi.length"
                                            class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">Tidak Ditemukan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota / Kabupaten</label>
                            <div class="relative" ref="kotaRef">
                                <button type="button" @click="isKotaOpen = !isKotaOpen" :disabled="!listKota.length"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                                    <span :class="!formTambah.kota ? 'text-gray-400' : 'text-black'" class="truncate pr-2">{{ formTambah.kota
                                        || (listKota.length ? '-- Pilih Kota --' : 'Pilih Provinsi Dahulu') }}</span>
                                    <span class="text-[10px] shrink-0">{{ isKotaOpen ? '▲' : '▼' }}</span>
                                </button>
                                <div v-if="isKotaOpen"
                                    class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">
                                    <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                        <input type="text" v-model="cariKota" placeholder="CARI KOTA..."
                                            class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                            autofocus>
                                    </div>
                                    <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                        <li v-for="kota in filteredKota" :key="kota.id" @click="pilihKota(kota)"
                                            class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                            {{ kota.name }}</li>
                                        <li v-if="!filteredKota.length"
                                            class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">Tidak Ditemukan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
                            <div class="relative" ref="kecamatanRef">
                                <button type="button" @click="isKecamatanOpen = !isKecamatanOpen"
                                    :disabled="!listKecamatan.length"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                                    <span :class="!formTambah.kecamatan ? 'text-gray-400' : 'text-black'" class="truncate pr-2">{{
                                        formTambah.kecamatan || (listKecamatan.length ? '-- Pilih Kecamatan --' : 'Pilih Kota Dahulu') }}</span>
                                    <span class="text-[10px] shrink-0">{{ isKecamatanOpen ? '▲' : '▼' }}</span>
                                </button>
                                <div v-if="isKecamatanOpen"
                                    class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">
                                    <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                        <input type="text" v-model="cariKecamatan" placeholder="CARI KECAMATAN..."
                                            class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                            autofocus>
                                    </div>
                                    <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                        <li v-for="kec in filteredKecamatan" :key="kec.id" @click="pilihKecamatan(kec)"
                                            class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                            {{ kec.name }}</li>
                                        <li v-if="!filteredKecamatan.length"
                                            class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">Tidak Ditemukan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kelurahan</label>
                            <div class="relative" ref="kelurahanRef">
                                <button type="button" @click="isKelurahanOpen = !isKelurahanOpen"
                                    :disabled="!listKelurahan.length"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                                    <span :class="!formTambah.kelurahan ? 'text-gray-400' : 'text-black'" class="truncate pr-2">{{
                                        formTambah.kelurahan || (listKelurahan.length ? '-- Pilih Kelurahan --' : 'Pilih Kecamatan Dahulu') }}</span>
                                    <span class="text-[10px] shrink-0">{{ isKelurahanOpen ? '▲' : '▼' }}</span>
                                </button>
                                <div v-if="isKelurahanOpen"
                                    class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">
                                    <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                        <input type="text" v-model="cariKelurahan" placeholder="CARI KELURAHAN..."
                                            class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                            autofocus>
                                    </div>
                                    <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                        <li v-for="kel in filteredKelurahan" :key="kel.id" @click="pilihKelurahan(kel)"
                                            class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                            {{ kel.name }}</li>
                                        <li v-if="!filteredKelurahan.length"
                                            class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">Tidak Ditemukan</li>
                                    </ul>
                                </div>
                            </div>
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