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
        Schema::create('sub_struktur_pemerintahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_struktur_pemerintahan')->constrained('struktur_pemerintahan')->onDelete('cascade');
            $table->string('jabatan');
            $table->string('nama');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->integer('posisi')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_struktur_pemerintahan');
    }
};
