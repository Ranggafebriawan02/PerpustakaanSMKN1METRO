<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    protected $fillable = [
        'kode_barcode', 'no_klasifikasi', 'isbn', 'judul_buku', 'penulis', 'penerbit',
        'tahun_terbit', 'kategori', 'jenis_koleksi', 'lokasi_rak', 'stok_total',
        'stok_tersedia', 'cover_img', 'deskripsi',
        'sumber_dana', 'tahun_anggaran_bos', 'periode_bos'
    ];

    protected $appends = ['cover_url'];

    /**
     * URL sampul yang selalu tersedia:
     * - memakai cover_img asli bila ada;
     * - jika belum ada, memakai sampul unik hasil `php artisan buku:generate-covers`.
     */
    public function getCoverUrlAttribute(): string
    {
        $cover = trim((string) ($this->attributes['cover_img'] ?? ''));

        if ($cover !== '') {
            if (preg_match('#^(https?:)?//#i', $cover) || str_starts_with($cover, 'data:')) {
                return $cover;
            }

            return asset(ltrim($cover, '/'));
        }

        return asset('images/covers/generated/' . $this->getKey() . '.svg');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_buku', 'id_buku');
    }

    public function bukuHilang()
    {
        return $this->hasMany(BukuHilang::class, 'id_buku', 'id_buku');
    }
}
