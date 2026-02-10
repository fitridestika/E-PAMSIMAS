<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pemberitahuan extends Model
{
    use HasFactory;

    protected $table = 'pemberitahuans';

    protected $fillable = [
        'judul',
        'isi',
        'kategori',
        'prioritas',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
        'created_by',
        'target_type', // BARU
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relasi: dibuat oleh admin
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi LAMA: tracking siapa yang sudah baca (untuk pemberitahuan umum)
   public function dibacaOleh()
{
    return $this->belongsToMany(
        Warga::class,
        'pemberitahuan_dibaca',
        'pemberitahuan_id',
        'warga_id'
    )->withPivot('dibaca_pada', 'is_hidden') 
     ->withTimestamps();
}


    // Relasi BARU: target warga spesifik (untuk notifikasi personal seperti tagihan)
    public function targetWarga()
    {
        return $this->belongsToMany(
            Warga::class,
            'pemberitahuan_warga_target',
            'pemberitahuan_id',
            'warga_id'
        )->withPivot('is_read', 'read_at')->withTimestamps();
    }

    // Scope untuk pemberitahuan aktif
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('tanggal_selesai')
                  ->orWhere('tanggal_selesai', '>=', Carbon::now());
            });
    }

    // Check apakah warga sudah baca (untuk pemberitahuan umum)
    public function sudahDibaca($wargaId)
    {
        return $this->dibacaOleh()->where('warga_id', $wargaId)->exists();
    }

    // Helper: attach notifikasi ke warga tertentu
    public function kirimKeWarga($wargaIds)
    {
        if (!is_array($wargaIds)) {
            $wargaIds = [$wargaIds];
        }

        $this->update(['target_type' => 'spesifik']);
        $this->targetWarga()->attach($wargaIds, [
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    // Helper: attach notifikasi ke semua warga
    public function kirimKeSemuaWarga()
    {
        $this->update(['target_type' => 'semua']);
        // Tidak perlu attach ke pivot, karena query nanti akan filter berdasarkan target_type
    }
}
