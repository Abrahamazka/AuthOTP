import { ref, onUnmounted } from "vue";

export function useCountdown(storageKey = null) {
    const countdown = ref(0);
    let timer = null;

    const clearTimer = () => {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    };

    const run = () => {
        clearTimer();
        timer = setInterval(() => {
            if (countdown.value > 0) countdown.value--;
            if (countdown.value <= 0) {
                clearTimer();
                if (storageKey) localStorage.removeItem(storageKey);
            }
        }, 1000);
    };

    const start = (seconds = 60) => {
        countdown.value = seconds;
        if (storageKey) {
            localStorage.setItem(storageKey, String(Date.now() + seconds * 1000));
        }
        run();
    };

    const restore = () => {
        if (!storageKey) return;
        const expired = Number(localStorage.getItem(storageKey));
        if (!expired) return;

        const remaining = Math.floor((expired - Date.now()) / 1000);
        if (remaining > 0) {
            countdown.value = remaining;
            run();
        } else {
            localStorage.removeItem(storageKey);
        }
    };

    const stop = () => {
        clearTimer();
        countdown.value = 0;
        if (storageKey) localStorage.removeItem(storageKey);
    };

    onUnmounted(clearTimer);
    return { countdown, start, restore, stop };
}