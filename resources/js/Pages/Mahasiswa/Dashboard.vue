<script setup>
import { ref } from 'vue';
import axios from 'axios';
import QrcodeVue from 'qrcode.vue';

const props = defineProps({
    user: Object,
    books: Array,
    activeLoans: Array
});

const activeTab = ref('katalog'); // katalog | pinjaman | kembali | kartu
const qrModal = ref({ open: false, token: '', title: '', expires: '' });

// Buat Sesi QR sementara untuk Pinjam / Kembali Buku
const generateBookQr = async (bookId, jenis, title) => {
    const res = await axios.post('/mahasiswa/qr-session', {
        book_id: bookId,
        jenis: jenis // 'pinjam' atau 'kembali'
    });
    qrModal.value = {
        open: true,
        token: res.data.token,
        title: title,
        expires: res.data.expires_at
    };
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header & Navigasi Tab sesuai Flowchart -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border mb-6 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">Halo, {{ user.name }}</h1>
                    <p class="text-sm text-slate-500">NIM: {{ user.nim }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button @click="activeTab = 'katalog'" :class="activeTab === 'katalog' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-sm font-medium">1. Daftar Buku</button>
                    <button @click="activeTab = 'pinjaman'" :class="activeTab === 'pinjaman' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-sm font-medium">2. Lihat Pinjaman</button>
                    <button @click="activeTab = 'kembali'" :class="activeTab === 'kembali' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-sm font-medium">3. Pengembalian</button>
                    <button @click="activeTab = 'kartu'" :class="activeTab === 'kartu' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700'" class="px-4 py-2 rounded-lg text-sm font-medium">QR Masuk Perpus</button>
                </div>
            </div>

            <!-- TAB 1: Katalog Buku -->
            <div v-if="activeTab === 'katalog'" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div v-for="book in books" :key="book.id" class="bg-white p-5 rounded-xl border shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded font-semibold">{{ book.kategori }}</span>
                        <h3 class="font-bold text-lg mt-2">{{ book.judul }}</h3>
                        <p class="text-sm text-slate-500">{{ book.penulis }} • Rak {{ book.lokasi_rak }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t flex justify-between items-center">
                        <span class="text-xs font-semibold" :class="book.stok > 0 ? 'text-emerald-600' : 'text-rose-600'">Stok: {{ book.stok }}</span>
                        <button :disabled="book.stok < 1" @click="generateBookQr(book.id, 'pinjam', 'QR Peminjaman: ' + book.judul)"
                            class="bg-indigo-600 disabled:bg-slate-300 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                            Buat QR Pinjam
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 2 & 3: Daftar Pinjaman & Pengembalian -->
            <div v-if="activeTab === 'pinjaman' || activeTab === 'kembali'" class="bg-white rounded-xl border p-6">
                <h2 class="font-bold text-lg mb-4">{{ activeTab === 'pinjaman' ? 'Buku Sedang Dipinjam' : 'Pilih Buku untuk Dikembalikan' }}</h2>
                <div v-for="loan in activeLoans" :key="loan.id" class="flex justify-between items-center py-3 border-b last:border-0">
                    <div>
                        <p class="font-semibold text-slate-800">{{ loan.book.judul }}</p>
                        <p class="text-xs text-slate-500">Batas Kembali: {{ loan.waktu_jatuh_tempo }}</p>
                    </div>
                    <button v-if="activeTab === 'kembali'" @click="generateBookQr(loan.book.id, 'kembali', 'QR Pengembalian: ' + loan.book.judul)"
                        class="bg-amber-600 text-white px-4 py-2 rounded-lg text-xs font-medium">
                        Scan QR Pengembalian
                    </button>
                </div>
            </div>

            <!-- TAB 4: Kartu Anggota Masuk Perpus -->
            <div v-if="activeTab === 'kartu'" class="bg-white max-w-sm mx-auto p-6 rounded-2xl border text-center">
                <h3 class="font-bold text-slate-800 mb-2">QR Identitas Masuk Perpus</h3>
                <p class="text-xs text-slate-500 mb-4">Scan pada meja penjaga saat masuk perpustakaan</p>
                <div class="inline-block p-4 bg-slate-50 rounded-xl border">
                    <QrcodeVue :value="user.member_qr_token" :size="180" level="H" />
                </div>
                <p class="mt-3 text-xs text-slate-500">PIN Manual Cadangan: <strong class="font-mono text-slate-800">{{ user.pin_manual }}</strong></p>
            </div>
        </div>

        <!-- Modal QR Sesi Aktif -->
        <div v-if="qrModal.open" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center">
                <h3 class="font-bold text-slate-900 mb-1">{{ qrModal.title }}</h3>
                <p class="text-xs text-rose-600 mb-4">QR hanya aktif 5 menit. Tunjukkan ke Scanner Admin.</p>
                <div class="inline-block p-4 bg-slate-50 rounded-xl border">
                    <QrcodeVue :value="qrModal.token" :size="200" level="H" />
                </div>
                <button @click="qrModal.open = false" class="mt-5 w-full bg-slate-800 text-white py-2 rounded-lg text-sm">Tutup</button>
            </div>
        </div>
    </div>
</template>