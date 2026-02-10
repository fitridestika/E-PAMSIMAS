<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateStatusEnumPengaduanWargaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Step 1: Tambahkan nilai enum baru (gabungan nilai lama + baru)
        DB::statement("ALTER TABLE pengaduan_warga MODIFY COLUMN status ENUM('open', 'responded', 'closed', 'menunggu', 'diproses', 'selesai') DEFAULT 'open'");
        
        // Step 2: Update semua data yang sudah ada ke nilai bahasa Indonesia
        DB::statement("UPDATE pengaduan_warga SET status = 'menunggu' WHERE status = 'open'");
        DB::statement("UPDATE pengaduan_warga SET status = 'diproses' WHERE status = 'responded'");
        DB::statement("UPDATE pengaduan_warga SET status = 'selesai' WHERE status = 'closed'");
        
        // Step 3: Hapus nilai enum bahasa Inggris, hanya sisakan bahasa Indonesia
        DB::statement("ALTER TABLE pengaduan_warga MODIFY COLUMN status ENUM('menunggu', 'diproses', 'selesai') DEFAULT 'menunggu'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Kembalikan ke bahasa Inggris (untuk rollback)
        // Step 1: Tambahkan nilai enum lama kembali
        DB::statement("ALTER TABLE pengaduan_warga MODIFY COLUMN status ENUM('menunggu', 'diproses', 'selesai', 'open', 'responded', 'closed') DEFAULT 'menunggu'");
        
        // Step 2: Update data ke bahasa Inggris
        DB::statement("UPDATE pengaduan_warga SET status = 'open' WHERE status = 'menunggu'");
        DB::statement("UPDATE pengaduan_warga SET status = 'responded' WHERE status = 'diproses'");
        DB::statement("UPDATE pengaduan_warga SET status = 'closed' WHERE status = 'selesai'");
        
        // Step 3: Hapus nilai enum bahasa Indonesia
        DB::statement("ALTER TABLE pengaduan_warga MODIFY COLUMN status ENUM('open', 'responded', 'closed') DEFAULT 'open'");
    }
}
