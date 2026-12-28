<script setup>
import { computed } from 'vue';

const props = defineProps({
    searchQuery: {
        type: String,
        default: ''
    },
    roleFilter: {
        type: [String, Array],
        default: ''
    },
    provinsiFilter: {
        type: Array,
        default: () => []
    },
    kotaFilter: {
        type: Array,
        default: () => []
    },
    kecamatanFilter: {
        type: Array,
        default: () => []
    },
    kelurahanFilter: {
        type: Array,
        default: () => []
    },
    datePreset: {
        type: String,
        default: ''
    },
    dateFrom: {
        type: String,
        default: ''
    },
    dateTo: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['remove', 'reset']);

const formatWilayahChip = (prefixLabel, flatPath) => {
    const parts = String(flatPath).split('|').filter(Boolean);
    const namaWilayah = parts[parts.length - 1] || flatPath;
    const indukTerdekat = parts.length > 1 ? parts[parts.length - 2] : '';

    return indukTerdekat
        ? `${prefixLabel}: ${namaWilayah} (${indukTerdekat})`
        : `${prefixLabel}: ${namaWilayah}`
};

const activeFilterChips = computed(() => {
    const chips = [];

    if (props.searchQuery?.trim()) {
        chips.push({
            type: 'search',
            value: props.searchQuery.trim(),
            label: `Cari: "${props.searchQuery.trim()}"`
        });
    }

    if (props.roleFilter) {
        const roles = Array.isArray(props.roleFilter) ? props.roleFilter : [props.roleFilter];
        roles.forEach(role => {
            if (role) {
                chips.push({
                    type: 'role',
                    value: role,
                    label: `Role : ${role.toUpperCase()}`
                });
            }
        });
    }

    props.provinsiFilter.forEach(item => {
        chips.push({ type: 'provinsi', value: item, label: formatWilayahChip('provinsi', item) });
    });
    props.kotaFilter.forEach(item => {
        chips.push({ type: 'kota', value: item, label: formatWilayahChip('kota', item) });
    });
    props.kecamatanFilter.forEach(item => {
        chips.push({ type: 'kecamatan', value: item, label: formatWilayahChip('kecamatan', item) });
    });
    props.kelurahanFilter.forEach(item => {
        chips.push({ type: 'kelurahan', value: item, label: formatWilayahChip('kelurahan', item) });
    });

    if (props.datePreset) {
        const labelPreset = {
            today: 'Join: Hari ini',
            '7_days': 'Join: 7 Hari Terakhir',
            '30_days': 'Join: 30 Hari Terakhir',
            this_month: 'Join: Bulan Ini',
            custom: `Join: ${props.dateFrom || '...'} s/d ${props.dateTo || '...'}`
        };

        if (props.datePreset !== 'custom' || props.dateFrom || props.dateTo) {
            chips.push({
                type: 'date',
                value: props.datePreset,
                label: labelPreset[props.datePreset] || 'Join: Filter tanggal'
            });
        }
    }

    return chips;
});
</script>

<template>
    <div v-if="activeFilterChips.length > 0"
        class="mb-3 flex flex-wrap items-center gap-1.5 px-2.5 py-1 border-2 border-[#2B2318] bg-[#FBF6EA]">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-[10px] font-black uppercase tracking-wider text-[#6B6045]">
                Filter Aktif :
            </span>
            <span v-for="chip in activeFilterChips" :key="`${chip.type}-${chip.value}`"
                class="inline-flex items-center gap-1.5 px-2.5 h-7 border-2 border-[#2B2318] bg-[#EDE0BC] font-bold text-xs text-[#2B2318]">
                <span>{{ chip.label }}</span>
                <button type="button" @click="emit('remove', chip)"
                    class="ml-0.5 px-1 text-[#2B2318] hover:text-red-600 font-black cursor-pointer"
                    title="Hapus Filter Ini">X
                </button>
            </span>
        </div>
        <button type="button" @click="emit('reset')"
            class="px-3 py-1 border-2 border-[#2B2318] bg-[#FF4747] hover:bg-red-500 text-black text-[10px] font-black uppercase tracking-wider shrink-0 transition-colors cursor-pointer">
            Reset Semua
        </button>
    </div>
</template>