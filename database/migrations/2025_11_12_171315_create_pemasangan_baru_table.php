<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePemasanganBaruTable extends Migration
{
    public function up()
    {
        Schema::create('pemasangan_baru', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('rt_id')->nullable();
            $table->string('nomor_pendaftaran')->nullable();
            $table->string('nama_lengkap');
            $table->string('alamat');
            $table->string('no_hp');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->string('kode_akses')->nullable();
            $table->string('plain_kode_akses')->nullable();
            $table->enum('status', ['pending', 'aktif', 'nonaktif'])->default('pending');
            $table->text('catatan_admin')->nullable();

            $table->timestamps();

            // Membuat foreign key ke tabel rts
            $table->foreign('rt_id')->references('id')->on('rts')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemasangan_baru');
    }
}
