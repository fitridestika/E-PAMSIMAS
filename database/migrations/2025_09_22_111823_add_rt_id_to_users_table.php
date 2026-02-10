<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->unsignedBigInteger('rt_id')->nullable()->after('id');

        // kalau mau ada relasi foreign key
        $table->foreign('rt_id')->references('id')->on('rts')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['rt_id']);
        $table->dropColumn('rt_id');
    });
}

};
