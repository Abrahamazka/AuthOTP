<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';

const props = defineProps({
    provinsi: String,
    kota: String,
    kecamatan: String,
    kelurahan: String
});

const emit = defineEmits([
    'update:provinsi',
    'update:kota',
    'update:kecamatan',
    'update:kelurahan'
]);

const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';
const listProvinsi = ref([]);
const listKota = ref([]);
const listKecamatan = ref([]);
const listKelurahan = ref([]);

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

const inisialisasiWilayah = async () => {
    try {
        const res = await fetch(`${API_WILAYAH}/provinces.json`);
        listProvinsi.value = await res.json();
    } catch { return; }

    if (!props.provinsi) return;
    const provId = listProvinsi.value.find(p => p.name === props.provinsi)?.id;

    if (provId) {
        const resKota = await fetch(`${API_WILAYAH}/regencies/${provId}.json`);
        listKota.value = await resKota.json();

        if (props.kota) {
            const kotaId = listKota.value.find(k => k.name === props.kota)?.id;
            if (kotaId) {
                const resKec = await fetch(`${API_WILAYAH}/districts/${kotaId}.json`);
                listKecamatan.value = await resKec.json();

                if (props.kecamatan) {
                    const kecId = listKecamatan.value.find(kc => kc.name === props.kecamatan)?.id;
                    if (kecId) {
                        const resKel = await fetch(`${API_WILAYAH}/villages/${kecId}.json`);
                        listKelurahan.value = await resKel.json();
                    }
                }
            }
        }
    }
}

const pilihProvinsi = async (prov) => {
    emit('update:provinsi', prov ? prov.name : '');
    emit('update:kota', '');
    emit('update:kecamatan', '');
    emit('update:kelurahan', '');

    isProvinsiOpen.value = false; cariProvinsi.value = '';
    listKota.value = []; listKecamatan.value = []; listKelurahan.value = [];

    if (!prov) return;
    try {
        const res = await fetch(`${API_WILAYAH}/regencies/${prov.id}.json`);
        listKota.value = await res.json();
    } catch (e) { console.error(e) }
};

const pilihKota = async (kota) => {
    emit('update:kota', kota ? kota.name : '');
    emit('update:kecamatan', '');
    emit('update:kelurahan', '');

    isKotaOpen.value = false; cariKota.value = '';
    listKecamatan.value = []; listKelurahan.value = [];

    if (!kota) return;
    try {
        const res = await fetch(`${API_WILAYAH}/districts/${kota.id}.json`);
        listKecamatan.value = await res.json();
    } catch (e) { console.error(e) }
};

const pilihKecamatan = async (kec) => {
    emit('update:kecamatan', kec ? kec.name : '');
    emit('update:kelurahan', '');

    isKecamatanOpen.value = false; cariKecamatan.value = '';
    listKelurahan.value = [];

    if (!kec) return;
    try {
        const res = await fetch(`${API_WILAYAH}/villages/${kec.id}.json`);
        listKelurahan.value = await res.json();
    } catch (e) { console.error(e) }
};

const pilihKelurahan = async (kel) => {
    emit('update:kelurahan', kel ? kel.name : '');
    isKelurahanOpen.value = false; cariKelurahan.value = '';
};

onMounted(() => {
    inisialisasiWilayah();
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
})

</script>

<template>
    <div>
        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
        <div class="relative" ref="provinsiRef">
            <button type="button" @click="isProvinsiOpen = !isProvinsiOpen"
                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left">
                <span :class="!provinsi ? 'text-gray-500' : 'text-black'">{{ provinsi || '-- Biarkan Tetap / Kosong --'
                    }}</span>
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
                    <li @click="pilihProvinsi(null)"
                        class="p-2 text-xs font-bold text-gray-500 uppercase hover:bg-gray-200 cursor-pointer transition-colors border-b-2 border-gray-100">
                        -- BIARKAN TETAP / KOSONG --
                    </li>
                    <li v-for="p in filteredProvinsi" :key="p.id" @click="pilihProvinsi(p)"
                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                        {{ p.name }}</li>
                    <li v-if="!filteredProvinsi.length"
                        class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">Tidak Ditemukan</li>
                </ul>
            </div>
        </div>
    </div>

    <div>
        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota / Kabupaten</label>
        <div class="relative" ref="kotaRef">
            <button type="button" @click="isKotaOpen = !isKotaOpen" :disabled="!listKota.length && !kota"
                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-100 disabled:cursor-not-allowed">
                <span :class="!kota ? 'text-gray-500' : 'text-black'">{{ kota || (listKota.length ? '-- Biarkan Tetap / Kosong--' : 'Pilih Provinsi Dahulu') }}</span>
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
                    <li @click="pilihKota(null)"
                        class="p-2 text-xs font-bold text-gray-500 uppercase hover:bg-gray-200 cursor-pointer transition-colors border-b-2 border-gray-100">
                        -- BIARKAN TETAP / KOSONG --
                    </li>
                    <li v-for="k in filteredKota" :key="k.id" @click="pilihKota(k)"
                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                        {{ k.name }}</li>
                    <li v-if="!filteredKota.length" class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">
                        Tidak Ditemukan</li>
                </ul>
            </div>
        </div>
    </div>

    <div>
        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
        <div class="relative" ref="kecamatanRef">
            <button type="button" @click="isKecamatanOpen = !isKecamatanOpen"
                :disabled="!listKecamatan.length && !kecamatan"
                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-100 disabled:cursor-not-allowed">
                <span :class="!kecamatan ? 'text-gray-500' : 'text-black'">{{ kecamatan || (listKecamatan.length ? '-- Biarkan Tetap / Kosong--' : 'Pilih Kota Dahulu') }}</span>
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
                    <li @click="pilihKecamatan(null)"
                        class="p-2 text-xs font-bold text-gray-500 uppercase hover:bg-gray-200 cursor-pointer transition-colors border-b-2 border-gray-100">
                        -- BIARKAN TETAP / KOSONG --
                    </li>
                    <li v-for="kc in filteredKecamatan" :key="kc.id" @click="pilihKecamatan(kc)"
                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                        {{ kc.name }}</li>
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
                :disabled="!listKelurahan.length && !kelurahan"
                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-100 disabled:cursor-not-allowed">
                <span :class="!kelurahan ? 'text-gray-500' : 'text-black'">{{ kelurahan || (listKelurahan.length ? '-- Biarkan Tetap / Kosong--' : 'Pilih Kecamatan Dahulu') }}</span>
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
                    <li @click="pilihKelurahan(null)"
                        class="p-2 text-xs font-bold text-gray-500 uppercase hover:bg-gray-200 cursor-pointer transition-colors border-b-2 border-gray-100">
                        -- BIARKAN TETAP / KOSONG --
                    </li>
                    <li v-for="kl in filteredKelurahan" :key="kl.id" @click="pilihKelurahan(kl)"
                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                        {{ kl.name }}</li>
                    <li v-if="!filteredKelurahan.length"
                        class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">Tidak Ditemukan</li>
                </ul>
            </div>
        </div>
    </div>
</template>