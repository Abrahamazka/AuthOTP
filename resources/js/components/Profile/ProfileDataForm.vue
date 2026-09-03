<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { api } from '../../services/api';


const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';

const isEditing = ref(false);
const isLoading = ref(false);
const isFotoOpen = ref(false);
const pesanSistem = ref({ teks: '', tipe: '' });

const profil = ref({ name: '-', email: '-', provinsi: '-', kota: '-', kecamatan: '-', kelurahan: '-', foto: null });
const formProfil = ref({ name: '', provinsi: '', kota: '', kecamatan: '', kelurahan: '' });

const loadDataProfil = async () => {
    const { ok, data } = await api.get('/profil');
    if (ok) {
        const user = data?.user || data?.data || data;
        profil.value = {
            name: user.name || '-', email: user.email || '-',
            provinsi: user.provinsi || '-', kota: user.kota || '-',
            kecamatan: user.kecamatan || '-', kelurahan: user.kelurahan || '-',
            foto: user.foto || null
        };
        formProfil.value = {
            name: user.name || '', provinsi: user.provinsi || '',
            kota: user.kota || '', kecamatan: user.kecamatan || '', kelurahan: user.kelurahan || ''
        };
    }
};

const warnaRetro = (name) => {
    const colors = ['bg-[#B4F0C3]', 'bg-[#D4C4FA]', 'bg-[#FCA5A5]', 'bg-[#FCD34D]', 'bg-[#93C5FD]', 'bg-[#F9A8D4]'];
    const charCode = (name || U).toUpperCase().charCodeAt(0);
    return colors[charCode % colors.length]
}

const handlePilihFoto = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    const token = localStorage.getItem('JWT_T');
    const formData = new FormData();
    formData.append('foto', file);

    pesanSistem.value = { teks: 'Mengunggah foto...', tipe: 'sukses' };

    try {
        const res = await fetch(`/api/profil/foto`, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
            body: formData
        });
        const data = await res.json();

        if (res.ok) {
            pesanSistem.value = { teks: data.message || 'Foto profil berhasil diperbarui!', tipe: 'sukses' };
            await loadDataProfil();
            setTimeout(() => { pesanSistem.value = { teks: '', tipe: '' }; }, 4000);
        } else {
            let errorMsg = data.message || 'Gagal mengunggah foto.';
            if (data.errors?.foto) errorMsg = data.errors.foto.join(', ');
            pesanSistem.value = { teks: errorMsg, tipe: 'error' };
        }
    } catch {
        pesanSistem.value = { teks: 'Terjadi kesalahan koneksi.', tipe: 'error' };
    } finally {
        event.target.value = '';
    }
};

const handleHapusFoto = async () => {
    if (!confirm('Yakin menghapus foto profil?')) return;
    pesanSistem.value = { teks: 'Menghapus foto...', tipe: 'sukses' };

    const { ok, data } = await api.delete('/profil/foto');
    if (ok) {
        pesanSistem.value = { teks: data?.message || 'Foto profil dihapus!', tipe: 'sukses' };
        await loadDataProfil();
        setTimeout(() => { pesanSistem.value = { teks: '', tipe: '' }; }, 4000);
    } else {
        pesanSistem.value = { teks: data?.message || 'Gagal menghapus foto.', tipe: 'error' };
    }
};

const daftarProvinsi = ref([]); const cariProvinsi = ref(''); const isProvinsiOpen = ref(false);
const daftarKota = ref([]); const cariKota = ref(''); const isKotaOpen = ref(false);
const daftarKecamatan = ref([]); const cariKecamatan = ref(''); const isKecamatanOpen = ref(false);
const daftarKelurahan = ref([]); const cariKelurahan = ref(''); const isKelurahanOpen = ref(false);

const filteredProvinsi = computed(() => !cariProvinsi.value.trim() ? daftarProvinsi.value : daftarProvinsi.value.filter(p => p.name.toLowerCase().includes(cariProvinsi.value.toLowerCase())));
const filteredKota = computed(() => !cariKota.value.trim() ? daftarKota.value : daftarKota.value.filter(k => k.name.toLowerCase().includes(cariKota.value.toLowerCase())));
const filteredKecamatan = computed(() => !cariKecamatan.value.trim() ? daftarKecamatan.value : daftarKecamatan.value.filter(k => k.name.toLowerCase().includes(cariKecamatan.value.toLowerCase())));
const filteredKelurahan = computed(() => !cariKelurahan.value.trim() ? daftarKelurahan.value : daftarKelurahan.value.filter(k => k.name.toLowerCase().includes(cariKelurahan.value.toLowerCase())));

const fetchProvinsi = async () => {
    try { const res = await fetch(`${API_WILAYAH}/provinces.json`); daftarProvinsi.value = await res.json(); } catch (e) { }
};

const onProvinsiChange = async () => {
    const selected = daftarProvinsi.value.find(p => p.name === formProfil.value.provinsi);
    daftarKota.value = []; daftarKecamatan.value = []; daftarKelurahan.value = [];
    formProfil.value.kota = ''; formProfil.value.kecamatan = ''; formProfil.value.kelurahan = '';
    if (!selected) return;
    try { const res = await fetch(`${API_WILAYAH}/regencies/${selected.id}.json`); daftarKota.value = await res.json(); } catch (e) { }
};

const pilihProvinsi = (prov) => { formProfil.value.provinsi = prov.name; isProvinsiOpen.value = false; cariProvinsi.value = ''; onProvinsiChange(); };

const onKotaChange = async () => {
    const selected = daftarKota.value.find(k => k.name === formProfil.value.kota);
    daftarKecamatan.value = []; daftarKelurahan.value = [];
    formProfil.value.kecamatan = ''; formProfil.value.kelurahan = '';
    if (!selected) return;
    try { const res = await fetch(`${API_WILAYAH}/districts/${selected.id}.json`); daftarKecamatan.value = await res.json(); } catch (e) { }
};

const pilihKota = (kota) => { formProfil.value.kota = kota.name; isKotaOpen.value = false; cariKota.value = ''; onKotaChange(); };

const onKecamatanChange = async () => {
    const selected = daftarKecamatan.value.find(k => k.name === formProfil.value.kecamatan);
    daftarKelurahan.value = []; formProfil.value.kelurahan = '';
    if (!selected) return;
    try { const res = await fetch(`${API_WILAYAH}/villages/${selected.id}.json`); daftarKelurahan.value = await res.json(); } catch (e) { }
};

const pilihKecamatan = (kec) => { formProfil.value.kecamatan = kec.name; isKecamatanOpen.value = false; cariKecamatan.value = ''; onKecamatanChange(); };
const pilihKelurahan = (kel) => { formProfil.value.kelurahan = kel.name; isKelurahanOpen.value = false; cariKelurahan.value = ''; };

const syncDataWil = async () => {
    if (daftarProvinsi.value.length === 0) await fetchProvinsi();
    if (formProfil.value.provinsi) {
        const prov = daftarProvinsi.value.find(p => p.name === formProfil.value.provinsi);
        if (prov) { const res = await fetch(`${API_WILAYAH}/regencies/${prov.id}.json`); daftarKota.value = await res.json(); }
    }
    if (formProfil.value.kota) {
        const kota = daftarKota.value.find(k => k.name === formProfil.value.kota);
        if (kota) { const res = await fetch(`${API_WILAYAH}/districts/${kota.id}.json`); daftarKecamatan.value = await res.json(); }
    }
    if (formProfil.value.kecamatan) {
        const kec = daftarKecamatan.value.find(k => k.name === formProfil.value.kecamatan);
        if (kec) { const res = await fetch(`${API_WILAYAH}/villages/${kec.id}.json`); daftarKelurahan.value = await res.json(); }
    }
};

const provinsiRef = ref(null); const kotaRef = ref(null); const kecamatanRef = ref(null); const kelurahanRef = ref(null);
const handleClickOutside = (e) => {
    if (provinsiRef.value && !provinsiRef.value.contains(e.target)) isProvinsiOpen.value = false;
    if (kotaRef.value && !kotaRef.value.contains(e.target)) isKotaOpen.value = false;
    if (kecamatanRef.value && !kecamatanRef.value.contains(e.target)) isKecamatanOpen.value = false;
    if (kelurahanRef.value && !kelurahanRef.value.contains(e.target)) isKelurahanOpen.value = false;
};

const handleMulaiEdit = async () => { isEditing.value = true; await syncDataWil(); };
const handleBatalEdit = () => {
    isEditing.value = false;
    formProfil.value = { name: profil.value.name, provinsi: profil.value.provinsi, kota: profil.value.kota, kecamatan: profil.value.kecamatan, kelurahan: profil.value.kelurahan };
    cariProvinsi.value = ''; cariKota.value = ''; cariKecamatan.value = ''; cariKelurahan.value = '';
};

const handleSimpanProfil = async () => {
    if (!formProfil.value.name.trim()) { pesanSistem.value = { teks: 'Nama lengkap wajib diisi!', tipe: 'error' }; return; }
    isLoading.value = true; pesanSistem.value = { teks: '', tipe: '' };

    const { ok, data } = await api.put('/profil/update', formProfil.value);

    if (ok) {
        pesanSistem.value = { teks: data?.message || 'Profil diperbarui!', tipe: 'sukses' };
        await loadDataProfil();
        isEditing.value = false;
        setTimeout(() => { pesanSistem.value = { teks: '', tipe: '' }; }, 4000);
    } else {
        let errorMsg = data?.message || 'Gagal menyimpan profil.';
        if (data?.errors) errorMsg = Object.values(data.errors).flat().join(', ');
        pesanSistem.value = { teks: errorMsg, tipe: 'error' };
    }
    isLoading.value = false;
};

onMounted(() => { loadDataProfil(); document.addEventListener('click', handleClickOutside); });
onUnmounted(() => { document.removeEventListener('click', handleClickOutside); });
defineExpose({ loadDataProfil });
</script>

<template>
    <div>
        <div v-if="pesanSistem.teks"
            :class="pesanSistem.tipe === 'sukses' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
            class="mb-6 p-3 border-2 border-[#2B2318] text-xs font-bold text-center uppercase">
            {{ pesanSistem.teks }}
        </div>

        <div class="flex flex-col items-center mb-8">
            <div @click="profil.foto ? isFotoOpen = true : null" :class="[
                'w-24 h-24 rounded-full border-2 border-[#2B2318] flex items-center justify-center text-3xl font-bold shadow-sm overflow-hidden relative',
                profil.foto ? 'cursor-pointer hover:opacity-90 bg-white' : warnaRetro(profil.name)
            ]">

                <img v-if="profil.foto" :src="'http://127.0.0.1:8000/storage/' + profil.foto"
                    class="w-full h-full object-cover">

                <span v-else class="text-[#2B2318] uppercase">{{ (profil.name || 'U').charAt(0) }}</span>

            </div>
            <div class="flex gap-2 mt-4">
                <input type="file" ref="fileInput" @change="handlePilihFoto" class="hidden" accept="image/*">
                <button @click="$refs.fileInput.click()"
                    class="border-2 border-[#2B2318] bg-amber-300 px-3 py-1 text-[10px] font-bold uppercase hover:bg-amber-400 transition-colors">
                    Pilih Foto
                </button>
                <button v-if="profil.foto" @click="handleHapusFoto"
                    class="border-2 border-[#2B2318] bg-red-400 px-3 py-1 text-[10px] font-bold uppercase hover:bg-red-500 transition-colors">
                    Hapus
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5 text-sm">
            <div
                class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] border-b-2 border-[#2B2318] pb-1">
                Data Pribadi
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama Lengkap</label>
                <div v-if="!isEditing"
                    class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold min-h-[36px] flex items-center">
                    {{ profil.name }}
                </div>
                <input v-else type="text" v-model="formProfil.name"
                    class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
                <div
                    class="w-full border-2 border-[#2B2318] bg-[#E6E1D6] text-gray-500 p-2 text-xs font-bold min-h-[36px] flex items-center cursor-not-allowed">
                    {{ profil.email }}
                </div>
            </div>

            <div
                class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] border-b-2 border-[#2B2318] pb-1 mt-2">
                Alamat Domisili
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
                <div v-if="!isEditing"
                    class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                    {{ profil.provinsi }}
                </div>
                <div v-else class="relative" ref="provinsiRef">
                    <button type="button" @click="isProvinsiOpen = !isProvinsiOpen"
                        class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left">
                        <span :class="!formProfil.provinsi ? 'text-gray-400' : 'text-black'">{{ formProfil.provinsi ||
                            '-- Pilih Provinsi --' }}</span>
                        <span class="text-[10px]">{{ isProvinsiOpen ? '▲' : '▼' }}</span>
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
                <div v-if="!isEditing"
                    class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                    {{ profil.kota }}
                </div>
                <div v-else class="relative" ref="kotaRef">
                    <button type="button" @click="isKotaOpen = !isKotaOpen" :disabled="!daftarKota.length"
                        class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                        <span :class="!formProfil.kota ? 'text-gray-400' : 'text-black'">{{ formProfil.kota ||
                            (daftarKota.length ? '-- Pilih Kota --' : 'Pilih Provinsi Dahulu') }}</span>
                        <span class="text-[10px]">{{ isKotaOpen ? '▲' : '▼' }}</span>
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
                <div v-if="!isEditing"
                    class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                    {{ profil.kecamatan }}
                </div>
                <div v-else class="relative" ref="kecamatanRef">
                    <button type="button" @click="isKecamatanOpen = !isKecamatanOpen"
                        :disabled="!daftarKecamatan.length"
                        class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                        <span :class="!formProfil.kecamatan ? 'text-gray-400' : 'text-black'">{{ formProfil.kecamatan ||
                            (daftarKecamatan.length ? '-- Pilih Kecamatan --' : 'Pilih Kota Dahulu') }}</span>
                        <span class="text-[10px]">{{ isKecamatanOpen ? '▲' : '▼' }}</span>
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
                <div v-if="!isEditing"
                    class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                    {{ profil.kelurahan }}
                </div>
                <div v-else class="relative" ref="kelurahanRef">
                    <button type="button" @click="isKelurahanOpen = !isKelurahanOpen"
                        :disabled="!daftarKelurahan.length"
                        class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                        <span :class="!formProfil.kelurahan ? 'text-gray-400' : 'text-black'">{{ formProfil.kelurahan ||
                            (daftarKelurahan.length ? '-- Pilih Kelurahan --' : 'Pilih Kecamatan Dahulu') }}</span>
                        <span class="text-[10px]">{{ isKelurahanOpen ? '▲' : '▼' }}</span>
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

            <div class="sm:col-span-2 mt-2">
                <button v-if="!isEditing" @click="handleMulaiEdit"
                    class="w-full py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase tracking-wider transition-colors">
                    Edit Profil
                </button>
                <div v-else class="flex gap-2 w-full">
                    <button @click="handleBatalEdit"
                        class="flex-1 py-2 border-2 border-[#2B2318] bg-[#EDE0BC] text-black hover:bg-[#DED2AE] text-xs font-bold uppercase tracking-wider transition-colors">
                        Batal
                    </button>
                    <button @click="handleSimpanProfil" :disabled="isLoading"
                        class="flex-1 py-2 border-2 border-[#2B2318] bg-[#B4F0C3] text-black hover:bg-[#93ECA8] text-xs font-bold uppercase tracking-wider transition-colors disabled:opacity-50">
                        {{ isLoading ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div v-if="isFotoOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4"
        @click.self="isFotoOpen = false">

        <div class="bg-[#FBF6EA] border-4 border-[#2B2318] p-4 max-w-sm w-full relative flex flex-col items-center">

            <h4 class="text-xs font-black uppercase tracking-widest text-[#2B2318] mb-3">Foto Profil</h4>

            <div class="w-72 h-72 border-2 border-[#2B2318] bg-white overflow-hidden">
                <img :src="'http://127.0.0.1:8000/storage/' + profil.foto" alt="Foto Profil Penuh"
                    class="w-full h-full object-cover">
            </div>

            <p class="text-[10px] font-bold text-gray-600 uppercase mt-3">
                Klik di luar kotak untuk menutup
            </p>
        </div>
    </div>
</template>