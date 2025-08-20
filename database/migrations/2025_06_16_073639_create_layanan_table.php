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
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_layanan', ['surat_kematian','surat_keterangan_usaha','surat_pindah_penduduk','surat_keterangan_tidak_mampu']);
            $table->enum('status', ['menunggu','diterima','ditolak'])->default('menunggu');
            $table->string('nik_pemohon');
            $table->string('nama_pemohon');
            $table->text('alamat_pemohon');
            $table->string('no_hp_pemohon');
            $table->string('email_pemohon')->nullable();
            $table->dateTime('waktu_diserahkan');
            $table->dateTime('waktu_diproses')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
