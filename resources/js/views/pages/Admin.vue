<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import Navbar from '../../components/Layout/Navbar.vue';
import UserTable from '../../components/Admin/UserTable.vue';
import ModalEditUser from '../../components/Admin/ModalEditUser.vue';
import ModalTambahUser from '../../components/Admin/ModalTambahUser.vue';
import Swal from 'sweetalert2';

const router = useRouter();

const currentUser = ref(null);
const users = ref([]);
const isLoading = ref(false);
const isLoggingOut = ref(false);

const pesanSistem = ref({ teks: '', tipe: '' });
const searchQuery = ref('');
let searchTimer = null;

const sortBy = ref('created_at');
const sortDir = ref('desc');

const pagination = ref({ current_page: 1, last_page: 1, total: 0, per_page: 10 });

const modalTambahBuka = ref(false);
const modalEditBuka = ref(false);
const selectedUser = ref(null);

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

const tarikDataUser = async (page = 1) => {
    isLoading.value = true;
    const query = encodeURIComponent(searchQuery.value.trim());
    const endpoint = `/admin/users?page=${page}&search=${query}&sort_by=${sortBy.value}&sort_dir=${sortDir.value}`;

    const { ok, data } = await api.get(endpoint);
    if (ok) {
        users.value = data?.data?.data || data?.data || [];
        pagination.value = {
            current_page: data?.data?.current_page || 1,
            last_page: data?.data?.last_page || 1,
            total: data?.data?.total || 0,
            per_page: data?.data?.per_page || 10
        };
    } else {
        setNotif(data?.message || 'Gagal memuat data user.', 'error');
    }
    isLoading.value = false;
};

const visiblePages = computed(() => {
    const pages = [];
    const current = pagination.value.current_page;
    const last = pagination.value.last_page;

    if (last <= 5) {
        for (let i = 1; i <= last; i++) pages.push(i);
    } else {
        if (current <= 3) {
            pages.push(1, 2, 3, 4, '...', last);
        } else if (current <= last - 2) {
            pages.push(1, '...', last - 3, last - 2, last - 1, last);
        } else {
            pages.push(1, '...', current - 1, current, current + 1, '...', last);
        }
    }
    return pages;
});

const handleSearch = () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { tarikDataUser(1); }, 400);
};

const ubahSort = (kolom) => {
    if (sortBy.value === kolom) {
        if (sortDir.value === 'asc') {
            sortDir.value = 'desc';
        } else {
            sortBy.value = 'created_at';
            sortDir.value = 'desc';
        }
    } else {
        sortBy.value = kolom;
        sortDir.value = 'asc';
    }
    
    tarikDataUser(1);
};

const hapusUser = async (user) => {

    const result = await Swal.fire({
        title: 'Yakin mau dihapus?',
        text: `Akun "${user.name}" akan terhapus secara permanen!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#FF4747',
        cancelButtonColor: '#171A33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#FBF8F2',
        color: '#1F2937'
    });

    if (!result.isConfirmed) return;

    const { ok, data } = await api.delete(`/admin/users/${user.id}`);

    if (ok) {
        Swal.fire({
            title: 'Berhasil!',
            text: data.message || 'User berhasil dihapus!',
            icon: 'success',
            background: '#FBF8F2',
            color: '#1F2937',
            timer: 2000,
            showConfirmButton: false
        });
    } else {
        Swal.fire({
            title: 'Gagal!',
            text: data.message || 'Gagal menghapus user.',
            icon: 'error',
            background: '#FBF8F2',
            color: '#1F2937'
        });
    }
    tarikDataUser(pagination.value.current_page);
};

const resetSandi = async (user) => {

    const result = await Swal.fire({
        title: 'Reset Sandi?',
        text: `Yakin mereset Sandi user "${user.name}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#FF4747',
        cancelButtonColor: '#171A33',
        confirmButtonText: 'Ya, Reset!',
        cancelButtonText: 'Batal',
        background: '#FBF8F2',
        color: '#1F2937'
    });

    if (!result.isConfirmed) return;

    const { ok, data } = await api.put(`/admin/users/${user.id}/password-reset`, {});

    if (ok) {
        Swal.fire({
            title: 'Berhasil!',
            text: data.message || 'Sandi user direset menjadi "Sandibaru123!".',
            icon: 'success',
            background: '#FBF8F2',
            color: '#1F2937',
            timer: 2000,
            showConfirmButton: false
        });
    } else {
        Swal.fire({
            title: 'Gagal!',
            text: data.message || 'Gagal mereset sandi user.',
            icon: 'error',
            background: '#FBF8F2',
            color: '#1F2937'
        });
    }
};

const bukaModalEdit = (user) => {
    selectedUser.value = user;
    modalEditBuka.value = true;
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
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold uppercase">Daftar Akun</h1>
                    <p class="text-xs text-[#6B6045] mt-1">Dashboard Admin</p>
                </div>
                <div class="flex gap-2">
                    <input type="text" v-model="searchQuery" @input="handleSearch"
                        placeholder="CARI NAMA, EMAIL, KOTA..."
                        class="w-64 px-4 py-2 border-2 border-[#2B2318] text-xs font-bold tracking-wider bg-white focus:outline-none focus:bg-[#EDE0BC] transition-colors" />
                    <button @click="modalTambahBuka = true"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                        + Tambah Entri
                    </button>
                </div>
            </div>

            <div v-if="pesanSistem.teks"
                :class="['mb-6 p-3 border-2 border-[#2B2318] text-sm font-bold text-center', pesanSistem.tipe === 'error' ? 'bg-red-200 text-red-800' : 'bg-[#FBF6EA] text-green-800']">
                {{ pesanSistem.teks }}
            </div>

            <UserTable :users="users" :is-loading="isLoading" :current-user="currentUser" :sort-by="sortBy"
                :sort-dir="sortDir" :current-page="pagination.current_page" :per-page="pagination.per_page"
                @sort="ubahSort" @edit="bukaModalEdit" @delete="hapusUser" @reset-sandi="resetSandi" />

            <div class="mt-4 flex justify-between items-center text-sm">
                <span class="text-black font-semibold">
                    Halaman {{ pagination.current_page }} dari {{ pagination.last_page }} (Total {{ pagination.total }}
                    user)
                </span>

                <div class="flex space-x-1">
                    <button @click="tarikDataUser(pagination.current_page - 1)" :disabled="pagination.current_page <= 1"
                        class="px-3 py-1.5 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed bg-[#FBF6EA]">
                        ←
                    </button>

                    <template v-for="page in visiblePages" :key="page">
                        <button v-if="page !== '...'" @click="tarikDataUser(page)"
                            :class="['px-3 py-1.5 border-2 border-[#2B2318] text-xs font-bold transition-colors', pagination.current_page === page ? 'bg-[#2B2318] text-white' : 'bg-[#FBF6EA] hover:bg-[#EDE0BC]']">
                            {{ page }}
                        </button>
                        <span v-else class="px-2 py-1.5 text-xs font-bold text-[#8A7F5E]">...</span>
                    </template>

                    <button @click="tarikDataUser(pagination.current_page + 1)"
                        :disabled="pagination.current_page >= pagination.last_page"
                        class="px-3 py-1.5 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed bg-[#FBF6EA]">
                        →
                    </button>
                </div>
            </div>
        </main>

        <ModalTambahUser v-if="modalTambahBuka" @close="modalTambahBuka = false"
            @user-added="(msg) => { setNotif(msg); tarikDataUser(1); }" />

        <ModalEditUser v-if="modalEditBuka" :user="selectedUser" @close="modalEditBuka = false; selectedUser = null;"
            @user-updated="(msg) => { setNotif(msg); tarikDataUser(pagination.current_page); }" />

    </div>
</template>