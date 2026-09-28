import { data } from "autoprefixer";
import { ref, watch, computed } from "vue";

export function usePagination(sumberData) {
    const pagination = ref({
        current_page: 1,
        last_page: 1,
        total: 0,
        per_page: 10
    });

    watch(() => sumberData.value, (dataBaru) => {
        const totalData = dataBaru.length;
        pagination.value.total = totalData;
        pagination.value.last_page = Math.ceil(totalData / pagination.value.per_page) || 1;
    }, { immediate: true });

    const dataHalamanIni = computed(() => {
        const start = (pagination.value.current_page - 1) * pagination.value.per_page;
        const end = start + pagination.value.per_page;
        return sumberData.value.slice(start, end);
    });

    const visiblePages = computed (() => {
        const pages = [];
        const current = pagination.value.current_page;
        const last = pagination.value.last_page;

        if (last <= 5) {
            for (let i =1; i <= last; i++) pages.push(i);
        } else {
            if (current <= 3) {
                pages.push(1, 2, 3, 4, '...', last);
            } else if (current <= last - 2){
                pages.push(1, 2, 3, 4, '...', last);
            } else {
                pages.push(1, '...', current - 1, current, current + 1, '...', last);
            }
        }
        return pages;
    });

    const resetHalaman = () => {
        pagination.value.current_page = 1;
    };

    return {
        pagination,
        dataHalamanIni,
        visiblePages,
        resetHalaman
    };
}