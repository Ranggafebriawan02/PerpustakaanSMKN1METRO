<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. TABEL PENGATURAN
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id('id_pengaturan');
            $table->integer('lama_pinjam_hari')->default(7);
            $table->decimal('denda_per_hari', 10, 2)->default(500.00);
            $table->timestamps();
        });

        // 2. TABEL PETUGAS
        Schema::create('petugas', function (Blueprint $table) {
            $table->id('id_petugas');
            $table->string('nama_petugas', 100);
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'petugas'])->default('petugas');
            $table->enum('status_aktif', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });

        // 3. TABEL ANGGOTA
        Schema::create('anggota', function (Blueprint $table) {
            $table->string('nis_nip', 30)->primary();
            $table->string('nama_lengkap', 150);
            $table->string('password');
            $table->enum('role', ['siswa', 'guru'])->default('siswa');
            $table->string('kelas_jabatan', 50);
            $table->string('nomor_kontak', 20)->nullable();
            $table->enum('status_aktif', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 4. TABEL BUKU
        Schema::create('buku', function (Blueprint $table) {
            $table->id('id_buku');
            $table->string('kode_barcode', 50)->unique();
            $table->string('isbn', 30);
            $table->string('judul_buku', 255);
            $table->string('penulis', 150);
            $table->string('penerbit', 100);
            $table->year('tahun_terbit');
            $table->string('kategori', 50);
            $table->string('lokasi_rak', 50);
            $table->integer('stok_total')->default(1);
            $table->integer('stok_tersedia')->default(1);
            $table->string('cover_img', 255)->nullable();
            $table->text('deskripsi')->nullable();
            // Field Pelaporan Pengadaan Dana BOS
            $table->string('sumber_dana', 50)->default('DANA BOS'); // 'DANA BOS Reguler', 'DANA BOS Kinerja', 'Komite', 'Hibah/Sumbangan'
            $table->string('tahun_anggaran_bos', 10)->nullable(); // contoh: '2024', '2025'
            $table->string('periode_bos', 30)->nullable(); // contoh: 'Tahap 1 (Jan-Jun)', 'Tahap 2 (Jul-Des)'
            $table->timestamps();
        });

        // 5. TABEL TRANSAKSI
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->string('kode_transaksi', 50)->unique();
            $table->string('nis_nip', 30);
            $table->unsignedBigInteger('id_petugas');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->timestamps();

            $table->foreign('nis_nip')->references('nis_nip')->on('anggota')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('id_petugas')->references('id_petugas')->on('petugas')->onUpdate('cascade')->onDelete('restrict');
        });

        // 6. TABEL DETAIL_TRANSAKSI
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_transaksi');
            $table->unsignedBigInteger('id_buku');
            $table->integer('jumlah')->default(1);
            $table->timestamps();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onUpdate('cascade')->onDelete('restrict');
        });

        // 7. TABEL BUKU_HILANG
        Schema::create('buku_hilang', function (Blueprint $table) {
            $table->id('id_hilang');
            $table->unsignedBigInteger('id_transaksi');
            $table->unsignedBigInteger('id_buku');
            $table->date('tanggal_laporan');
            $table->enum('jenis_kasus', ['Hilang', 'Rusak Berat'])->default('Hilang');
            $table->decimal('biaya_ganti', 10, 2)->default(0.00);
            $table->enum('status_penyelesaian', ['Belum Lunas', 'Sudah Diganti', 'Selesai'])->default('Belum Lunas');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku_hilang');
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('buku');
        Schema::dropIfExists('anggota');
        Schema::dropIfExists('petugas');
        Schema::dropIfExists('pengaturan');
    }
};
