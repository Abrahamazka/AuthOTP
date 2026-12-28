<script setup>
import { computed } from 'vue';

const props = defineProps({
    users: { type: Array, required: true },
    isLoading: { type: Boolean, default: false },
    currentUser: { type: Object, default: null },
    sortBy: { type: String, default: 'created_at' },
    sortDir: { type: String, default: 'desc' },
    currentPage: { type: Number, default: 1 },
    perPage: { type: Number, default: 10 },
    selectedUsers: { type: Array, default: () => [] },
    searchKeyword: { type: String, default: '' },
    isTypoFallback: { type: Boolean, default: false },
    suggestedSearch: { type: String, default: '' },
    kategoriLokasi: { type: String, default: '' },
    wilayahFilters: {
        type: Object,
        default: () => ({ provinsi: [], kota: [], kecamatan: [], kelurahan: [] })
    },
});

const emit = defineEmits(['sort', 'change-role', 'view', 'edit', 'delete', 'reset-sandi', 'update:selected']);

const selectableUsers = computed(() => {
    return props.users.filter(u => u.id !== props.currentUser?.id);
});

const isAllSelected = computed(() => {
    if (selectableUsers.value.length === 0) return false;
    return selectableUsers.value.every(u => props.selectedUsers.includes(u.id));
});

const toggleSelectAll = () => {
    let updatedSelection = [...props.selectedUsers || []];

    if (isAllSelected.value) {
        selectableUsers.value.forEach(u => {
            updatedSelection = updatedSelection.filter(id => id !== u.id);
        });
    } else {
        selectableUsers.value.forEach(u => {
            if (!updatedSelection.includes(u.id)) updatedSelection.push(u.id);
        });
    }
    emit('update:selected', updatedSelection);
};

const toggleSelect = (userId) => {
    let updatedSelection = [...props.selectedUsers || []];
    if (updatedSelection.includes(userId)) {
        updatedSelection = updatedSelection.filter(id => id !== userId);
    } else {
        updatedSelection.push(userId);
    }
    emit('update:selected', updatedSelection);
};

const warnaRetro = (name) => {
    const colors = ['bg-[#B4F0C3]', 'bg-[#D4C4FA]', 'bg-[#FCA5A5]', 'bg-[#FCD34D]', 'bg-[#93C5FD]', 'bg-[#F9A8D4]'];
    const charCode = (name || 'U').toUpperCase().charCodeAt(0);
    return colors[charCode % colors.length];
};

const levelWilayahAktif = computed(() => {
    const wf = props.wilayahFilters || {};
    const aktif = [];
    if (wf.provinsi?.length > 0) aktif.push('provinsi');
    if (wf.kota?.length > 0) aktif.push('kota');
    if (wf.kecamatan?.length > 0) aktif.push('kecamatan');
    if (wf.kelurahan?.length > 0) aktif.push('kelurahan');
    return aktif;
});

const kolomLokasi = computed(() => {
    if (levelWilayahAktif.value.length > 1) return 'WILAYAH';
    if (levelWilayahAktif.value.length === 1) {
        return levelWilayahAktif.value[0].toUpperCase();
    }
    if (props.kategoriLokasi === 'provinsi') return 'PROVINSI';
    if (props.kategoriLokasi === 'kecamatan') return 'KECAMATAN';
    if (props.kategoriLokasi === 'kelurahan') return 'KELURAHAN';
    return 'KOTA';
});

const sortKolomLokasi = computed(() => {
    if (levelWilayahAktif.value.length === 1) {
        return levelWilayahAktif.value[0];
    }
    return props.kategoriLokasi || 'kota';
});

const getTampilanWilayah = (user) => {
    const wf = props.wilayahFilters || {};
    const normalize = (val) => String(val || '').trim().toUpperCase();

    const hierarki = [
        { key: 'kelurahan', parts: [user.provinsi, user.kota, user.kecamatan, user.kelurahan] },
        { key: 'kecamatan', parts: [user.provinsi, user.kota, user.kecamatan] },
        { key: 'kota', parts: [user.provinsi, user.kota] },
        { key: 'provinsi', parts: [user.provinsi] }
    ];

    for (const level of hierarki) {
        const daftarFilter = wf[level.key] || [];
        if (daftarFilter.length === 0) continue;
        if (level.parts.some(p => !p)) continue;

        const userPath = level.parts.map(normalize).join('|');
        const cocok = daftarFilter.some(f => normalize(f) === userPath);

        if (cocok) {
            return {
                utama: level.parts[level.parts.length - 1],
                induk: level.parts.length > 1 ? level.parts[level.parts.length - 2] : ''
            };
        }
    }

    const fallbackLevel = props.kategoriLokasi || 'kota';
    if (fallbackLevel === 'kelurahan') {
        return { utama: user.kelurahan || '-', induk: user.kecamatan || '' };
    } if (fallbackLevel === 'kecamatan') {
        return { utama: user.kecamatan || '-', induk: user.kota || '' };
    } if (fallbackLevel === 'provinsi') {
        return { utama: user.provinsi || '-', induk: '' };
    }
    return { utama: user.kota || '-', induk: user.provinsi || '' };
};

const usersDenganWilayah = computed(() => {
    return props.users.map(u => ({
        ...u,
        tampilanWilayah: getTampilanWilayah(u)
    }));
});


const activeHighLightKeyword = computed(() => {
    if (props.isTypoFallback && props.suggestedSearch) {
        return props.suggestedSearch;
    }
    return props.searchKeyword;
});

const highlightText = (text, search) => {
    if (!search) return text;
    if (text === null || text === undefined) return '';

    const textStr = String(text);
    const kataKunci = search.trim().split(/\s+/).filter(k => k.length > 0);
    if (kataKunci.length === 0) return textStr;

    const regexSafe = kataKunci.map(k => k.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|');
    const kacamataPencari = new RegExp(`(${regexSafe})`, 'gi');

    return textStr.replace(kacamataPencari, '<mark class="bg-yellow-300 text-black px-0.5 rounded-sm">$1</mark>');
};

const formatTanggal = (tanggal) => {
    if (!tanggal) return '-';
    const date = new Date(tanggal);
    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    }).format(date);
};

const formatJam = (tanggal) => {
    if (!tanggal) return '-';
    const date = new Date(tanggal);
    return new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
};
</script>

<template>
    <div class="border-2 border-[#2B2318] bg-white shadow-sm">
        <div class="overflow-x-auto max-h-[65vh] custom-scrollbar">
            <table class="w-full min-w-[1180px] text-left border-collapse text-sm table-fixed">
                <thead class="sticky top-0 z-10 bg-[#FBF6EA] shadow-[0_2px_0_#2B2318]">
                    <tr class="text-[10px] uppercase tracking-widest">
                        <th class="w-[4%] p-3 border-r border-[#DED2AE] font-bold text-center">
                            <input type="checkbox" :checked="isAllSelected" @change="toggleSelectAll"
                                class="w-4 h-4 cursor-pointer accent-[#2B2318]">
                        </th>

                        <th class="w-[4%] p-3 border-r border-[#DED2AE] font-bold text-center">NO</th>

                        <th @click="$emit('sort', 'name')"
                            class="w-[17%] p-3 border-r border-[#DED2AE] font-bold cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            User <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'name' ? (sortDir === 'asc' ? '↑' :
                                '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'email')"
                            class="w-[17%] p-3 border-r border-[#DED2AE] font-bold cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            Email <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'email' ? (sortDir === 'asc' ? '↑' :
                                '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'role')"
                            class="w-[8%] p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            Role <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'role' ? (sortDir === 'asc' ? '↑' :
                                '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', sortKolomLokasi)"
                            class="w-[11%] p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            {{ kolomLokasi }} Domisili <span class="ml-1 text-[#8A7F5E]">{{ sortBy === sortKolomLokasi ?
                                (sortDir
                                    === 'asc' ? '↑' : '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'created_at')"
                            class="w-[10%] p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            Tgl Join <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'created_at' ? (sortDir === 'asc' ?
                                '↑' : '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'email_verified_at')"
                            class="w-[11%] p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-color">
                            Verifikasi <span class="mt-1 text-[#8A7FSE]">{{ sortBy === 'email_verified_at' ? (sortDir
                                === 'asc' ? '↑' : '↑') : '' }}</span>
                        </th>

                        <th class="w-[18%] p-3 font-bold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DED2AE]">

                    <tr v-if="isLoading">
                        <td colspan="9"
                            class="text-center p-10 text-[#8A7F5E] font-bold text-xs uppercase tracking-widest animate-pulse">
                            Memuat data ...
                        </td>
                    </tr>

                    <tr v-else-if="users.length === 0">
                        <td colspan="9"
                            class="text-center p-10 text-[#8A7F5E] font-bold text-xs uppercase tracking-widest bg-[#FBF6EA]">
                            <div v-if="searchKeyword" class="flex flex-col items-center justify-center gap-1">
                                <span>PENCARIAN UNTUK <span class="text-[#FF4747] font-black">"{{ searchKeyword
                                        }}"</span> TIDAK DITEMUKAN.</span>
                                <span class="text-[10px] text-gray-500 mt-2">Coba hapus pencarian atau cari nama
                                    lain.</span>
                            </div>
                            <span v-else>TIDAK ADA DATA USER DITEMUKAN.</span>
                        </td>
                    </tr>

                    <tr v-else v-for="(u, index) in usersDenganWilayah" :key="u.id" class="hover:bg-[#EDE0BC] transition-colors">

                        <td class="p-4 text-center border-r border-[#DED2AE]">
                            <input v-if="u.id !== currentUser?.id" type="checkbox"
                                :checked="selectedUsers.includes(u.id)" @change="toggleSelect(u.id)"
                                class="w-5 h-5 cursor-pointer accent-[#2B2318]">
                            <span v-else class="text-[#8A7F5E] font-black block select-none">-</span>
                        </td>

                        <td class="p-4 text-center font-bold text-[#2B2318] border-r border-[#DED2AE]">
                            {{ (currentPage - 1) * perPage + index + 1 }}
                        </td>

                        <td class="p-4 flex items-center space-x-3 border-r border-[#DED2AE] overflow-hidden">
                            <img v-if="u.foto" :src="`http://127.0.0.1:8000/storage/${u.foto}`"
                                class="w-10 h-10 rounded-full border-2 border-[#2B2318] object-cover shadow-sm bg-white shrink-0" />
                            <div v-else
                                :class="['w-10 h-10 rounded-full border-2 border-[#2B2318] text-black flex items-center justify-center font-bold shadow-sm shrink-0', warnaRetro(u.name)]">
                                {{ u.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-bold text-gray-800 whitespace-nowrap overflow-hidden text-ellipsis"
                                    v-html="highlightText(u.name, activeHighLightKeyword)"></span>
                                <span v-if="isTypoFallback"
                                    class="mt-1 w-fit px-1.5 py-0.5 text-[9px] font-black uppercase tracking-wider bg-[#FCD34D] text-[#2B2318] border border-[#2B2318]">
                                    RELEVAN
                                </span>
                            </div>
                        </td>

                        <td class="p-4 text-black font-medium border-r border-[#DED2AE] truncate" :title="u.email"
                            v-html="highlightText(u.email, activeHighLightKeyword)">
                        </td>

                        <td class="p-4 text-center border-r border-[#DED2AE]">
                            <span
                                :class="['w-16 inline-block text-center py-1 border-2 border-[#2B2318] text-[10px] font-black uppercase shadow-sm', u.role === 'admin' ? 'bg-[#D4C4FA]' : 'bg-[#B4F0C3]']">
                                {{ u.role }}
                            </span>
                        </td>

                        <td class="p-3 text-center border-r border-[#DED2AE] uppercase">
                            <div class="text-xs font-bold text-[#2B2318] truncate" :title="u.tampilanWilayah.utama">
                                {{ u.tampilanWilayah.utama }}
                            </div>
                            <div v-if="u.tampilanWilayah.induk"
                                class="text-[10px] font-medium text-[#8A7F5E] mt-0.5 truncate"
                                :title="u.tampilanWilayah.induk">
                                {{ u.tampilanWilayah.induk }}
                            </div>
                        </td>

                        <td class="p-3 text-center border-r border-[#DED2AE] whitespace-nowrap">
                            <div class="text-xs font-bold text-[#2B2318]">
                                {{ formatTanggal(u.created_at) }}
                            </div>
                            <div v-if="u.created_at" class="text-[10px] font-medium text-[#8A7F5E] mt-0.5">
                                {{ formatJam(u.created_at) }} WIB
                            </div>
                        </td>

                        <td class="p-3 text-center border-r border-[#DED2AE] whitespace-nowrap">
                            <template v-if="u.email_verified_at">
                                <span
                                    class="inline-block px-1.5 py-0.5 border-2 border-[#2B2318] bg-[#B4F0C3] text-[9px] text-[#2B2318] font-black uppercase tracking-wider">
                                    VERIFIED
                                </span>
                                <div class="text-[10px] font-bold text-[#6B6045] mt-1">
                                    {{ formatTanggal(u.email_verified_at) }}
                                </div>
                            </template>
                            <template v-else>
                                <span
                                    class="inline-block px-1.5 py-0.5 border-2 border-[#2B2318] bg-[#FCA5A5]/70 text-[9px] text-[32B2318] font-black uppercaase tracking-wider">
                                    UNVERIFIED
                                </span>
                            </template>
                        </td>

                        <td class="p-4 text-center border-r border-[#DED2AE] whitespace-nowrap">
                            <template v-if="u.id === currentUser?.id">
                                <span class="text-xs text-gray-500 italic font-bold select-none">Ini Anda</span>
                            </template>
                            <template v-else>
                                <div class="flex flex-nowrap items-center justify-center gap-1">
                                    <button @click="$emit('view', u)"
                                        class="border-2 border-[#2B2318] bg-green-400 hover:bg-green-500 text-black px-1.5 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Lihat</button>
                                    <button @click="$emit('edit', u)"
                                        class="border-2 border-[#2B2318] bg-amber-300 hover:bg-amber-400 text-black px-1.5 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Edit</button>
                                    <button @click="$emit('delete', u)"
                                        class="border-2 border-[#2B2318] bg-red-400 hover:bg-red-500 text-black px-1.5 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Hapus</button>
                                    <button @click="$emit('reset-sandi', u)"
                                        class="border-2 border-[#2B2318] bg-blue-400 hover:bg-blue-500 text-black px-1.5 py-1 text-[10px] font-bold uppercase transition cursor-pointer"
                                        title="Reset Sandi">Reset</button>
                                </div>
                            </template>
                        </td>

                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 12px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #FBF6EA;
    border-left: 2px solid #2B2318;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #EED148;
    border: 2px solid #2B2318;
    border-right: none;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #D9BE39;
}

.custom-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.custom-scrollbar::-webkit-scrollbar {
    display: none;
}
</style>