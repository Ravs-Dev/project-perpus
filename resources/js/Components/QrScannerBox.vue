<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Html5QrcodeScanner } from 'html5-qrcode';
import axios from 'axios';

const scanResult = ref(null);
const statusType = ref('success'); // success | warning | error
let scanner = null;

const onScanSuccess = async (decodedText) => {
    scanner.pause();
    try {
        const response = await axios.post('/admin/scan/verify', {
            qr_code: decodedText
        });
        statusType.value = response.data.status;
        scanResult.value = response.data.message;
    } catch (error) {
        statusType.value = 'error';
        scanResult.value = error.response?.data?.message || 'Gagal memproses QR Code.';
    }

    setTimeout(() => {
        scanner.resume();
    }, 2500);
};

onMounted(() => {
    scanner = new Html5QrcodeScanner('qr-reader', { fps: 10, qrbox: 250 });
    scanner.render(onScanSuccess);
});

onUnmounted(() => {
    if (scanner) scanner.clear();
});
</script>

<template>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 max-w-xl mx-auto">
        <h3 class="text-lg font-bold text-slate-800 mb-1">Scanner QR Terpadu</h3>
        <p class="text-sm text-slate-500 mb-4">Arahkan QR Kartu Anggota (Masuk) atau QR Sesi Buku (Pinjam/Kembali)</p>

        <div id="qr-reader" class="rounded-xl overflow-hidden border border-slate-300"></div>

        <div v-if="scanResult" :class="[
            'mt-4 p-4 rounded-xl text-sm font-medium text-center transition-all',
            statusType === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
            statusType === 'warning' ? 'bg-amber-50 text-amber-800 border border-amber-200' :
            'bg-rose-50 text-rose-700 border border-rose-200'
        ]">
            {{ scanResult }}
        </div>
    </div>
</template>