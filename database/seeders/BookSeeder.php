<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['kode_buku' => 'UBBG-0001', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'kategori' => 'Novel', 'penerbit' => 'Bentang Pustaka', 'daftar_isi' => 'Persahabatan; kehidupan sekolah; pendidikan; keluarga; perjuangan meraih cita-cita.', 'stok' => 4],
            ['kode_buku' => 'UBBG-0002', 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Novel Sejarah', 'penerbit' => 'Lentera Dipantara', 'daftar_isi' => 'Kolonialisme; pendidikan; hukum; identitas; perjuangan Minke dan Annelies.', 'stok' => 3],
            ['kode_buku' => 'UBBG-0003', 'judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'kategori' => 'Novel', 'penerbit' => 'Gramedia Pustaka Utama', 'daftar_isi' => 'Kehidupan pesantren; persahabatan; pendidikan; disiplin; perjuangan meraih cita-cita.', 'stok' => 5],
            ['kode_buku' => 'UBBG-0004', 'judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'kategori' => 'Filsafat', 'penerbit' => 'Penerbit Buku Kompas', 'daftar_isi' => 'Stoisisme; dikotomi kendali; mengelola emosi; kebajikan; praktik hidup tenang.', 'stok' => 2],
            ['kode_buku' => 'UBBG-0005', 'judul' => 'Atomic Habits', 'penulis' => 'James Clear', 'kategori' => 'Pengembangan Diri', 'penerbit' => 'Gramedia Pustaka Utama', 'daftar_isi' => 'Kebiasaan; perubahan perilaku; sistem; pembentukan rutinitas; konsistensi.', 'stok' => 3],
            ['kode_buku' => 'UBBG-0006', 'judul' => 'Dasar-Dasar Ilmu Perpustakaan', 'penulis' => 'Sulistyo-Basuki', 'kategori' => 'Perpustakaan', 'penerbit' => 'Gramedia Pustaka Utama', 'daftar_isi' => 'Pengantar perpustakaan; pengembangan koleksi; pengolahan bahan pustaka; layanan; manajemen.', 'stok' => 2],
            ['kode_buku' => 'UBBG-0007', 'judul' => 'Metode Penelitian Kuantitatif, Kualitatif, dan R&D', 'penulis' => 'Sugiyono', 'kategori' => 'Metodologi Penelitian', 'penerbit' => 'Alfabeta', 'daftar_isi' => 'Pendekatan kuantitatif; pendekatan kualitatif; metode penelitian; instrumen; analisis data.', 'stok' => 4],
            ['kode_buku' => 'UBBG-0008', 'judul' => 'Dasar-Dasar Pemrograman', 'penulis' => 'Abdul Kadir', 'kategori' => 'Teknologi', 'penerbit' => 'Penerbit Andi', 'daftar_isi' => 'Algoritma; tipe data; variabel; percabangan; perulangan; pemrograman dasar.', 'stok' => 3],
            ['kode_buku' => 'UBBG-0009', 'judul' => 'Matematika Diskrit', 'penulis' => 'Rinaldi Munir', 'kategori' => 'Matematika', 'penerbit' => 'Informatika Bandung', 'daftar_isi' => 'Logika; himpunan; relasi; fungsi; graf; pohon; kombinatorika.', 'stok' => 2],
            ['kode_buku' => 'UBBG-0010', 'judul' => 'Pengantar Ekonomi Mikro', 'penulis' => 'Sadono Sukirno', 'kategori' => 'Ekonomi', 'penerbit' => 'RajaGrafindo Persada', 'daftar_isi' => 'Permintaan; penawaran; elastisitas; teori konsumen; teori produksi; struktur pasar.', 'stok' => 3],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['kode_buku' => $book['kode_buku']],
                $book,
            );
        }
    }
}
