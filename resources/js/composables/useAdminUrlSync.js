import { watch } from 'vue';

const toArray = (val) => {
    if (!val) return [];
    return Array.isArray(val) ? val : [val];
};

export function useAdminSyncUrl({
    route,
    router,
    debouncedSearchQuery,
    setSearchTanpaDebounce,
    isStrictSearch,
    roleFilter,
    provinsiFilter,
    kotaFilter,
    kecamatanFilter,
    kelurahanFilter,
    sortBy,
    sortDir,
    datePreset,
    dateFrom,
    dateTo,
    pagination,
    pageInput,
    onUrlChange
}) {
    let isHydrating = false;
    let isSyncingFromState = false;

    const getIsHydrating = () => isHydrating;
    const setHydrating = (val) => {
        isHydrating = val;
    };

    const syncSearchToUrl = (page = 1) => {
        const query = {};

        if (page > 1) query.page = String(page);
        if (pagination.value.per_page !== 5) query.per_page = String(pagination.value.per_page);
        if (sortBy.value !== 'created_at') query.sort_by = sortBy.value;
        if (sortDir.value !== 'desc') query.sort_dir = sortDir.value;

        const trimmedSearch = debouncedSearchQuery.value?.trim();
        if (trimmedSearch) {
            query.search = trimmedSearch;
            if (isStrictSearch.value) query.strict = '1';
        }

        if (roleFilter.value) query.role = roleFilter.value;

        if (provinsiFilter.value.length > 0) query.provinsi = [...provinsiFilter.value];
        if (kotaFilter.value.length > 0) query.kota = [...kotaFilter.value];
        if (kecamatanFilter.value.length > 0) query.kecamatan = [...kecamatanFilter.value];
        if (kelurahanFilter.value.length > 0) query.kelurahan = [...kelurahanFilter.value];

        if (datePreset.value) {
            query.date_preset = datePreset.value;
            if (datePreset.value === 'custom') {
                if (dateFrom.value) query.date_from = dateFrom.value;
                if (dateTo.value) query.date_to = dateTo.value;
            }
        }

        if (JSON.stringify(route.query) === JSON.stringify(query)) return;

        isSyncingFromState = true;
        router.push({ query }).finally(() => {
            isSyncingFromState = false;
        });
    };

    const readStateFromUrl = () => {
        isHydrating = true;
        const q = route.query;

        const initialSearch = typeof q.search === 'string' ? q.search.trim() : '';
        setSearchTanpaDebounce(initialSearch);
        isStrictSearch.value = initialSearch ? q.strict === '1' : false;

        roleFilter.value = typeof q.role === 'string' ? q.role : ''

        provinsiFilter.value = toArray(q.provinsi);
        kotaFilter.value = toArray(q.kota);
        kecamatanFilter.value = toArray(q.kecamatan);
        kelurahanFilter.value = toArray(q.kelurahan);

        sortBy.value = typeof q.sort_by === 'string' && q.sort_by ? q.sort_by : 'created_at';
        sortDir.value = (q.sort_dir === 'asc' || q.sort_dir === 'desc') ? q.sort_dir : 'desc';
        const allowedPerPage = [5, 10, 25, 50];
        const parsedPerPage = Number(q.per_page);
        pagination.value.per_page = allowedPerPage.includes(parsedPerPage) ? parsedPerPage : 5;

        datePreset.value = typeof q.date_preset === 'string' ? q.date_preset : '';
        if (datePreset.value === 'custom') {
            dateFrom.value = typeof q.date_from === 'string' ? q.date_to : '';
            dateFrom.value = typeof q.date_from === 'string' ? q.date_from : '';
        } else {
            dateFrom.value = '';
            dateTo.value = '';
        }

        const parsedPage = Number(q.page);
        const initialPage = parsedPage > 0 ? Math.floor(parsedPage) : 1;
        pagination.value.current_page = initialPage;
        pageInput.value = initialPage;

        return initialPage;
    };

    watch(
        () => route.query,
        async () => {
            if (isHydrating || isSyncingFromState) return;
            const targetPage = readStateFromUrl();
            await onUrlChange(targetPage);
            isHydrating = false;
        },
        { deep: true }
    );

    return {
        syncSearchToUrl,
        readStateFromUrl,
        getIsHydrating,
        setHydrating
    }
}