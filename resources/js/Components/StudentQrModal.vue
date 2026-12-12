<script setup>
import { ref, watch, onUnmounted } from 'vue';
import QrcodeVue from 'qrcode.vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false
    },
    token: {
        type: String,
        default: ''
    },
    title: {
        type: String,
        default: 'Kode QR Perpustakaan'
    },
    subtitle: {
        type: String,
        default: 'Tunjukkan QR ini ke Scanner Admin perpustakaan'
    },
    expiresAt: {
        type: String,
        default: ''
    },
    durationSeconds: {
        type: Number,
        default: 300 // Default 5 menit (300 detik)
    },
    isSessionQr: {
        type: Boolean,
        default: true // false jika dipakai untuk QR kartu anggota permanen
    }
});

const emit = defineEmits(['close', 'expired']);

const remainingSeconds = ref(props.durationSeconds);
let timerInterval = null;

const clearTimer = () => {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
};

const startTimer = () => {
    clearTimer();
    if (!props.isSessionQr) return;

    remainingSeconds.value = props.durationSeconds;
    timerInterval = setInterval(() => {
        if (remainingSeconds.value > 0) {
            remainingSeconds.value--;
        } else {
            clearTimer();
            emit('expired');
        }
    }, 1000);
};

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen && props.token) {
            startTimer();
        } else {
            clearTimer();
        }
    },
    { immediate: true }
);

onUnmounted(() => {
    clearTimer();
});

const formatTime = (totalSeconds) => {
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;
    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
};
</script>

<template>
    <div
        v-if="open"
        @click.self="emit('close')"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50"
    >
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl border border-slate-100">
            <!-- Judul & Keterangan -->
            <h3 class="font-bold text-lg text-slate-900 mb-1">
                {{ title }}
            </h3>
            <p class="text-xs text-slate-500 mb-3">
                {{ subtitle }}
            </p>

            <!-- Badge Hitung Mundur Sesi QR -->
            <div v-if="isSessionQr" class="mb-4">
                <span
                    v-if="remainingSeconds > 0"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200"
                >
                    Berlaku: {{ formatTime(remainingSeconds) }}
                    <span v-if="expiresAt" class="text-[11px] font-normal text-amber-600">
                        (s/d {{ expiresAt }})
                    </span>
                </span>
                <span
                    v-else
                    class="inline-flex items-center text-xs font-semibold px-3 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-200"
                >
                    Sesi QR kedaluwarsa, silakan buat ulang
                </span>
            </div>

            <!-- Area QR Code -->
            <div class="inline-block p-4 bg-slate-50 rounded-2xl border border-slate-200 relative">
                <template v-if="token">
                    <div :class="{ 'opacity-25 blur-[1px]': isSessionQr && remainingSeconds === 0 }" class="transition">
                        <QrcodeVue :value="String(token)" :size="200" level="H" />
                    </div>
                </template>
                <div v-else class="w-[200px] h-[200px] flex items-center justify-center text-xs text-rose-600 px-4">
                    Token QR tidak tersedia.
                </div>
            </div>

            <!-- Kode Token Teks (Cadangan) -->
            <p v-if="token" class="mt-3 text-[11px] font-mono text-slate-500 select-all">
                {{ token }}
            </p>

            <!-- Slot tambahan jika diperlukan (misal PIN manual) -->
            <slot />

            <!-- Tombol Tutup -->
            <button
                type="button"
                @click="emit('close')"
                class="mt-5 w-full bg-slate-900 hover:bg-slate-800 text-white py-2.5 rounded-xl text-sm font-semibold transition"
            >
                Tutup
            </button>
        </div>
    </div>
</template>