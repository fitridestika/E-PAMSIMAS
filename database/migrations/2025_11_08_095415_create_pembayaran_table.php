<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warga_id');
            $table->unsignedBigInteger('rt_id');
            $table->enum('status', ['lunas', 'pending'])->default('pending');
            $table->string('periode', 7)->comment('Format: YYYY-MM');
            $table->decimal('jumlah', 12, 2)->default(0.00);
            $table->dateTime('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes untuk performa
            $table->index('warga_id');
            $table->index('rt_id');
            $table->index('periode');
            $table->index('status');
            
            // Unique constraint: 1 warga hanya bisa punya 1 pembayaran per periode
            $table->unique(['warga_id', 'periode'], 'unique_warga_periode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
