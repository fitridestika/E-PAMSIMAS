<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemberitahuan_dibaca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemberitahuan_id')->constrained('pemberitahuans')->onDelete('cascade');
            $table->foreignId('warga_id')->constrained('wargas')->onDelete('cascade');
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();

            $table->unique(['pemberitahuan_id', 'warga_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemberitahuan_dibaca');
    }
};
