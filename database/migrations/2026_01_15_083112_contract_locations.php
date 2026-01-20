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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contracts_id')->constrained('contracts')->onDelete('cascade');
            $table->decimal('nilai_kontrak', 20, 2);
            $table->unsignedInteger('total_minggu');
            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('desa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->decimal('latitude', 20, 8)->nullable();
            $table->decimal('longitude', 20, 8)->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
