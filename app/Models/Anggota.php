<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'nis_nip';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['nis_nip', 'nama_lengkap', 'password', 'role', 'kelas_jabatan', 'nomor_kontak', 'status_aktif', 'foto'];
    protected $hidden = ['password'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'nis_nip', 'nis_nip');
    }
}
