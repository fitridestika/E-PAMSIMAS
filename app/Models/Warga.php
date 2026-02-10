<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Warga extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $table = 'wargas';
    
    protected $fillable = [
        'rt_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'alamat',
        'no_hp',
        'jenis_kelamin',
        'tanggal_lahir',
        'kode_akses',
        'plain_kode_akses',
        'status'
    ];
    
    protected $hidden = [
        'kode_akses',
    ];
    
    protected $casts = [
        'tanggal_lahir' => 'date'
    ];
    
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
    
    public function rt()
    {
        return $this->belongsTo(RT::class);
    }

    // Relasi: pemberitahuan yang ditargetkan untuk warga ini
    public function pemberitahuanTarget()
    {
        return $this->belongsToMany(
            Pemberitahuan::class,
            'pemberitahuan_warga_target',
            'warga_id',
            'pemberitahuan_id'
        )->withPivot('is_read', 'read_at')
          ->withTimestamps()
          ->orderBy('pemberitahuans.created_at', 'desc');
    }

    // Helper: ambil semua pemberitahuan untuk warga ini (umum + spesifik)
    public function semuaPemberitahuan()
    {
        // Gabungkan pemberitahuan umum (target_type = 'semua') 
        // dengan pemberitahuan spesifik (ada di pivot table)
        
        $pemberitahuanUmum = Pemberitahuan::where('target_type', 'semua')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $pemberitahuanSpesifik = $this->pemberitahuanTarget()
            ->where('pemberitahuans.is_active', true)
            ->get();

        // Gabungkan dan sort
        return $pemberitahuanUmum->merge($pemberitahuanSpesifik)
            ->sortByDesc('created_at')
            ->values();
    }

    // Helper: hitung pemberitahuan belum dibaca
    public function hitungBelumDibaca()
    {
        // Hitung pemberitahuan umum yang belum dibaca
        $umum = Pemberitahuan::where('target_type', 'semua')
            ->where('is_active', true)
            ->whereDoesntHave('dibacaOleh', function($q) {
                $q->where('warga_id', $this->id);
            })
            ->count();

        // Hitung pemberitahuan spesifik yang belum dibaca
        $spesifik = $this->pemberitahuanTarget()
            ->wherePivot('is_read', false)
            ->where('pemberitahuans.is_active', true)
            ->count();

        return $umum + $spesifik;
    }
}
