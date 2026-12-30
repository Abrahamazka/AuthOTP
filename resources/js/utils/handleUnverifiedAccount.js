import Swal from "sweetalert2";
import NProgress from "nprogress";
import { api } from '../services/api';

const alertOpts = {
    background: '#FAF9F6',
    color: '#1F1E1A',
    confirmButtonColor: '#1F1E1A',
    cancelButtonColor: '#8A867C',
    customClass: {
        popup: 'rounded-card! border! border-line! font-sans!',
        confirmButton: 'rounded-ctrl! text-[13px]! font-medium!',
        cancelButton: 'rounded-ctrl! text-[13px]! font-medium!'
    }
};

export async function handleUnverifiedAccount(email, message) {
    const res = await Swal.fire({
        ...alertOpts,
        icon: 'warning',
        title: 'Akun belum aktif',
        text: message || 'Silahkan verifikasi email Anda terlebih dahulu.',
        showCancelButton: true,
        confirmButtonText: 'Kirim ulang email verifikasi',
        cancelButtonText: 'Tutup'
    });

    if (!res.isConfirmed) return;

    NProgress.start();
    const resend = await api.post('/email/resend-verification', { email });
    NProgress.done();

    if(resend.status === 429) {
        Swal.fire({
            ...alertOpts,
            icon: 'warning',
            title: 'Mohon Tunggu',
            text: 'Anda terlalu sering meminta link verifikasi. Silakan tunggu beberapa menit sebelum mencoba lagi.'
        });
    } else if (resend.ok) {
        Swal.fire({
            ...alertOpts,
            icon: 'success',
            title: 'Berhasil',
            text: resend.data?.message || 'Berhasil mengirim ulang link ke email!' 
        });
    } else {
        Swal.fire({
            ...alertOpts,
            icon: 'error',
            title: 'Gagal',
            text: resend.data?.message || 'Gagal mengirim ulang email.'
        });
    }
}