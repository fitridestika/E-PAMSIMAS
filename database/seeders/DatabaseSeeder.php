<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Rt;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed data untuk Admin
        Admin::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
        ]);

        // Seed data untuk RT (3 orang)
        Rt::create([
            'name' => 'RT 01',
            'username' => 'rt01',
            'email' => 'rt01@gmail.com',
            'password' => bcrypt('123456789'),
        ]);

        Rt::create([
            'name' => 'RT 02',
            'username' => 'rt02',
            'email' => 'rt02@gmail.com',
            'password' => bcrypt('123456789'),
        ]);

        Rt::create([
            'name' => 'RT 03',
            'username' => 'rt03',
            'email' => 'rt03@gmail.com',
            'password' => bcrypt('123456789'),
        ]);
    }
}
