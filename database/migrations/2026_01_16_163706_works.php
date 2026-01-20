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
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('locations_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('master_works_id')->constrained('master_works')->onDelete('cascade');
            $table->foreignId('adendums_id')->nullable()->constrained('adendums')->onDelete('cascade');
            $table->decimal('bobot', 10, 2);
            $table->decimal('nilai_pekerjaan', 20, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
