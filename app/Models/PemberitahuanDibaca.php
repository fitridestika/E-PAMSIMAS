<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemberitahuanDibaca extends Model
{
    use HasFactory;

    protected $table = 'pemberitahuan_dibaca';

    protected $fillable = [
        'pemberitahuan_id',
        'warga_id',
        'dibaca_pada',
        'is_hidden',              
    ];

    protected $casts = [
        'dibaca_pada' => 'datetime',
        'is_hidden'   => 'boolean',  
    ];

    public function pemberitahuan()
    {
        return $this->belongsTo(Pemberitahuan::class, 'pemberitahuan_id');
    }

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }
}
