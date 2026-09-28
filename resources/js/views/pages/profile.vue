<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../services/api';
import ProfileDataForm from '../../components/Profile/ProfileDataForm.vue';
import UpdateEmailForm from '../../components/Profile/UpdateEmailForm.vue';
import UpdatePasswordForm from '../../components/Profile/UpdatePasswordForm.vue';
import DeleteAccount from '../../components/Profile/DeleteAccount.vue';

const router = useRouter();
const profileDataRef = ref(null);
const userRole = localStorage.getItem('USER_ROLE') || 'user';   
const userData = ref({ name: '', foto: null, role: '' });

const fetchProfileInfo = async () => {
    const { ok, status, data } = await api.get('/profil');
    if (status === 401) {
        localStorage.removeItem('JWT_T');
        localStorage.removeItem('USER_ROLE');
        router.replace('/login');
        return;
    }
    if (ok) {
        const user = data?.user || data?.data || data;
        userData.value = { name: user.name, foto: user.foto, role: user.role };
    }
};
const handleEmailBerubah = () => {
    if (profileDataRef.value) {
        profileDataRef.value.loadDataProfil();
    }
};


</script>

<template>
    <div class="bg-[#E6E1D6] min-h-screen">

        <div class="p-4 sm:p-8">
            <div class="max-w-3xl mx-auto bg-[#FBF6EA] border-2 border-[#2B2318] flex flex-col shadow-sm">
                <div class="p-6 sm:p-8">

                    <div class="flex justify-end w-full mb-4">
                        <router-link :to="userRole === 'admin' ? '/admin' : '/index'"
                            class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                            Kembali
                        </router-link>
                    </div>

                    <ProfileDataForm ref="profileDataRef" />
                    <UpdateEmailForm @email-berubah="handleEmailBerubah" />
                    <UpdatePasswordForm />
                    <DeleteAccount />

                </div>
            </div>
        </div>
    </div>
</template>