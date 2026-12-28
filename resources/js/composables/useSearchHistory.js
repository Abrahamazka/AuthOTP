import { ref } from "vue";

export function useSearchHistory(storageKey = 'admin_search_history_v1', maxItems = 5) {
    const searchHistory = ref([]);
    const showHistoryDropdown = ref(false);

    const loadSearchHistory = () => {
        try {
            const raw = localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            searchHistory.value = Array.isArray(parsed) ? parsed : [];
        } catch {
            searchHistory.value = [];
        }
    };

    const saveSearchHistory = (keyword) => {
        const clean = keyword?.trim();
        if (!clean) return;

        const updated = [
            clean,
            ...searchHistory.value.filter(item => item.toLowerCase() !== clean.toLowerCase())
        ].slice(0, maxItems);

        searchHistory.value = updated;
        localStorage.setItem(storageKey, JSON.stringify(updated));
    };

    const removeHistoryItem = (keyword) => {
        searchHistory.value = searchHistory.value.filter(item => item !== keyword);
        localStorage.setItem(storageKey, JSON.stringify(searchHistory.value));
    };

    const closeHistoryWithDelay = (delay = 150) => {
        setTimeout(() => {
            showHistoryDropdown.value = false;
        }, delay);
    };

    return {
        searchHistory,
        showHistoryDropdown,
        loadSearchHistory,
        saveSearchHistory,
        removeHistoryItem,
        closeHistoryWithDelay
    };
}