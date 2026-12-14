<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'nis_nip',
        'nama_pengunjung',
        'kelas_jabatan',
        'keperluan',
    ];
}
