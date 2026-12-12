<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import QrcodeVue from 'qrcode.vue';
import SidebarNav from '@/Components/SidebarNav.vue';
import StudentQrModal from '@/Components/StudentQrModal.vue';

const props = defineProps({
    user: { type: Object, default: null },
    books: { type: Array, default: () => [] },
    activeLoans: { type: Array, default: () => [] }
});

const page = usePage();
const currentUser = computed(() => props.user || page.props.auth?.user || {});

const activeTab = ref('katalog');
const searchQuery = ref('');
const isLoadingQr = ref(false);
const qrModal = ref({ open: false, token: '', title: '', expires: '' });

const filteredBooks = computed(() => {
    const q = searchQuery.value.toLowerCase().trim();
    if (!q) return props.books;
    return props.books.filter(book => [
        book.judul,
        book.penulis,
        book.kategori,
        book.penerbit,
        book.daftar_isi,
    ].some(value => String(value || '').toLowerCase().includes(q)));
});

const generateBookQr = async (bookId, jenis, title) => {
    if (!bookId || isLoadingQr.value) return;
    isLoadingQr.value = true;

    try {
        const res = await axios.post('/mahasiswa/qr-session', {
            book_id: bookId,
            jenis: jenis
        });

        qrModal.value = {
            open: true,
            token: String(res.data?.token || ''),
            title: title,
            expires: res.data?.expires_at || ''
        };
    } catch (error) {
        alert(error.response?.data?.message || 'Gagal membuat sesi QR.');
    } finally {
        isLoadingQr.value = false;
    }
};
</script>

<template>
    <div class="min-h-screen bg-slate-950 text-slate-100">
        <SidebarNav />
        
        <main class="min-h-screen px-4 pb-6 pt-20 sm:px-6 md:ml-64 md:pt-6 lg:p-8">
            <div class="max-w-6xl mx-auto space-y-6">
                
                <!-- Header & Navigasi Tab -->
                <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-2xl flex flex-wrap justify-between items-center gap-4">
                    <div>
                        <h1 class="text-xl font-bold text-white">Halo, {{ currentUser.name || 'Mahasiswa' }}</h1>
                        <p class="text-xs text-zinc-400 mt-0.5">NIM: {{ currentUser.nim || '-' }} • Perpustakaan UBBG</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button @click="activeTab = 'katalog'" :class="activeTab === 'katalog' ? 'bg-sky-500 text-zinc-950 font-bold' : 'bg-zinc-800 text-zinc-300 hover:bg-zinc-700'" class="px-4 py-2 rounded-xl text-xs transition">
                            1. Katalog Buku
                        </button>
                        <button @click="activeTab = 'pinjaman'" :class="activeTab === 'pinjaman' ? 'bg-sky-500 text-zinc-950 font-bold' : 'bg-zinc-800 text-zinc-300 hover:bg-zinc-700'" class="px-4 py-2 rounded-xl text-xs transition">
                            2. Pinjaman Aktif ({{ activeLoans.length }})
                        </button>
                        <button @click="activeTab = 'kembali'" :class="activeTab === 'kembali' ? 'bg-sky-500 text-zinc-950 font-bold' : 'bg-zinc-800 text-zinc-300 hover:bg-zinc-700'" class="px-4 py-2 rounded-xl text-xs transition">
                            3. Pengembalian
                        </button>
                        <button @click="activeTab = 'kartu'" :class="activeTab === 'kartu' ? 'bg-emerald-500 text-zinc-950 font-bold' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30'" class="px-4 py-2 rounded-xl text-xs transition">
                            QR Masuk & PIN
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Statistik Mahasiswa -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-zinc-900 border border-zinc-800 p-4 rounded-2xl">
                        <p class="text-xs text-zinc-400">Koleksi Tersedia</p>
                        <p class="text-2xl font-extrabold text-white mt-1">{{ books.length }} <span class="text-xs font-normal text-zinc-500">Judul</span></p>
                    </div>
                    <div class="bg-zinc-900 border border-zinc-800 p-4 rounded-2xl">
                        <p class="text-xs text-zinc-400">Sedang Kamu Pinjam</p>
                        <p class="text-2xl font-extrabold text-sky-400 mt-1">{{ activeLoans.length }} <span class="text-xs font-normal text-zinc-500">Buku</span></p>
                    </div>
                    <div class="bg-zinc-900 border border-zinc-800 p-4 rounded-2xl">
                        <p class="text-xs text-zinc-400">PIN Manual Cadangan</p>
                        <p class="text-2xl font-mono font-extrabold text-emerald-400 mt-1 tracking-wider">{{ currentUser.pin_manual || '------' }}</p>
                    </div>
                </div>

                <!-- TAB 1: Katalog Buku -->
                <div v-if="activeTab === 'katalog'" class="space-y-4">
                    <div class="flex justify-between items-center gap-4">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari judul, penulis, penerbit, kategori, atau isi buku..."
                            class="w-full sm:w-80 bg-zinc-900 border border-zinc-800 focus:border-sky-400 rounded-xl px-4 py-2.5 text-xs text-white placeholder-zinc-500"
                        />
                    </div>

                    <div v-if="filteredBooks.length > 0" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div v-for="book in filteredBooks" :key="book.id" class="bg-zinc-900 border border-zinc-800 p-5 rounded-2xl flex flex-col justify-between hover:border-zinc-700 transition">
                            <div>
                                <span class="text-[11px] bg-sky-500/15 text-sky-400 border border-sky-500/20 px-2.5 py-1 rounded-lg font-semibold">
                                    {{ book.kategori || 'Umum' }}
                                </span>
                                <h3 class="font-bold text-base mt-3 text-white">{{ book.judul }}</h3>
                                <p class="text-xs text-zinc-400 mt-1">{{ book.penulis }}</p>
                                <p class="text-[11px] text-zinc-500 mt-1">Penerbit: {{ book.penerbit || 'Belum diisi' }}</p>
                                <details v-if="book.daftar_isi" class="mt-3 text-xs">
                                    <summary class="cursor-pointer font-semibold text-sky-400 hover:text-sky-300">Lihat daftar isi / topik</summary>
                                    <p class="mt-2 whitespace-pre-line leading-relaxed text-zinc-400">{{ book.daftar_isi }}</p>
                                </details>
                            </div>
                            <div class="mt-5 pt-3 border-t border-zinc-800 flex justify-between items-center">
                                <span class="text-xs font-semibold" :class="book.stok > 0 ? 'text-emerald-400' : 'text-rose-400'">
                                    Stok: {{ book.stok ?? 0 }}
                                </span>
                                <button
                                    :disabled="book.stok < 1 || isLoadingQr"
                                    @click="generateBookQr(book.id, 'pinjam', 'QR Peminjaman: ' + book.judul)"
                                    class="bg-sky-500 hover:bg-sky-400 disabled:bg-zinc-800 disabled:text-zinc-600 text-zinc-950 font-bold px-3.5 py-1.5 rounded-xl text-xs transition"
                                >
                                    {{ isLoadingQr ? 'Memproses...' : 'Buat QR Pinjam' }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div v-else class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl text-center text-zinc-500 text-xs">
                        Buku tidak ditemukan atau katalog masih kosong.
                    </div>
                </div>

                <!-- TAB 2 & 3: Daftar Pinjaman & Pengembalian -->
                <div v-if="activeTab === 'pinjaman' || activeTab === 'kembali'" class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                    <h2 class="font-bold text-base mb-4 text-white">
                        {{ activeTab === 'pinjaman' ? 'Buku Sedang Dipinjam' : 'Pilih Buku untuk Dikembalikan' }}
                    </h2>
                    <div v-if="activeLoans.length > 0" class="divide-y divide-zinc-800">
                        <div v-for="loan in activeLoans" :key="loan.id" class="flex justify-between items-center py-3.5">
                            <div>
                                <p class="font-semibold text-sm text-white">{{ loan.book?.judul || 'Judul buku tidak ditemukan' }}</p>
                                <p class="text-xs text-zinc-400 mt-0.5">Batas Kembali: {{ loan.waktu_jatuh_tempo || '-' }}</p>
                            </div>
                            <button
                                v-if="activeTab === 'kembali' && loan.book"
                                :disabled="isLoadingQr"
                                @click="generateBookQr(loan.book.id, 'kembali', 'QR Pengembalian: ' + loan.book.judul)"
                                class="bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold px-4 py-2 rounded-xl text-xs transition"
                            >
                                Buat QR Kembali
                            </button>
                        </div>
                    </div>
                    <div v-else class="py-8 text-center text-zinc-500 text-xs">
                        Tidak ada buku yang sedang dipinjam saat ini.
                    </div>
                </div>

                <!-- TAB 4: Kartu Anggota & PIN Manual -->
                <div v-if="activeTab === 'kartu'" class="bg-zinc-900 border border-zinc-800 max-w-sm mx-auto p-6 rounded-2xl text-center">
                    <h3 class="font-bold text-white text-base mb-1">Identitas Masuk Perpus</h3>
                    <p class="text-xs text-zinc-400 mb-5">Scan QR atau sebutkan Token/PIN ke meja penjaga</p>
                    
                    <div v-if="currentUser.member_qr_token" class="inline-block p-4 bg-white rounded-2xl">
                        <QrcodeVue :value="String(currentUser.member_qr_token)" :size="180" level="H" />
                    </div>
                    <div v-else class="p-4 bg-rose-500/10 text-rose-400 rounded-xl border border-rose-500/30 text-xs">
                        Token QR anggota belum tersedia.
                    </div>

                    <div class="mt-4 bg-zinc-950 border border-zinc-800 rounded-xl p-3 space-y-1.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Token Anggota:</span>
                            <span class="font-mono text-sky-400 select-all">{{ currentUser.member_qr_token || '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">PIN Manual:</span>
                            <span class="font-mono font-bold text-emerald-400 select-all">{{ currentUser.pin_manual || '-' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <!-- Modal QR Sesi Aktif -->
        <StudentQrModal
            :open="qrModal.open"
            :token="qrModal.token"
            :title="qrModal.title"
            :expires-at="qrModal.expires"
            @close="qrModal.open = false"
        />
    </div>
</template>
