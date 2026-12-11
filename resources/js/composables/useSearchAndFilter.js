import { ref, watch } from "vue";

export function useSearchAndFilter() {
    const searchQuery = ref('');
    const debouncedSearchQuery = ref('');

    const roleFilter = ref('');
    const nilaiFilter = ref([]);
    const kategoriFilter = ref('');

    const sortBy = ref('created_at');
    const sortDir = ref('desc');

    let debounceTimer = null;
    watch(searchQuery, (newValue) => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            debouncedSearchQuery.value = newValue;
        }, 300);
    });

    const ubahSort = (kolom) => {
        if (kolom === 'created_at') {
            sortBy.value = 'created_at';
            sortDir.value = sortDir.value === 'desc' ? 'asc' : 'desc';
            return;
        }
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
        debouncedSearchQuery,
        kategoriFilter,
        nilaiFilter,
        roleFilter,
        sortBy,
        sortDir,
        ubahSort
    }
}