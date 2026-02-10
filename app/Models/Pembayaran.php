<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    
    protected $fillable = [
        'warga_id',
        'rt_id',
        'status',
        'periode',
        'jumlah',
        'tanggal',
        'keterangan'
    ];
    
    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal' => 'datetime'
    ];
    
    // Relasi ke Warga
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }
    
    // Relasi ke RT
    public function rt()
    {
        return $this->belongsTo(RT::class, 'rt_id');
    }
}
