<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    wide: { type: Boolean, default: false },
    messages: { type: Array, default: () => [] },
    messagesType: { type: String, default: 'error' }
});

const alertClass = computed(() =>
    props.messagesType === 'sukses'
        ? 'bg-ok-soft text-ok border-ok/25'
        : 'bg-danger-soft text-danger border-danger/25'
);
</script>
<template>
    <div class="min-h-screen bg-canvas flex items-center justify-center px-4 py-10">
        <div :class="wide ? 'max-w-[460px]' : 'max-w-[400px]'"
            class="w-full bg-surface border border-line rounded-card p6 sm:p-8">
            <div v-if="eyebrow || title || subtitle" class="mb-6">
                <p v-if="eyebrow"
                    class="font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-ink-muted mb-1.5">
                    {{ eyebrow }}
                </p>
                <h1 v-if="title" class="text-[22px] font-semibold tracking-tight text-ink">
                    {{ title }}
                </h1>
                <p v-if="subtitle" class="text-[13px] text-ink-secondary mt-1">
                    {{ subtitle }}
                </p>
            </div>

            <slot />

            <div v-if="messages.length" :class="alertClass" role="alert" aria-live="polite"
                class="mt-4 px-3 py-2.5 border rounded-ctrl text-[13px] font-medium">
                <p v-if="messages.length === 1">{{ messages(0) }}</p>
                <ul v-else class="list-disc list-inside space-y-0.5">
                    <li v-for="(msg, i) in messages" :key="i">{{ msg }}</li>
                </ul>
            </div>

            <div v-if="$slots.footer" class="mt-5 pt-5 border-t border-line text-center text-[13px] text-ink-secondary">
                <slot name="footer" />
            </div>
        </div>
    </div>
</template>