<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Rt extends Authenticatable
{
    use Notifiable;

    protected $table = 'rts'; // pastikan tabel di database bernama 'rts'

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token', // tambahkan ini biar bisa pakai "remember me"
    ];

    /**
     * Relasi ke model Warga
     * Satu RT punya banyak Warga
     */
    public function wargas()
    {
        return $this->hasMany(Warga::class, 'rt_id');
    }
     /**
     * Relasi ke Pembayaran
     */
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'rt_id');
    }
}
