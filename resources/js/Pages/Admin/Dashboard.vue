<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import QrcodeVue from 'qrcode.vue';
import QrScannerBox from '@/Components/QrScannerBox.vue';

const props = defineProps({
    books: { type: Array, default: () => [] },
    visitors: { type: Array, default: () => [] },
    fines: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ pinjam: 0, denda_belum: 0, pengunjung: 0, total_denda: 0 }) }
});

const activeTab = ref('scanner');
const filterWaktu = ref('hari');

const bookForm = useForm({
    judul: '',
    penulis: '',
    kategori: 'Teknologi',
    lokasi_rak: '',
    stok: 1,
});

const submitBook = () => {
    bookForm.post('/admin/books', {
        onSuccess: () => bookForm.reset()
    });
};

const deleteBook = (id) => {
    if (confirm('Hapus buku ini?')) {
        router.delete(`/admin/books/${id}`);
    }
};

const lunasiDenda = (id) => {
    router.post(`/admin/fines/${id}/pay`);
};

const filteredVisitors = computed(() => {
    const now = new Date();
    return props.visitors.filter(v => {
        const tgl = new Date(v.waktu_masuk);
        if (filterWaktu.value === 'hari') return tgl.toDateString() === now.toDateString();
        if (filterWaktu.value === 'bulan') return tgl.getMonth() === now.getMonth() && tgl.getFullYear() === now.getFullYear();
        return tgl.getFullYear() === now.getFullYear();
    });
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 p-6">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin Perpustakaan</h1>
                    <p class="text-sm text-slate-500">Manajemen Sirkulasi QR, Pengunjung, Katalog & Denda</p>
                </div>
                <button @click="router.post('/logout')" class="bg-rose-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Keluar</button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-xl border shadow-sm">
                    <p class="text-xs text-slate-500">Peminjaman Aktif</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">{{ stats.pinjam }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl border shadow-sm">
                    <p class="text-xs text-slate-500">Denda Belum Dibayar</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1">Rp {{ Number(stats.denda_belum).toLocaleString('id-ID') }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl border shadow-sm">
                    <p class="text-xs text-slate-500">Pengunjung Hari Ini</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ stats.pengunjung }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl border shadow-sm">
                    <p class="text-xs text-slate-500">Total Denda Terkumpul</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ Number(stats.total_denda).toLocaleString('id-ID') }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 mb-6">
                <button @click="activeTab = 'scanner'" :class="activeTab === 'scanner' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-700 border'" class="px-4 py-2.5 rounded-xl text-sm font-semibold">1. Scanner QR</button>
                <button @click="activeTab = 'pengunjung'" :class="activeTab === 'pengunjung' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-700 border'" class="px-4 py-2.5 rounded-xl text-sm font-semibold">2. Daftar Pengunjung</button>
                <button @click="activeTab = 'denda'" :class="activeTab === 'denda' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-700 border'" class="px-4 py-2.5 rounded-xl text-sm font-semibold">3. Rekap Denda</button>
                <button @click="activeTab = 'buku'" :class="activeTab === 'buku' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-700 border'" class="px-4 py-2.5 rounded-xl text-sm font-semibold">4. Kelola Buku & QR</button>
            </div>

            <div v-if="activeTab === 'scanner'">
                <QrScannerBox />
            </div>

            <div v-if="activeTab === 'pengunjung'" class="bg-white p-6 rounded-2xl border shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold text-lg text-slate-800">Log Kunjungan Mahasiswa</h2>
                    <select v-model="filterWaktu" class="border rounded-lg px-3 py-1.5 text-sm">
                        <option value="hari">Hari Ini</option>
                        <option value="bulan">Bulan Ini</option>
                        <option value="tahun">Tahun Ini</option>
                    </select>
                </div>
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-3">Nama Mahasiswa</th>
                            <th class="p-3">NIM</th>
                            <th class="p-3">Waktu Masuk</th>
                            <th class="p-3">Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="v in filteredVisitors" :key="v.id" class="border-b">
                            <td class="p-3 font-medium">{{ v.user?.name }}</td>
                            <td class="p-3 font-mono">{{ v.user?.nim }}</td>
                            <td class="p-3">{{ v.waktu_masuk }}</td>
                            <td class="p-3 uppercase text-xs font-bold text-indigo-600">{{ v.metode }}</td>
                        </tr>
                        <tr v-if="filteredVisitors.length === 0">
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data pengunjung pada filter ini.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="activeTab === 'denda'" class="bg-white p-6 rounded-2xl border shadow-sm">
                <h2 class="font-bold text-lg text-slate-800 mb-4">Rekap Denda Keterlambatan</h2>
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-3">Mahasiswa</th>
                            <th class="p-3">Terlambat</th>
                            <th class="p-3">Total Denda</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="f in fines" :key="f.id" class="border-b">
                            <td class="p-3 font-medium">{{ f.user?.name }}</td>
                            <td class="p-3">{{ f.jam_terlambat }} Jam</td>
                            <td class="p-3 font-semibold text-rose-600">Rp {{ Number(f.total_denda).toLocaleString('id-ID') }}</td>
                            <td class="p-3">
                                <span :class="f.status_bayar === 'sudah_dibayar' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'" class="px-2.5 py-1 rounded text-xs font-semibold">
                                    {{ f.status_bayar === 'sudah_dibayar' ? 'Lunas' : 'Belum Dibayar' }}
                                </span>
                            </td>
                            <td class="p-3">
                                <button v-if="f.status_bayar !== 'sudah_dibayar'" @click="lunasiDenda(f.id)" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs">Tandai Lunas</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="activeTab === 'buku'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form @submit.prevent="submitBook" class="bg-white p-6 rounded-2xl border shadow-sm space-y-3 h-fit">
                    <h3 class="font-bold text-lg">Tambah Buku Baru</h3>
                    <input v-model="bookForm.judul" type="text" placeholder="Judul Buku" required class="w-full border rounded-lg p-2.5 text-sm">
                    <input v-model="bookForm.penulis" type="text" placeholder="Penulis" required class="w-full border rounded-lg p-2.5 text-sm">
                    <input v-model="bookForm.kategori" type="text" placeholder="Kategori" required class="w-full border rounded-lg p-2.5 text-sm">
                    <input v-model="bookForm.lokasi_rak" type="text" placeholder="Lokasi Rak (Contoh: A-02)" required class="w-full border rounded-lg p-2.5 text-sm">
                    <input v-model="bookForm.stok" type="number" min="1" placeholder="Stok" required class="w-full border rounded-lg p-2.5 text-sm">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg text-sm font-semibold">Simpan & Generate QR</button>
                </form>

                <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div v-for="book in books" :key="book.id" class="bg-white p-4 rounded-xl border shadow-sm flex items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-mono text-indigo-600 font-bold">{{ book.kode_buku }}</span>
                            <h4 class="font-bold text-slate-900">{{ book.judul }}</h4>
                            <p class="text-xs text-slate-500">{{ book.penulis }} • Rak {{ book.lokasi_rak }}</p>
                            <p class="text-xs font-semibold mt-1">Stok: {{ book.stok }}</p>
                            <button @click="deleteBook(book.id)" class="mt-2 text-xs text-rose-600 hover:underline">Hapus Buku</button>
                        </div>
                        <div class="p-2 bg-slate-50 border rounded-lg text-center">
                            <QrcodeVue :value="book.kode_buku" :size="80" level="M" />
                            <span class="text-[10px] text-slate-400 block mt-1">QR Buku</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>