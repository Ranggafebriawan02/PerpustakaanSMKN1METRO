<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            if (!Schema::hasColumn('buku', 'no_klasifikasi')) {
                $table->string('no_klasifikasi', 30)->nullable()->after('kode_barcode');
            }
            if (!Schema::hasColumn('buku', 'jenis_koleksi')) {
                $table->string('jenis_koleksi', 50)->default('Buku Paket/Teks')->after('kategori');
            }
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            if (Schema::hasColumn('buku', 'no_klasifikasi')) {
                $table->dropColumn('no_klasifikasi');
            }
            if (Schema::hasColumn('buku', 'jenis_koleksi')) {
                $table->dropColumn('jenis_koleksi');
            }
        });
    }
};
