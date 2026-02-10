<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'pengeluaran';
    
    /**
     * Kolom yang bisa diisi mass assignment
     */
    protected $fillable = [
        'periode',
        'keterangan',
        'jumlah',
        'tanggal',
        'catatan'
    ];

    /**
     * Tipe data casting
     */
    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2'
    ];
}
