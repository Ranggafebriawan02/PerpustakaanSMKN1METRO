<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    protected $fillable = [
        'kode_barcode', 'isbn', 'judul_buku', 'penulis', 'penerbit',
        'tahun_terbit', 'kategori', 'lokasi_rak', 'stok_total',
        'stok_tersedia', 'cover_img', 'deskripsi',
        'sumber_dana', 'tahun_anggaran_bos', 'periode_bos'
    ];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_buku', 'id_buku');
    }

    public function bukuHilang()
    {
        return $this->hasMany(BukuHilang::class, 'id_buku', 'id_buku');
    }
}
