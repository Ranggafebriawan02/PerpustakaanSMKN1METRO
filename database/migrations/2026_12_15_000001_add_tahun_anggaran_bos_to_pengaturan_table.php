<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->json('tahun_anggaran_bos')->nullable()->after('jam_layanan');
        });

        DB::table('pengaturan')
            ->whereNull('tahun_anggaran_bos')
            ->update(['tahun_anggaran_bos' => json_encode(['2024', '2025', '2026'])]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn('tahun_anggaran_bos');
        });
    }
};
