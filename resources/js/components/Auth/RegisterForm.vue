<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import Swal from 'sweetalert2';

const emit = defineEmits(['notify']);
const router = useRouter();

const formNama = ref('');
const formEmail = ref('');
const formPassword = ref('');
const formPasswordConfirm = ref('');
const showPassword = ref(false);
const showPasswordConfirm = ref(false);
const isLoading = ref(false);
const isLoadingLokasi = ref(false);

const listProvinsi = ref([]);
const listKota = ref([]);
const listKecamatan = ref([]);
const listKelurahan = ref([]);

const selectedProvinsi = ref('');
const selectedKota = ref('');
const selectedKecamatan = ref('');
const selectedKelurahan = ref('');

const searchProvinsi = ref('');
const searchKota = ref('');
const searchKecamatan = ref('');
const searchKelurahan = ref('');

const isOpenProv = ref(false);
const isOpenKota = ref(false);
const isOpenKec = ref(false);
const isOpenKel = ref(false);

const provinsiRef = ref(null);
const kotaRef = ref(null);
const kecamatanRef = ref(null);
const kelurahanRef = ref(null);

const filteredProvinsi = computed(() => listProvinsi.value.filter(p => p.name.toLowerCase().includes(searchProvinsi.value.toLowerCase())));
const filteredKota = computed(() => listKota.value.filter(k => k.name.toLowerCase().includes(searchKota.value.toLowerCase())));
const filteredKecamatan = computed(() => listKecamatan.value.filter(kec => kec.name.toLowerCase().includes(searchKecamatan.value.toLowerCase())));
const filteredKelurahan = computed(() => listKelurahan.value.filter(kel => kel.name.toLowerCase().includes(searchKelurahan.value.toLowerCase())));

const pilihProvinsi = async (prov) => {
    selectedProvinsi.value = prov.name;
    searchProvinsi.value = prov.name;
    isOpenProv.value = false;
    listKota.value = []; listKecamatan.value = []; listKelurahan.value = [];
    selectedKota.value = ''; searchKota.value = ''; selectedKecamatan.value = '';
    selectedKelurahan.value = ''; searchKecamatan.value = ''; searchKelurahan.value = '';

    isLoadingLokasi.value = true;
    try {
        const res = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${prov.id}.json`);
        listKota.value = await res.json();
    } catch (e) {
        emit('notify', { pesan: 'Gagal memuat data kota.', tipe: 'error' });
    } finally { isLoadingLokasi.value = false; }
};

const pilihKota = async (kota) => {
    selectedKota.value = kota.name;
    searchKota.value = kota.name;
    isOpenKota.value = false;
    listKecamatan.value = []; listKelurahan.value = [];
    selectedKecamatan.value = ''; selectedKelurahan.value = '';
    searchKecamatan.value = ''; searchKelurahan.value = '';

    isLoadingLokasi.value = true;
    try {
        const res = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${kota.id}.json`);
        listKecamatan.value = await res.json();
    } catch (e) {
        emit('notify', { pesan: 'Gagal memuat data kecamatan.', tipe: 'error' });
    } finally { isLoadingLokasi.value = false; }
};

const pilihKecamatan = async (kec) => {
    selectedKecamatan.value = kec.name;
    searchKecamatan.value = kec.name;
    isOpenKec.value = false;
    listKelurahan.value = []; selectedKelurahan.value = ''; searchKelurahan.value = '';

    isLoadingLokasi.value = true;
    try {
        const res = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${kec.id}.json`);
        listKelurahan.value = await res.json();
    } catch (e) {
        emit('notify', { pesan: 'Gagal memuat data kelurahan.', tipe: 'error' });
    } finally { isLoadingLokasi.value = false; }
};

const pilihKelurahan = (kel) => {
    selectedKelurahan.value = kel.name;
    searchKelurahan.value = kel.name;
    isOpenKel.value = false;
};

const handleRegister = async () => {
    if (!selectedProvinsi.value || !selectedKota.value || !selectedKecamatan.value || !selectedKelurahan.value) {
        emit('notify', { pesan: 'Silakan lengkapi seluruh data alamat terlebih dahulu.', tipe: 'error' });
        return;
    }

    const emailRegex = /^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com|icloud\.com)$/i;
    if (!emailRegex.test(formEmail.value.trim())) {
        emit('notify', { pesan: 'Gunakan domain email resmi (seperti @gmail.com)!', tipe: 'error' });
        return;
    }

    isLoading.value = true;
    emit('notify', { pesan: '', tipe: '' });
    NProgress.start();

    const payload = {
        name: formNama.value,
        email: formEmail.value,
        password: formPassword.value,
        password_confirmation: formPasswordConfirm.value,
        provinsi: selectedProvinsi.value,
        kota: selectedKota.value,
        kecamatan: selectedKecamatan.value,
        kelurahan: selectedKelurahan.value
    };

    const { ok, status, data } = await api.post(`/register`, payload);
    NProgress.done();

    if (status === 429) {
        emit('notify', { pesan: 'Terlalu banyak permintaan mendaftar! Mohon tunggu 1 menit.', tipe: 'error' });
        isLoading.value = false;
        return;
    }

    const result = Swal.mixin({
        toast: true,
        position: "top-right",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    if (status === 201 || status === 200) {
        result.fire({
            icon: "success",
            title: data?.message || 'Registrasi berhasil'
        });

        setTimeout(() => {
            router.replace({
                path: 'after-register',
                state: { email: formEmail.value }
            });
        }, 1000);
    } else {
        let pesanError = data?.message || 'Registrasi gagal!';

        if (data?.errors) {
            pesanError = Object.values(data.errors).flat().join('<br>');
        }
        emit('notify', { pesan: pesanError, tipe: 'error' });
    }


    isLoading.value = false;
};

const handleClickOutside = (event) => {
    if (provinsiRef.value && !provinsiRef.value.contains(event.target)) isOpenProv.value = false;
    if (kotaRef.value && !kotaRef.value.contains(event.target)) isOpenKota.value = false;
    if (kecamatanRef.value && !kecamatanRef.value.contains(event.target)) isOpenKec.value = false;
    if (kelurahanRef.value && !kelurahanRef.value.contains(event.target)) isOpenKel.value = false;
};

onMounted(async () => {
    try {
        const res = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
        listProvinsi.value = await res.json();
        document.addEventListener('click', handleClickOutside);
    } catch (err) {
        emit('notify', { pesan: 'Gagal mengambil data lokasi.', tipe: 'error' });
    }
});

onUnmounted(() => { document.removeEventListener('click', handleClickOutside); });
</script>

<template>
    <form @submit.prevent="handleRegister" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-800">Nama</label>
            <input type="text" id="name" v-model="formNama" required
                class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                placeholder="Justinus Laksana">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-800">Email</label>
            <input type="email" id="email" v-model="formEmail" required
                class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                placeholder="contoh@gmail.com">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-800">Password</label>
            <div class="relative mt-1">
                <input :type="showPassword ? 'text' : 'password'" id="password" v-model="formPassword" required
                    class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700">
                    <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-800">Konfirmasi
                Password</label>
            <div class="relative mt-1">
                <input :type="showPasswordConfirm ? 'text' : 'password'" id="password_confirmation"
                    v-model="formPasswordConfirm" required
                    class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <button type="button" @click="showPasswordConfirm = !showPasswordConfirm"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700">
                    <svg v-if="!showPasswordConfirm" class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="space-y-4 p-4 bg-gray-50 border border-gray-200 rounded-md">
            <h3 class="font-bold text-gray-700 text-sm">Alamat Lengkap</h3>
            <span v-if="isLoadingLokasi" class="text-xs text-blue-600 animate-pulse font-medium">Sedang memuat
                data...</span>

            <div class="relative" ref="provinsiRef">
                <label class="block text-xs font-medium text-gray-600 mb-1">Provinsi</label>
                <input type="text" v-model="searchProvinsi" @input="selectedProvinsi = ''" @focus="isOpenProv = true"
                    placeholder="Cari atau pilih Provinsi..."
                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <ul v-if="isOpenProv && filteredProvinsi.length"
                    class="absolute z-30 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-48 overflow-y-auto">
                    <li v-for="prov in filteredProvinsi" :key="prov.id" @mousedown.prevent="pilihProvinsi(prov)"
                        class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 cursor-pointer transition-colors">
                        {{ prov.name }}
                    </li>
                </ul>
            </div>

            <div v-if="listKota.length > 0" class="relative" ref="kotaRef">
                <label class="block text-xs font-medium text-gray-600 mb-1">Kota/Kabupaten</label>
                <input type="text" v-model="searchKota" @input="selectedKota = ''" @focus="isOpenKota = true"
                    placeholder="Cari Kota/Kabupaten..."
                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <ul v-if="isOpenKota && filteredKota.length"
                    class="absolute z-20 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-48 overflow-y-auto">
                    <li v-for="kota in filteredKota" :key="kota.id" @mousedown.prevent="pilihKota(kota)"
                        class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 cursor-pointer transition-colors">
                        {{ kota.name }}
                    </li>
                </ul>
            </div>

            <div v-if="listKecamatan.length > 0" class="relative" ref="kecamatanRef">
                <label class="block text-xs font-medium text-gray-600 mb-1">Kecamatan</label>
                <input type="text" v-model="searchKecamatan" @input="selectedKecamatan = ''" @focus="isOpenKec = true"
                    placeholder="Cari Kecamatan..."
                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <ul v-if="isOpenKec && filteredKecamatan.length"
                    class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-48 overflow-y-auto">
                    <li v-for="kec in filteredKecamatan" :key="kec.id" @mousedown.prevent="pilihKecamatan(kec)"
                        class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 cursor-pointer transition-colors">
                        {{ kec.name }}
                    </li>
                </ul>
            </div>

            <div v-if="listKelurahan.length > 0" class="relative" ref="kelurahanRef">
                <label class="block text-xs font-medium text-gray-600 mb-1">Kelurahan/Desa</label>
                <input type="text" v-model="searchKelurahan" @input="selectedKelurahan = ''" @focus="isOpenKel = true"
                    placeholder="Cari Kelurahan..."
                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <ul v-if="isOpenKel && filteredKelurahan.length"
                    class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-48 overflow-y-auto">
                    <li v-for="kel in filteredKelurahan" :key="kel.id" @mousedown.prevent="pilihKelurahan(kel)"
                        class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 cursor-pointer transition-colors">
                        {{ kel.name }}
                    </li>
                </ul>
            </div>
        </div>

        <button type="submit" :disabled="isLoading"
            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 disabled:opacity-50 transition-colors duration-200">
            {{ isLoading ? 'Memproses...' : 'Buat akun' }}
        </button>

        <p class="text-center text-sm font-medium text-gray-600">
            Sudah ada akun? <router-link to="/login" class="text-blue-500 hover:text-blue-800 font-semibold">login
                disini</router-link>
        </p>
    </form>
</template>