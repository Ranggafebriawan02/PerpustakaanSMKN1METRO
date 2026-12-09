<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'kode_transaksi', 'nis_nip', 'id_petugas',
        'tanggal_pinjam', 'tanggal_jatuh_tempo', 'tanggal_kembali', 'status'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'nis_nip', 'nis_nip');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function bukuHilang()
    {
        return $this->hasMany(BukuHilang::class, 'id_transaksi', 'id_transaksi');
    }
}
