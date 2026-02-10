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
    Schema::table('pemberitahuans', function (Blueprint $table) {
        $table->dropForeign(['created_by']);
        // Bisa juga, jika ingin nullable:
        // $table->integer('created_by')->nullable()->change();
    });
}
public function down() { /* optional */ }

};
