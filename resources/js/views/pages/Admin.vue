<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import { usePagination } from '../../composables/usePagination.js';
import { useSearchAndFilter } from '../../composables/useSearchAndFilter.js';
import { useUserActions } from '../../composables/useUserActions.js';
import Navbar from '../../components/Layout/Navbar.vue';
import UserTable from '../../components/Admin/UserTable.vue';
import ModalEditUser from '../../components/Admin/ModalEditUser.vue';
import ModalTambahUser from '../../components/Admin/ModalTambahUser.vue';
import ModalEditUserBanyak from '../../components/Admin/ModalEditUserBanyak.vue';
import ModalViewUser from '../../components/Admin/ModalViewUser.vue';
import Swal from 'sweetalert2';

const router = useRouter();

const currentUser = ref(null);
const isLoading = ref(false);
const masterUsers = ref([]);
const isLoggingOut = ref(false);
const pesanSistem = ref({ teks: '', tipe: '' });
const centang = ref([]);
const modalTambahBuka = ref(false);
const modalEditBuka = ref(false);
const modalEditUserBanyakBuka = ref(false);
const modalViewBuka = ref(false);
const userToView = ref(null);
const selectedUser = ref(null);

const {
    searchQuery, kategoriFilter, nilaiFilter, isSuggestion,
    sortBy, sortDir, filteredOptions, sortedData, ubahSort
} = useSearchAndFilter(masterUsers);

const { hapusUser, resetSandi, hapusBanyak, resetSandiBanyak, kirimDataBanyak } = useUserActions(
    masterUsers,
    centang,
    () => { modalEditUserBanyakBuka.value = false },
    () => { tarikDataUser(1) },
    currentUser
)

const { pagination, dataHalamanIni: users, visiblePages } = usePagination(sortedData);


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
    })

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

const tarikDataUser = async () => {
    isLoading.value = true;
    const { ok, data } = await api.get('/admin/users');

    if (ok) {
        masterUsers.value = data?.data || [];
        pagination.value.current_page = 1;
    } else {
        setNotif(data?.message || 'Data gagal dimuat!', 'error');
    }
    isLoading.value = false;
};

const handleSort = (kolom) => {
    console.log("Tombol judul tabel diklik! Mengurutkan kolom: ", kolom);
    ubahSort(kolom);
    pagination.value.current_page = 1;
};

const handleSearch = () => {
    pagination.value.current_page = 1;
};

const userAdded = (newUser) => {
    masterUsers.value.unshift(newUser);
    setNotif('User berhasil ditambahkan');
};

const userUpdate = (updatedUser) => {
    const index = masterUsers.value.findIndex(u => u.id === updatedUser.id);
    if (index !== -1) {
        masterUsers.value[index] = updatedUser;
    }
    setNotif('User berhasil diperbarui');
};

const bukaModalEdit = (user) => {
    selectedUser.value = user;
    modalEditBuka.value = true;
};

const bukaModalview = (user) => {
    console.log("asdasdsauojd", user.name);
    userToView.value = user;
    modalViewBuka.value = true;
};

onMounted(async () => {
    await ambilProfilAdmin();
    tarikDataUser(1);
});
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen font-sans text-[#2B2318]">

        <Navbar :user-data="currentUser || {}" :is-logging-out="isLoggingOut" @logout="handleLogout" />

        <main class="max-w-6xl mx-auto p-8">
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
                        <button @click="modalEditUserBanyakBuka = true" class="px-3 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider
                        bg-amber-300 hover:bg-amber-400 text-black transition-colors shadow-sm">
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

            <div class="flex flex-wrap items-center justify-end gap-2 mb-4">
                <select v-model="kategoriFilter" @change="nilaiFilter = ''"
                    class="w-36 px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase bg-white cursor-pointer focus:bg-[#EDE0BC]">
                    <option value="">PILIH FILTER...</option>
                    <option value="provinsi">Provinsi</option>
                    <option value="kota">Kota</option>
                    <option value="kecamatan">Kecamatan</option>
                    <option value="kelurahan">Kelurahan</option>
                </select>

                <select v-model="nilaiFilter" :disabled="!kategoriFilter"
                    class="w-48 px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase bg-white cursor-pointer disabled:bg-gray-200 disabled:text-gray-400">
                    <option value="">SEMUA</option>
                    <option v-for="item in filteredOptions" :key="item" :value="item">
                        {{ item }}
                    </option>
                </select>

                <input type="text" v-model="searchQuery" @input="handleSearch" placeholder="CARI NAMA, EMAIL..."
                    class="w-64 px-4 py-2 border-2 border-[#2B2318] text-xs font-bold tracking-wider bg-white focus:outline-none focus:bg-[#EDE0BC] transition-colors" />
            </div>

            <div v-if="pesanSistem.teks"
                :class="['mb-6 p-3 border-2 border-[#2B2318] text-sm font-bold text-center', pesanSistem.tipe === 'error' ? 'bg-red-200 text-red-800' : 'bg-[#FBF6EA] text-green-800']">
                {{ pesanSistem.teks }}
            </div>

            <div v-if="isSuggestion"
                class="mb-6 p-3 border-2 border-[#D97706] bg-[#FEF3C7] text-[#92400E] text-sm font-bold text-center">
                "{{ searchQuery }}" tidak ditemukan.Menampilkan data yang mungkin Anda maksud :
            </div>

            <UserTable :users="users" :is-loading="isLoading" :selected-users="centang"
                @update:selected="centang = $event" :current-user="currentUser" :sort-by="sortBy" :sort-dir="sortDir"
                :current-page="pagination.current_page" :per-page="pagination.per_page"
                :kategori-lokasi="kategoriFilter" @sort="handleSort" @edit="bukaModalEdit" @view="bukaModalview"
                @delete="hapusUser" @reset-sandi="resetSandi" />

            <div class="mt-4 flex justify-between items-center text-sm">
                <span class="text-black font-semibold">
                    Halaman {{ pagination.current_page }} dari {{ pagination.last_page }} (Total {{ pagination.total }}
                    user)
                </span>

                <div class="flex space-x-1">
                    <button @click="pagination.current_page--" :disabled="pagination.current_page <= 1"
                        class="px-3 py-1.5 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed bg-[#FBF6EA]">
                        ←
                    </button>

                    <template v-for="page in visiblePages" :key="page">
                        <button v-if="page !== '...'" @click="pagination.current_page = page"
                            :class="['px-3 py-1.5 border-2 border-[#2B2318] text-xs font-bold transition-colors', pagination.current_page === page ? 'bg-[#2B2318] text-white' : 'bg-[#FBF6EA] hover:bg-[#EDE0BC]']">
                            {{ page }}
                        </button>
                        <span v-else class="px-2 py-1.5 text-xs font-bold text-[#8A7F5E]">...</span>
                    </template>

                    <button @click="pagination.current_page++"
                        :disabled="pagination.current_page >= pagination.last_page"
                        class="px-3 py-1.5 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed bg-[#FBF6EA]">
                        →
                    </button>
                </div>
            </div>
        </main>

        <ModalTambahUser v-if="modalTambahBuka" @close="modalTambahBuka = false" @user-added="userAdded" />

        <ModalEditUser v-if="modalEditBuka" :user="selectedUser" @close="modalEditBuka = false; selectedUser = null;"
            @user-updated="userUpdate" />

        <ModalEditUserBanyak v-if="modalEditUserBanyakBuka" :jumlah-user="centang.length"
            @close="modalEditUserBanyakBuka = false" @simpan="kirimDataBanyak" />

        <ModalViewUser v-if="modalViewBuka" :user="userToView" @close="modalViewBuka = false; userToView = null;" />

    </div>
</template>