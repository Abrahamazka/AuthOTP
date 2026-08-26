<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const API_URL = '/api';

const isEditing = ref(false);
const isLoading = ref(false);
const isSavingProfil = ref(false);
const isSendingOtp = ref(false);
const isVerifyingOtp = ref(false);
const isSavingPw = ref(false);
const userRole = localStorage.getItem('USER_ROLE') || 'user';

const hitungMundurOtp = ref(0);
let timerOtp = null;

const mulaiHitungMundur = (detik = 60) => {
    hitungMundurOtp.value = detik;
    if (timerOtp) clearInterval(timerOtp);

    timerOtp = setInterval(() => {
        if (hitungMundurOtp.value > 0) {
            hitungMundurOtp.value--;
        } else {
            clearInterval(timerOtp);
        }
    }, 1000);
};

const loadDataProfil = async () => {
    const token = localStorage.getItem('JWT_T');
    if (!token) {
        router.replace('/index');
        return;
    }
    try {
        const res = await fetch(`${API_URL}/profil`, {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        if (res.status === 401) {
            localStorage.removeItem('JWT_T');
            localStorage.removeItem('USER_ROLE');
            router.replace('/login');
            return;
        }
        const response = await res.json();

        if (res.ok) {
            const user = response.user || response.data || response;

            profil.value = {
                name: user.name || '-',
                email: user.email || '-',
                provinsi: user.provinsi || '-',
                kota: user.kota || '-',
                kecamatan: user.kecamatan || '-',
                kelurahan: user.kelurahan || '-',
                foto: user.foto || null
            };

            formProfil.value = {
                name: user.name || '',
                provinsi: user.provinsi || '',
                kota: user.kota || '',
                kecamatan: user.kecamatan || '',
                kelurahan: user.kelurahan || ''
            };
        } else {
            pesanSistem.value = { teks: 'Gagal memuat profil', tipe: 'error' };
        }
    } catch (err) {
        pesanSistem.value = { teks: 'Gagal terhubung ke server', tipe: 'error' };
    }
};

onMounted(() => {
    loadDataProfil();
})

const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';
const daftarProvinsi = ref([]);
const cariProvinsi = ref('');
const isProvinsiOpen = ref(false);
const daftarKota = ref([]);
const cariKota = ref('');
const isKotaOpen = ref(false);
const daftarKecamatan = ref([]);
const cariKecamatan = ref('');
const isKecamatanOpen = ref(false);
const daftarKelurahan = ref([]);
const cariKelurahan = ref('');
const isKelurahanOpen = ref(false);

const tutupDropdown = () => {
    isProvinsiOpen.value = false;
    isKotaOpen.value = false;
    isKecamatanOpen.value = false;
    isKelurahanOpen.value = false;
}

const filteredProvinsi = computed(() => {
    if (!cariProvinsi.value.trim()) return daftarProvinsi.value;
    return daftarProvinsi.value.filter(prov =>
        prov.name.toLowerCase().includes(cariProvinsi.value.toLowerCase())
    );
});

const pilihProvinsi = (prov) => {
    formProfil.value.provinsi = prov.name;
    isProvinsiOpen.value = false;
    cariProvinsi.value = '';
    onProvinsiChange();
}

const fetchProvinsi = async () => {
    try {
        const res = await fetch(`${API_WILAYAH}/provinces.json`);
        daftarProvinsi.value = await res.json();
    } catch (e) {
        console.error('Gagal memuat data provinsi:', e);
    }
};

const onProvinsiChange = async () => {
    const selected = daftarProvinsi.value.find(p => p.name === formProfil.value.provinsi);

    daftarKota.value = [];
    daftarKecamatan.value = [];
    daftarKelurahan.value = [];
    formProfil.value.kota = '';
    formProfil.value.kecamatan = '';
    formProfil.value.kelurahan = '';

    if (!selected) return;

    try {
        const res = await fetch(`${API_WILAYAH}/regencies/${selected.id}.json`);
        daftarKota.value = await res.json();
    } catch (e) {
        console.error('Gagal memuat data kecamatan:', e);
    }
}

const filteredKota = computed(() => {
    if (!cariKota.value.trim()) return daftarKota.value;
    return daftarKota.value.filter(kota =>
        kota.name.toLowerCase().includes(cariKota.value.toLowerCase())
    );
});

const pilihKota = (kota) => {
    formProfil.value.kota = kota.name;
    isKotaOpen.value = false;
    cariKota.value = '';
    onKotaChange();
};

const onKotaChange = async () => {
    const selected = daftarKota.value.find(k => k.name === formProfil.value.kota);

    daftarKecamatan.value = [];
    daftarKelurahan.value = [];
    formProfil.value.kecamatan = '';
    formProfil.value.kelurahan = '';

    if (!selected) return;

    try {
        const res = await fetch(`${API_WILAYAH}/districts/${selected.id}.json`);
        daftarKecamatan.value = await res.json();
    } catch (e) {
        console.error('Gagal memuat data kecamatan:', e);
    }
};

const filteredKecamatan = computed(() => {
    if (!cariKecamatan.value.trim()) return daftarKecamatan.value;
    return daftarKecamatan.value.filter(kec =>
        kec.name.toLowerCase().includes(cariKecamatan.value.toLowerCase())
    );
});

const pilihKecamatan = (kec) => {
    formProfil.value.kecamatan = kec.name;
    isKecamatanOpen.value = false;
    cariKecamatan.value = '';
    onKecamatanChange();
}

const onKecamatanChange = async () => {
    const selected = daftarKecamatan.value.find(k => k.name === formProfil.value.kecamatan);

    daftarKelurahan.value = [];
    formProfil.value.kelurahan = '';

    if (!selected) return;

    try {
        const res = await fetch(`${API_WILAYAH}/villages/${selected.id}.json`);
        daftarKelurahan.value = await res.json();
    } catch (e) {
        console.error('Gagal memuat data kelurahan:', e);
    }
};

const filteredKelurahan = computed(() => {
    if (!cariKelurahan.value.trim()) return daftarKelurahan.value;
    return daftarKelurahan.value.filter(kel =>
        kel.name.toLowerCase().includes(cariKelurahan.value.toLowerCase())
    );
});

const pilihKelurahan = (kel) => {
    formProfil.value.kelurahan = kel.name;
    isKelurahanOpen.value = false;
    cariKelurahan.value = '';
}

const syncDataWil = async () => {
    if (daftarProvinsi.value.length === 0) {
        await fetchProvinsi();
    }
    if (formProfil.value.provinsi) {
        const prov = daftarProvinsi.value.find(p => p.name === formProfil.value.provinsi);
        if (prov) {
            try {
                const resKota = await fetch(`${API_WILAYAH}/regencies/${prov.id}.json`);
                daftarKota.value = await resKota.json();
            } catch (e) { console.error(e); }
        }
    }
    if (formProfil.value.kota) {
        const kota = daftarKota.value.find(k => k.name === formProfil.value.kota)
        if (kota) {
            try {
                const resKec = await fetch(`${API_WILAYAH}/districts/${kota.id}.json`);
                daftarKecamatan.value = await resKec.json();
            } catch (e) { console.error(e); }
        }
    }
    if (formProfil.value.kecamatan) {
        const kec = daftarKecamatan.value.find(k => k.name === formProfil.value.kecamatan)
        if (kec) {
            try {
                const resKel = await fetch(`${API_WILAYAH}/villages/${kec.id}.json`);
                daftarKelurahan.value = await resKel.json();
            } catch (e) { console.error(e); }
        }
    }
};

const provinsiRef = ref(null);
const kotaRef = ref(null);
const kecamatanRef = ref(null);
const kelurahanRef = ref(null);

const handleClickOutside = (event) => {
    if (provinsiRef.value && !provinsiRef.value.contains(event.target)) {
        isProvinsiOpen.value = false;
    }
    if (kotaRef.value && !kotaRef.value.contains(event.target)) {
        isKotaOpen.value = false;
    }
    if (kecamatanRef.value && !kecamatanRef.value.contains(event.target)) {
        isKecamatanOpen.value = false;
    }
    if (kelurahanRef.value && !kelurahanRef.value.contains(event.target)) {
        isKelurahanOpen.value = false;
    }
}

onMounted(() => {
    loadDataProfil();
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

const handleMulaiEdit = async () => {
    isEditing.value = true;
    await syncDataWil();
};

const handleBatalEdit = async () => {
    isEditing.value = false;

    formProfil.value = {
        name: profil.value.name,
        provinsi: profil.value.provinsi,
        kota: profil.value.kota,
        kecamatan: profil.value.kecamatan,
        kelurahan: profil.value.kelurahan
    };

    cariProvinsi.value = '';
    cariKota.value = '';
    cariKecamatan.value = '';
    cariKelurahan.value = '';

    await syncDataWil();
}

const profil = ref({
    name: '-',
    email: '-',
    provinsi: '-',
    kota: '-',
    kecamatan: '-',
    kelurahan: '-',
    foto: null
});

const formProfil = ref({
    name: '',
    provinsi: '',
    kota: '',
    kecamatan: '',
    kelurahan: ''
});

const tahapEmail = ref(1);
const formEmail = ref({
    current_password: '',
    new_email: '',
    otp: ''
});

const formPassword = ref({
    current_password: '',
    new_password: '',
    new_password_confirmation: ''
});

const showPw = ref({
    emailCurrent: false,
    current: false,
    new: false,
    confirm: false
});

const pesanSistem = ref({ teks: '', tipe: '' });
const pesanEmail = ref({ teks: '', tipe: '' });
const pesanPassword = ref({ teks: '', tipe: '' });

const handlePilihFoto = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    const token = localStorage.getItem('JWT_T');
    const formData = new FormData();
    formData.append('foto', file);

    pesanSistem.value = { teks: 'Mengunggah foto...', tipe: 'sukses' };

    try {
        const res = await fetch(`${API_URL}/profil/foto`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await res.json();

        if (res.ok) {
            pesanSistem.value = {
                teks: data.message || 'Foto profil berhasil diperbarui!',
                tipe: 'sukses'
            };
            await loadDataProfil();
            setTimeout(() => {
                pesanSistem.value = { teks: '', tipe: '' };
            }, 4000);
        } else {
            let errorMsg = data.message || 'Gagal mengunggah foto.';
            if (data.errors?.foto) {
                errorMsg = data.errors.foto.join(', ');
            }
            pesanSistem.value = { teks: errorMsg, tipe: 'error' };
        }
    } catch {
        pesanSistem.value = { teks: 'Terjadi kesalahan koneksi pada server.', tipe: 'error' };
    } finally {
        event.target.value = '';
    }
};

const handleHapusFoto = async () => {
    if (!confirm('Yakin menghapus foto profil?')) return;

    const token = localStorage.getItem('JWT_T');
    pesanSistem.value = { teks: 'Menghapus foto...', tipe: 'sukses' };

    try {
        const res = await fetch(`${API_URL}/profil/foto`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        const data = await res.json();

        if (res.ok) {
            pesanSistem.value = {
                teks: data.message || 'Foto profil berhasil dihapus!',
                tipe: 'sukses'
            };
            await loadDataProfil();
            setTimeout(() => {
                pesanSistem.value = { teks: '', tipe: '' };
            }, 4000);
        } else {
            pesanSistem.value = {
                teks: data.message || 'Gagal menghapus foto.',
                tipe: 'error'
            };
        }
    } catch {
        pesanSistem.value = { teks: 'Terjadi kesalahan koneksi server.', tipe: 'error' };
    }
};

const handleSimpanProfil = async () => {
    if (!formProfil.value.name.trim()) {
        pesanSistem.value = { teks: 'Nama lengkap wajib diisi!', tipe: 'error' };
        return;
    }
    const token = localStorage.getItem('JWT_T');
    isLoading.value = true;
    pesanSistem.value = { teks: '', tipe: '' }

    try {
        const res = await fetch(`${API_URL}/profil/update`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                name: formProfil.value.name,
                provinsi: formProfil.value.provinsi,
                kota: formProfil.value.kota,
                kecamatan: formProfil.value.kecamatan,
                kelurahan: formProfil.value.kelurahan
            })
        });
        const data = await res.json();

        if (res.ok) {
            pesanSistem.value = {
                teks: data.message || 'Profil berhasil diperbarui!',
                tipe: 'sukses'
            };

            await loadDataProfil();
            isEditing.value = false;
            setTimeout(() => {
                pesanSistem.value = { teks: '', tipe: '' };
            }, 4000);
        } else {
            let errorMsg = data.message || 'Gagal menyimpan profil.';
            if (data.errors) {
                errorMsg = Object.values(data.errors).flat().join(', ');
            }
            pesanSistem.value = { teks: errorMsg, tipe: 'error' };
        }
    } catch {
        pesanSistem.value = { teks: 'Terjadi kesalahan koneksi server.', tipe: 'error' };
    } finally {
        isLoading.value = false;
    }
};

const handleKirimOtpEmail = async () => {
    if (isSendingOtp.value) return;
    pesanEmail.value = { teks: '', tipe: '' };

    if (!formEmail.value.current_password || !formEmail.value.new_email) {
        pesanEmail.value = { teks: 'Password saat ini dan email baru wajib diisi!', tipe: 'error' };
        return;
    }
    const token = localStorage.getItem('JWT_T');
    isSendingOtp.value = true;

    try {
        const res = await fetch(`${API_URL}/profil/email/request-otp`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }, body: JSON.stringify({
                current_password: formEmail.value.current_password,
                new_email: formEmail.value.new_email
            })
        });

        const data = await res.json();

        if (res.ok) {
            pesanEmail.value = {
                teks: data.message || 'Kode OTP telah dikirim!',
                tipe: 'sukses'
            };
            tahapEmail.value = 2;
            mulaiHitungMundur(60);
        } else {
            let errorMsg = data.message || 'Gagal mengirim OTP.';
            if (data.errors) {
                errorMsg = Object.values(data.errors).flat().join(', ');
            }
            pesanEmail.value = { teks: errorMsg, tipe: 'error' };
        }
    } catch {
        pesanEmail.value = { teks: 'Terjadi kesalahan koneksi server.', tipe: 'error' };
    } finally {
        isSendingOtp.value = false;
    }
};

const handleKirimUlangOtp = async () => {
    if (hitungMundurOtp.value > 0 || isLoading.value) return;

    await handleKirimOtpEmail();
    if (tahapEmail.value === 2) {
        mulaiHitungMundur(60);
    }
};

onUnmounted(() => {
    if (timerOtp) clearInterval(timerOtp);
    document.removeEventListener('click', handleClickOutside);
});

const handleVerifikasiOtpEmail = async () => {
    if (isVerifyingOtp.value) return;
    pesanEmail.value = { teks: '', tipe: '' };

    if (!formEmail.value.otp || formEmail.value.otp.trim().length !== 8) {
        pesanEmail.value = { teks: 'Masukkan 8 digit kode OTP yang valid!', tipe: 'error' };
        return;
    }
    const token = localStorage.getItem('JWT_T');
    isVerifyingOtp.value = true;

    try {
        const res = await fetch(`${API_URL}/profil/email/verify-otp`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                new_email: formEmail.value.new_email,
                otp: formEmail.value.otp.trim()
            })
        });
        const data = await res.json();

        if (res.ok) {
            pesanEmail.value = {
                teks: data.message || 'Email berhasil diperbarui!',
                tipe: 'sukses'
            };
            formEmail.value = { current_password: '', new_email: '', otp: '' };
            tahapEmail.value = 1;

            await loadDataProfil();

            setTimeout(() => {
                pesanEmail.value = { teks: '', tipe: '' };
            }, 4000);
        } else {
            pesanEmail.value = {
                teks: data.message || 'Kode OTP salah atau kedaluwarsa.',
                tipe: 'error'
            };
        }
    } catch {
        pesanEmail.value = { teks: 'Terjadi kesalahan koneksi server.', tipe: 'error' };
    } finally {
        isVerifyingOtp.value = false;
    }
};

const handleGantiPassword = async () => {
    if (isSavingPw.value) return;

    pesanPassword.value = { teks: '', tipe: '' };

    if (!formPassword.value.current_password || !formPassword.value.new_password || !formPassword.value.new_password_confirmation) {
        pesanPassword.value = { teks: 'Semua kolom password wajib diisi!', tipe: 'error' };
        return;
    }
    if (formPassword.value.new_password !== formPassword.value.new_password_confirmation) {
        pesanPassword.value = { teks: 'Konfirmasi password baru tidak cocok!', tipe: 'error' };
        return;
    }
    if (formPassword.value.new_password.length < 12) {
        pesanPassword.value = { teks: 'Password baru minimal 8 karakter!', tipe: 'error' };
        return;
    }
    const token = localStorage.getItem('JWT_T');
    isSavingPw.value = true;

    try {
        const res = await fetch(`${API_URL}/profil/password`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                current_password: formPassword.value.current_password,
                new_password: formPassword.value.new_password,
                new_password_confirmation: formPassword.value.new_password_confirmation
            })
        });

        const data = await res.json();

        if (res.ok) {
            pesanPassword.value = {
                teks: data.message || 'Password berhasil diperbarui!',
                tipe: 'sukses'
            };

            formPassword.value = {
                current_password: '',
                new_password: '',
                new_password_confirmation: ''
            };
            setTimeout(() => {
                pesanPassword.value = { teks: '', tipe: '' };
            }, 4000);
        } else {
            let errorMsg = data.message || 'Gagal mengubah password';
            if (data.errors) {
                errorMsg = Object.values(data.errors).flat().join(', ');
            }
            pesanPassword.value = { teks: errorMsg, tipe: 'error' };
        }
    } catch {
        pesanPassword.value = { teks: 'Terjadi kesalahan koneksi server.', tipe: 'error' };
    } finally {
        isSavingPw.value = false;
    }
};
</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen p-4 sm:p-8">
        <div class="max-w-3xl mx-auto bg-[#FBF6EA] border-2 border-[#2B2318] flex flex-col shadow-sm">

            <div class="p-6 sm:p-8">
                <div class="flex justify-end w-full mb-4">
                    <router-link :to="userRole === 'admin' ? '/admin' : '/index'"
                        class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                        Kembali
                    </router-link>
                </div>

                <div v-if="pesanSistem.teks"
                    :class="pesanSistem.tipe === 'sukses' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                    class="mb-6 p-3 border-2 border-[#2B2318] text-xs font-bold text-center uppercase">
                    {{ pesanSistem.teks }}
                </div>

                <div class="flex flex-col items-center mb-8">
                    <div
                        class="w-24 h-24 rounded-full border-2 border-[#2B2318] flex items-center justify-center text-3xl font-bold shadow-sm overflow-hidden relative bg-white">
                        <img v-if="profil.foto" :src="'http://127.0.0.1:8000/storage/' + profil.foto"
                            class="w-full h-full object-cover">
                        <span v-else class="text-gray-800 uppercase">{{ (profil.name || 'U').charAt(0) }}</span>
                    </div>

                    <div class="flex gap-2 mt-4">
                        <input type="file" ref="fileInput" @change="handlePilihFoto" class="hidden" accept="image/*">
                        <button @click="$refs.fileInput.click()"
                            class="border-2 border-[#2B2318] bg-amber-300 px-3 py-1 text-[10px] font-bold uppercase hover:bg-amber-400 transition-colors">
                            Pilih Foto
                        </button>
                        <button v-if="profil.foto" @click="handleHapusFoto"
                            class="border-2 border-[#2B2318] bg-red-400 px-3 py-1 text-[10px] font-bold uppercase hover:bg-red-500 transition-colors">
                            Hapus
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5 text-sm">
                    <div
                        class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] border-b-2 border-[#2B2318] pb-1">
                        Data Pribadi
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                            Nama Lengkap
                        </label>
                        <div v-if="!isEditing"
                            class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold min-h-[36px] flex items-center">
                            {{ profil.name }}
                        </div>
                        <input v-else type="text" v-model="formProfil.name"
                            class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                            Email
                        </label>
                        <div
                            class="w-full border-2 border-[#2B2318] bg-[#E6E1D6] text-gray-500 p-2 text-xs font-bold min-h-[36px] flex items-center cursor-not-allowed">
                            {{ profil.email }}
                        </div>
                    </div>

                    <div
                        class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] border-b-2 border-[#2B2318] pb-1 mt-2">
                        Alamat Domisili
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                            Provinsi
                        </label>

                        <div v-if="!isEditing"
                            class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                            {{ profil.provinsi }}
                        </div>

                        <div v-else class="relative" ref="provinsiRef">
                            <button type="button" @click="isProvinsiOpen = !isProvinsiOpen"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left">
                                <span :class="!formProfil.provinsi ? 'text-gray-400' : 'text-black'">
                                    {{ formProfil.provinsi || '-- Pilih Provinsi --' }}
                                </span>
                                <span class="text-[10px]">{{ isProvinsiOpen ? '▲' : '▼' }}</span>
                            </button>

                            <div v-if="isProvinsiOpen"
                                class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">

                                <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                    <input type="text" v-model="cariProvinsi" placeholder="CARI PROVINSI..."
                                        class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                        autofocus>
                                </div>

                                <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                    <li v-for="prov in filteredProvinsi" :key="prov.id" @click="pilihProvinsi(prov)"
                                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                        {{ prov.name }}
                                    </li>
                                    <li v-if="filteredProvinsi.length === 0"
                                        class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">
                                        Provinsi Tidak Ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                            Kota / Kabupaten
                        </label>

                        <div v-if="!isEditing"
                            class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                            {{ profil.kota }}
                        </div>

                        <div v-else class="relative" ref="kotaRef">
                            <button type="button" @click="isKotaOpen = !isKotaOpen" :disabled="daftarKota.length === 0"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                                <span :class="!formProfil.kota ? 'text-gray-400' : 'text-black'">
                                    {{ formProfil.kota || (daftarKota.length ? '-- Pilih Kota / Kabupaten --' : 'Pilih Provinsi Terlebih Dahulu') }}
                                </span>
                                <span class="text-[10px]">{{ isKotaOpen ? '▲' : '▼' }}</span>
                            </button>

                            <div v-if="isKotaOpen"
                                class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">

                                <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                    <input type="text" v-model="cariKota" placeholder="CARI KOTA..."
                                        class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                        autofocus>
                                </div>

                                <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                    <li v-for="kota in filteredKota" :key="kota.id" @click="pilihKota(kota)"
                                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                        {{ kota.name }}
                                    </li>
                                    <li v-if="filteredKota.length === 0"
                                        class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">
                                        Kota / Kabupaten Tidak Ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                            Kecamatan
                        </label>

                        <div v-if="!isEditing"
                            class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                            {{ profil.kecamatan }}
                        </div>

                        <div v-else class="relative" ref="kecamatanRef">
                            <button type="button" @click="isKecamatanOpen = !isKecamatanOpen"
                                :disabled="daftarKecamatan.length === 0"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                                <span :class="!formProfil.kecamatan ? 'text-gray-400' : 'text-black'">
                                    {{ formProfil.kecamatan || (daftarKecamatan.length ? '-- Pilih Kecamatan --' :
                                        'Pilih Kota Terlebih Dahulu') }}
                                </span>
                                <span class="text-[10px]">{{ isKecamatanOpen ? '▲' : '▼' }}</span>
                            </button>

                            <div v-if="isKecamatanOpen"
                                class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">

                                <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                    <input type="text" v-model="cariKecamatan" placeholder="CARI KECAMATAN..."
                                        class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                        autofocus>
                                </div>

                                <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                    <li v-for="kec in filteredKecamatan" :key="kec.id" @click="pilihKecamatan(kec)"
                                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                        {{ kec.name }}
                                    </li>
                                    <li v-if="filteredKecamatan.length === 0"
                                        class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">
                                        Kecamatan Tidak Ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                            Kelurahan
                        </label>

                        <div v-if="!isEditing"
                            class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center">
                            {{ profil.kelurahan }}
                        </div>

                        <div v-else class="relative" ref="kelurahanRef">
                            <button type="button" @click="isKelurahanOpen = !isKelurahanOpen"
                                :disabled="daftarKelurahan.length === 0"
                                class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC] flex justify-between items-center text-left disabled:bg-gray-200 disabled:cursor-not-allowed">
                                <span :class="!formProfil.kelurahan ? 'text-gray-400' : 'text-black'">
                                    {{ formProfil.kelurahan || (daftarKelurahan.length ? '-- Pilih Kelurahan --' :
                                        'Pilih Kecamatan Terlebih Dahulu') }}
                                </span>
                                <span class="text-[10px]">{{ isKelurahanOpen ? '▲' : '▼' }}</span>
                            </button>

                            <div v-if="isKelurahanOpen"
                                class="absolute z-50 left-0 right-0 mt-1 bg-white border-2 border-[#2B2318] shadow-lg max-h-56 flex flex-col">

                                <div class="p-1.5 border-b-2 border-[#2B2318] bg-[#FBF6EA]">
                                    <input type="text" v-model="cariKelurahan" placeholder="CARI KELURAHAN..."
                                        class="w-full p-1.5 text-xs font-bold uppercase border-2 border-[#2B2318] bg-white outline-none focus:bg-[#EDE0BC]"
                                        autofocus>
                                </div>

                                <ul class="overflow-y-auto max-h-40 divide-y divide-gray-100">
                                    <li v-for="kel in filteredKelurahan" :key="kel.id" @click="pilihKelurahan(kel)"
                                        class="p-2 text-xs font-bold uppercase hover:bg-[#EDE0BC] cursor-pointer transition-colors">
                                        {{ kel.name }}
                                    </li>
                                    <li v-if="filteredKelurahan.length === 0"
                                        class="p-2.5 text-xs text-gray-500 font-bold uppercase text-center">
                                        Kelurahan Tidak Ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-2 mt-2">
                        <button v-if="!isEditing" @click="handleMulaiEdit"
                            class="w-full py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase tracking-wider transition-colors">
                            Edit Profil
                        </button>

                        <div v-else class="flex gap-2 w-full">
                            <button @click="handleBatalEdit"
                                class="flex-1 py-2 border-2 border-[#2B2318] bg-[#EDE0BC] text-black hover:bg-[#DED2AE] text-xs font-bold uppercase tracking-wider transition-colors">
                                Batal
                            </button>
                            <button @click="handleSimpanProfil"
                                class="flex-1 py-2 border-2 border-[#2B2318] bg-[#B4F0C3] text-black hover:bg-[#93ECA8] text-xs font-bold uppercase tracking-wider transition-colors">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t-2 border-dashed border-[#2B2318]">
                    <h3 class="text-[12px] font-bold text-black uppercase tracking-widest mb-4">Ganti Email Akun</h3>

                    <div v-if="tahapEmail === 1" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                                    Password Saat Ini
                                </label>
                                <div class="relative flex items-center">
                                    <input :type="showPw.emailCurrent ? 'text' : 'password'"
                                        v-model="formEmail.current_password"
                                        class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]"
                                        placeholder="••••••••">
                                    <button type="button" @click="showPw.emailCurrent = !showPw.emailCurrent"
                                        class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                                        <svg v-if="!showPw.emailCurrent" class="w-4 h-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                                    Email Baru
                                </label>
                                <input type="email" v-model="formEmail.new_email"
                                    class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]"
                                    placeholder="emailbaru@gmail.com">
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button @click="handleKirimOtpEmail" type="button" :disabled="isLoading"
                                class="px-6 py-2 border-2 border-[#2B2318] bg-yellow-400 text-black text-xs font-bold uppercase hover:bg-yellow-500 transition-colors">
                                {{ isSendingOtp ? 'Mengirim...' : 'Kirim kode OTP' }}
                            </button>
                        </div>
                    </div>

                    <div v-else class="space-y-4">
                        <div
                            class="bg-[#EDE0BC] border-2 border-[#2B2318] p-3 text-center text-xs font-bold text-gray-800">
                            Kode OTP telah dikirim ke: <span class="text-blue-700 underline font-extrabold">{{
                                formEmail.new_email }}</span>
                            <div class="text-[10px] text-red-600 uppercase mt-1 tracking-wider font-extrabold">
                                Kode hanya berlaku selama 1 menit !
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1 text-center">
                                Masukkan 8 Digit Kode OTP
                            </label>
                            <input type="text" v-model="formEmail.otp" maxlength="8"
                                class="w-48 mx-auto block text-center tracking-[0.5em] text-lg font-extrabold border-2 border-[#2B2318] p-2 bg-white outline-none focus:bg-[#EDE0BC]"
                                placeholder="12345678">
                            <div class="text-center mt-2">
                                <span v-if="hitungMundurOtp > 0" class="text-[11px] font-bold text-gray-500 uppercase">
                                    Kirim ulang kode dalam <span class="text-black font-extrabold">{{ hitungMundurOtp
                                        }}s</span>
                                </span>
                                <button v-else type="button" @click="handleKirimUlangOtp" :disabled="isLoading"
                                    class="text-[11px] font-bold text-blue-700 hover:text-blue-900 underline uppercase cursor-pointer">
                                    {{ isVerifyingOtp ? 'Mengirim Ulang...' : 'Kirim Ulang Kode OTP' }}
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <button @click="tahapEmail = 1" type="button"
                                class="px-6 py-2 border-2 border-[#2B2318] bg-red-400 text-xs font-bold hover:bg-red-500 uppercase">
                                Batal
                            </button>
                            <button @click="handleVerifikasiOtpEmail" type="button"
                                class="px-6 py-2 border-2 border-[#2B2318] bg-green-400 text-black text-xs font-bold uppercase hover:bg-green-500 transition-colors">
                                Verifikasi & Simpan Email
                            </button>
                        </div>
                    </div>

                    <div v-if="pesanEmail.teks"
                        :class="pesanEmail.tipe === 'sukses' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                        class="mt-4 text-xs font-bold text-center uppercase p-2 border-2 border-[#2B2318]">
                        {{ pesanEmail.teks }}
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t-2 border-dashed border-[#2B2318]">
                    <h3 class="text-[12px] font-bold text-black uppercase tracking-widest mb-4">Ganti Password</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                                Password Saat Ini
                            </label>
                            <div class="relative flex items-center">
                                <input :type="showPw.current ? 'text' : 'password'"
                                    v-model="formPassword.current_password"
                                    class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                                <button type="button" @click="showPw.current = !showPw.current"
                                    class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                                    <svg v-if="!showPw.current" class="w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                                Password Baru
                            </label>
                            <div class="relative flex items-center">
                                <input :type="showPw.new ? 'text' : 'password'" v-model="formPassword.new_password"
                                    class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                                <button type="button" @click="showPw.new = !showPw.new"
                                    class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                                    <svg v-if="!showPw.new" class="w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">
                                Konfirmasi Password Baru
                            </label>
                            <div class="relative flex items-center">
                                <input :type="showPw.confirm ? 'text' : 'password'"
                                    v-model="formPassword.new_password_confirmation"
                                    class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                                <button type="button" @click="showPw.confirm = !showPw.confirm"
                                    class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318]">
                                    <svg v-if="!showPw.confirm" class="w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="pesanPassword.teks"
                        :class="pesanPassword.tipe === 'sukses' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                        class="mt-4 text-xs font-bold text-center uppercase p-2 border-2 border-[#2B2318]">
                        {{ pesanPassword.teks }}
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button @click="handleGantiPassword" type="button" :disabled="isLoading"
                            class="px-6 py-2 border-2 border-[#2B2318] bg-blue-400 text-black text-xs font-bold uppercase hover:bg-blue-500 transition-colors">
                            {{ isSavingPw ? 'Menyimpan...' : 'Simpan Password' }}
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>