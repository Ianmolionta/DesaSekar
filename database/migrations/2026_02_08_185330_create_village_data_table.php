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
        Schema::create('village_data', function (Blueprint $table) {
            $table->id();
            $table->string('village_name');
            $table->string('district');
            $table->string('regency');
            $table->string('province');
            $table->string('postal_code')->nullable();
            $table->integer('population')->default(0);
            $table->integer('number_of_households')->default(0);
            $table->integer('number_of_hamlets')->default(0);
            $table->string('head_village_name')->nullable();
            $table->year('established_year')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_data');
    }
};
