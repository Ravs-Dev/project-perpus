<script setup>
import { ref, computed, watch, onUnmounted } from 'vue';
import { usePage, useForm, router } from '@inertiajs/vue3';
import axios from 'axios';
import { Html5Qrcode } from 'html5-qrcode';
import SidebarNav from '@/Components/SidebarNav.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    books: { type: Array, default: () => [] },
    activeLoans: { type: Array, default: () => [] },
    visitors: { type: Array, default: () => [] },
    fines: { type: Array, default: () => [] },
    chartData: { type: Array, default: () => [] }
});

const page = usePage();

// Sinkronisasi tab dengan query URL (?tab=...)
const getInitialTab = () => {
    const query = page.url.split('?')[1] || '';
    const params = new URLSearchParams(query);
    return params.get('tab') || 'overview';
};

const activeTab = ref(getInitialTab());

watch(() => page.url, () => {
    activeTab.value = getInitialTab();
});

// Grafik hanya menampilkan data aktual yang dikirim dari server.
const weeklyChart = computed(() => {
    return props.chartData || [];
});

const hasWeeklyActivity = computed(() => weeklyChart.value.some(item =>
    Number(item.pinjam || 0) + Number(item.kembali || 0) + Number(item.pengunjung || 0) > 0
));

const maxChartValue = computed(() => {
    const allVals = weeklyChart.value.flatMap(d => [d.pinjam || 0, d.kembali || 0, d.pengunjung || 0]);
    return Math.max(...allVals, 10);
});

const chartBarStyle = (value) => {
    const count = Number(value || 0);
    const height = count > 0 ? Math.min(Math.max((count / maxChartValue.value) * 100, 4), 100) : 0;
    return { height: `${height}%` };
};

const categoryStats = computed(() => {
    const counts = {};
    props.books.forEach(b => {
        const cat = b.kategori || 'Umum';
        counts[cat] = (counts[cat] || 0) + 1;
    });
    const entries = Object.entries(counts);
    const total = props.books.length || 1;
    return entries.map(([name, count]) => ({
        name,
        count,
        percent: Math.round((count / total) * 100)
    }));
});

// State Scanner QR & Input Manual
const manualCode = ref('');
const scanLoading = ref(false);
const scanResult = ref(null);
const manualNim = ref('');
const manualPin = ref('');
const manualCheckInLoading = ref(false);
const manualCheckInResult = ref(null);
const cameraActive = ref(false);
let html5QrCode = null;

const verifyTokenOrPin = async (codeValue) => {
    const cleaned = String(codeValue || '').trim();
    if (!cleaned || scanLoading.value) return;

    scanLoading.value = true;
    scanResult.value = null;

    try {
        const res = await axios.post('/admin/scan/verify', {
            qr_code: cleaned
        });

        scanResult.value = {
            success: true,
            message: res.data?.message || 'Verifikasi berhasil diproses!',
            detail: res.data?.detail || ''
        };
        manualCode.value = '';
        router.reload({ only: ['stats', 'books', 'activeLoans', 'visitors', 'fines'] });
    } catch (err) {
        scanResult.value = {
            success: false,
            message: err.response?.data?.message || 'Kode QR atau PIN tidak valid / sudah kedaluwarsa.'
        };
    } finally {
        scanLoading.value = false;
    }
};

const submitManualCheckIn = async () => {
    const nim = String(manualNim.value || '').trim();
    const pin = String(manualPin.value || '').trim();

    if (!nim || !pin || manualCheckInLoading.value) return;

    manualCheckInLoading.value = true;
    manualCheckInResult.value = null;

    try {
        const response = await axios.post('/admin/scan/manual-check-in', {
            nim,
            pin_manual: pin,
        });

        manualCheckInResult.value = {
            success: true,
            message: response.data?.message || 'Kehadiran berhasil dicatat.',
        };
        manualNim.value = '';
        manualPin.value = '';
        router.reload({ only: ['stats', 'visitors'] });
    } catch (error) {
        manualCheckInResult.value = {
            success: false,
            message: error.response?.data?.message || 'NIM atau PIN tidak cocok.',
        };
    } finally {
        manualCheckInLoading.value = false;
    }
};

const toggleCamera = async () => {
    if (cameraActive.value) {
        await stopCamera();
        return;
    }

    cameraActive.value = true;
    setTimeout(async () => {
        try {
            html5QrCode = new Html5Qrcode('qr-reader');
            await html5QrCode.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                async (decodedText) => {
                    await stopCamera();
                    await verifyTokenOrPin(decodedText);
                },
                () => {}
            );
        } catch (e) {
            cameraActive.value = false;
            scanResult.value = {
                success: false,
                message: 'Kamera tidak dapat diakses. Gunakan kolom Input Manual di sebelah kanan.'
            };
        }
    }, 100);
};

const stopCamera = async () => {
    if (html5QrCode) {
        try {
            await html5QrCode.stop();
            html5QrCode.clear();
        } catch (e) {}
        html5QrCode = null;
    }
    cameraActive.value = false;
};

onUnmounted(() => {
    stopCamera();
});

// Form Tambah Buku
const bookForm = useForm({
    judul: '',
    penulis: '',
    kategori: 'Teknologi',
    penerbit: '',
    daftar_isi: '',
    stok: 1
});

const submitBook = () => {
    bookForm.post('/admin/books', {
        preserveScroll: true,
        onSuccess: () => bookForm.reset()
    });
};

const deleteBook = (id) => {
    if (confirm('Hapus buku ini dari katalog?')) {
        router.delete(`/admin/books/${id}`, { preserveScroll: true });
    }
};

const payFine = (id) => {
    router.post(`/admin/fines/${id}/pay`, {}, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-[#09090b] text-zinc-100">
        <SidebarNav />

        <main class="min-h-screen px-4 pb-6 pt-20 sm:px-6 md:ml-64 md:pt-6 lg:p-8">
            <div class="max-w-7xl mx-auto space-y-6">

                <!-- Header Atas -->
                <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg shadow-black/10">
                    <div class="flex flex-wrap items-center justify-between gap-4 bg-gradient-to-r from-zinc-900 via-zinc-900 to-slate-900 p-5 sm:p-7">
                        <div>
                            <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.18em] text-sky-400">Panel Admin</p>
                            <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Dashboard Perpustakaan</h1>
                            <p class="mt-1.5 text-sm text-zinc-400">Ringkasan sirkulasi dan aktivitas Perpustakaan Universitas Bina Bangsa Getsempena.</p>
                        </div>
                        <div class="rounded-xl border border-zinc-700 bg-zinc-950/70 px-4 py-3 text-sm text-zinc-300 shadow-inner">
                            <span class="mr-2 inline-block h-2 w-2 rounded-full bg-sky-400"></span>
                            Sirkulasi &amp; koleksi
                        </div>
                    </div>
                </div>

                <!-- Kartu Statistik Ringkas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:border-zinc-700 hover:shadow-xl">
                        <div class="flex items-start justify-between">
                            <p class="text-sm font-medium text-zinc-400">Total Judul Buku</p>
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-500/10 text-sky-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4.75A2.75 2.75 0 0 1 7.75 2H20v16H7.75A2.75 2.75 0 0 0 5 20.75v-16Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 18.5A2.5 2.5 0 0 1 7.5 16H20M9 6h7"/></svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">{{ stats.totalBooks ?? books.length }}</p>
                        <span class="mt-1.5 inline-block text-xs text-zinc-500">Koleksi aktif tersedia</span>
                    </div>
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:border-zinc-700 hover:shadow-xl">
                        <div class="flex items-start justify-between">
                            <p class="text-sm font-medium text-zinc-400">Sedang Dipinjam</p>
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-500/10 text-amber-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.75A2.75 2.75 0 0 1 6.75 3H20v16H6.75A2.75 2.75 0 0 0 4 21.75v-16Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20M8 7h7"/><path stroke-linecap="round" stroke-linejoin="round" d="M15.5 11.5 17 13l3-3"/></svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">{{ stats.activeLoans ?? activeLoans.length }}</p>
                        <span class="mt-1.5 inline-block text-xs text-zinc-500">Sirkulasi berjalan</span>
                    </div>
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:border-zinc-700 hover:shadow-xl">
                        <div class="flex items-start justify-between">
                            <p class="text-sm font-medium text-zinc-400">Pengunjung Hari Ini</p>
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-500/10 text-emerald-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19M10 10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 11a3 3 0 1 0-1.2-5.75M20 19v-1.5a3.5 3.5 0 0 0-2.5-3.35"/></svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">{{ stats.todayVisitors ?? visitors.length }}</p>
                        <span class="mt-1.5 inline-block text-xs text-zinc-500">Check-in QR / PIN</span>
                    </div>
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:border-zinc-700 hover:shadow-xl">
                        <div class="flex items-start justify-between">
                            <p class="text-sm font-medium text-zinc-400">Denda Belum Lunas</p>
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-500/10 text-rose-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M17 7.5c0-1.38-1.79-2.5-4-2.5s-4 1.12-4 2.5S10.79 10 13 10s4 1.12 4 2.5-1.79 2.5-4 2.5-4-1.12-4-2.5"/></svg>
                            </span>
                        </div>
                        <p class="mt-4 text-2xl font-bold tracking-tight text-white">Rp {{ Number(stats.unpaidFines ?? 0).toLocaleString('id-ID') }}</p>
                        <span class="mt-1.5 inline-block text-xs text-zinc-500">Status tertunggak</span>
                    </div>
                </div>

                <!-- TAB 1: RINGKASAN & GRAFIK -->
                <div v-if="activeTab === 'overview'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Grafik Batang Sirkulasi Mingguan -->
                    <div class="lg:col-span-2 rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                        <div class="flex flex-wrap justify-between items-center gap-2 mb-6">
                            <div>
                                <h2 class="font-bold text-base text-white">Grafik Aktivitas Perpustakaan</h2>
                                <p class="text-xs text-zinc-400">Perbandingan Peminjaman, Pengembalian & Kunjungan</p>
                            </div>
                            <div class="flex items-center gap-4 text-xs">
                                <span class="flex items-center gap-1.5 text-zinc-300"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span> Pinjam</span>
                                <span class="flex items-center gap-1.5 text-zinc-300"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span> Kembali</span>
                                <span class="flex items-center gap-1.5 text-zinc-300"><span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span> Pengunjung</span>
                            </div>
                        </div>

                        <!-- Area Bar Chart -->
                        <div v-if="hasWeeklyActivity" class="relative mt-6 h-64">
                            <div class="pointer-events-none absolute inset-x-0 bottom-7 top-0 flex flex-col justify-between" aria-hidden="true">
                                <div v-for="line in 5" :key="line" class="border-t border-zinc-800/80"></div>
                            </div>
                            <div class="relative z-10 flex h-full items-end justify-between gap-2 px-1">
                            <div v-for="(item, idx) in weeklyChart" :key="idx" class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <div class="flex h-[86%] w-full items-end justify-center gap-1.5">
                                    <div
                                        :style="chartBarStyle(item.pinjam)"
                                        :title="`Pinjam: ${item.pinjam}`"
                                        class="w-2.5 rounded-t-full bg-gradient-to-t from-sky-600 to-sky-400 shadow-[0_0_14px_rgba(56,189,248,0.18)] transition-all duration-500 hover:brightness-125 sm:w-3"
                                    ></div>
                                    <div
                                        :style="chartBarStyle(item.kembali)"
                                        :title="`Kembali: ${item.kembali}`"
                                        class="w-2.5 rounded-t-full bg-gradient-to-t from-emerald-600 to-emerald-400 shadow-[0_0_14px_rgba(52,211,153,0.14)] transition-all duration-500 hover:brightness-125 sm:w-3"
                                    ></div>
                                    <div
                                        :style="chartBarStyle(item.pengunjung)"
                                        :title="`Pengunjung: ${item.pengunjung}`"
                                        class="w-2.5 rounded-t-full bg-gradient-to-t from-indigo-600 to-indigo-400 shadow-[0_0_14px_rgba(129,140,248,0.16)] transition-all duration-500 hover:brightness-125 sm:w-3"
                                    ></div>
                                </div>
                                <span class="text-xs font-medium text-zinc-400">{{ item.label }}</span>
                            </div>
                            </div>
                        </div>
                        <div v-else class="flex h-64 flex-col items-center justify-center rounded-xl border border-dashed border-zinc-800 bg-zinc-950/70 px-6 text-center">
                            <span class="mb-3 grid h-11 w-11 place-items-center rounded-full bg-zinc-900 text-zinc-500 shadow-inner">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15v-3m4 3V8m4 7v-5"/></svg>
                            </span>
                            <p class="text-sm font-semibold text-zinc-200">Belum ada aktivitas minggu ini</p>
                            <p class="mt-1 text-xs text-zinc-500">Grafik akan terisi setelah transaksi tercatat.</p>
                        </div>
                    </div>

                    <!-- Grafik Proporsi Kategori Buku -->
                    <div class="flex flex-col justify-between rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                        <div>
                            <h2 class="font-bold text-base text-white">Sebaran Kategori Koleksi</h2>
                            <p class="mb-5 text-xs text-zinc-400">Persentase buku berdasarkan kategori</p>

                            <div v-if="categoryStats.length > 0" class="space-y-4">
                                <div v-for="cat in categoryStats" :key="cat.name">
                                    <div class="flex justify-between text-xs mb-1.5">
                                        <span class="font-medium text-zinc-200">{{ cat.name }}</span>
                                        <span class="text-zinc-500">{{ cat.count }} buku ({{ cat.percent }}%)</span>
                                    </div>
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-800">
                                        <div :style="{ width: `${cat.percent}%` }" class="h-full rounded-full bg-gradient-to-r from-sky-500 to-indigo-500"></div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="rounded-xl border border-dashed border-zinc-800 bg-zinc-950/70 px-4 py-8 text-center">
                                <p class="text-sm font-medium text-zinc-300">Belum ada kategori</p>
                                <p class="mt-1 text-xs text-zinc-500">Data sebaran tampil setelah koleksi ditambahkan.</p>
                            </div>
                        </div>

                        <button @click="activeTab = 'scanner'" class="mt-6 w-full rounded-xl bg-sky-600 py-3 text-sm font-semibold text-white transition hover:bg-sky-500">
                            Buka Scanner QR / Input Manual
                        </button>
                    </div>
                </div>

                <!-- TAB 2: SCANNER QR & INPUT MANUAL -->
                <div v-if="activeTab === 'scanner'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Kolom Kiri: Kamera Scanner QR -->
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <h2 class="font-bold text-base text-white">1. Scan Kamera QR</h2>
                                <p class="text-xs text-zinc-400">Arahkan QR Pinjam, Kembali, atau Kartu Masuk Mahasiswa</p>
                            </div>
                            <button
                                @click="toggleCamera"
                                :class="cameraActive ? 'bg-rose-600 text-white' : 'bg-sky-600 text-white hover:bg-sky-500'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition"
                            >
                                {{ cameraActive ? 'Matikan Kamera' : 'Aktifkan Kamera' }}
                            </button>
                        </div>

                        <div class="flex min-h-[260px] items-center justify-center overflow-hidden rounded-2xl border border-dashed border-zinc-700 bg-zinc-950">
                            <div v-if="cameraActive" id="qr-reader" class="w-full"></div>
                            <div v-else class="text-center p-6">
                                <p class="text-sm font-medium text-zinc-200">Kamera Belum Aktif</p>
                                <p class="mt-1 text-xs text-zinc-500">Klik tombol “Aktifkan Kamera” atau gunakan input manual di samping.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Input Token / PIN Manual -->
                    <div class="flex flex-col justify-between rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                        <div>
                            <h2 class="font-bold text-base text-white">2. Input Token QR</h2>
                            <p class="mb-5 text-xs text-zinc-400">Gunakan jika kamera bermasalah atau token QR perlu dimasukkan langsung.</p>

                            <form @submit.prevent="verifyTokenOrPin(manualCode)" class="space-y-4">
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-zinc-300">
                                        Token sesi transaksi (QR-...) atau token kartu anggota (MBR-...)
                                    </label>
                                    <input
                                        v-model="manualCode"
                                        type="text"
                                        placeholder="Contoh: QR-8A9B2C... atau MBR-..."
                                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 font-mono text-sm text-white placeholder-zinc-600 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                        required
                                    />
                                </div>

                                <button
                                    type="submit"
                                    :disabled="scanLoading || !manualCode"
                                    class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-semibold text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed disabled:bg-zinc-800 disabled:text-zinc-500"
                                >
                                    {{ scanLoading ? 'Memverifikasi...' : 'Verifikasi Token QR' }}
                                </button>
                            </form>

                            <!-- Notifikasi Hasil Scan / Manual -->
                            <div v-if="scanResult" :class="scanResult.success ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300' : 'bg-rose-500/10 border-rose-500/30 text-rose-300'" class="mt-5 rounded-xl border p-4 text-xs">
                                <p class="font-bold text-sm">{{ scanResult.message }}</p>
                                <p v-if="scanResult.detail" class="mt-1 opacity-90">{{ scanResult.detail }}</p>
                            </div>

                            <div class="mt-6 border-t border-zinc-800 pt-5">
                                <h3 class="text-sm font-semibold text-zinc-100">Check-in manual tanpa QR</h3>
                                <p class="mt-1 text-xs leading-5 text-zinc-500">Petugas dapat memasukkan NIM dan PIN mahasiswa saat masuk ke perpustakaan.</p>

                                <form @submit.prevent="submitManualCheckIn" class="mt-4 space-y-3">
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div>
                                            <label for="manual-checkin-nim" class="mb-1 block text-xs font-medium text-zinc-300">NIM Mahasiswa</label>
                                            <input
                                                id="manual-checkin-nim"
                                                v-model="manualNim"
                                                type="text"
                                                maxlength="30"
                                                autocomplete="off"
                                                placeholder="Masukkan NIM"
                                                required
                                                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                            />
                                        </div>
                                        <div>
                                            <label for="manual-checkin-pin" class="mb-1 block text-xs font-medium text-zinc-300">PIN Manual</label>
                                            <input
                                                id="manual-checkin-pin"
                                                v-model="manualPin"
                                                type="password"
                                                inputmode="numeric"
                                                maxlength="6"
                                                pattern="[0-9]{6}"
                                                autocomplete="off"
                                                placeholder="6 digit PIN"
                                                required
                                                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                            />
                                        </div>
                                    </div>

                                    <button
                                        type="submit"
                                        :disabled="manualCheckInLoading || !manualNim || manualPin.length !== 6"
                                        class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-500 disabled:cursor-not-allowed disabled:bg-zinc-800 disabled:text-zinc-500"
                                    >
                                        {{ manualCheckInLoading ? 'Mencatat...' : 'Catat Kehadiran Manual' }}
                                    </button>
                                </form>

                                <div v-if="manualCheckInResult" :class="manualCheckInResult.success ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300' : 'border-rose-500/30 bg-rose-500/10 text-rose-300'" class="mt-4 rounded-xl border p-3 text-xs">
                                    {{ manualCheckInResult.message }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-zinc-800 pt-4 text-[11px] text-zinc-500">
                            * Sistem otomatis mendeteksi jenis transaksi: Masuk Perpus, Peminjaman Buku, atau Pengembalian Buku.
                        </div>
                    </div>
                </div>

                <!-- TAB 3: KELOLA BUKU -->
                <div v-if="activeTab === 'books'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Form Tambah Buku -->
                    <div class="h-fit rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                        <h2 class="mb-4 font-bold text-base text-white">Tambah Koleksi Buku</h2>
                        <form @submit.prevent="submitBook" class="space-y-3.5">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-zinc-400">Judul Buku</label>
                                <input v-model="bookForm.judul" type="text" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-zinc-400">Penulis</label>
                                <input v-model="bookForm.penulis" type="text" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-zinc-400">Kategori</label>
                                    <input v-model="bookForm.kategori" type="text" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-zinc-400">Penerbit</label>
                                    <input v-model="bookForm.penerbit" type="text" required placeholder="Nama penerbit" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm text-white placeholder-zinc-600 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-zinc-400">Daftar Isi / Topik</label>
                                <textarea v-model="bookForm.daftar_isi" rows="4" required placeholder="Tuliskan bab atau topik buku, satu per baris" class="w-full resize-y rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm text-white placeholder-zinc-600 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"></textarea>
                                <p class="mt-1 text-[11px] text-zinc-500">Isi ini juga akan dipakai saat mahasiswa mencari buku di katalog.</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-zinc-400">Jumlah Stok</label>
                                <input v-model="bookForm.stok" type="number" min="0" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                            </div>
                            <button type="submit" :disabled="bookForm.processing" class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-500 disabled:cursor-not-allowed disabled:opacity-60">
                                Simpan Buku
                            </button>
                        </form>
                    </div>

                    <!-- Tabel Daftar Buku -->
                    <div class="overflow-x-auto rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6 lg:col-span-2">
                        <h2 class="mb-4 font-bold text-base text-white">Daftar Buku Perpustakaan</h2>
                        <table class="w-full min-w-[520px] text-left text-xs">
                            <thead class="border-b border-zinc-800 text-zinc-400">
                                <tr>
                                    <th class="pb-3">Informasi Buku</th>
                                    <th class="pb-3">Kategori</th>
                                    <th class="pb-3">Stok</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-800/80">
                                <tr v-for="book in books" :key="book.id">
                                    <td class="py-3">
                                        <p class="font-semibold text-zinc-100">{{ book.judul }}</p>
                                        <p class="text-zinc-500">{{ book.penulis }}</p>
                                        <p class="mt-1 text-[11px] text-zinc-500">Penerbit: {{ book.penerbit || 'Belum diisi' }}</p>
                                        <details v-if="book.daftar_isi" class="mt-1 text-[11px]">
                                            <summary class="cursor-pointer font-semibold text-sky-400 hover:text-sky-300">Lihat daftar isi / topik</summary>
                                            <p class="mt-1 whitespace-pre-line text-zinc-400">{{ book.daftar_isi }}</p>
                                        </details>
                                    </td>
                                    <td class="py-3 text-zinc-300">{{ book.kategori }}</td>
                                    <td class="py-3">
                                        <span :class="book.stok > 0 ? 'text-emerald-400' : 'text-rose-400'" class="font-bold">{{ book.stok }}</span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <button @click="deleteBook(book.id)" class="font-medium text-rose-400 hover:text-rose-300">Hapus</button>
                                    </td>
                                </tr>
                                <tr v-if="books.length === 0">
                                    <td colspan="4" class="py-10 text-center text-zinc-500">Belum ada koleksi buku yang terdaftar.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 4: LOG PENGUNJUNG -->
                <div v-if="activeTab === 'visitors'" class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                    <h2 class="mb-4 font-bold text-base text-white">Riwayat Pengunjung Perpustakaan</h2>
                    <div v-if="visitors.length > 0" class="divide-y divide-zinc-800 text-xs">
                        <div v-for="v in visitors" :key="v.id" class="flex items-center justify-between gap-4 py-3">
                            <div>
                                <p class="font-semibold text-zinc-100">{{ v.user?.name || 'Mahasiswa' }}</p>
                                <p class="text-zinc-500">NIM: {{ v.user?.nim || '-' }}</p>
                            </div>
                            <span class="shrink-0 text-zinc-400">{{ v.created_at }}</span>
                        </div>
                    </div>
                    <p v-else class="rounded-xl bg-zinc-950 px-4 py-10 text-center text-sm text-zinc-500">Belum ada data kunjungan tercatat.</p>
                </div>

                <!-- TAB 5: REKAP DENDA -->
                <div v-if="activeTab === 'fines'" class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
                    <h2 class="mb-4 font-bold text-base text-white">Daftar Denda Keterlambatan</h2>
                    <div v-if="fines.length > 0" class="divide-y divide-zinc-800 text-xs">
                        <div v-for="fine in fines" :key="fine.id" class="flex items-center justify-between gap-4 py-3">
                            <div>
                                <p class="font-semibold text-zinc-100">{{ fine.user?.name || 'Mahasiswa' }}</p>
                                <p class="font-bold text-rose-400">Rp {{ Number(fine.jumlah || 0).toLocaleString('id-ID') }}</p>
                            </div>
                            <button v-if="!fine.is_paid" @click="payFine(fine.id)" class="rounded-lg bg-emerald-600 px-3 py-2 font-semibold text-white transition hover:bg-emerald-500">
                                Tandai Lunas
                            </button>
                            <span v-else class="rounded-full bg-emerald-500/10 px-3 py-1.5 font-semibold text-emerald-300">Lunas</span>
                        </div>
                    </div>
                    <p v-else class="rounded-xl bg-zinc-950 px-4 py-10 text-center text-sm text-zinc-500">Tidak ada data denda saat ini.</p>
                </div>

            </div>
        </main>
    </div>
</template>
