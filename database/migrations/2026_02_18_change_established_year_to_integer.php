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
        Schema::table('village_data', function (Blueprint $table) {
            // Ubah kolom established_year dari YEAR ke INTEGER
            $table->integer('established_year')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('village_data', function (Blueprint $table) {
            // Revert kembali ke YEAR jika diperlukan
            $table->year('established_year')->nullable()->change();
        });
    }
};
