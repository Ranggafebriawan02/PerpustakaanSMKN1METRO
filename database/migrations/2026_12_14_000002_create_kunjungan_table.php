<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kunjungan')) {
            Schema::create('kunjungan', function (Blueprint $table) {
                $table->id('id_kunjungan');
                $table->string('nis_nip', 30)->nullable();
                $table->string('nama_pengunjung', 150);
                $table->string('kelas_jabatan', 80)->nullable();
                $table->string('keperluan', 80)->default('Baca di Tempat');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
