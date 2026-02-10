<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengaduanWarga extends Model
{
    use HasFactory;

    protected $table = 'pengaduan_warga';

    protected $fillable = [
        'warga_id',
        'judul',
        'isi',
        'lampiran', // kolom gambar/file
        'status',
        'tanggapan_admin',
        'is_read_by_user',  
    ];

    // Relasi ke user warga
    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }

    // Optional: accessor untuk url lampiran/gambar jika pakai storage public
    public function getLampiranUrlAttribute()
    {
        if(!$this->lampiran) return null;
        return asset('storage/' . $this->lampiran);
    }
}
