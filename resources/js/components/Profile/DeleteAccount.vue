<script setup>
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import { api } from '../../services/api';

const router = useRouter();

const handleHapusAkun = () => {
    const terbuka = `
        <svg v-if="!showPw.new" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
    `;

    const tertutup = `
        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
        </svg>
    `;

    Swal.fire({
        title: 'HAPUS AKUN?',
        text: 'Tindakan ini tidak dapat dibatalkan. Seluruh data akan lenyap.',
        icon: 'warning',
        html: `<div style="position: relative; margin-top: 15px;">
                <input type="password" id="custom-swal-pwd" class="swal2-input" placeholder="Masukkan password Anda..." style="width: 100%; box-sizing: border-box; padding-right: 40px; margin: 0;">
                <span id="custom-pwd" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; user-select: none; display: flex; align-items: center;">
                    ${terbuka}
                </span>
               </div>`,
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#171A33',
        cancelButtonColor: '#6B7280',
        showLoaderOnConfirm: true,
        didOpen: () => {
            const input = document.getElementById('custom-swal-pwd');
            const toggle = document.getElementById('custom-pwd');

            toggle.addEventListener('click', () => {
                if (input.type === 'password') {
                    input.type = 'text';
                    toggle.innerHTML = tertutup;
                } else {
                    input.type = 'password';
                    toggle.innerHTML = terbuka;
                }
            });

            input.addEventListener('keyup', (e) => {
                if (e.key === 'enter') {
                    Swal.clickConfirm();
                }
            });
        },

        preConfirm: async () => {
            const password = document.getElementById('custom-swal-pwd').value;
            if (!password) {
                Swal.showValidationMessage('Password tidak boleh kosong!');
                return false;
            }

            const { ok, data } = await api.delete('/profil', { password });

            if (!ok) {
                Swal.showValidationMessage(data?.message || 'Password salah.');
                return false;
            }
            return data;
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            localStorage.removeItem('JWT_T');
            localStorage.removeItem('USER_ROLE');

            Swal.fire({
                icon: "success",
                title: 'Akun dihapus!',
                showConfirmButton: false,
            }).then(() => {
                router.replace('/login');
            });
        }
    });
};
</script>

<template>
    <div class="mt-8 border-t-2 border-[#2B2318] pt-4">
        <button type="button" @click="handleHapusAkun"
            class="w-full py-3 border-2 border-[#2B2318] bg-red-400 text-[#2B2318] hover:bg-red-500 text-xs font-black uppercase tracking-widest transition-colors">
            Hapus Akun
        </button>
    </div>
</template>