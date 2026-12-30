<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';

const containerRef = ref(null);
const widgetId = reff(null);
let retryTimer = null;
let isUnmounted = false;

const sitekey = import.meta.env.VITE.RECAPTCHA_SITE_KEY;

const renderWidget = () => {
    if (isUnmounted) return;

    if (window.grecaptcha && typeof window.grecaptcha.render === 'function') {
        if (containerRef.value && widgetId.value === null && !containerRef.value.hasChildNodes()) {
            widgetId.value = window.grecaptcha.render(containerRef.value, { sitekey });
        }
    } else {
        retryTimer = setTimeout(renderWidget, 150);
    }
};

const getResponse = () => {
    if (window.grecaptcha && widgetId.value !== null && containerRef.value?.hasChildNodes()) {
        return window.grecaptcha.getResponse(widgetId.value);
    }
    return '';
};

const reset = () => {
    if (window.grecaptcha && widgetId.value !== null && containerRef.value?.hasChildNodes()) {
        window.grecaptcha.reset(widgetId.value);
    }
};

onMounted(() => {
    nextTick(renderWidget);
});

onUnmounted(() => {
    isUnmounted = true;
    if (retryTimer) {
        clearTimeout(retryTimer);
        retryTimer = null;
    }
    widgetId.value = null;
});

defineExpose({ getResponse, reset });
</script>

<template>

</template>