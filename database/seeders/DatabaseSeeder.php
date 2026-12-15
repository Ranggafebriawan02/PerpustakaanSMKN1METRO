<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Aman dijalankan berulang: data yang sudah ada tidak ditimpa.
     */
    public function run(): void
    {
        // 1. Pengaturan
        DB::table('pengaturan')->insertOrIgnore([
            'id_pengaturan' => 1,
            'lama_pinjam_hari' => 7,
            'denda_per_hari' => 500.00,
            'tahun_anggaran_bos' => json_encode(['2024', '2025', '2026']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Petugas
        DB::table('petugas')->insertOrIgnore([
            ['id_petugas' => 1, 'nama_petugas' => 'Admin Perpustakaan', 'username' => 'adminperpus', 'password' => bcrypt('admin123'), 'role' => 'admin', 'status_aktif' => 'Aktif', 'created_at' => now()],
            ['id_petugas' => 2, 'nama_petugas' => 'Petugas Circulation', 'username' => 'petugasperpus', 'password' => bcrypt('petugas123'), 'role' => 'petugas', 'status_aktif' => 'Aktif', 'created_at' => now()],
            ['id_petugas' => 3, 'nama_petugas' => 'Petugas Koleksi', 'username' => 'petugaskoleksi', 'password' => bcrypt('petugas123'), 'role' => 'petugas', 'status_aktif' => 'Aktif', 'created_at' => now()],
            ['id_petugas' => 4, 'nama_petugas' => 'Petugas Referensi', 'username' => 'petugasref', 'password' => bcrypt('petugas123'), 'role' => 'petugas', 'status_aktif' => 'Aktif', 'created_at' => now()],
            ['id_petugas' => 5, 'nama_petugas' => 'Rina Wulandari', 'username' => 'rinawulan', 'password' => bcrypt('petugas123'), 'role' => 'petugas', 'status_aktif' => 'Aktif', 'created_at' => now()],
        ]);

        // 3. Anggota Siswa (Disesuaikan Jurusan Resmi SMKN 1 Metro)
        DB::table('anggota')->insertOrIgnore([
            ['nis_nip' => '1234567890', 'nama_lengkap' => 'Budi Santoso', 'password' => bcrypt('siswa123'), 'role' => 'siswa', 'kelas_jabatan' => 'XII AKL 1 (Akuntansi)', 'nomor_kontak' => '0812-3456-7890', 'status_aktif' => 'aktif', 'created_at' => now()],
            ['nis_nip' => '2201012345', 'nama_lengkap' => 'Andi Pratama', 'password' => bcrypt('siswa123'), 'role' => 'siswa', 'kelas_jabatan' => 'XI BDP 2 (Bisnis Pemasaran)', 'nomor_kontak' => '0813-7788-9900', 'status_aktif' => 'aktif', 'created_at' => now()],
            ['nis_nip' => '2201012346', 'nama_lengkap' => 'Dewi Sartika', 'password' => bcrypt('siswa123'), 'role' => 'siswa', 'kelas_jabatan' => 'XI OTKP 1 (Perkantoran)', 'nomor_kontak' => '0813-1122-3344', 'status_aktif' => 'aktif', 'created_at' => now()],
            ['nis_nip' => '2201012347', 'nama_lengkap' => 'Rian Hidayat', 'password' => bcrypt('siswa123'), 'role' => 'siswa', 'kelas_jabatan' => 'XII HTL 1 (Perhotelan)', 'nomor_kontak' => '0812-9988-7766', 'status_aktif' => 'aktif', 'created_at' => now()],
            ['nis_nip' => '2201012348', 'nama_lengkap' => 'Putri Ayu', 'password' => bcrypt('siswa123'), 'role' => 'siswa', 'kelas_jabatan' => 'X TBG 2 (Tata Boga)', 'nomor_kontak' => '0815-4433-2211', 'status_aktif' => 'aktif', 'created_at' => now()],
            ['nis_nip' => '2201012349', 'nama_lengkap' => 'Fajar Nugroho', 'password' => bcrypt('siswa123'), 'role' => 'siswa', 'kelas_jabatan' => 'XII UPW 1 (Pariwisata)', 'nomor_kontak' => '0816-7766-5544', 'status_aktif' => 'aktif', 'created_at' => now()],
            ['nis_nip' => '198507122010011002', 'nama_lengkap' => 'Dra. Siti Aminah, M.Pd.', 'password' => bcrypt('guru123'), 'role' => 'guru', 'kelas_jabatan' => 'Guru Kejuruan Akuntansi', 'nomor_kontak' => '0815-6677-8899', 'status_aktif' => 'aktif', 'created_at' => now()],
        ]);

        // 4. Buku (Disesuaikan Jurusan SMKN 1 Metro + Novel Populer + Data Pengadaan Dana BOS)
        DB::table('buku')->insertOrIgnore([
            // 1. Akuntansi dan Keuangan Lembaga (AKL)
            [
                'id_buku' => 1,
                'kode_barcode' => 'BK-AKL001',
                'isbn' => '9786022418877',
                'judul_buku' => 'Praktikum Akuntansi Perusahaan Jasa dan Dagang SMK/MAK',
                'penulis' => 'Dwi Harti',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'kategori' => 'Akuntansi & Keuangan (AKL)',
                'lokasi_rak' => 'RAK-AKL-01',
                'stok_total' => 15,
                'stok_tersedia' => 12,
                'cover_img' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=400',
                'deskripsi' => 'Buku pegangan kejuruan Akuntansi dan Keuangan Lembaga kelas XI membahas siklus akuntansi perusahaan jasa dan dagang lengkap dengan neraca lajur dan laporan keuangan komparatif.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2023',
                'periode_bos' => 'Tahap 1 (Jan-Jun)',
                'created_at' => now(),
            ],
            // 2. Bisnis Daring dan Pemasaran (BDP)
            [
                'id_buku' => 2,
                'kode_barcode' => 'BK-BDP001',
                'isbn' => '9786024345518',
                'judul_buku' => 'Bisnis Online & Digital Marketing untuk SMK/MAK',
                'penulis' => 'Agus Mulyanto & Tim',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2024,
                'kategori' => 'Bisnis Daring & Pemasaran (BDP)',
                'lokasi_rak' => 'RAK-BDP-01',
                'stok_total' => 12,
                'stok_tersedia' => 8,
                'cover_img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400',
                'deskripsi' => 'Strategi pemasaran digital, Search Engine Optimization (SEO), manajemen kampanye iklan medsos, dan e-commerce marketplace terstandar kurikulum merdeka BDP.',
                'sumber_dana' => 'DANA BOS Kinerja',
                'tahun_anggaran_bos' => '2024',
                'periode_bos' => 'Tahap 1 (Jan-Jun)',
                'created_at' => now(),
            ],
            // 3. Otomatisasi dan Tata Kelola Perkantoran (OTKP)
            [
                'id_buku' => 3,
                'kode_barcode' => 'BK-OTKP01',
                'isbn' => '9786020128912',
                'judul_buku' => 'Otomatisasi Tata Kelola Kearsipan dan Korespondensi',
                'penulis' => 'Sri Endang R. & Sri Mulyani',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'kategori' => 'Tata Kelola Perkantoran (OTKP)',
                'lokasi_rak' => 'RAK-OTKP-02',
                'stok_total' => 10,
                'stok_tersedia' => 5,
                'cover_img' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?w=400',
                'deskripsi' => 'Kompetensi keahlian manajemen arsip modern, sistem filing elektronik, protokol persuratan kantor digital, dan tata kelola sarana kantor.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2023',
                'periode_bos' => 'Tahap 2 (Jul-Des)',
                'created_at' => now(),
            ],
            // 4. Perhotelan (HTL)
            [
                'id_buku' => 4,
                'kode_barcode' => 'BK-HTL001',
                'isbn' => '9789792955433',
                'judul_buku' => 'Operasional Front Office & Housekeeping Hotel Bintang',
                'penulis' => 'Ni Wayan Suwithi',
                'penerbit' => 'Yrama Widya',
                'tahun_terbit' => 2024,
                'kategori' => 'Perhotelan',
                'lokasi_rak' => 'RAK-HTL-01',
                'stok_total' => 10,
                'stok_tersedia' => 6,
                'cover_img' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400',
                'deskripsi' => 'Standar operasional prosedur penerimaan tamu (Front Office), reservasi sistem, dan manajemen kebersihan kamar hotel internasional.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2024',
                'periode_bos' => 'Tahap 1 (Jan-Jun)',
                'created_at' => now(),
            ],
            // 5. Tata Boga (TBG)
            [
                'id_buku' => 5,
                'kode_barcode' => 'BK-TBG001',
                'isbn' => '9786024869014',
                'judul_buku' => 'Seni Kuliner Kontinental, Oriental & Pastry Bakery',
                'penulis' => 'Chef Budi Sutomo',
                'penerbit' => 'Kriya Pustaka',
                'tahun_terbit' => 2023,
                'kategori' => 'Tata Boga',
                'lokasi_rak' => 'RAK-TBG-01',
                'stok_total' => 14,
                'stok_tersedia' => 9,
                'cover_img' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400',
                'deskripsi' => 'Teknik pengolahan makanan nusantara, kontinental, pastry bakery, sanitasi hygiene dapur, serta penataan plating estetik berstandar restoran.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2023',
                'periode_bos' => 'Tahap 2 (Jul-Des)',
                'created_at' => now(),
            ],
            // 6. Usaha Perjalanan Wisata (UPW)
            [
                'id_buku' => 6,
                'kode_barcode' => 'BK-UPW001',
                'isbn' => '9786022415121',
                'judul_buku' => 'Pemanduan Wisata (Guiding) & Perencanaan Tur Wisata',
                'penulis' => 'I Ketut Suwena',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2024,
                'kategori' => 'Usaha Perjalanan Wisata (UPW)',
                'lokasi_rak' => 'RAK-UPW-01',
                'stok_total' => 8,
                'stok_tersedia' => 5,
                'cover_img' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400',
                'deskripsi' => 'Perancangan paket itinerary wisata domestik dan mancanegara, teknik kepanduan tur (tour guiding), reservasi tiket pesawat, dan layanan transfer.',
                'sumber_dana' => 'DANA BOS Kinerja',
                'tahun_anggaran_bos' => '2024',
                'periode_bos' => 'Tahap 2 (Jul-Des)',
                'created_at' => now(),
            ],
            // 7. Novel & Fiksi Literasi
            [
                'id_buku' => 7,
                'kode_barcode' => 'BK-LIT001',
                'isbn' => '9789791227780',
                'judul_buku' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2022,
                'kategori' => 'Novel & Sastra',
                'lokasi_rak' => 'RAK-NVL-01',
                'stok_total' => 10,
                'stok_tersedia' => 7,
                'cover_img' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400',
                'deskripsi' => 'Novel inspiratif tentang perjuangan sepuluh anak di Belitung dalam menggapai mimpi dan arti ketulusan pendidikan di tengah keterbatasan fasilitas.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2023',
                'periode_bos' => 'Tahap 1 (Jan-Jun)',
                'created_at' => now(),
            ],
            [
                'id_buku' => 8,
                'kode_barcode' => 'BK-LIT002',
                'isbn' => '9786020332956',
                'judul_buku' => 'Hujan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2023,
                'kategori' => 'Novel & Sastra',
                'lokasi_rak' => 'RAK-NVL-02',
                'stok_total' => 8,
                'stok_tersedia' => 3,
                'cover_img' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400',
                'deskripsi' => 'Novel fiksi ilmiah romansa tentang persahabatan, cinta, melupakan kenangan, dan tekad bangkit pasca bencana bumi di masa depan tahun 2042.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2024',
                'periode_bos' => 'Tahap 1 (Jan-Jun)',
                'created_at' => now(),
            ],
            [
                'id_buku' => 9,
                'kode_barcode' => 'BK-LIT003',
                'isbn' => '9786022916628',
                'judul_buku' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Lentera Dipantara',
                'tahun_terbit' => 2021,
                'kategori' => 'Novel & Sastra',
                'lokasi_rak' => 'RAK-NVL-03',
                'stok_total' => 6,
                'stok_tersedia' => 4,
                'cover_img' => 'https://images.unsplash.com/photo-1495640388908-05fa85288e61?w=400',
                'deskripsi' => 'Mahakarya sastra Indonesia mengisahkan pergulatan pemikiran Minke sebagai pribumi terpelajar di era kolonial Hindia Belanda.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2022',
                'periode_bos' => 'Tahap 2 (Jul-Des)',
                'created_at' => now(),
            ],
            // 8. Pengetahuan Umum & Literasi
            [
                'id_buku' => 10,
                'kode_barcode' => 'BK-UMM001',
                'isbn' => '9786020633176',
                'judul_buku' => 'Filosofi Teras: Panduan Stoikisme Generasi Muda',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2023,
                'kategori' => 'Umum & Self Improvement',
                'lokasi_rak' => 'RAK-UMM-01',
                'stok_total' => 10,
                'stok_tersedia' => 6,
                'cover_img' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400',
                'deskripsi' => 'Filsafat Yunani-Romawi kuno (stoisisme) yang dikemas secara relevan dan santai untuk membantu pelajar mengelola emosi negatif dan stres.',
                'sumber_dana' => 'DANA BOS Reguler',
                'tahun_anggaran_bos' => '2024',
                'periode_bos' => 'Tahap 1 (Jan-Jun)',
                'created_at' => now(),
            ],
        ]);

        // 5. Transaksi Sirkulasi
        DB::table('transaksi')->insertOrIgnore([
            ['id_transaksi' => 1, 'kode_transaksi' => 'TRX-2025-05-21-0012', 'nis_nip' => '1234567890', 'id_petugas' => 5, 'tanggal_pinjam' => '2025-05-21', 'tanggal_jatuh_tempo' => '2025-06-04', 'tanggal_kembali' => null, 'status' => 'dipinjam', 'created_at' => now()],
            ['id_transaksi' => 2, 'kode_transaksi' => 'TRX-2025-05-14-0008', 'nis_nip' => '2201012345', 'id_petugas' => 2, 'tanggal_pinjam' => '2025-05-14', 'tanggal_jatuh_tempo' => '2025-05-21', 'tanggal_kembali' => '2025-05-21', 'status' => 'dikembalikan', 'created_at' => now()],
            ['id_transaksi' => 3, 'kode_transaksi' => 'TRX-2025-05-01-0003', 'nis_nip' => '2201012347', 'id_petugas' => 2, 'tanggal_pinjam' => '2025-05-01', 'tanggal_jatuh_tempo' => '2025-05-08', 'tanggal_kembali' => null, 'status' => 'terlambat', 'created_at' => now()],
        ]);

        // 6. Detail Transaksi
        DB::table('detail_transaksi')->insertOrIgnore([
            ['id_detail' => 1, 'id_transaksi' => 1, 'id_buku' => 1, 'jumlah' => 1, 'created_at' => now()],
            ['id_detail' => 2, 'id_transaksi' => 1, 'id_buku' => 7, 'jumlah' => 1, 'created_at' => now()],
            ['id_detail' => 3, 'id_transaksi' => 2, 'id_buku' => 2, 'jumlah' => 1, 'created_at' => now()],
            ['id_detail' => 4, 'id_transaksi' => 3, 'id_buku' => 4, 'jumlah' => 1, 'created_at' => now()],
        ]);

        // 7. Buku Hilang
        DB::table('buku_hilang')->insertOrIgnore([
            ['id_hilang' => 1, 'id_transaksi' => 1, 'id_buku' => 7, 'tanggal_laporan' => '2025-05-25', 'jenis_kasus' => 'Hilang', 'biaya_ganti' => 85000.00, 'status_penyelesaian' => 'Belum Lunas', 'catatan' => 'Tertinggal saat membaca di gazebo sekolah.', 'created_at' => now()],
            ['id_hilang' => 2, 'id_transaksi' => 3, 'id_buku' => 4, 'tanggal_laporan' => '2025-05-20', 'jenis_kasus' => 'Rusak Berat', 'biaya_ganti' => 95000.00, 'status_penyelesaian' => 'Sudah Diganti', 'catatan' => 'Cover sobek dan halaman basah tersiram air.', 'created_at' => now()],
        ]);

        // 8. Data pengadaan buku BOS 2024–2026 (130 judul)
        //    Selalu ikut terpasang, baik lewat db:seed maupun migrate:fresh --seed.
        $this->call(BukuBos2024To2026Seeder::class);
    }
}
