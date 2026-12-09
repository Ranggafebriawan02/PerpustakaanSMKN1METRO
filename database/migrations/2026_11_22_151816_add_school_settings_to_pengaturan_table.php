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
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->integer('max_pinjam_buku')->default(3)->after('lama_pinjam_hari');
            $table->string('sanksi_keterlambatan', 150)->default('Skorsing Pinjam Sementara & Tugas Literasi')->after('max_pinjam_buku');
            $table->string('nama_perpustakaan', 150)->default('Perpustakaan Cerdas SMKN 1 Metro')->after('sanksi_keterlambatan');
            $table->string('kepala_perpustakaan', 100)->default('Dra. Siti Aminah, M.Pd.')->after('nama_perpustakaan');
            $table->string('nip_kepala', 30)->default('196908151994032002')->after('kepala_perpustakaan');
            $table->string('jam_layanan', 100)->default('07.00 - 15.30 WIB')->after('nip_kepala');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'max_pinjam_buku',
                'sanksi_keterlambatan',
                'nama_perpustakaan',
                'kepala_perpustakaan',
                'nip_kepala',
                'jam_layanan'
            ]);
        });
    }
};
