import Swal from 'sweetalert2';

const baseToast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 4000,
    timerProgressBar: true,
    background: '#FAF9F6',
    color: '#1F1E1A',
    customClass: {
        popup: 'rounded-ctrl! border! border-line! shadow-sm! font-sans!',
        title: 'text-[13px]! font-medium!',
        timerProgressBar: 'bg-ink!'
    }
});

export const toast = {
    success: (title, timer = 4000) => baseToast.fire({ icon: 'success', title, timer }),
    error: (title, timer = 4000) => baseToast.fire({icon:'error', title, timer}),
    warning: (title, timer = 4000) => baseToast.fire({ icon: 'warning', title, timer }),
    info: (title, timer = 4000) => baseToast.fire({icon:'info', title, timer})
};