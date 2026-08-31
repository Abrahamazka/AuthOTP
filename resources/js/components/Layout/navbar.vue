<script setup>
defineProps({
    userData: { type: Object, required: true },
    isLoggingOut: { type: Boolean, default: false }
});
defineEmits(['logout']);

const getRetroColor = (name) => {
    const colors = ['bg-[#B4F0C3]', 'bg-[#D4C4FA]', 'bg-[#FCA5A5]', 'bg-[#FCD34D]', 'bg-[#93C5FD]', 'bg-[#F9A8D4]'];
    const charCode = (name || 'U').toUpperCase().charCodeAt(0);
    return colors[charCode % colors.length];
};
</script>

<template>
    <header
        class="flex items-center justify-between bg-[#FBF8F2] px-6 py-4 border-b border-gray-200/80 shadow-sm sticky top-0 z-40">
        <div class="flex items-center space-x-3">
            <div class="w-11 h-11 rounded-full border border-gray-300 flex items-center justify-center overflow-hidden shadow-sm relative transition-all text-black"
                :class="userData.foto ? 'bg-white' : getRetroColor(userData.name)">
                <span v-if="!userData.foto" class="font-bold text-base text-gray-800">
                    {{ (userData.name || 'U').charAt(0).toUpperCase() }}
                </span>
                <img v-else :src="'http://127.0.0.1:8000/storage/' + userData.foto" alt="Foto Profil"
                    class="w-full h-full object-cover">
            </div>

            <span class="text-gray-800 font-mono text-sm font-medium">
                Selamat datang, <span class="text-[#0B5D44] font-bold">{{ userData.name || 'User' }}!</span>
            </span>
        </div>

        <div class="flex items-center gap-3">
            <router-link to="/profile"
                class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-lg text-sm transition-all shadow-sm">
                Profil
            </router-link>
            <button @click="$emit('logout')" :disabled="isLoggingOut"
                class="px-3.5 py-2 border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-medium rounded-lg text-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                {{ isLoggingOut ? 'KELUAR...' : 'Keluar' }}
            </button>
        </div>
    </header>
</template>

<style scoped>
.font-mono {
    font-family: 'IBM Plex Mono', monospace;
}
</style>