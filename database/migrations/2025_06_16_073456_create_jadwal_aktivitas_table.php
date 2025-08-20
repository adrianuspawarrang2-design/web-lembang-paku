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
        Schema::create('jadwal_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_aktivitas')->constrained('aktivitas')->onDelete('cascade');
            $table->dateTime('jadwal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_aktivitas');
    }
};
