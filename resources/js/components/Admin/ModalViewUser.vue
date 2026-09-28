<script setup>
import { computed } from 'vue';

const props = defineProps({
    user: {
        type: Object,
        required: true
    }
});
const emit = defineEmits(['close']);

const warnaRetro = (name) => {
    const colors = ['bg-[#B4F0C3]', 'bg-[#D4C4FA]', 'bg-[#FCA5A5]', 'bg-[#FCD34D]', 'bg-[#93C5FD]', 'bg-[#F9A8D4]'];
    if (!name) return colors[0];
    const charCode = name.toUpperCase().charCodeAt(0);
    return colors[charCode % colors.length];
};
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm animate-fade-in"
        @click.self="emit('close')">

        <div class="w-full max-w-xl bg-[#FBF6EA] border-[3px] border-[#2B2318] flex flex-col relative overflow-hidden">

            <div class="bg-[#2B2318] text-[#FBF6EA] px-5 py-3 flex justify-between items-center">
                <h2 class="text-sm font-medium tracking-wide">Detail informasi User {{ user.name }}</h2>
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar max-h-[75vh]">

                <div class="flex items-center gap-5 mb-6">
                    <img v-if="user.foto" :src="`http://127.0.0.1:8000/storage/${user.foto}`"
                        class="w-20 h-20 rounded-full border-2 border-[#2B2318] object-cover bg-white" />
                    <div v-else
                        :class="['w-20 h-20 rounded-full border-2 border-[#2B2318] text-[#2B2318] flex items-center justify-center text-3xl font-black', warnaRetro(user.name)]">
                        {{ user.name?.charAt(0).toUpperCase() }}
                    </div>

                    <div class="flex flex-col items-start">
                        <h2 class="text-2xl font-black text-[#171A33] tracking-tight mb-1">{{ user.name }}</h2>
                        <span
                            :class="['px-3 py-0.5 border-2 border-[#2B2318] text-[10px] font-black uppercase tracking-widest', user.role === 'admin' ? 'bg-[#D4C4FA]' : 'bg-[#B4F0C3]']">
                            {{ user.role }}
                        </span>
                    </div>
                </div>

                <hr class="border-[#DED2AE] mb-6" />

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] text-[#8A7F5E] font-bold uppercase tracking-widest mb-1">Alamat
                            Email</label>
                        <div class="w-full px-3 py-2 bg-white border-2 border-[#DED2AE] text-sm font-bold text-[#171A33] min-h-[38px] flex items-center truncate"
                            :title="user.email">
                            {{ user.email }}
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-[10px] text-[#8A7F5E] font-bold uppercase tracking-widest mb-1">Provinsi</label>
                            <div
                                class="w-full px-3 py-2 bg-white border-2 border-[#DED2AE] text-sm font-bold text-[#171A33] uppercase min-h-[38px] flex items-center truncate">
                                {{ user.provinsi || '-' }}
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] text-[#8A7F5E] font-bold uppercase tracking-widest mb-1">Kota/Kabupaten</label>
                            <div
                                class="w-full px-3 py-2 bg-white border-2 border-[#DED2AE] text-sm font-bold text-[#171A33] uppercase min-h-[38px] flex items-center truncate">
                                {{ user.kota || '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-[10px] text-[#8A7F5E] font-bold uppercase tracking-widest mb-1">Kecamatan</label>
                            <div
                                class="w-full px-3 py-2 bg-white border-2 border-[#DED2AE] text-sm font-bold text-[#171A33] uppercase min-h-[38px] flex items-center truncate">
                                {{ user.kecamatan || '-' }}
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] text-[#8A7F5E] font-bold uppercase tracking-widest mb-1">Kelurahan</label>
                            <div
                                class="w-full px-3 py-2 bg-white border-2 border-[#DED2AE] text-sm font-bold text-[#171A33] uppercase min-h-[38px] flex items-center truncate">
                                {{ user.kelurahan || '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-[#EDE0BC] px-6 py-4 border-t-[3px] border-[#2B2318] flex justify-end">
                <button @click="emit('close')"
                    class="bg-white border-2 border-[#2B2318] px-6 py-2 text-xs font-bold uppercase tracking-widest hover:bg-[#FBF6EA] transition-colors shadow-sm hover:shadow-none hover:translate-y-[1px]">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</template>