<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const API_URL = '/api';
const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';

const token = localStorage.getItem('JWT_T');
const currentUser = ref(null);
const users = ref([]);
const isLoading = ref(false);
const isSubmitting = ref(false);

const pesanSistem = ref({ teks: '', tipe: '' });
const searchQuery = ref('');
let searchTimer = null;

const sortBy = ref('created_at');
const sortDir = ref('desc');

const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0
});

const warnaRetro = (name) => {
    const colors = [
        'bg-[#B4F0C3]', 'bg-[#D4C4FA]', 'bg-[#FCA5A5]',
        'bg-[#FCD34D]', 'bg-[#93C5FD]', 'bg-[#F9A8D4]'
    ];
    const charCode = (name || 'U').toUpperCase().charCodeAt(0);
    return colors[charCode % colors.length];
};

const setNotif = (teks, tipe = 'sukses') => {
    pesanSistem.value = { teks, tipe };
    setTimeout(() => {
        pesanSistem.value = { teks: '', tipe: '' };
    }, 3500);
};

const handleLogout = async () => {
    try {
        await fetch(`${API_URL}/logout`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
    } catch { }

    localStorage.removeItem('JWT_T');
    localStorage.removeItem('USER_ROLE');
    router.replace('/login');
};

const ambilProfilAdmin = async () => {
    try {
        const res = await fetch(`${API_URL}/profil`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (res.status === 401) {
            localStorage.removeItem('JWT_T');
            localStorage.removeItem('USER_ROLE');
            router.replace('/login');
            return;
        }

        const data = await res.json();
        currentUser.value = data.user || data;
    } catch (err) {
        console.error('Gagal memuat profil admin:', err);
    }
};

const tarikDataUser = async (page = 1) => {
    isLoading.value = true;

    try {
        const query = encodeURIComponent(searchQuery.value.trim());
        const url = `${API_URL}/admin/users?page=${page}&search=${query}&sort_by=${sortBy.value}&sort_dir=${sortDir.value}`;

        const res = await fetch(url, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        const json = await res.json();

        if (res.ok) {
            users.value = json.data.data || [];
            pagination.value = {
                current_page: json.data.current_page,
                last_page: json.data.last_page,
                total: json.data.total
            };
        } else {
            setNotif(json.message || 'Gagal memuat data user.', 'error');
        }
    } catch (err) {
        setNotif('Terjadi kesalahan koneksi ke server.', 'error');
    } finally {
        isLoading.value = false;
    }
};

const handleSearch = async () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        tarikDataUser(1);
    }, 400);
};

const ubahSort = (kolom) => {
    if (sortBy.value === kolom) {
        sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortBy.value = kolom;
        sortDir.value = 'asc';
    }
    tarikDataUser(1);
};

const gantiRole = async (user, roleBaru) => {
    if (user.id === currentUser.value?.id) {
        setNotif('Anda tidak dapat mengubah role akun Anda sendiri!', 'error');
        tarikDataUser(pagination.value.current_page);
        return;
    }
    if (!confirm(`Yakin ingin mengubah role "${user.name}" menjadi ${roleBaru.toUpperCase()}?`)) {
        tarikDataUser(pagination.value.current_page);
        return;
    }
    try {
        const res = await fetch(`${API_URL}/admin/users/${user.id}/role`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ role: roleBaru })
        });

        const data = await res.json();

        if (res.ok) {
            setNotif(data.message || 'Role berhasil diperbarui!');
            tarikDataUser(pagination.value.current_page);
        } else {
            setNotif(data.message || 'Gagal mengubah Role!', 'error');
        }
    } catch (err) {
        setNotif('Terjadi kesalahan koneksi ke server.', 'error');
        tarikDataUser(pagination.value.current_page);
    }
};

const hapusUser = async (user) => {
    if (!confirm(`Apakah anda yakin ingin menghapus akun "${user.name}" ini secara permanen?`)) return;

    try {
        const res = await fetch(`${API_URL}/admin/users/${user.id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        if (res.ok) {
            setNotif(data.message || 'User berhasil dihapus!');
            tarikDataUser(pagination.value.current_page);
        } else {
            setNotif(data.message || 'Gagal menghapus user.', 'error');
        }
    } catch (err) {
        setNotif('Terjadi error pada koneksi server.', 'error');
    }
};

const resetSandi = async (user) => {
    if (!confirm(`Reset password akun ${user.name} menjadi 'Sandibaru123'?`)) return;

    try {
        const res = await fetch(`${API_URL}/admin/users/${user.id}/password-reset`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        if (res.ok) {
            setNotif(data.message || 'Password berhasil direset ke default!');
        } else {
            setNotif(data.message || 'Gagal mereset password.', 'error');
        }
    } catch (err) {
        setNotif('Terjadi error pada koneksi server.', 'error');
    }
};

const modalTambahBuka = ref(false);
const modalEditBuka = ref(false);
const showPassword = ref(false);

const formTambah = ref({
    name: '', email: '', password: '', role: 'user',
    provinsi: '', kota: '', kecamatan: '', kelurahan: ''
});
const formEdit = ref({
    id: '', name: '', email: '',
    provinsi: '', kota: '', kecamatan: '', kelurahan: ''
});

const listProvinsi = ref([]);
const listKotaTambah = ref([]);
const listKecamatanTambah = ref([]);
const listKelurahanTambah = ref([]);

const listKotaEdit = ref([]);
const listKecamatanEdit = ref([]);
const listKelurahanEdit = ref([]);

const tarikProvinsi = async () => {
    if (listProvinsi.value.length === 0) {
        try {
            const res = await fetch(`${API_WILAYAH}/provinces.json`);
            listProvinsi.value = await res.json();
        } catch (err) {
            setNotif('Gagal memuat data provinsi !', 'error');
        }
    }
};

const onTambahProvinsiChange = async (e) => {
    formTambah.value.kota = '';
    formTambah.value.kecamatan = '';
    formTambah.value.kelurahan = '';
    listKotaTambah.value = []; listKecamatanTambah.value = []; listKelurahanTambah.value = [];

    const idProv = e.target.options[e.target.selectedIndex].dataset.id;
    if (idProv) {
        const res = await fetch(`${API_WILAYAH}/regencies/${idProv}.json`);
        listKotaTambah.value = await res.json();
    }
};

const onTambahKotaChange = async (e) => {
    formTambah.value.kecamatan = '';
    formTambah.value.kelurahan = '';
    listKecamatanTambah.value = []; listKelurahanTambah.value = [];

    const idKota = e.target.options[e.target.selectedIndex].dataset.id;
    if (idKota) {
        const res = await fetch(`${API_WILAYAH}/districts/${idKota}.json`);
        listKecamatanTambah.value = await res.json();
    }
};

const onTambahKecamatanChange = async (e) => {
    formTambah.value.kelurahan = '';
    listKelurahanTambah.value = [];

    const idKec = e.target.options[e.target.selectedIndex].dataset?.id;
    if (idKec) {
        const res = await fetch(`${API_WILAYAH}/villages/${idKec}.json`);
        listKelurahanTambah.value = await res.json();
    }
};

const onEditProvinsiChange = async (e) => {
    formEdit.value.kota = '';
    formEdit.value.kecamatan = '';
    formEdit.value.kelurahan = '';
    listKotaEdit.value = []; listKecamatanEdit.value = []; listKelurahanEdit.value = [];

    const idProv = e.target.options[e.target.selectedIndex]?.dataset?.id;
    if (idProv) {
        const res = await fetch(`${API_WILAYAH}/regencies/${idProv}.json`);
        listKotaEdit.value = await res.json();
    }
};

const onEditKotaChange = async (e) => {
    formEdit.value.kecamatan = '';
    formEdit.value.kelurahan = '';
    listKecamatanEdit.value = []; listKelurahanEdit.value = [];

    const idKota = e.target.options[e.target.selectedIndex]?.dataset?.id;
    if (idKota) {
        const res = await fetch(`${API_WILAYAH}/districts/${idKota}.json`);
        listKecamatanEdit.value = await res.json();
    }
}

const onEditKecamatanChange = async (e) => {
    formEdit.value.kelurahan = '';
    listKecamatanEdit.value = [];

    const idKec = e.target.options[e.target.selectedIndex]?.dataset?.id;
    if (idKec) {
        const res = await fetch(`${API_WILAYAH}/villages/${idKec}.json`);
        listKelurahanEdit.value = await res.json();
    }
}

const bukaModalTambah = async () => {
    formTambah.value = { name: '', email: '', password: '', role: 'user', provinsi: '', kota: '', kecamatan: '', kelurahan: '' };
    listKotaTambah.value = []; listKecamatanTambah.value = []; listKelurahanTambah.value = [];
    showPassword.value = false;
    modalTambahBuka.value = true;
    await tarikProvinsi();
};

const bukaModalEdit = async (user) => {
    formEdit.value = {
        id: user.id,
        name: user.name,
        email: user.email,
        provinsi: user.provinsi || '', kota: user.kota || '', kecamatan: user.kecamatan || '', kelurahan: user.kelurahan || ''
    };

    listKotaEdit.value = []; listKecamatanEdit.value = []; listKelurahanEdit.value = [];
    modalEditBuka.value = true;

    await tarikProvinsi();

    if (user.provinsi) {
        const provId = listProvinsi.value.find(p => p.name === user.provinsi)?.id;
        if (provId) {
            const resKota = await fetch(`${API_WILAYAH}/regencies/${provId}.json`);
            listKotaEdit.value = await resKota.json();

            if (user.kota) {
                const kotaId = listKotaEdit.value.find(k => k.name === user.kota)?.id;
                if (kotaId) {
                    const resKec = await fetch(`${API_WILAYAH}/districts/${kotaId}.json`);
                    listKecamatanEdit.value = await resKec.json();

                    if (user.kecamatan) {
                        const kecId = listKecamatanEdit.value.find(kc => kc.name === user.kecamatan)?.id;
                        if (kecId) {
                            const resKel = await fetch(`${API_WILAYAH}/villages/${kecId}.json`);
                            listKelurahanEdit.value = await resKel.json();
                        }
                    }
                }
            }
        }
    }
};

const simpanUserBaru = async () => {
    if (!formTambah.value.name || !formTambah.value.email || !formTambah.value.password) {
        setNotif('Nama, Email, dan Password wajib diisi!', 'error');
        return;
    }

    isSubmitting.value = true;

    try {
        const res = await fetch(`${API_URL}/admin/users`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(formTambah.value)
        });
        const data = await res.json();

        if (res.ok) {
            setNotif(data.message || 'User berhasil ditambahkan!');
            modalTambahBuka.value = false;
            tarikDataUser(pagination.value.current_page);
        } else {
            const errDetail = data.errors ? Object.values(data.errors).flat().join(', ') : data.message;
            setNotif(data.message || 'Gagal menyimpan user', 'error');
        }
    } catch (err) {
        setNotif('Terjadi kesalahan koneksi ke server.', 'error');
    } finally {
        isSubmitting.value = false;
    }
};

const updateUser = async () => {
    if (!formEdit.value.name || !formEdit.value.email) {
        setNotif('Nama dan Email wajib diisi!', 'error');
        return;
    }
    isSubmitting.value = true;
    try {
        const res = await fetch(`${API_URL}/admin/users/${formEdit.value.id}`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(formEdit.value)
        });
        const data = await res.json();

        if (res.ok) {
            setNotif(data.message || 'Data user berhasil diperbarui!');
            modalEditBuka.value = false;
            tarikDataUser(pagination.value.current_page);
        } else {
            const errDetail = data.errors ? Object.values(data.errors).flat().join(', ') : data.message;
            setNotif(errDetail || 'Gagal memperbarui user', 'error');
        }
    } catch (err) {
        setNotif('Terjadi kesalahan pada koneksi server', 'error');
    } finally {
        isSubmitting.value = false;
    }
}

onMounted(async () => {
    await ambilProfilAdmin();
    tarikDataUser(1);
});
</script>
<template>
    <div class="bg-[#E6E1D6] min-h-screen font-sans text-[#2B2318]">

        <header
            class="flex items-center justify-between bg-[#FBF8F2] px-6 py-4 shadow-sm mb-8 sticky top-0 z-40 border-b-2 border-[#2B2318]">
            <div class="flex items-center space-x-3">
                <div
                    :class="['w-12 h-12 rounded-full border-2 border-[#2B2318] flex items-center justify-center overflow-hidden shadow font-bold text-black', warnaRetro(currentUser?.name)]">
                    <img v-if="currentUser?.foto" :src="`http://127.0.0.1:8000/storage/${currentUser.foto}`"
                        alt="Foto Profil" class="w-full h-full object-cover">
                    <span v-else class="text-sm uppercase">{{ currentUser?.name?.charAt(0) || 'A' }}</span>
                </div>
                <span class="text-gray-800 font-mono text-base font-bold">Halo, {{ currentUser?.name || 'Admin'
                    }}!</span>
            </div>

            <div class="flex items-center gap-2">
                <router-link to="/admin"
                    class="px-4 py-2 text-black font-semibold text-lg font-mono hover:text-gray-700 hover:underline">
                    Tabel Akun
                </router-link>
                <router-link to="/profile"
                    class="px-4 py-2 text-black font-semibold text-lg font-mono hover:text-gray-700 hover:underline">
                    Profil
                </router-link>
            </div>

            <div class="flex gap-4">
                <button @click="handleLogout"
                    class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                    Keluar
                </button>
            </div>

        </header>

        <main class="max-w-6xl mx-auto p-8">

            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold uppercase">Daftar Akun</h1>
                    <p class="text-xs text-[#6B6045] mt-1">Dashboard Admin</p>
                </div>
                <div class="flex gap-2">
                    <input type="text" v-model="searchQuery" @input="handleSearch"
                        placeholder="CARI NAMA, EMAIL, KOTA..."
                        class="w-64 px-4 py-2 border-2 border-[#2B2318] text-xs font-bold  tracking-wider bg-white focus:outline-none focus:bg-[#EDE0BC] transition-colors" />
                    <button @click="bukaModalTambah"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                        + Tambah Entri
                    </button>
                </div>
            </div>

            <div v-if="pesanSistem.teks"
                :class="['mb-6 p-3 border-2 border-[#2B2318] text-sm font-bold text-center', pesanSistem.tipe === 'error' ? 'bg-red-200 text-red-800' : 'bg-[#FBF6EA] text-green-800']">
                {{ pesanSistem.teks }}
            </div>

            <div class="border-2 border-[#2B2318] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-[#2B2318] text-[10px] uppercase tracking-widest bg-[#FBF6EA]">
                                <th @click="ubahSort('name')"
                                    class="p-3 border-r border-[#DED2AE] font-bold cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                                    User <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'name' ? (sortDir === 'asc' ?
                                        '↑' : '↓') : '' }}</span>
                                </th>
                                <th @click="ubahSort('email')"
                                    class="p-3 border-r border-[#DED2AE] font-bold cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                                    Email <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'email' ? (sortDir === 'asc' ?
                                        '↑' : '↓') : '' }}</span>
                                </th>
                                <th @click="ubahSort('role')"
                                    class="p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                                    Role <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'role' ? (sortDir === 'asc' ?
                                        '↑' : '↓') : '' }}</span>
                                </th>
                                <th @click="ubahSort('kota')"
                                    class="p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                                    Kota Domisili <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'kota' ? (sortDir ===
                                        'asc' ? '↑' : '↓') : '' }}</span>
                                </th>
                                <th class="p-3 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DED2AE]">
                            <tr v-if="isLoading">
                                <td colspan="5"
                                    class="text-center p-10 text-[#8A7F5E] font-bold text-xs uppercase tracking-widest animate-pulse">
                                    Memuat data ...
                                </td>
                            </tr>

                            <tr v-else-if="users.length === 0">
                                <td colspan="5"
                                    class="text-center p-10 text-gray-500 font-bold text-xs uppercase tracking-widest">
                                    Tidak ada data user ditemukan.
                                </td>
                            </tr>

                            <tr v-else v-for="u in users" :key="u.id" class="hover:bg-[#EDE0BC] transition-colors">
                                <td class="p-4 flex items-center space-x-3 border-r border-[#DED2AE]">
                                    <img v-if="u.foto" :src="`http://127.0.0.1:8000/storage/${u.foto}`"
                                        class="w-10 h-10 rounded-full border-2 border-[#2B2318] object-cover shadow-sm bg-white" />
                                    <div v-else
                                        :class="['w-10 h-10 rounded-full border-2 border-[#2B2318] text-black flex items-center justify-center font-bold shadow-sm', warnaRetro(u.name)]">
                                        {{ u.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <span class="font-bold text-gray-800">{{ u.name }}</span>
                                </td>
                                <td class="p-4 text-black font-medium border-r border-[#DED2AE]">{{ u.email }}</td>
                                <td class="p-4 text-center border-r border-[#DED2AE]">
                                    <select :value="u.role" :disabled="u.id === currentUser?.id"
                                        @change="gantiRole(u, $event.target.value)" :class="[
                                            'border-2 border-[#2B2318] px-2 py-1 text-xs font-bold uppercase outline-none',
                                            u.role === 'admin' ? 'bg-[#D4C4FA]' : 'bg-[#B4F0C3]',
                                            u.id === currentUser?.id ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'
                                        ]">
                                        <option value="user">USER</option>
                                        <option value="admin">ADMIN</option>
                                    </select>
                                </td>
                                <td class="p-4 text-black border-r border-[#DED2AE] uppercase text-xs font-bold">{{
                                    u.kota || '-' }}</td>
                                <td class="p-4 text-center">
                                    <template v-if="u.role === 'admin'">
                                        <span class="text-xs text-gray-500 italic font-bold">
                                            {{ u.id === currentUser?.id ? 'Ini Anda' : 'Sesama Admin' }}
                                        </span>
                                    </template>

                                    <template v-else>
                                        <button @click="bukaModalEdit(u)"
                                            class="border-2 border-[#2B2318] bg-amber-300 hover:bg-amber-400 text-black px-2 py-1 text-xs font-bold uppercase transition">
                                            Edit
                                        </button>
                                        <button @click="hapusUser(u)"
                                            class="border-2 border-[#2B2318] bg-red-400 hover:bg-red-500 text-black px-2 py-1 text-xs font-bold uppercase transition ml-1">
                                            Hapus
                                        </button>
                                        <button @click="resetSandi(u)"
                                            class="border-2 border-[#2B2318] bg-blue-400 hover:bg-blue-500 text-black px-2 py-1 text-xs font-bold uppercase transition ml-1">
                                            Reset Sandi
                                        </button>
                                    </template>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 flex justify-between items-center text-sm">
                <span class="text-black font-semibold">
                    Halaman {{ pagination.current_page }} dari {{ pagination.last_page }} (Total {{ pagination.total }}
                    user)
                </span>
                <div class="flex space-x-2">
                    <button @click="tarikData(pagination.current_page - 1)" :disabled="pagination.current_page <= 1"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed bg-[#FBF6EA]">
                        ← Prev
                    </button>
                    <button @click="tarikData(pagination.current_page + 1)"
                        :disabled="pagination.current_page >= pagination.last_page"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed bg-[#FBF6EA]">
                        Next →
                    </button>
                </div>
            </div>

        </main>

        <div v-if="modalTambahBuka"
            class="fixed inset-0 bg-[#2B2318]/10 backdrop-blur-sm flex items-center justify-center p-4 z-50 transition-all">
            <div class="flex max-w-2xl w-full max-h-[90vh] shadow-2xl relative">
                <div class="bg-[#FBF6EA] border-2 border-[#2B2318] flex-1 flex flex-col min-h-0">
                    <div class="px-6 pt-5 pb-4 border-b-2 border-dashed border-[#2B2318]">
                        <p class="text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Isi data pengguna baru</p>
                        <h2 class="text-xl font-bold">Tambah User</h2>
                    </div>

                    <div class="overflow-y-auto px-6 py-5 flex-1">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                            <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E]">Data Akun
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama
                                    Lengkap</label>
                                <input type="text" v-model="formTambah.name"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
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
                                        <span class="text-xs font-bold">{{ showPassword ? '🙈' : '👁️' }}</span>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Role</label>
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
                                <select v-model="formTambah.provinsi" @change="onTambahProvinsiChange"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Provinsi -</option>
                                    <option v-for="prov in listProvinsi" :key="prov.id" :value="prov.name"
                                        :data-id="prov.id">{{
                                            prov.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota /
                                    Kabupaten</label>
                                <select v-model="formTambah.kota" @change="onTambahKotaChange"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Kota -</option>
                                    <option v-for="kota in listKotaTambah" :key="kota.id" :value="kota.name"
                                        :data-id="kota.id">
                                        {{ kota.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
                                <select v-model="formTambah.kecamatan" @change="onTambahKecamatanChange"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Kecamatan -</option>
                                    <option v-for="kec in listKecamatanTambah" :key="kec.id" :value="kec.name"
                                        :data-id="kec.id">{{ kec.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kelurahan</label>
                                <select v-model="formTambah.kelurahan"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Kelurahan -</option>
                                    <option v-for="kel in listKelurahanTambah" :key="kel.id" :value="kel.name">{{
                                        kel.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t-2 border-dashed border-[#2B2318] flex justify-end gap-3">
                        <button @click="modalTambahBuka = false"
                            class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC]">
                            Batal
                        </button>
                        <button @click="simpanUserBaru" :disabled="isSubmitting"
                            class="px-5 py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase disabled:opacity-50">
                            {{ isSubmitting ? 'Menyimpan...' : 'Simpan User' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="modalEditBuka"
            class="fixed inset-0 bg-[#2B2318]/10 backdrop-blur-sm flex items-center justify-center p-4 z-50 transition-all">
            <div class="flex max-w-2xl w-full max-h-[90vh] shadow-2xl relative">
                <div class="bg-[#FBF6EA] border-2 border-[#2B2318] flex-1 flex flex-col min-h-0">
                    <div class="px-6 pt-5 pb-4 border-b-2 border-dashed border-[#2B2318]">
                        <p class="text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Perbarui data pengguna</p>
                        <h2 class="text-xl font-bold">Edit User</h2>
                    </div>

                    <div class="overflow-y-auto px-6 py-5 flex-1">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                            <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E]">Data Akun
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama
                                    Lengkap</label>
                                <input type="text" v-model="formEdit.name"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
                                <input type="email" v-model="formEdit.email"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                            </div>

                            <div
                                class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] pt-3 mt-1 border-t border-dashed border-[#C9BFA0]">
                                Alamat Domisili</div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
                                <select v-model="formEdit.provinsi" @change="onEditProvinsiChange"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Provinsi -</option>
                                    <option v-for="prov in listProvinsi" :key="prov.id" :value="prov.name"
                                        :data-id="prov.id">{{
                                            prov.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota /
                                    Kabupaten</label>
                                <select v-model="formEdit.kota" @change="onEditKotaChange"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Kota -</option>
                                    <option v-for="kota in listKotaEdit" :key="kota.id" :value="kota.name"
                                        :data-id="kota.id">{{
                                            kota.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
                                <select v-model="formEdit.kecamatan" @change="onEditKecamatanChange"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Kecamatan -</option>
                                    <option v-for="kec in listKecamatanEdit" :key="kec.id" :value="kec.name"
                                        :data-id="kec.id">
                                        {{ kec.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kelurahan</label>
                                <select v-model="formEdit.kelurahan"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                    <option value="">- Pilih Kelurahan -</option>
                                    <option v-for="kel in listKelurahanEdit" :key="kel.id" :value="kel.name">{{ kel.name
                                        }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t-2 border-dashed border-[#2B2318] flex justify-end gap-3">
                        <button @click="modalEditBuka = false"
                            class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase hover:bg-[#EDE0BC]">
                            Batal
                        </button>
                        <button @click="updateUser" :disabled="isSubmitting"
                            class="px-5 py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase disabled:opacity-50">
                            {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>