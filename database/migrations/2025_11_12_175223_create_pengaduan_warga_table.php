<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengaduanWargaTable extends Migration
{
    public function up()
    {
        Schema::create('pengaduan_warga', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warga_id');
            $table->string('judul');
            $table->text('isi');
            $table->enum('status', ['open', 'responded', 'closed'])->default('open');
            $table->text('tanggapan_admin')->nullable();
            $table->timestamps();

            $table->foreign('warga_id')->references('id')->on('wargas')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengaduan_warga');
    }
}
