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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_periods_id')->nullable()->constrained('master_periods')->onDelete('set null');
            $table->string('nama_kegiatan')->nullable();
            $table->string('nomor_kontrak')->unique();
            $table->decimal('nilai_kontrak', 20, 2);
            $table->string('nama_ppk');
            $table->string('unit_kerja');
            $table->string('konstruksi');
            $table->date('tanggal_kontrak');
            $table->string('nomor_spmk');
            $table->date('tanggal_spmk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
