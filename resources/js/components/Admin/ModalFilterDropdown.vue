<script setup>
import { ref, watch, computed, provide, nextTick } from 'vue';
import { api } from '../../services/api';

const props = defineProps({
    provinsi: { type: Array, default: () => [] },
    kota: { type: Array, default: () => [] },
    kecamatan: { type: Array, default: () => [] },
    kelurahan: { type: Array, default: () => [] }
});

const emit = defineEmits([
    'update:provinsi',
    'update:kota',
    'update:kecamatan',
    'update:kelurahan',
    'apply'
]);

const levels = [
    { key: 'provinsi', label: '1. Provinsi', placeholder: 'CARI PROVINSI....' },
    { key: 'kota', label: '2. Kota / Kabupaten', placeholder: 'CARI KOTA/KABUPATEN....' },
    { key: 'kecamatan', label: '3. Kecamatan', placeholder: 'CARI KECAMATAN....' },
    { key: 'kelurahan', label: '4. Kelurahan', placeholder: 'CARI KELURAHAN....' }
];

const popoverBuka = ref(false);
const activeLevel = ref('provinsi');

const drafts = ref({ provinsi: [], kota: [], kecamatan: [], kelurahan: [] });
const optionsMap = ref({ provinsi: [], kota: [], kecamatan: [], kelurahan: [] });
const searchMap = ref({ provinsi: '', kota: '', kecamatan: '', kelurahan: '' });
const loadingMap = ref({ provinsi: false, kota: false, kecamatan: false, kelurahan: false });
let searchTimers = {};

const totalAppliedCount = computed(() =>
    props.provinsi.length + props.kota.length + props.kecamatan.length + props.kelurahan.length
);

const syncDraftsFromProps = () => {
    drafts.value = {
        provinsi: [...props.provinsi],
        kota: [...props.kota],
        kecamatan: [...props.kecamatan],
        kelurahan: [...props.kelurahan]
    };
};

const fetchLevelOptions = async (level, pruneInvalid = false) => {
    loadingMap.value[level] = true;
    const params = new URLSearchParams();
    params.append('kategori', level);

    if (searchMap.value[level]?.trim()) {
        params.append('search', searchMap.value[level].trim());
    }
    if (['kota', 'kecamatan', 'kelurahan'].includes(level)) {
        drafts.value.provinsi.forEach(p => params.append('provinsis[]', p));
    }
    if (['kecamatan', 'kelurahan'].includes(level)) {
        drafts.value.provinsi.forEach(k => params.append('kotas[]', k));
    }
    if (level === 'kelurahan') {
        drafts.value.kecamatan.forEach(kec => params.append('kecamatans[]', kec));
    }

    const { ok, data } = await api.get(`/admin/filter-options?${params.toString()}`);
    if (ok) {
        const list = data?.data || data || [];
        optionsMap.value[level] = list;

        if (pruneInvalid && !searchMap.value[level]?.trim() && drafts.value[level].length > 0) {
            const validIds = new Set(list.map(item => item.id));
            drafts.value[level] = drafts.value[level].filter(id => validIds.had(id));
        }
    }
    loadingMap.value[level] = false;
};

const bukaPopover = async () => {
    popoverBuka.value = !popoverBuka.value;
    if (!popoverBuka.value) return;

    syncDraftsFromProps();
    searchMap.value = { provinsi: '', kota: '', kecamatan: '', kelurahan: '' };

    if (drafts.value.kelurahan.length > 0) activeLevel.value = 'kelurahan';
    else if (drafts.value.kecamatan.length > 0) activeLevel.value = 'kecamatan';
    else if (drafts.value.kota.length > 0) activeLevel.value = 'kota';
    else activeLevel.value = 'provinsi';

    await fetchLevelOptions(activeLevel.value, false);
};

const toggleAccordion = async (level) => {
    if (activeLevel.value === level) {
        activeLevel.value = '';
        return;
    }
    activeLevel.value = level;
    await fetchLevelOptions(level, false);
};

const handleSearchInput = (level) => {
    if (searchTimers[level]) clearTimeout(searchTimers[level]);
    searchTimers[level] = setTimeout(() => fetchLevelOptions(level, false), 350);
};

const toggleItem = async (level, itemId) => {
    const list = drafts.value[level];
    const idx = list.indexOf(itemId);
    const isAdding = idx === -1;

    if (isAdding) list.push(itemId);
    else list.splice(idx, 1);

    const order = ['provinsi', 'kota', 'kecamatan', 'kelurahan'];
    const currentIdx = order.indexOf(level);

    if (isAdding && currentIdx < order.length - 1) {
        const nextLevel = order[currentIdx + 1];
        searchMap.value[nextLevel] = '';
        activeLevel.value = nextLevel;
        await fetchLevelOptions(nextLevel, true);
    } else if (!isAdding && currentIdx < order.length - 1) {
        for (let i = currentIdx + 1; i < order.length; i++) {
            const childLevel = order[i];
            searchMap.value[childLevel] = '';
            await fetchLevelOptions(childLevel, true);
        }
    }
};

const getGroupedOptions = (level) => {
    const options = optionsMap.value[level] || [];
    const selected = drafts.value[level] || [];
    if (selected.length === 0) return { terpilih: [], lainnya: options };
    return {
        terpilih: options.filter(item => selected.includes(item.id)),
        lainnya: options.filter(item => !selected.includes(item.id))
    };
};

const resetDraft = async () => {
    drafts.value = { provinsi: [], kota: [], kecamatan: [], kelurahan: [] };
    searchMap.value = { provinsi: '', kota: '', kecamatan: '', kelurahan: '' };
    activeLevel.value = 'provinsi';
    await fetchLevelOptions('provinsi', false);
};

const terapkanWilayah = () => {
    emit('update:provinsi', [...drafts.value.provinsi]);
    emit('update:kota', [...drafts.value.kota]);
    emit('update:kecamatan', [...drafts.value.kecamatan]);
    emit('update:kelurahan', [...drafts.value.kelurahan]);
    emit('apply');
    popoverBuka.value = false;
};

watch(
    () => [props.provinsi, props.kota, props.kecamatan, props.kelurahan],
    () => { if (!popoverBuka.value) syncDraftsFromProps(); },
    { deep: true }
);

const highlightText = (text, search) => {
    if (!search) return text;
    const kataKunciAman = search.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const kacamataPencari = new RegExp(`(${kataKunciAman})`, 'gi');
    return text.replace(kacamataPencari, '<mark class="bg-yellow-300 text-black px-0.5 rounded-sm">$1</mark>');
};
</script>

<template>
    <div class="z-30 relative">

        <button type="button" @click.stop="bukaPopover"
            :class="totalAppliedCount > 0 ? 'bg-[#EED148]' : 'hover:bg-[#EDE0BC],'"
            class=" h-9 px-3.5 border-2 border-[#2B2318] text-xs font-bold uppercase gap-2 bg-white flex items-center transition-colors">
            <span>WILAYAH</span>
            <span v-if="totalAppliedCount > 0"
                class="px-1.5 py-0.5 text-[10px] font-black bg-[#2B2318] text-[#FBF6EA] leading-none">
                {{ totalAppliedCount }}
            </span>
            <span class="text-[10px]">{{ popoverBuka ? '▲' : '▼' }}</span>
        </button>

        <div v-if="popoverBuka" @click.stop
            class="absolute left-0 mt-1.5 w-80 sm:w-96 bg-[#FBF6EA] border-2 border-[#2B2318] z-30">

            <div class="px-3 py-2 bg-[#2B2318] text-[#FBF6EA] flex items-center justify-between">
                <span class="text-[10px] font-black uppercase tracking-widest">Filter Wilayah Berjenjang</span>
                <button type="button" @click="popoverBuka = false"
                    class="text-xs font-black hover:text-[#EED148] cursor-pointer">X</button>
            </div>
            <div class="divide-y-2 divide-[#2B2318]">
                <div v-for="lvl in levels" :key="lvl.key" class="bg-white">
                    <button type="button" @click="toggleAccordion(lvl.key)"
                        :class="activeLevel === lvl.key ? 'bg-[#EDE0BC]' : 'bg-[#FBF6EA] hover:bg-[#EDE0BC]'"
                        class="w-full px-3 py-2 flex items-center justify-between text-left transition-colors cursor-pointer">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-black uppercase text-[#2B2318]">{{ lvl.label }}</span>
                            <span v-if="drafts[lvl.key].length > 0"
                                class="px-1.5 py-0.5 text-[10px] font-black bg-[#2B2318] text-[#FBF6EA] leading-none">
                                {{ drafts[lvl.key].length }} dipilih
                            </span>
                        </div>
                        <span class="text-[10px] font-black text-[#2B2318]">{{ activeLevel === lvl.key ? '▼' : '▶'
                            }}</span>
                    </button>

                    <div v-if="activeLevel === lvl.key" class="border-t-2 border-[#2B2318] bg-white">
                        <div class="p-2 bg-[#FBF6EA] border-b-2 border-[#2B2318]">
                            <input type="text" v-model="searchMap[lvl.key]" @input="handleSearchInput(lvl.key)"
                                :placeholder="lvl.placeholder"
                                class="w-full h-8 px-2.5 border-2 border-[#2B2318] bg-white text-xs font-bold uppercase tracking-wider focus:outline-none focus:bg-[#EDE0BC]">
                        </div>

                        <div class="max-h-40 overflow-y-auto">
                            <div v-if="loadingMap[lvl.key]"
                                class="px-3 py-6 text-[11px] font-bold text-center text-[#8A7F5E] animate-pulse uppercase tracking-widest">
                                Memuat data...
                            </div>
                            <template v-else>
                                <div v-if="getGroupedOptions(lvl.key).terpilih.length > 0">
                                    <div
                                        class="px-3 py-1 bg-[#EDE0BC] text-[10px] font-black uppercase tracking-widest text-[#2B2318]">
                                        Terpilih</div>
                                    <label v-for="item in getGroupedOptions(lvl.key).terpilih"
                                        :key="'sel-' + lvl.key + '-' + item.id"
                                        class="flex items-center px-3 py-1.5 bg-[#FBF6EA] hover:bg-[#D4C4FA] transition-colors cursor-pointer">
                                        <input type="checkbox" :checked="true" @change="toggleItem(lvl.key, item.id)"
                                            class="mr-2 accent-[#2B2318] w-4 h-4 shrink-0 cursor-pointer" />
                                        <span class="text-xs font-bold uppercase truncate"
                                            v-html="highlightText(item.label, searchMap[lvl.key])"></span>
                                    </label>
                                    <div v-if="getGroupedOptions(lvl.key).lainnya.length > 0">
                                        <div v-if="getGroupedOptions(lvl.key).terpilih.length > 0"
                                            class="px-3 py-1 bg-[#E6E1D6] text-[10px] font-black uppercase tracking-widest text-[#6B6045] border-t border-[#2B2318]">
                                            Lainnya
                                        </div>
                                        <label v-for="item in getGroupedOptions(lvl.key).lainnya"
                                            :key="'opt-' + lvl.key + '-' + item.id"
                                            class="flex items-center px-3 py-1.5 hover:bg-[#EDE0BC] transition-colors cursor-pointer">
                                            <input type="checkbox" :checked="false"
                                                @change="toggleItem(lvl.key, item.id)"
                                                class="mr-2 accent-[#2B2318] w-4 h-4 shrink-0 cursor-pointer" />
                                            <span class="text-xs font-bold uppercase truncate"
                                                v-html="highlightText(item.label, searchMap[lvl.key])">
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div v-if="getGroupedOptions(lvl.key).terpilih.length === 0 && getGroupedOptions(lvl.key).lainnya.length === 0"
                                    class="px-3 py-4 text-xs font-bold text-gray-500 uppercase text-center">
                                    Tidak ada data
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-2.5 bg-[#FBF6EA] border-t-2 border-[#2B2318] flex items-center justify-between gap-2">
                <button type="button" @click="resetDraft"
                    class="h-8 px-3 border-2 border-[#2B2318] bg-white hover:bg-[#FF4747] text-[10px] font-black uppercase tracking-wider transition-colors cursor-pointer">
                    Reset
                </button>
                <button type="button" @click="terapkanWilayah"
                    class="h-8 px-4 border-2 border-[#2B2318] bg-[#EED148] hover:bg-[#D9BE39] text-xs font-black uppercase tracking-wider transition-colors cursor-pointer">
                    Terapkan
                </button>
            </div>

        </div>

    </div>

    <div v-if="popoverBuka" @click.stop="popoverBuka = false" class="fixed inset-0 z-20"></div>
</template>