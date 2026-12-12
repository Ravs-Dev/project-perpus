import { router } from '@inertiajs/vue3';

const IDLE_TIMEOUT_MS = 15 * 60 * 1000; // 15 menit (ubah ke 10 * 1000 untuk tes 10 detik)
let idleTimer = null;
let isMahasiswa = false;
let isListenerAttached = false;

const activityEvents = ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'];

const triggerQrLock = () => {
    if (!isMahasiswa) return;
    if (window.location.pathname.includes('/mahasiswa/wait-qr')) return;

    console.log('[IdleLock] 15 menit tanpa interaksi — mengunci sesi ke halaman QR...');
    router.post('/mahasiswa/qr-lock', {}, { replace: true, 
        onFinish: () => {
            window.location.href = '/mahasiswa/wait-qr';
        }, 
    });
};

const resetIdleTimer = () => {
    if (!isMahasiswa) return;
    if (window.location.pathname.includes('/mahasiswa/wait-qr')) {
        if (idleTimer) clearTimeout(idleTimer);
        return;
    }

    if (idleTimer) clearTimeout(idleTimer);
    idleTimer = setTimeout(triggerQrLock, IDLE_TIMEOUT_MS);
};

export function initIdleQrLock(initialRole) {
    isMahasiswa = initialRole === 'mahasiswa';

    if (!isListenerAttached) {
        activityEvents.forEach((event) => {
            window.addEventListener(event, resetIdleTimer, { passive: true });
        });

        // Update role setiap kali pindah halaman Inertia
        router.on('navigate', (event) => {
            const role = event.detail?.page?.props?.auth?.user?.role;
            isMahasiswa = role === 'mahasiswa';
            resetIdleTimer();
        });

        isListenerAttached = true;
    }

    resetIdleTimer();
}