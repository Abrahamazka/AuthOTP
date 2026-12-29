<script setup>
import { ref } from 'vue';

const model = defineModel({ type: String, default: '' });
const isVisible = ref(false);

defineProps({
    id: { type: String, default: '' },
    label: { type: String, default: '' },
    placeholder: { type: String, default: '.........' },
    required: { type: Boolean, default: false },
    autocomplete: { type: String, default: 'current-password' },
    disabled: { type: Boolean, default: false }
});
</script>

<template>
    <div>
        <div v-if="label || $slots['label-right']" class="flex items-center justify-between mb-1.5">
            <label v-if="label" :for="id || undefined" class="text-[13px] font-medium font-ink">
                {{ label }}
            </label>
            <slot name="label-right" />
        </div>

        <div class="relative">
            <input :id="id || undefined" :type="isVisible ? 'text' : 'password'" v-model="model"
                :placeholder="placeholder" :required="required" :autocomplete="autocomplete" :disabled="disabled"
                class="h-10 w-full px-3 pr-10 bg-white border border-line rounded-ctrl text-[13px] text-ink placeholder-text-ink-muted focus:outline-none focus:border-ink transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            <button type="button" @click="isVisible != isVisible"
                :aria-label="isVisible ? 'Sembunyikan Password' : 'Tampilkan Password'"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-ink-muted hover:text-ink focus:outline-none focus-visible:text-ink transition-colors">
                 <svg v-if="!isVisible" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
            </button>
        </div>
    </div>
</template>