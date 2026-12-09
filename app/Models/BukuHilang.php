<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuHilang extends Model
{
    protected $table = 'buku_hilang';
    protected $primaryKey = 'id_hilang';
    protected $fillable = [
        'id_transaksi', 'id_buku', 'tanggal_laporan',
        'jenis_kasus', 'biaya_ganti', 'status_penyelesaian', 'catatan'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}
