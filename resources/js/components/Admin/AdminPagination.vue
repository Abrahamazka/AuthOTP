<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    currentPage: {
        type: Number,
        required: true
    },
    lastPage: {
        type: Number,
        required: true
    },
    total: {
        type: Number,
        required: true
    },
    perPage: {
        type: Number,
        required: true
    }
});

const emit = defineEmits(['page-change', 'update:perPage']);
const pageInput = ref(props.currentPage);

watch(
    () => props.currentPage,
    (val) => {
        pageInput.value = val;
    }
);

const gantiHalaman = (page) => {
    if (page >= 1 && page <= props.lastPage && page !== props.currentPage) {
        emit('page-change', page);
    }
};

const loncatHalaman = () => {
    const target = Number(pageInput.value);
    if (!target || target < 1) {
        pageInput.value = props.currentPage;
        return;
    }
    const tujuan = Math.min(Math.floor(target), props.lastPage);
    pageInput.value = tujuan;
    if (tujuan !== props.currentPage) {
        emit('page-change', tujuan);
    }
};

const ubahPerPage = (event) => {
    emit('update:perPage', Number(event.target.value));
};
</script>
<template>
    <div class="mt-4 flex flex-wrap justify-between items-center gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-3">
            <span class="font-bold text-[#2B2318]">
                Total <span class="font-black">{{ total }}</span> User
            </span>
            <div class="flex items-center gap-2">
                <span class="font-bold uppercase tracking-wider text-[#6B6045]">Tampil :</span>
                <select :value="perPage" @change="ubahPerPage"
                    class="h-9 px-3 border-2 border-[#2B2318] font-black text-xs bg-[#FBF6EA] hover:bg-[#EDE0BC] transition-colors cursor-pointer">
                    <option :value="5">5</option>
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                </select>
            </div>
        </div>
        <div class="flex items-center gap-1.5">
            <button @click="gantiHalaman(1)" :disabled="currentPage <= 1" title="Halaman Pertama"
                class="h-9 px-2.5 border-2 border-[#2B2318] font-black bg-[#FBF6EA] hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                << </button>
                    <button @click="gantiHalaman(currentPage - 1)" :disabled="currentPage <=  1 " title="Sebelumnya"
                        class="h-9 px-2.5 border-2 border-[#2B2318] font-black bg-[#FBF6EA] hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                        <- </button>
                            <div
                                class="h-9 px-3 border-2 border-[#2B2318] bg-[#FBF6EA] flex items-center gap-1.5 font-bold">
                                <span class="text-[#6B6045] uppercase">Hal</span>
                                <input type="number" v-model.number="pageInput" @keyup.enter="loncatHalaman"
                                    @blur="loncatHalaman" min="1" :max="lastPage"
                                    class="w-11 h-6 text-center border-2 border-[#2B2318] bg-white font-black text-xs focus:bg-[#EDE0BC] [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <span class="text-[#6B6045]">Dari <strong class="text-[#2B2318]">{{ lastPage
                                        }}</strong></span>
                            </div>
                            <button @click="gantiHalaman(currentPage + 1)" :disabled="currentPage >= lastPage" title="Berikutnya"
                                class="h-9 px-2.5 border-2 border-[#2B2318] font-black bg-[#FBF6EA] hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                                ->
                            </button>
                            <button @click="gantiHalaman(lastPage)" :disabled="currentPage >= lastPage" title="Halaman Terakhir"
                                class="h-9 px-2.5 border-2 border-[#2B2318] font-black bg-[#FBF6EA] hover:bg-[#EDE0BC] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                                >>
                            </button>
        </div>
    </div>
</template>