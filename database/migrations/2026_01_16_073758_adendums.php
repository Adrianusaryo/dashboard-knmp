<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adendums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('locations_id')->constrained('locations')->onDelete('cascade');
            $table->string('nomor_adendum');
            $table->decimal('nilai_kontrak_adendum', 20, 2);
            $table->integer('total_minggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adendums');
    }
};
