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
    kategoriLokasi: { type: String, default: '' },
    selectedUsers: { type: Array, default: () => [] }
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

const kolomLokasi = computed(() => {
    if (props.kategoriLokasi === 'provinsi') return 'PROVINSI';
    if (props.kategoriLokasi === 'kecamatan') return 'KECAMATAN';
    if (props.kategoriLokasi === 'kelurahan') return 'KELURAHAN';
    return 'KOTA';
});
</script>

<template>
    <div class="border-2 border-[#2B2318] bg-white shadow-sm">
        <div class="overflow-x-auto max-h-[65vh] custom-scrollbar">
            <table class="w-full text-left border-collapse text-sm table-fixed">
                <thead class="sticky top-0 z-10 bg-[#FBF6EA] shadow-[0_2px_0_#2B2318]">
                    <tr class="text-[10px] uppercase tracking-widest">
                        <th class="w-[5%] p-3 border-r border-[#DED2AE] font-bold text-center">
                            <input type="checkbox" :checked="isAllSelected" @change="toggleSelectAll"
                                class="w-4 h-4 cursor-pointer accent-[#2B2318]">
                        </th>

                        <th class="w-[5%] p-3 border-r border-[#DED2AE] font-bold text-center">NO</th>

                        <th @click="$emit('sort', 'name')"
                            class="w-[20%] p-3 border-r border-[#DED2AE] font-bold cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            User <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'name' ? (sortDir === 'asc' ? '↑' :
                                '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'email')"
                            class="w-[20%] p-3 border-r border-[#DED2AE] font-bold cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            Email <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'email' ? (sortDir === 'asc' ? '↑' :
                                '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'role')"
                            class="w-[15%] p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            Role <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'role' ? (sortDir === 'asc' ? '↑' :
                                '↓') : '' }}</span>
                        </th>

                        <th @click="$emit('sort', 'kota')"
                            class="w-[15%] p-3 border-r border-[#DED2AE] font-bold text-center cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                            {{ kolomLokasi }} Domisili <span class="ml-1 text-[#8A7F5E]">{{ sortBy === 'kota' ? (sortDir
                                === 'asc' ?
                                '↑' : '↓') : '' }}</span>
                        </th>

                        <th class="w-[30%] p-3 font-bold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DED2AE]">

                    <tr v-if="isLoading">
                        <td colspan="6"
                            class="text-center p-10 text-[#8A7F5E] font-bold text-xs uppercase tracking-widest animate-pulse">
                            Memuat data ...
                        </td>
                    </tr>

                    <tr v-else-if="users.length === 0">
                        <td colspan="6"
                            class="text-center p-10 text-gray-500 font-bold text-xs uppercase tracking-widest">
                            Tidak ada data user ditemukan.
                        </td>
                    </tr>

                    <tr v-else v-for="(u, index) in users" :key="u.id" class="hover:bg-[#EDE0BC] transition-colors">

                        <td class="p-4 text-center border-r border-[#DED2AE]">
                            <input v-if="u.id !== currentUser?.id" type="checkbox"
                                :checked="selectedUsers.includes(u.id)" @change="toggleSelect(u.id)"
                                class="w-5 h-5 cursor-pointer accent-[#2B2318]">
                            <span v-else class="text-[#8A7F5E] font-black block select-none">-</span>
                        </td>

                        <td class="p-4 text-center font-bold text-[#2B2318] border-r border-[#DED2AE]">
                            {{ (currentPage - 1) * perPage + index + 1 }}
                        </td>

                        <td class="p-4 flex items-center space-x-3 border-r border-[#DED2AE]">
                            <img v-if="u.foto" :src="`http://127.0.0.1:8000/storage/${u.foto}`"
                                class="w-10 h-10 rounded-full border-2 border-[#2B2318] object-cover shadow-sm bg-white" />
                            <div v-else
                                :class="['w-10 h-10 rounded-full border-2 border-[#2B2318] text-black flex items-center justify-center font-bold shadow-sm', warnaRetro(u.name)]">
                                {{ u.name.charAt(0).toUpperCase() }}
                            </div>
                            <span class="font-bold text-gray-800">{{ u.name }}</span>
                        </td>
                        <td class="p-4 text-black font-medium border-r border-[#DED2AE] truncate max-w-[150px]"
                            :title="u.email">{{ u.email }}</td>
                        <td class="p-4 text-center border-r border-[#DED2AE]">
                            <span
                                :class="['w-20 inline-block text-center py-1 border-2 border-[#2B2318] text-[10px] font-black uppercase shadow-sm', u.role === 'admin' ? 'bg-[#D4C4FA]' : 'bg-[#B4F0C3]']">
                                {{ u.role }}
                            </span>
                        </td>
                        <td class="p-4 text-black border-r border-[#DED2AE] uppercase text-xs font-bold">{{
                            u[kategoriLokasi || 'kota'] || '-' }}</td>
                        <td class="p-4 text-center border-r border-[#DED2AE]">
                            <template v-if="u.id === currentUser?.id">
                                <span class="text-xs text-gray-500 italic font-bold select-none">Ini Anda</span>
                            </template>
                            <template v-else>
                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                    <button @click="$emit('view', u)"
                                        class="border-2 border-[#2B2318] bg-green-400 hover:bg-green-500 text-black px-2 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Lihat</button>
                                    <button @click="$emit('edit', u)"
                                        class="border-2 border-[#2B2318] bg-amber-300 hover:bg-amber-400 text-black px-2 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Edit</button>
                                    <button @click="$emit('delete', u)"
                                        class="border-2 border-[#2B2318] bg-red-400 hover:bg-red-500 text-black px-2 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Hapus</button>
                                    <button @click="$emit('reset-sandi', u)"
                                        class="border-2 border-[#2B2318] bg-blue-400 hover:bg-blue-500 text-black px-2 py-1 text-[10px] font-bold uppercase transition cursor-pointer">Reset Sandi</button>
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