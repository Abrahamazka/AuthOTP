<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { api } from '../../services/api';
import { useSearchAndFilter } from '../../composables/useSearchAndFilter.js';
import { useUserActions } from '../../composables/useUserActions.js';
import { useAdminSyncUrl } from '../../composables/useAdminUrlSync.js';
import { useSearchHistory } from '../../composables/useSearchHistory.js';
import AdminPagination from '../../components/Admin/AdminPagination.vue';
import AdminActiveFilters from '../../components/Admin/AdminActiveFilters.vue';
import Navbar from '../../components/Layout/Navbar.vue';
import UserTable from '../../components/Admin/UserTable.vue';
import ModalEditUser from '../../components/Admin/ModalEditUser.vue';
import ModalTambahUser from '../../components/Admin/ModalTambahUser.vue';
import ModalEditUserBanyak from '../../components/Admin/ModalEditUserBanyak.vue';
import ModalViewUser from '../../components/Admin/ModalViewUser.vue';
import ModalFilterDropdown from '../../components/Admin/ModalFilterDropdown.vue';
import Swal from 'sweetalert2';

const router = useRouter();
const route = useRoute();

const currentUser = ref(null);
const isLoading = ref(false);
const users = ref([]);
const isLoggingOut = ref(false);
const pesanSistem = ref({ teks: '', tipe: '' });
const centang = ref([]);
const modalTambahBuka = ref(false);
const modalEditBuka = ref(false);
const modalEditUserBanyakBuka = ref(false);
const modalViewBuka = ref(false);
const userToView = ref(null);
const selectedUser = ref(null);
const datePreset = ref('');
const dateFrom = ref('');
const dateTo = ref('');

const {
    searchHistory,
    showHistoryDropdown,
    loadSearchHistory,
    saveSearchHistory,
    removeHistoryItem,
    closeHistoryWithDelay
} = useSearchHistory();

const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    per_page: 5
});

const pageInput = ref(1);
const provinsiFilter = ref([]);
const kotaFilter = ref([]);
const kecamatanFilter = ref([]);
const kelurahanFilter = ref([]);

const wilayahFilterAktif = computed(() => ({
    provinsi: provinsiFilter.value,
    kota: kotaFilter.value,
    kecamatan: kecamatanFilter.value,
    kelurahan: kelurahanFilter.value
}));

const kategoriLokasiAktif = computed(() => {
    if (kelurahanFilter.value.length > 0) return 'kelurahan';
    if (kecamatanFilter.value.length > 0) return 'kecamatan';
    if (kotaFilter.value.length > 0) return 'kota';
    if (provinsiFilter.value.length > 0) return 'provinsi';
    return '';
});

const statistikRole = ref({ admin: 0, user: 0 });

const isTypoFallback = ref(false);
const suggestedSearch = ref(null);
const isStrictSearch = ref(false);

const {
    searchQuery, debouncedSearchQuery, roleFilter,
    sortBy, sortDir, ubahSort, setSearchTanpaDebounce
} = useSearchAndFilter();

const { hapusUser, resetSandi, hapusBanyak, resetSandiBanyak, kirimDataBanyak } = useUserActions(
    users,
    centang,
    () => { modalEditUserBanyakBuka.value = false },
    () => { tarikDataUser(pagination.value.current_page) },
    currentUser
);

const setNotif = (teks, tipe = 'sukses') => {
    pesanSistem.value = { teks, tipe };
    setTimeout(() => { pesanSistem.value = { teks: '', tipe: '' }; }, 3500);
};

const handleLogout = async () => {
    const result = await Swal.fire({
        title: 'Yakin mau keluar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#FF4747',
        cancelButtonColor: '#171A33',
        confirmButtonText: 'Ya, Keluar!',
        cancelButtonText: 'Batal',
        background: '#FBF8F2',
        color: '#1F2937'
    });

    if (!result.isConfirmed) return;

    isLoggingOut.value = true;

    try {
        await api.post('/logout');
    } catch (e) {
    } finally {
        localStorage.removeItem('JWT_T');
        localStorage.removeItem('USER_ROLE');

        await Swal.fire({
            title: 'Berhasil keluar',
            background: '#FBF8F2',
            color: '#1F2937',
            icon: 'success'
        });
        router.replace('/login');
    }
};

const ambilProfilAdmin = async () => {
    const { ok, data } = await api.get(`/profil`);
    if (ok) currentUser.value = data?.data?.user || data?.user || data?.data || data;
};

let activeFetchController = null;

const tarikDataUser = async (page = 1) => {
    if (activeFetchController) {
        activeFetchController.abort();
    }
    const controller = new AbortController();
    activeFetchController = controller;
    centang.value = [];
    isLoading.value = true;

    const params = new URLSearchParams({
        page: page,
        per_page: pagination.value.per_page,
        sort_by: sortBy.value,
        sort_dir: sortDir.value,
    });

    if (debouncedSearchQuery.value) {
        params.append('search', debouncedSearchQuery.value);
        if (isStrictSearch.value) {
            params.append('strict', '1');
        }
    }

    if (roleFilter.value && roleFilter.value.length > 0) {
        const roles = Array.isArray(roleFilter.value) ? roleFilter.value : [roleFilter.value];
        roles.forEach(role => params.append('roles[]', role));
    }

    provinsiFilter.value.forEach(item => params.append('provinsis[]', item));
    kotaFilter.value.forEach(item => params.append('kotas[]', item));
    kecamatanFilter.value.forEach(item => params.append('kecamatans[]', item));
    kelurahanFilter.value.forEach(item => params.append('kelurahans[]', item));


    if (datePreset.value) {
        params.append('date_preset', datePreset.value);

        if (datePreset.value === 'custom') {
            if (dateFrom.value) params.append('date_from', dateFrom.value);
            if (dateTo.value) params.append('date_to', dateTo.value);
        }
    }

    const { ok, data, aborted } = await api.get(`/admin/users?${params.toString()}`, { signal: controller.signal });
    if (aborted || activeFetchController != controller) return;

    if (ok) {
        users.value = data?.data?.data || [];
        isTypoFallback.value = Boolean(data?.is_typo_fallback);
        suggestedSearch.value = data?.suggested_search || null;

        pagination.value.current_page = data?.data?.current_page || 1;
        pageInput.value = pagination.value.current_page;
        pagination.value.last_page = data?.data?.last_page || 1;
        pagination.value.total = data?.data?.total || 0;
        pagination.value.per_page = data?.data?.per_page || 5;
        syncSearchToUrl(pagination.value.current_page);

        if (debouncedSearchQuery.value?.trim() && users.value.length > 0) {
            saveSearchHistory(debouncedSearchQuery.value);
        }

        if (data?.statistik) {
            statistikRole.value.admin = data.statistik.admin;
            statistikRole.value.user = data.statistik.user;
        }
    } else {
        isTypoFallback.value = false;
        suggestedSearch.value = null;
        setNotif(data?.message || 'Data gagal dimuat!', 'error');
    }
    isLoading.value = false;
};

const {
    syncSearchToUrl,
    readStateFromUrl,
    getIsHydrating,
    setHydrating
} = useAdminSyncUrl({
    route,
    router,
    searchQuery,
    debouncedSearchQuery,
    isStrictSearch,
    roleFilter,
    provinsiFilter,
    kotaFilter,
    kecamatanFilter,
    kelurahanFilter,
    sortBy,
    sortDir,
    datePreset,
    dateFrom,
    dateTo,
    pagination,
    pageInput,
    setSearchTanpaDebounce,
    onUrlChange: tarikDataUser
});

watch([debouncedSearchQuery, roleFilter, sortBy, sortDir], () => {
    if (getIsHydrating()) return;
    tarikDataUser(1);
});

watch(debouncedSearchQuery, () => {
    if (getIsHydrating()) return;
    isStrictSearch.value = false;
});

const gantiHalaman = (page) => {
    if (page >= 1 && page <= pagination.value.last_page) {
        pagination.value.current_page = page;
        tarikDataUser(page);
    }
};

const loncatHalaman = () => {
    const target = Number(pageInput.value);
    if (!target || target < 1) {
        pageInput.value = pagination.value.current_page;
        return;
    }
    const tujuan = Math.min(Math.floor(target), pagination.value.last_page);
    pageInput.value = tujuan;
    if (tujuan !== pagination.value.current_page) {
        gantiHalaman(tujuan);
    }
};

const ubahPerPage = () => {
    pagination.value.per_page = newPerPage;
    pagination.value.current_page = 1;
    tarikDataUser(1);
};

const ubahDatePreset = () => {
    if (datePreset.value !== 'custom') {
        dateFrom.value = '';
        dateTo.value = '';
        pagination.value.current_page = 1;
        tarikDataUser(1);
    }
};

const terapkanCustomDate = () => {
    if (!dateFrom.value && !dateTo.value) return;
    pagination.value.current_page = 1;
    tarikDataUser(1);
};

const hapusSatuFilter = (chip) => {
    if (chip.type === 'search') {
        searchQuery.value = '';
        isStrictSearch.value = false;
        return;
    }
    if (chip.type === 'role') {
        roleFilter.value = '';
        pagination.value.current_page = 1;
        return;
    }

    const orderWilayah = ['provinsi', 'kota', 'kecamatan', 'kelurahan'];
    const mapWilayah = {
        provinsi: provinsiFilter,
        kota: kotaFilter,
        kecamatan: kecamatanFilter,
        kelurahan: kelurahanFilter
    };

    const currentIdx = orderWilayah.indexOf(chip.type);
    if (currentIdx !== -1) {
        mapWilayah[chip.type].value = mapWilayah[chip.type].value.filter(
            item => item !== chip.value
        );

        const prefix = `${chip.value}|`;
        for (let i = currentIdx + 1; i < orderWilayah.length; i++) {
            const childKey = orderWilayah[i];
            mapWilayah[childKey].value = mapWilayah[childKey].value.filter(
                childItem => !childItem.startsWith(prefix)
            );
        }

        pagination.value.current_page = 1;
        tarikDataUser(1);
        return;
    }

    if (chip.type === 'date') {
        datePreset.value = '';
        dateFrom.value = '';
        dateTo.value = '';
        pagination.value.current_page = 1;
        tarikDataUser(1);
    }
};

const resetSemuaFilter = () => {
    searchQuery.value = '';
    isStrictSearch.value = false;
    roleFilter.value = '';
    provinsiFilter.value = [];
    kotaFilter.value = [];
    kecamatanFilter.value = [];
    kelurahanFilter.value = [];
    datePreset.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    pagination.value.current_page = 1;
    tarikDataUser(1);
};

const applySearchKeyword = (keyword) => {
    searchQuery.value = keyword;
    showHistoryDropdown.value = false;
};

const handleSort = (kolom) => {
    ubahSort(kolom);
    pagination.value.current_page = 1;
};

const userAdded = (newUser) => {
    tarikDataUser(1);
    setNotif('User berhasil ditambahkan');
};

const userUpdate = (updatedUser) => {
    tarikDataUser(pagination.value.current_page);
    setNotif('User berhasil diperbarui');
};

const bukaModalEdit = (user) => {
    selectedUser.value = user;
    modalEditBuka.value = true;
};

const bukaModalview = (user) => {
    userToView.value = user;
    modalViewBuka.value = true;
};

onMounted(async () => {
    loadSearchHistory();
    const initialPage = readStateFromUrl();
    await ambilProfilAdmin();
    await tarikDataUser(initialPage);
    setHydrating(false);
});
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen font-sans text-[#2B2318]">

        <Navbar :user-data="currentUser || {}" :is-logging-out="isLoggingOut" @logout="handleLogout" />

        <main class="max-w-7xl mx-auto p-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold uppercase">Daftar Akun</h1>
                    <p class="text-xs text-[#6B6045] mt-1">Dashboard Admin</p>
                </div>
                <div>
                    <button v-if="centang.length === 0" @click="modalTambahBuka = true"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                        + Tambah Entri
                    </button>

                    <div v-else class="flex gap-2 animate-fade-in">
                        <button @click="modalEditUserBanyakBuka = true"
                            class="px-3 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider bg-amber-300 hover:bg-amber-400 text-black transition-colors shadow-sm">
                            Edit ({{ centang.length }})
                        </button>

                        <button @click="resetSandiBanyak"
                            class="px-3 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider bg-blue-400 hover:bg-blue-500 text-black transition-colors shadow-sm">
                            Reset Sandi ({{ centang.length }})
                        </button>

                        <button @click="hapusBanyak"
                            class="px-3 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider bg-red-400 hover:bg-red-500 text-black transition-colors shadow-sm">
                            Hapus ({{ centang.length }})
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">

                <div class="flex gap-2">
                    <div class="flex items-center border-2 border-[#2B2318] bg-[#D4C4FA] px-3 h-9 min-w-[100px]">
                        <span class="text-[10px] font-black uppercase tracking-widest mr-2 text-[#2B2318]">Admin:</span>
                        <span class="text-sm font-black text-[#2B2318] ml-auto">{{ statistikRole.admin }}</span>
                    </div>
                    <div class="flex items-center border-2 border-[#2B2318] bg-[#B4F0C3] px-3 h-9 min-w-[100px]">
                        <span class="text-[10px] font-black uppercase tracking-widest mr-2 text-[#2B2318]">User:</span>
                        <span class="text-sm font-black text-[#2B2318] ml-auto">{{ statistikRole.user }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    <select v-model="roleFilter" @change="pagination.current_page = 1"
                        class="w-36 px-4 h-9 border-2 border-[#2B2318] text-xs font-bold uppercase bg-white cursor-pointer">
                        <option value="">SEMUA ROLE</option>
                        <option value="admin">HANYA ADMIN</option>
                        <option value="user">HANYA USER</option>
                    </select>

                    <ModalFilterDropdown v-model:provinsi="provinsiFilter" v-model:kota="kotaFilter"
                        v-model:kecamatan="kecamatanFilter" v-model:kelurahan="kelurahanFilter" @apply="pagination.current_page = 1;
                        tarikDataUser(1)" />

                    <select v-model="datePreset" @change="ubahDatePreset"
                        class="w-40 px-4 h-9 border-2 border-[#2B2318] text-xs font-bold uppercase bg-white cursor-pointer">
                        <option value="">SEMUA WAKTU</option>
                        <option value="today">HARI INI</option>
                        <option value="7_days">7 HARI TERAKHIR</option>
                        <option value="30_days">30 HARI TERAKHIR</option>
                        <option value="this_month">BULAN INI</option>
                        <option value="custom">PILIH TANGGAL...</option>
                    </select>

                    <div class="relative flex gap-2 items-center">
                        <input type="text" v-model="searchQuery" @focus="showHistoryDropdown = true"
                            @blur="closeHistoryWithDelay" placeholder="CARI NAMA, EMAIL..."
                            class="w-64 px-4 h-9 border-2 border-[#2B2318] text-xs font-bold tracking-wider bg-white focus:outline-none focus:bg-[#EDE0BC] transition-colors" />
                        <button v-if="searchQuery" @click="searchQuery = ''"
                            class="px-4 h-9 border-2 border-[#2B2318] bg-[#FF4747] hover:bg-red-500 text-black text-xs font-black transition-colors shadow-sm"
                            title="Hapus Pencarian">
                            X
                        </button>

                        <div v-if="showHistoryDropdown && searchHistory.length > 0"
                            class="absolute top-full left-0 w-64 bg-[#FBF6EA] mt-1 border-2 border-[#2B2318] shadow-md z-30">
                            <div
                                class="px-3 py-1.5 text-[12px] uppercase text-white tracking-wider bg-[#6B6045] border-b border-[#2B2318]/20">
                                Pencarian Terakhir
                            </div>
                            <div v-for="item in searchHistory" :key="item"
                                class="flex items-center justify-between px-3 py-1.5 text-xs hover:bg-[#EDE0BC] cursor-pointer">
                                <button type="button" @mousedown.prevent="applySearchKeyword(item)"
                                    class="text-left flex-1 font-semibold truncate">
                                    {{ item }}
                                </button>
                                <button type="button" @mousedown.prevent="removeHistoryItem(item)"
                                    class="ml-2 text-[#6B6045] hover:text-red-500 font-bold" title="Hapus riwayat">
                                    X
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div v-if="pesanSistem.teks"
                :class="['mb-6 p-3 border-2 border-[#2B2318] text-sm font-bold text-center', pesanSistem.tipe === 'error' ? 'bg-red-200 text-red-800' : 'bg-[#FBF6EA] text-green-800']">
                {{ pesanSistem.teks }}
            </div>

            <div v-if="datePreset === 'custom'"
                class="mb-4 flex flex-wrap items-center justify-end gap-2 p-3 border-2 border-[#2B2318] bg-[#FBF6EA]">
                <span class="text-[10px] font-black uppercase tracking-wider mr-1 text-[#6B6045]">
                    Rentang Join :
                </span>
                <input type="date" v-model="dateFrom" :max="dateTo || undefined"
                    class="px-3 h-9 border-2 border-[#2B2318] font-bold text-xs bg-white cursor-pointer">
                <span class="text-xs font-black">-</span>
                <input type="date" v-model="dateTo" :min="dateFrom || undefined"
                    class="px-3 h-9 border-2 border-[#2B2318] font-bold text-xs bg-white cursor-pointer">
                <button type="button" @click="terapkanCustomDate" :disabled="!dateFrom && !dateTo"
                    class="px-4 h-9 border-2 border-[#2B2318] bg-[#EED148] hover:bg-[#D9BE39] disabled:opacity-40 disabled:cursor-not-allowed text-xs font-bold cursor-pointer">
                    Terapkan
                </button>
            </div>

            <AdminActiveFilters
            :search-query="debouncedSearchQuery"
            :role-filter="roleFilter"
            :provinsi-filter="provinsiFilter"
            :kota-filter="kotaFilter"
            :kecamatan-filter="kecamatanFilter"
            :kelurahan-filter="kelurahanFilter"
            :date-preset="datePreset"
            :date-from="dateFrom"
            :date-to="dateTo"
            @remove="hapusSatuFilter"
            @reset="resetSemuaFilter"
            />

            <div v-if="!isLoading && debouncedSearchQuery"
                class="mb-3 flex items-center justify-between gap-4 px-4 py-2.5 border-2 border-[#2B2318] bg-[#FBF6EA] text-xs shadow-sm">
                <div class="flex-1 min-w-0">
                    <div v-if="isTypoFallback">
                        Tidak ada hasil persis untuk <strong>"{{ debouncedSearchQuery }}"</strong>
                        <span class="text-[#6B6045]">(menampilkan {{ pagination.total }} hasil terdekat)</span>
                    </div>
                    <div v-else>
                        <span class="font-bold">Ditemukan {{ pagination.total }} hasil</span>
                        <span> untuk <strong>"{{ debouncedSearchQuery }}"</strong></span>
                    </div>

                    <div v-if="isTypoFallback && suggestedSearch" class="mt-1 text-[#6B6045]">
                        Mungkin yang Anda maksud
                        <button type="button" @click="applySearchKeyword(suggestedSearch)"
                            class=" font-black text-[#2B2318] hover:text-amber-600 cursor-pointer">
                            "{{ suggestedSearch }}"
                        </button>?
                        <span class="mx-2 text-[#8A7F5E]">|</span>
                        <button type="button" @click="isStrictSearch = true; tarikDataUser(1)"
                            class="underline font-medium hover:text-[#2B2318] cursor-pointer">
                            Tetap cari persis "{{ debouncedSearchQuery }}"
                        </button>
                    </div>
                </div>

                <button type="button" @click="searchQuery = ''"
                    class="px-2.5 py-1 border-2 border-[#2B2318] bg-white hover:bg-red-100 text-[#2B2318] hover:text-red-600 text-[10px] font-black uppercase tracking-wider shrink-0 transition-colors cursor-pointer">
                    Reset Pencarian
                </button>
            </div>

            <UserTable :users="users" :is-loading="isLoading" :selected-users="centang"
                @update:selected="centang = $event" :current-user="currentUser" :sort-by="sortBy" :sort-dir="sortDir"
                :current-page="pagination.current_page" :per-page="pagination.per_page"
                :kategori-lokasi="kategoriLokasiAktif" :wilayah-filters="wilayahFilterAktif"
                :search-keyword="searchQuery" :is-typo-fallback="isTypoFallback" :suggested-search="suggestedSearch"
                @sort="handleSort" @edit="bukaModalEdit" @view="bukaModalview" @delete="hapusUser"
                @reset-sandi="resetSandi" />

            <AdminPagination 
            :current-page="pagination.current_page"
            :last-page="pagination.last_page"
            :total="pagination.total"
            :per-page="pagination.per_page"
            @page-change="gantiHalaman"
            @update:per-page="ubahPerPage"
            />

        </main>

        <ModalTambahUser v-if="modalTambahBuka" @close="modalTambahBuka = false" @user-added="userAdded" />

        <ModalEditUser v-if="modalEditBuka" :user="selectedUser" @close="modalEditBuka = false; selectedUser = null;"
            @user-updated="userUpdate" />

        <ModalEditUserBanyak v-if="modalEditUserBanyakBuka" :jumlah-user="centang.length"
            @close="modalEditUserBanyakBuka = false" @simpan="kirimDataBanyak" />

        <ModalViewUser v-if="modalViewBuka" :user="userToView" @close="modalViewBuka = false; userToView = null;" />

    </div>
</template>