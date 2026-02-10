<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory;

    // Typo: perbaiki dari 'filllable' jadi 'fillable'!
    protected $fillable = [
        'name', 'username', 'email', 'password'
    ];

    // Sembunyikan field password (otomatis saat serialisasi, agar aman)
    protected $hidden = [
        'password'
    ];

    // Jika ingin tanggal otomatis
    public $timestamps = true;

    // (Optional) Set tabel explisit jika nama bukan 'admins'
    protected $table = 'admins';
}
