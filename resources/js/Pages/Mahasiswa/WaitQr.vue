<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';
import QrcodeVue from 'qrcode.vue';
import axios from 'axios';

const props = defineProps({
  qrToken: String,
  pinManual: String,
  namaMahasiswa: String,
  nim: String,
});

// Ubah ke 300 (5 menit) atau 600 (10 menit)
const DURASI_DETIK = 600;

const currentToken = ref(props.qrToken);
const countdown = ref(DURASI_DETIK);
const isVerified = ref(false);

let statusInterval = null;
let countdownInterval = null;

// Format tampilan ke MM:SS (contoh: 04:59)
const formattedTime = computed(() => {
  const minutes = Math.floor(countdown.value / 60).toString().padStart(2, '0');
  const seconds = (countdown.value % 60).toString().padStart(2, '0');
  return `${minutes}:${seconds}`;
});

const stopAllTimers = () => {
  if (statusInterval) clearInterval(statusInterval);
  if (countdownInterval) clearInterval(countdownInterval);
};

const checkStatus = async () => {
  try {
    const res = await axios.get(`/mahasiswa/qr-status?t=${Date.now()}`);
    if (res.data.verified) {
      isVerified.value = true;
      stopAllTimers();
      router.visit('/mahasiswa/dashboard', { replace: true });
    }
  } catch (e) {
    console.error('Error polling QR status:', e);
  }
};

const refreshQrToken = async () => {
  try {
    const res = await axios.post('/mahasiswa/qr-refresh');
    if (res.data.verified) {
      isVerified.value = true;
      stopAllTimers();
      router.visit('/mahasiswa/dashboard', { replace: true });
      return;
    }
    currentToken.value = res.data.qrToken;
    countdown.value = DURASI_DETIK;
  } catch (e) {
    console.error('Gagal mengacak ulang QR:', e);
  }
};

onMounted(() => {
  checkStatus();
  statusInterval = setInterval(checkStatus, 1500);

  countdownInterval = setInterval(() => {
    if (countdown.value > 1) {
      countdown.value--;
    } else {
      refreshQrToken();
    }
  }, 1000);
});

onUnmounted(() => {
  stopAllTimers();
});

const logout = () => {
  router.post('/logout');
};
</script>

<template>
  <div class="flex flex-col items-center justify-center min-h-screen bg-slate-950 text-white px-4">
    <div v-if="!isVerified" class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center shadow-2xl">
      <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider bg-emerald-500/15 text-emerald-400 rounded-full mb-3">
        Dynamic Security QR
      </span>

      <h2 class="text-xl font-bold mb-2">Tunjukkan QR Code ke penjaga perpustakaan</h2>
      <p class="text-sm text-slate-400 mb-6">
        QR diacak otomatis setiap 10 menit demi keamanan. Akses dashboard terbuka setelah di-scan petugas.
      </p>

      <div class="p-4 bg-white rounded-xl inline-block shadow-lg">
        <QrcodeVue :value="currentToken" :size="220" level="H" />
      </div>

      <!-- Hitungan Mundur MM:SS -->
      <div class="mt-4 max-w-[230px] mx-auto">
        <div class="flex justify-between text-xs text-slate-400 mb-1">
          <span>QR diperbarui dalam</span>
          <span class="font-mono font-bold text-amber-400">{{ formattedTime }}</span>
        </div>
        <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
          <div
            class="bg-indigo-500 h-full transition-all duration-1000 ease-linear"
            :style="{ width: `${(countdown / DURASI_DETIK) * 100}%` }"
          ></div>
        </div>
      </div>

      <div class="mt-4 p-3 rounded-xl bg-slate-800/70 text-sm">
        <p class="font-semibold">{{ namaMahasiswa }} <span v-if="nim">({{ nim }})</span></p>
        <p class="text-xs text-slate-400 mt-1">Kode QR: <span class="font-mono text-indigo-400">{{ currentToken }}</span></p>
        <p v-if="pinManual" class="text-xs text-slate-400 mt-0.5">PIN Manual: <span class="font-mono text-emerald-400 font-bold">{{ pinManual }}</span></p>
      </div>

      <p class="mt-5 text-sm text-amber-400 animate-pulse">
        Menunggu konfirmasi scan dari penjagaan perpustakaan...
      </p>

      <button @click="logout" class="mt-6 text-xs text-slate-500 hover:text-slate-300 underline">
        Keluar Akun
      </button>
    </div>

    <div v-else class="text-center">
      <p class="text-xl font-bold text-emerald-400">Scan Berhasil!</p>
      <p class="text-sm text-slate-400 mt-1">Membuka dashboard mahasiswa...</p>
    </div>
  </div>
</template>