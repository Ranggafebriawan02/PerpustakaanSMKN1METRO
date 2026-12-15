<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'id_pengaturan';
    protected $fillable = [
        'lama_pinjam_hari',
        'max_pinjam_buku',
        'sanksi_keterlambatan',
        'nama_perpustakaan',
        'kepala_perpustakaan',
        'nip_kepala',
        'jam_layanan',
        'denda_per_hari',
        'tahun_anggaran_bos'
    ];

    protected $casts = [
        'tahun_anggaran_bos' => 'array',
    ];
}
