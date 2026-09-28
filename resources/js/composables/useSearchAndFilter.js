import { ref, computed } from "vue";
import Fuse from "fuse.js";

export function useSearchAndFilter(masterData) {
    const searchQuery = ref('');
    const kategoriFilter = ref('');
    const nilaiFilter = ref('');
    const isSuggestion = ref(false);
    const sortBy = ref('created_at');
    const sortDir = ref('desc');

    const fuseOptions = {
        keys: ['name', 'email', 'kota'],
        threshold: 0.3
    };

    const filteredOptions = computed(() => {
        if (!kategoriFilter.value || !masterData.value) return [];
        const dataUnik = [...new Set(masterData.value.map(u => u[kategoriFilter.value]))];
        return dataUnik.filter(item => item).sort();
    });

    const filteredData = computed(() => {
        isSuggestion.value = false;
        let hasilFilter = masterData.value || [];
        if (kategoriFilter.value && nilaiFilter.value) {
            hasilFilter = hasilFilter.filter(u => u[kategoriFilter.value] === nilaiFilter.value);
        }
        if (!searchQuery.value.trim()) {
            return hasilFilter;
        }
        const adata = JSON.parse(JSON.stringify(hasilFilter));
        const MFuse = new Fuse(adata, fuseOptions);
        let hasil = MFuse.search(searchQuery.value).map(result => result.item);

        if (hasil.length > 0) return hasil;
    });

    const sortedData = computed(() => {
        const arr = [...filteredData.value];

        arr.sort((a, b) => {
            let valA = a[sortBy.value] || '';
            let valB = b[sortBy.value] || '';

            if (valA < valB) return sortDir.value === 'asc' ? -1 : 1;
            if (valA > valB) return sortDir.value === 'asc' ? 1 : -1;
            return 0;
        });
        return arr;
    });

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
    };
    return {
        searchQuery,
        kategoriFilter,
        nilaiFilter,
        isSuggestion,
        sortBy,
        sortDir,
        filteredOptions,
        sortedData,
        ubahSort
    }
}