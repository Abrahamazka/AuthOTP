import { api } from "../services/api";
import Swal from "sweetalert2";

export function useUserActions(masterUsers, centang, tutupModal, refreshData, currentUser) {

    const cekCentang = () => {
        if (currentUser?.value?.id) {
            centang.value = centang.value.filter(id => id !== currentUser.value.id);
        }
        return centang.value;
    };

    const hapusUser = async (user) => {
        if (currentUser?.value?.id && user.id === currentUser.value.id) {
            Swal.fire('Ditolak!', 'Anda tidak bisa menghapus akun sendiri.', 'error');
            return;
        }

        const result = await Swal.fire({
            title: 'Yakin mau dihapus?',
            text: `Akun "${user.name}" akan terhapus secara permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#FF4747',
            cancelButtonColor: '#171A33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#FBF8F2',
            color: '#1F2937'
        });

        if (!result.isConfirmed) return;
        const { ok, data } = await api.delete(`/admin/users/${user.id}`);

        if (ok) {
            Swal.fire({
                title: 'Berhasil!',
                text: data.message || 'User dihapus!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            masterUsers.value = masterUsers.value.filter(u => u.id !== user.id);
        } else {
            Swal.fire({
                title: 'Gagal!',
                text: data.message,
                icon: 'error'
            });
        }
    };

    const resetSandi = async (user) => {
        if (currentUser?.value?.id && user.id === currentUser.value.id) {
            Swal.fire('Ditolak!', 'Anda tidak bisa mereset sandi akun sendiri.', 'error');
        }


        const result = await Swal.fire({
            title: 'Reset Sandi?',
            text: `Yakin mereset Sandi user "${user.name}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#FF4747',
            cancelButtonColor: '#171A33',
            confirmButtonText: 'Ya, Reset!'
        });
        if (!result.isConfirmed) return;
        const { ok, data } = await api.put(`/admin/users/${user.id}/password-reset`, {});

        if (ok) {
            Swal.fire({ title: 'Berhasil!', text: data.message, icon: 'success', timer: 2000, showConfirmButton: false });
        } else {
            Swal.fire({ title: 'Gagal!', text: data.message, icon: 'error' });
        }
    };

    const hapusBanyak = async () => {
        const saveIds = cekCentang();
        if (saveIds.length === 0) return;
        const konfirmasi = await Swal.fire({
            title: 'Yakin hapus banyak?',
            text: `Menghapus ${centang.value.length} data user permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#FF4747',
            confirmButtonText: 'Ya!'
        });

        if (!konfirmasi.isConfirmed) return;
        const { ok, data } = await api.post('/admin/users/manyDelete', { ids: centang.value });

        if (ok) {
            Swal.fire({
                title: 'Berhasil!', text: data?.message, icon: 'success', timer: 2000, showConfirmButton: false
            });
            masterUsers.value = masterUsers.value.filter(u => !centang.value.includes(u.id));
            centang.value = [];
        } else {
            Swal.fire({ title: 'Gagal!', text: data?.message, icon: 'error' });
        }
    };

    const resetSandiBanyak = async () => {
        const saveIds = cekCentang();
        if (saveIds.length === 0) return;
        const konfirmasi = await Swal.fire({
            title: 'Yakin Reset Sandi?',
            text: `Mereset sandi ${centang.value.length} user?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#FF4747',
            confirmButtonText: 'Ya!'
        });

        if (!konfirmasi.isConfirmed) return;
        const { ok, data } = await api.put('/admin/users/manyResetPassword', { ids: centang.value });

        if (ok) {
            Swal.fire({ title: 'Berhasil!', text: data?.message, icon: 'success', timer: 2000, showConfirmButton: false });
            centang.value = [];
        } else {
            Swal.fire({ title: 'Gagal!', text: data?.message, icon: 'error' });
        }
    };

    const kirimDataBanyak = async (dataModal) => {
        const saveIds = cekCentang();
        if (saveIds.length === 0) return;
        const payload = {
            ids: centang.value,
            role: dataModal.role,
            provinsi: dataModal.provinsi,
            kota: dataModal.kota,
            kecamatan: dataModal.kecamatan,
            kelurahan: dataModal.kelurahan
        };

        const { ok, data } = await api.post('/admin/users/manyUpdate', payload);

        if (ok) {
            Swal.fire({ title: 'Berhasil!', text: data?.message, icon: 'success', timer: 2000, showConfirmButton: false });
            centang.value = [];
            tutupModal();
            refreshData();
        } else {
            Swal.fire({ title: 'Gagal!', text: data?.message, icon: 'error' });
        }

    }
    return { hapusUser, resetSandi, hapusBanyak, resetSandiBanyak, kirimDataBanyak };
}