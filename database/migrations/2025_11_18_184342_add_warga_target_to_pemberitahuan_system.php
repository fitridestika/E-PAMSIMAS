<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tambah kolom di tabel pemberitahuans untuk menandai tipe target
        Schema::table('pemberitahuans', function (Blueprint $table) {
            $table->enum('target_type', ['semua', 'spesifik'])->default('semua')->after('created_by');
        });

        // Buat tabel pivot untuk pemberitahuan yang ditargetkan ke warga spesifik
        Schema::create('pemberitahuan_warga_target', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemberitahuan_id')->constrained('pemberitahuans')->onDelete('cascade');
            $table->foreignId('warga_id')->constrained('wargas')->onDelete('cascade');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            // Index untuk performa
            $table->unique(['pemberitahuan_id', 'warga_id']);
            $table->index(['warga_id', 'is_read']);
        });
    }

    public function down()
    {
        Schema::table('pemberitahuans', function (Blueprint $table) {
            $table->dropColumn('target_type');
        });
        
        Schema::dropIfExists('pemberitahuan_warga_target');
    }
};
