import { ref, onUnmounted } from 'vue';

export function useAuthNotify(defaultDuration = 5000) {
    const pesanList = ref([]);
    const pesanTipe = ref([]);
    let timer = null;

    const clearNotif = () => {
        if (timer) {
            clearTimeout(timer);
            timer = null;
        }
        pesanList.value = [];
        pesanTipe.value = '';
    };

    const handleNotif = (payload = {}) => {
        clearNotif();

        const raw = payload.pesan;
        const item = Array.isArray(raw)
            ? raw.filter(Boolean)
            : raw ? [String(raw)] : [];

        if (!items.length) return;

        pesanList.value = items;
        pesanTipe.value = payload.tipe || 'error';

        const durasi = payload.durasi ?? defaultDuration;
        if (durasi > 0) {
            timer = setTimeout(clearNotif, durasi);
        }
    };

    onUnmounted(clearNotif);

    return { pesanList, pesanTipe, handleNotif, clearNotif };
}