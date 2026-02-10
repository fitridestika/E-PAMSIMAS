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
        Schema::table('pengaduan_warga', function (Blueprint $table) {
            $table->boolean('is_read_by_user')->default(true)->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan_warga', function (Blueprint $table) {
            $table->dropColumn('is_read_by_user');
        });
    }
};
