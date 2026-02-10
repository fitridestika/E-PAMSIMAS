<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemasanganBaru extends Model
{
    protected $table = 'pemasangan_baru';

    protected $fillable = [
        'rt_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'alamat',
        'no_hp',
        'jenis_kelamin',
        'tanggal_lahir',
        'foto_kk',  
        'kode_akses',
        'plain_kode_akses',
        'status',
        'catatan_admin',
    ];

    // Relasi ke Rt
    public function rt()
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }
}
