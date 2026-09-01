<script setup>
import { ref, onMounted } from 'vue';
import { api } from '../../services/api';

const props = defineProps({ user: { type: Object, required: true } });
const emit = defineEmits(['close', 'user-updated']);
const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';

const isSubmitting = ref(false);
const pesanSistem = ref({ teks: '', tipe: '' });

const formEdit = ref({
    id: props.user.id, name: props.user.name, email: props.user.email, role: props.user.role,
    provinsi: props.user.provinsi || '', kota: props.user.kota || '',
    kecamatan: props.user.kecamatan || '', kelurahan: props.user.kelurahan || ''
});

const listProvinsi = ref([]); const listKota = ref([]);
const listKecamatan = ref([]); const listKelurahan = ref([]);

const inisialisasiWilayah = async () => {
    try { const res = await fetch(`${API_WILAYAH}/provinces.json`); listProvinsi.value = await res.json(); } catch { return; }
    if (!formEdit.value.provinsi) return;

    const provId = listProvinsi.value.find(p => p.name === formEdit.value.provinsi)?.id;
    if (provId) {
        const resKota = await fetch(`${API_WILAYAH}/regencies/${provId}.json`); listKota.value = await resKota.json();
        if (formEdit.value.kota) {
            const kotaId = listKota.value.find(k => k.name === formEdit.value.kota)?.id;
            if (kotaId) {
                const resKec = await fetch(`${API_WILAYAH}/districts/${kotaId}.json`); listKecamatan.value = await resKec.json();
                if (formEdit.value.kecamatan) {
                    const kecId = listKecamatan.value.find(kc => kc.name === formEdit.value.kecamatan)?.id;
                    if (kecId) { const resKel = await fetch(`${API_WILAYAH}/villages/${kecId}.json`); listKelurahan.value = await resKel.json(); }
                }
            }
        }
    }
};

const onProvinsiChange = async (e) => {
    formEdit.value.kota = ''; formEdit.value.kecamatan = ''; formEdit.value.kelurahan = '';
    listKota.value = []; listKecamatan.value = []; listKelurahan.value = [];
    const idProv = e.target.options[e.target.selectedIndex]?.dataset?.id;
    if (idProv) { const res = await fetch(`${API_WILAYAH}/regencies/${idProv}.json`); listKota.value = await res.json(); }
};
const onKotaChange = async (e) => {
    formEdit.value.kecamatan = ''; formEdit.value.kelurahan = '';
    listKecamatan.value = []; listKelurahan.value = [];
    const idKota = e.target.options[e.target.selectedIndex]?.dataset?.id;
    if (idKota) { const res = await fetch(`${API_WILAYAH}/districts/${idKota}.json`); listKecamatan.value = await res.json(); }
}
const onKecamatanChange = async (e) => {
    formEdit.value.kelurahan = ''; listKelurahan.value = [];
    const idKec = e.target.options[e.target.selectedIndex]?.dataset?.id;
    if (idKec) { const res = await fetch(`${API_WILAYAH}/villages/${idKec}.json`); listKelurahan.value = await res.json(); }
}

const simpanPerubahan = async () => {
    if (!formEdit.value.name || !formEdit.value.email) {
        pesanSistem.value = { teks: 'Nama dan Email wajib diisi!', tipe: 'error' }; return;
    }
    isSubmitting.value = true;
    const { ok, data } = await api.put(`/admin/users/${formEdit.value.id}`, formEdit.value);

    if (ok) { emit('user-updated', data.message || 'Data berhasil diperbarui!'); emit('close'); }
    else {
        const errDetail = data.errors ? Object.values(data.errors).flat().join(', ') : data.message;
        pesanSistem.value = { teks: errDetail || 'Gagal memperbarui user', tipe: 'error' };
    }
    isSubmitting.value = false;
};

onMounted(() => inisialisasiWilayah());
</script>

<template>
    <div
        class="fixed inset-0 bg-[#2B2318]/10 backdrop-blur-sm flex items-center justify-center p-4 z-50 transition-all">
        <div class="flex max-w-2xl w-full max-h-[90vh] shadow-2xl relative">
            <div class="bg-[#FBF6EA] border-2 border-[#2B2318] flex-1 flex flex-col min-h-0">
                <div class="px-6 pt-5 pb-4 border-b-2 border-dashed border-[#2B2318]">
                    <p class="text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Perbarui data pengguna</p>
                    <h2 class="text-xl font-bold">Edit User: {{ formEdit.name }}</h2>
                </div>
                <div class="overflow-y-auto px-6 py-5 flex-1">
                    <div v-if="pesanSistem.teks"
                        class="mb-4 p-2 bg-red-200 text-red-800 text-xs font-bold text-center border-2 border-[#2B2318]">
                        {{ pesanSistem.teks }}
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E]">Data Akun</div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama
                                Lengkap</label>
                            <input type="text" v-model="formEdit.name"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
                            <input type="email" v-model="formEdit.email"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Role
                                Akun</label>
                            <select v-model="formEdit.role"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white cursor-pointer hover:bg-[#EDE0BC] transition-colors">
                                <option value="user">USER</option>
                                <option value="admin">ADMIN</option>
                            </select>
                        </div>
                        <div
                            class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] pt-3 mt-1 border-t border-dashed border-[#C9BFA0]">
                            Alamat Domisili</div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
                            <select v-model="formEdit.provinsi" @change="onProvinsiChange"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Provinsi -</option>
                                <option v-for="prov in listProvinsi" :key="prov.id" :value="prov.name"
                                    :data-id="prov.id">{{ prov.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota /
                                Kabupaten</label>
                            <select v-model="formEdit.kota" @change="onKotaChange"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Kota -</option>
                                <option v-for="kota in listKota" :key="kota.id" :value="kota.name" :data-id="kota.id">{{
                                    kota.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
                            <select v-model="formEdit.kecamatan" @change="onKecamatanChange"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Kecamatan -</option>
                                <option v-for="kec in listKecamatan" :key="kec.id" :value="kec.name" :data-id="kec.id">
                                    {{ kec.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kelurahan</label>
                            <select v-model="formEdit.kelurahan"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs bg-white">
                                <option value="">- Pilih Kelurahan -</option>
                                <option v-for="kel in listKelurahan" :key="kel.id" :value="kel.name">{{ kel.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t-2 border-dashed border-[#2B2318] flex justify-end gap-3">
                    <button @click="$emit('close')"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase hover:bg-[#EDE0BC]">Batal</button>
                    <button @click="simpanPerubahan" :disabled="isSubmitting"
                        class="px-5 py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase disabled:opacity-50">
                        {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>